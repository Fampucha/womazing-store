<?php
/**
 * Custom Checkout Billing Form
 */

defined( 'ABSPATH' ) || exit;
$checkout = WC()->checkout();
$billing_fields = $checkout->get_checkout_fields( 'billing' );
$shipping_fields = $checkout->get_checkout_fields( 'shipping' );
?>

    <div class="woocommerce-billing-fields">

        <h3 class="checkout-block__title">
            <?php echo esc_html( get_field('buyer_details_title') ); ?>
        </h3>

        <?php do_action( 'woocommerce_before_checkout_billing_form', $checkout ); ?>

        <div class="woocommerce-billing-fields__field-wrapper">

            <?php
            if ( isset( $billing_fields['billing_first_name'] ) ) {
                woocommerce_form_field(
                    'billing_first_name',
                    $billing_fields['billing_first_name'],
                    ''
                );
            }

            if ( isset( $billing_fields['billing_email'] ) ) {
                woocommerce_form_field(
                    'billing_email',
                    $billing_fields['billing_email'],
                    ''
                );
            }

            if ( isset( $billing_fields['billing_phone'] ) ) {
                woocommerce_form_field(
                    'billing_phone',
                    $billing_fields['billing_phone'],
                ''
                );
            }
            ?>

        </div>

        <?php do_action( 'woocommerce_after_checkout_billing_form', $checkout ); ?>

    </div>

    <div class="woocommerce-shipping-fields">

        <h3 class="checkout-block__title">
            <?php echo esc_html( get_field('address_title') ); ?>
        </h3>

        <div class="woocommerce-shipping-fields__field-wrapper">

            <?php
            woocommerce_form_field(
                'shipping_country_custom',
                $checkout->get_checkout_fields( 'billing' )['shipping_country_custom'],
            ''
            );

            woocommerce_form_field(
                'shipping_city_custom',
                $checkout->get_checkout_fields( 'billing' )['shipping_city_custom'],
                ''
            );

            woocommerce_form_field(
                'shipping_street',
                $checkout->get_checkout_fields( 'billing' )['shipping_street'],
                ''
            );

            woocommerce_form_field(
                'shipping_house',
                $checkout->get_checkout_fields( 'billing' )['shipping_house'],
                ''
            );

            woocommerce_form_field(
                'shipping_apartment',
                $checkout->get_checkout_fields( 'billing' )['shipping_apartment'],
                ''
            );
            ?>

        </div>

    </div>

<?php
if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>

    <div class="woocommerce-account-fields">

        <?php if ( ! $checkout->is_registration_required() ) : ?>

            <p class="form-row form-row-wide create-account">
                <label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
                    <input
                            class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox"
                            id="createaccount"
                        <?php checked(
                            ( true === $checkout->get_value( 'createaccount' )
                                || true === apply_filters( 'woocommerce_create_account_default_checked', false ) ),
                            true
                        ); ?>
                            type="checkbox"
                            name="createaccount"
                            value="1"
                    />
                    <span><?php esc_html_e( 'Create an account?', 'woocommerce' ); ?></span>
                </label>
            </p>

        <?php endif; ?>

        <?php do_action( 'woocommerce_before_checkout_registration_form', $checkout ); ?>

        <?php if ( $checkout->get_checkout_fields( 'account' ) ) : ?>

            <div class="create-account">
                <?php foreach ( $checkout->get_checkout_fields( 'account' ) as $key => $field ) : ?>
                    <?php woocommerce_form_field( $key, $field, $checkout->get_value( $key ) ); ?>
                <?php endforeach; ?>
                <div class="clear"></div>
            </div>

        <?php endif; ?>

        <?php do_action( 'woocommerce_after_checkout_registration_form', $checkout ); ?>

    </div>

<?php endif; ?>