<?php

/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme-assets will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */



defined( 'ABSPATH' ) || exit;
$checkout = WC()->checkout();
do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( __( 'You must be logged in to checkout.', 'woocommerce' ) );
    return;
}
?>
<section class="head-checkout" id="head-checkout">
    <div class="container">
        <div class="head-page head-checkout__content">
            <h2 class="page-title head-checkout__title">
                <?php the_title(); ?>
            </h2>
            <div class="breadcrumb head-checkout__breadcrumb">
                <?php
                if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                    woocommerce_breadcrumb();
                }
                ?>
            </div>
        </div>
    </div>
</section>
<section class="checkout-content" id="checkout-content">
    <div class="container">
        <form name="checkout" method="post" class="checkout woocommerce-checkout" autocomplete="off"
              action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
            <div class="row">
                <div class="col-12 col-lg-6 col-xl-4 checkout-left">

                    <?php do_action( 'woocommerce_checkout_billing' ); ?>

                    <?php do_action( 'woocommerce_checkout_shipping' ); ?>

                    <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

                </div>

                <div class="col-12 col-lg-5 offset-lg-1 col-xl-3 offset-xl-3 checkout-right">

                    <h3 class="checkout-title">
                        <?php echo esc_html( get_field('order_title') ); ?>
                    </h3>

                    <div class="checkout-order">
                        <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                    </div>

                </div>
            </div>
        </form>
    </div>
</section>


<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
