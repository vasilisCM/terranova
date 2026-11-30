<?php

/**
 * FAQ section driven by the ACF "FAQ" field group (pages and posts):
 *   has_faq    (true/false)  show the section
 *   faq_heading (text)       section heading, falls back to "Frequently asked questions"
 *   faq_items  (repeater)    question (text) + answer (wysiwyg)
 *
 * Reuses the .accordion markup / styles / JS (see logic/accordion.js) and
 * prints matching FAQPage JSON-LD. Include inside <main>, after the content:
 *   <?php include 'components/faq.php'; ?>
 */

if (!function_exists('get_field') || !get_field('has_faq')) {
    return;
}

$faq_rows = get_field('faq_items');

if (!is_array($faq_rows)) {
    return;
}

// The ACF answer sub field is saved under the name "answerpage" (a typo from setup).
// "answer" is accepted too, so renaming the field later won't break this.
$faq_items = [];
foreach ($faq_rows as $row) {
    $answer = $row['answerpage'] ?? $row['answer'] ?? '';

    if (!empty($row['question']) && !empty($answer)) {
        $faq_items[] = ['question' => $row['question'], 'answer' => $answer];
    }
}

if (!$faq_items) {
    return;
}

$faq_heading = get_field('faq_heading');
if (!$faq_heading) {
    $faq_heading = __('Frequently asked questions', 'terranova');
}

$faq_plain = function ($html) {
    $text = html_entity_decode(wp_strip_all_tags(strip_shortcodes($html)), ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/\s+/', ' ', $text));
};

$faq_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    '@id' => get_permalink() . '#faq',
    'mainEntity' => array_map(function ($item) use ($faq_plain) {
        return [
            '@type' => 'Question',
            'name' => $faq_plain($item['question']),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq_plain($item['answer']),
            ],
        ];
    }, $faq_items),
];
?>

<section class="basic text-center faq__head" id="faq">
    <div class="boxed-sm centered intro__container text">
        <h2 class="heading-m"><?php echo esc_html($faq_heading); ?></h2>
    </div>
</section>

<div class="accordion faq">
    <?php foreach ($faq_items as $index => $item) : ?>
        <div class="accordion__item">
            <h3 class="accordion__button">
                <div class="boxed-md centered accordion__button-container">
                    <div class="accordion__title line-height-s"><span><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span> <?php echo esc_html($item['question']); ?></div>
                    <div class="accordion__icon">+</div>
                </div>
            </h3>
            <div class="accordion__content">
                <div class="accordion__text text">
                    <div class="boxed-md centered">
                        <?php echo wp_kses_post($item['answer']); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script type="application/ld+json">
    <?php echo wp_json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?>
</script>