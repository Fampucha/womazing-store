<?php

/*
 * Template name: Contact Page
 */

get_header();

?>

<section class="head-contact" id="head-contact">
    <div class="container">
        <div class="head-page head-contact__content">
            <h2 class="page-title head-contact__title">
                <?php echo esc_html( get_field('contact_title') ); ?>
            </h2>
            <div class="breadcrumb head-contact__breadcrumb">
                <?php
                if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                    woocommerce_breadcrumb();
                }
                ?>
            </div>
        </div>
    </div>
</section>
<?php $address = get_field('map_address'); ?>
<?php if ($address): ?>
    <section class="contact-map" id="contact-map">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contact-map__content">
                        <iframe
                                src="https://www.google.com/maps?q=<?php echo urlencode($address); ?>&output=embed"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<section class="contacts" id="contacts">
    <div class="container">
        <div class="contacts__content">
            <div class="row">
                <div class="col-12 col-sm-4 col-lg-3">
                    <h4 class="contacts__label">
                        <?php echo esc_html( get_field('phone_label') ); ?>
                    </h4>
                    <a href="tel:<?php echo esc_html( get_field('phone') ); ?>" class="contacts__value contacts__phone">
                        <?php echo esc_html( get_field('phone') ); ?>
                    </a>
                </div>
                <div class="col-12 col-sm-4 col-lg-3">
                    <h4 class="contacts__label">
                        <?php echo esc_html( get_field('e-mail_label') ); ?>
                    </h4>
                    <a href="mailto:<?php echo esc_html( get_field('e-mail') ); ?>" class="contacts__value contacts__mail">
                        <?php echo esc_html( get_field('e-mail') ); ?>
                    </a>
                </div>
                <div class="col-12 col-sm-4">
                    <h4 class="contacts__label">
                        <?php echo esc_html( get_field('address_label') ); ?>
                    </h4>
                    <?php
                    $address = get_field('address');

                    if ($address) :
                        $encoded_address = urlencode($address);
                        ?>
                        <a
                                href="https://www.google.com/maps/search/?api=1&query=<?php echo esc_attr($encoded_address); ?>"
                                target="_blank"
                                rel="noopener"
                                class="contacts__value contacts__address"
                        >
                            <?php echo esc_html($address); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="contact-form" id="contact-form">
    <div class="container">
        <div class="contact-form__content">
            <?php
            echo do_shortcode( '[gravityform id="2" title="true" description="false" ajax="true"]');
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
?>
