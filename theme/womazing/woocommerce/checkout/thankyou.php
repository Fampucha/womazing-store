<?php
/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme-assets will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="head-thank-you" id="head-thank-you">
    <div class="container">
        <div class="head-page head-thank-you__content">
            <h2 class="page-title head-thank-you__title">
                <?php
                if ( is_wc_endpoint_url( 'order-received' ) ) {
                    echo 'Order received';
                } else {
                    the_title();
                }
                ?>
            </h2>
            <div class="breadcrumb head-thank-you__breadcrumb">
                <?php
                if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                    woocommerce_breadcrumb();
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php
$checkout_page_id = wc_get_page_id('checkout');

$title  = function_exists('get_field') ? get_field('thankyou_title', $checkout_page_id) : '';
$text   = function_exists('get_field') ? get_field('thankyou_text', $checkout_page_id) : '';
$button = function_exists('get_field') ? get_field('thankyou_button', $checkout_page_id) : '';
?>

<section class="thank-you" id="thank-you">
    <div class="container">
        <div class="thank-you__content">
            <div class="thank-you__info">
                <div class="thank-you__text-wrap">
                    <?php if ($title) : ?>
                        <h3 class="thank-you__title">
                            <?php echo esc_html($title); ?>
                        </h3>
                    <?php endif; ?>

                    <?php if ($text) : ?>
                        <p class="thank-you__text">
                            <?php echo esc_html($text); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($button['url'])) : ?>
                <a href="<?php echo esc_url($button['url']); ?>" class="btn-ghost thank-you__button">
                    <?php echo esc_html($button['title']); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
