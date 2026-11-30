<?php /* Template Name: Advanced Fermentation */ ?>
<?php get_header(); ?>


<main data-barba="container"
    data-barba-namespace="skinNutrition">
    <!-- Hero  -->
    <?php include 'components/hero-with-bg.php'; ?>

    <section class="basic intro text-center">
        <div class="boxed-sm centered intro__container text">
            <?php the_content(); ?>
        </div>
    </section>

    <?php include 'components/asymmetrical-carousel.php'; ?>

    <section class="basic text-center">
        <div class="boxed-sm centered intro__container text">
            <?php echo get_field('advanced_fermentation__text'); ?>
        </div>
    </section>

    <section class="fermendics">
        <div class="boxed-md centered fermendics__container two-col-grid basic-section text relative">
            <div class="fermendics__column intro__container">
                <?php echo get_field('advanced_fermentation__two_columns')['text_1']; ?>
            </div>
            <div class="fermentics__column intro__container">
                <?php echo get_field('advanced_fermentation__two_columns')['text_2']; ?>
            </div>
            <?php $fermenticsLogo = get_field('advanced_fermentation__two_columns')['image'];
            if ($fermenticsLogo) : ?>
                <div class="fermendics__logo absolute">
                    <img src="<?php echo $fermenticsLogo; ?>" alt="Fermentics Logo" class="width-full">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="basic text-center advanced-fermentation__icons-section">
        <div class="boxed-sm centered intro__container basic text">
            <?php echo get_field('advanced_fermentation__icons_section')['text']; ?>
        </div>

        <?php if (have_rows('icon_list')): ?>
            <div class="advanced-fermentation__icon-list-title text-center text-m letter-spacing-wide basic">
                <?php echo get_field('advanced_fermentation__icons_section')['icons_title']; ?>
            </div>
            <div class="advanced-fermentation__icons-list boxed-sm centered">

                <?php while (have_rows('icon_list')): the_row();
                    $image = get_sub_field('image');
                    $text = get_sub_field('text');
                ?>
                    <div class="advanced-fermentation__icon-item text-center">
                        <div class="advanced-fermentation__icon-item-img-container">
                            <img src="<?php echo $image; ?>" alt="" class="centered card-icon__img">
                        </div>
                        <div class="advanced-fermentation__icon-item-text-container">
                            <div class="text-m"><?php echo $text; ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

    </section>

    <?php include 'components/faq.php'; ?>

    <!-- Custom Cursor  -->
    <?php // include 'components/custom-cursor.php';
    ?>
</main>

<?php get_footer(); ?>