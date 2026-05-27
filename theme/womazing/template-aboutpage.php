<?php

/*
 * Template name: About Page
 */

get_header();

?>

<section class="head-about" id="head-about">
    <div class="container">
        <div class="head-page head-about__content">
            <h2 class="page-title head-about__title">
                <?php echo esc_html( get_field('about_title') ); ?>
            </h2>
            <div class="breadcrumb head-about__breadcrumb">
                <?php
                if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                    woocommerce_breadcrumb();
                }
                ?>
            </div>
        </div>
    </div>
</section>
<section class="about-details" id="about-details">
    <div class="container">
        <div class="about-details__content">
            <?php if( have_rows('about_details') ): ?>
                <?php $i = 0;?>
                <?php while( have_rows('about_details') ): the_row(); ?>
                    <?php
                    $i++;
                    $pos = ($i % 2 == 0);
                    ?>

                    <?php if( $pos < 2 ): ?>
                        <div class="about-details__item">
                            <div class="row align-items-center justify-content-between">
                                <div class="col-lg-5 col-md-6 col-sm-12">
                                    <div class="about-details__image">
                                        <img src="<?php echo acf_esc_html( get_sub_field('image') ); ?>" alt="">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="about-details__desc">
                                        <h3 class="about-details__title"><?php echo acf_esc_html( get_sub_field('title')); ?></h3>
                                        <div class="about-details__text"><?php echo wpautop( get_sub_field('text')); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="about-details__item">
                            <div class="row align-items-center justify-content-between">
                                <div class="col-md-6 col-sm-12">
                                    <div class="about-details__desc">
                                        <h3 class="about-details__title"><?php echo acf_esc_html( get_sub_field('title')); ?></h3>
                                        <div class="about-details__text"><?php echo wpautop( get_sub_field('text')); ?></div>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-6 col-sm-12">
                                    <div class="about-details__image">
                                        <img src="<?php echo acf_esc_html( get_sub_field('image') ); ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>

            <div class="about-details__btn">
                <a href="<?php echo esc_url(get_field('about_button')['url']); ?>" class="btn about-details__button">
                    <?php echo esc_html(get_field('about_button')['title']); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
?>