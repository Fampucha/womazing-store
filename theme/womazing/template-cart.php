<?php

/*
 * Template name: Cart page
 */

get_header();

do_action( 'woocommerce_before_cart' );
?>

<section class="head-cart" id="head-cart">
    <div class="container">
        <div class="head-page head-cart__content">
            <h2 class="page-title head-cart__title">
                <?php the_title(); ?>
            </h2>
            <div class="breadcrumb head-cart__breadcrumb">
                <?php
                if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                    woocommerce_breadcrumb();
                }
                ?>
            </div>
        </div>
    </div>
</section>

<section class="cart" id="cart">
    <div class="container">
        <?php if ( WC()->cart->is_empty() ) : ?>
        <div class="cart-empty-message">
            <h4>Your cart is empty.</h4>

            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn">
                Shopping now
            </a>
        </div>
        <?php else : ?>
            <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                <?php do_action( 'woocommerce_before_cart_table' ); ?>

                <div class="cart-items">

                    <!-- Header -->
                    <div class="cart__header">
                        <div class="row">
                            <div class="col-5">
                                <span class="cart__header_info">Product</span>
                            </div>
                            <div class="col-2">
                                <span class="cart__header_price">Price</span>
                            </div>
                            <div class="col-3">
                                <span class="cart__header_quantity">Quantity</span>
                            </div>
                            <div class="col-2">
                                <span class="cart__header_total">Total</span>
                            </div>
                        </div>

                    </div>

                    <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                        $_product = $cart_item['data'];
                        if ( ! $_product || ! $_product->exists() ) continue;
                        ?>

                        <div class="cart-item row align-items-center">

                            <!-- Remove -->
                            <div class="col-1">
                                <a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" class="remove">&times;</a>
                            </div>

                            <!-- Image + Title -->
                            <div class="col-4">
                                <div class="cart-item__info">
                                    <div class="cart-item__img">
                                        <?php echo $_product->get_image(); ?>
                                    </div>
                                    <div class="cart-item__title">
                                        <?php
                                        if ($_product->is_type('variation')) {
                                            $parent_product = wc_get_product($_product->get_parent_id());
                                            echo $parent_product->get_name();
                                        } else {
                                            echo $_product->get_name();
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="col-2">
                                <div class="cart-item__price">
                                    <?php echo WC()->cart->get_product_price( $_product ); ?>
                                </div>
                            </div>

                            <!-- Quantity -->
                            <div class="col-3">
                                <div class="cart-item__quantity">
                                    <?php
                                    woocommerce_quantity_input([
                                        'input_name'  => "cart[{$cart_item_key}][qty]",
                                        'input_value' => $cart_item['quantity'],
                                    ], $_product);
                                    ?>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="col-2">
                                <div class="cart-item__total">
                                    <?php echo WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ); ?>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>
                <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
                <?php do_action( 'woocommerce_after_cart_table' ); ?>
            </form>

            <div class="cart-layout">
                    <?php if ( wc_coupons_enabled() ) { ?>
                        <div class="coupon">
                            <input type="text" name="coupon_code" class="input-text" placeholder="Enter coupon" />
                            <button type="submit" class="btn-ghost" name="apply_coupon" value="Apply coupon">
                                Apply coupon
                            </button>
                        </div>
                    <?php } ?>
                    <button type="submit" name="update_cart" class="btn-ghost refresh-btn">
                        Refresh basket
                    </button>
            </div>
            <div class="cart-footer">
                <div class="cart-summary">
                    <div class="cart-summary__subtotal">
                        <span>Summary:</span>
                        <span><?php wc_cart_totals_subtotal_html(); ?></span>
                    </div>
                    <div class="cart-summary__checkout">
                        <div class="cart-summary__total">
                            <span>Total:</span>
                            <span><?php wc_cart_totals_order_total_html(); ?></span>
                        </div>

                        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn checkout-btn">
                            Checkout
                        </a>
                    </div>

                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
?>