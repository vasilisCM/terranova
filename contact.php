<?php /* Template Name: Contact */ ?>
<?php get_header(); ?>

<?php
// Get all distributors data
$distributors = get_field('distributors', 'option');

// Strip invisible/odd characters (nbsp, zero-width space, BOM, etc.) that
// break alphabetical sorting even though they're invisible in the admin.
function tn_clean_country_name($name)
{
  $name = wp_strip_all_tags((string) $name);
  $name = preg_replace('/[\x{00A0}\x{200B}\x{200C}\x{200D}\x{FEFF}]/u', '', $name);
  return trim($name);
}

// Sort distributors alphabetically by country name, but keep
// "Terranova International" pinned first as the default/preselected option.
if ($distributors) {
  $default_distributor = null;
  $other_distributors = [];

  foreach ($distributors as $distributor) {
    $country_name = tn_clean_country_name($distributor['country'] ?? '');
    if ($default_distributor === null && stripos($country_name, 'Terranova International') !== false) {
      $default_distributor = $distributor;
    } else {
      $other_distributors[] = $distributor;
    }
  }

  usort($other_distributors, function ($a, $b) {
    $name_a = tn_clean_country_name($a['country'] ?? '');
    $name_b = tn_clean_country_name($b['country'] ?? '');
    return strcasecmp($name_a, $name_b);
  });

  $distributors = $default_distributor ? array_merge([$default_distributor], $other_distributors) : $other_distributors;
}
?>

<main
  data-barba="container"
  data-barba-namespace="contact">


  <section class="first-section no-bottom-padding">

    <div class="boxed centered relative">

      <!-- Hero  -->
      <div class="basic-section hero">
        <div class="hero__container">
          <div class="hero__text-container">
            <h1 class="heading lowercase">
              <?php the_title(); ?>
            </h1>
            <div class="text">
              <?php the_content(); ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Info  -->
      <div class="contact-info">
        <div class="contact-info__container">
          <div class="contact-info__text-grid">
            <div>
              <div class="contact__body">
                <form data-multi-email-form action="">
                  <label class="input light lowercase" for="tn-contact-country"><?php _e('Select your Country', 'terranova'); ?></label>
                  <select data-country id="tn-contact-country" class="input light capitalize">
                    <?php if ($distributors): ?>
                      <?php foreach ($distributors as $distributor): ?>
                        <?php
                        $country_name = tn_clean_country_name($distributor['country'] ?? '');
                        if ($country_name) {
                          $value = strtolower($country_name);
                          $value = str_replace(' ', '', $value);
                          $value = str_replace(',', '', $value);
                        ?>
                          <option value="<?php echo esc_attr($value) ?>"><?php echo esc_html($country_name) ?></option>
                        <?php } ?>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <option value="">No countries available</option>
                    <?php endif; ?>
                  </select>
                </form>
              </div>
            </div>

            <!-- Render all distributor info blocks -->
            <?php if ($distributors): ?>
              <?php $counter = 0; ?>
              <?php foreach ($distributors as $distributor): ?>
                <?php
                $country_name = tn_clean_country_name($distributor['country'] ?? '');
                if ($country_name) {
                  $value = strtolower($country_name);
                  $value = str_replace(' ', '', $value);
                  $value = str_replace(',', '', $value);
                  $counter++;
                ?>
                  <div class="contact-info-box text <?php echo $counter === 1 ? '' : 'hidden' ?>" data-country-info="<?php echo esc_attr($value) ?>">
                    <p class="contact-info-box__item uppercase bold">
                      <?php echo esc_html($distributor['name'] ?? '') ?>
                    </p>
                    <div class="contact-info-box__item">
                      <span class="contact-info-box__link">
                        <?php echo esc_html($distributor['location']['label'] ?? '') ?>
                      </span>
                    </div>
                    <?php if (!empty($distributor['tel']['label'])): ?>
                      <span class="contact-info-box__item">
                        Tel:
                        <a
                          href="tel:<?php echo esc_attr($distributor['tel']['link']) ?>"
                          class="contact-info-box__link">
                          <?php echo esc_html($distributor['tel']['label']) ?>
                        </a>
                      </span>
                      <br />
                    <?php endif; ?>
                    <br />
                    <span class="contact-info-box__item">Email:
                      <?php if (!empty($distributor['email'])): ?>
                        <a href="<?php echo 'mailto:' . esc_attr($distributor['email']) ?>" class="contact-info-box__link">
                          <?php echo esc_html($distributor['email']) ?>
                        </a>
                      <?php endif; ?>
                      <br />
                      <?php if ($distributor['website']): ?>
                        <a
                          href="<?php echo esc_url($distributor['website']) ?>"
                          class="contact-info-box__link contact-info-box__link--accent"
                          target="_blank"
                          rel="noopener"><?php echo esc_url($distributor['website']) ?></a>
                      <?php endif; ?>
                    </span>
                  </div>
                <?php } ?>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="contact-img absolute inline-padding">
        <img src="/wp-content/uploads/2026/05/contact-globe.svg" alt="globe" class="centered">
      </div>

    </div>


  </section>




  <!-- Custom Cursor  -->
  <?php include 'components/custom-cursor.php'; ?>

  <!-- Instagram  -->
  <?php include 'components/instagram.php'; ?>

</main>



<?php get_footer(); ?>