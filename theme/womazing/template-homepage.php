<?php

/*
 * Template name: Home Page
 */

get_header();

?>

    <section class="hero" id="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-sm-6 hero__left">
                    <div class="hero__text-slider js-hero-text">
                        <?php while (have_rows('hero_slider_content')): the_row(); ?>
                            <div class="hero__text-slide">
                                <h1 class="hero__title">
                                    <?php the_sub_field('title'); ?>
                                </h1>
                                <p class="hero__desc">
                                    <?php the_sub_field('subtitle'); ?>
                                </p>
                                <div class="hero__buttons d-flex">
                                    <a href="#new-collection" class="btn-scroll">
                                        <div class="d-flex justify-content-center align-items-center hero__btn_left" >
                                            <img src="<?= esc_url(get_sub_field('arrow')); ?>" />
                                        </div>
                                    </a>

                                    <a href="<?php echo acf_esc_html( get_sub_field('button')['url']); ?>" class="btn hero__btn_right">
                                        <?php echo acf_esc_html( get_sub_field('button')['title'] ); ?>
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="col-12 col-sm-6 hero__right position-relative">
                    <div class="hero__image-slider js-hero-image">
                        <?php while (have_rows('hero_slider_content')): the_row(); ?>
                            <div class="hero__image-slide">
                                <img src="<?= esc_url(get_sub_field('image')); ?>"
                                     alt=""
                                     class="img-fluid">
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <img src="<?php echo esc_html( get_field('second_image') ); ?>"
                         class="hero__img_small hero__img_top d-none d-lg-block"
                         alt="">
                    <img src="<?php echo esc_html( get_field('third_image') ); ?>"
                         class="hero__img_small hero__img_bottom d-none d-lg-block"
                         alt="">
                </div>
            </div>
        </div>
    </section>

    <section class="new-collection" id="new-collection">
        <div class="container">
            <div class="section-content new-collection__content">
                <h2 class="section-title new-collection__title"><?php echo esc_html( get_field('new_collection_title') ); ?></h2>
                <div class="row">
                    <div class="col-12 new-collection__products">
                        <?php
                        echo do_shortcode( '[recent_products limit="3"]');
                        ?>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <a href="<?php echo esc_url(get_field('new_collection_button')['url']); ?>" class="btn-ghost new_collection__button">
                        <?php echo esc_html(get_field('new_collection_button')['title']); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="important" id="important">
        <div class="container">
            <div class="section-content important__content">
                <h2 class="section-title important__section-title"><?php echo esc_html( get_field('important_title') ); ?></h2>
                <div class="important__items">
                    <div class="row">
                        <?php if( have_rows('important_triggers') ): ?>
                            <?php while( have_rows('important_triggers') ): the_row(); ?>
                                <div class="col-12 col-lg-4">
                                    <div class="important__item">
                                        <div class="icon important__icon">
                                            <img src="<?php echo esc_url( get_sub_field('icon') ); ?>"/>
                                        </div>
                                        <h3 class="important__title"><?php echo acf_esc_html( get_sub_field('title') ); ?></h3>
                                        <p class="important__text"><?php echo acf_esc_html( get_sub_field('text') ); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team" id="team">
        <div class="container">
            <div class="section-content team__content">
                <h2 class="section-title team__section-title"><?php echo esc_html( get_field('team_section_title') ); ?></h2>
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-8">
                        <div class="team__slider js-team">
                            <?php while (have_rows('team_slider')): the_row(); ?>
                                <div class="team__slide">
                                    <img src="<?php echo acf_esc_html( get_sub_field('image') ); ?>"/>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="team__description-content">
                            <h3 class="team__title">
                                <?php echo esc_html( get_field('team_title') ); ?>
                            </h3>
                            <div class="team__text">
                                <?php echo wpautop( get_field('team_text') ); ?>
                            </div>
                            <a class="link team__link" href="<?php echo esc_url(get_field('team_link')['url']); ?>">
                                <?php echo esc_html(get_field('team_link')['title']); ?>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

<?php
get_footer();
?>
