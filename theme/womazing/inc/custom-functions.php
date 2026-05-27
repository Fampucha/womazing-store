<?php

// SVG upload
function allow_svg_mime_types( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'allow_svg_mime_types' );


// Breadcrumb delimiter
add_filter( 'woocommerce_breadcrumb_defaults', function ( $defaults ) {
    $defaults['delimiter'] = ' — ';
    return $defaults;
});


// Sort products by latest
add_action( 'pre_get_posts', 'shop_order_by_latest_products' );
function shop_order_by_latest_products( $query ) {

    if (
        ! is_admin()
        && $query->is_main_query()
        && ( is_shop() || is_product_category() )
    ) {
        $query->set( 'orderby', 'date' );
        $query->set( 'order', 'DESC' );
    }
}


// Checkout fields cleanup
add_filter( 'woocommerce_checkout_fields', function( $fields ) {

    $fields['billing']['billing_first_name']['placeholder'] = 'Name';
    $fields['billing']['billing_email']['placeholder']      = 'E-mail';
    $fields['billing']['billing_phone']['placeholder']      = 'Phone';

    $fields['billing']['billing_phone']['required'] = true;
    $fields['billing']['billing_phone']['validate'] = ['phone'];

    if ( isset( $fields['order']['order_comments'] ) ) {
        $fields['order']['order_comments']['placeholder'] = 'Enter text...';
    }

    $allowed = array(
        'billing_first_name',
        'billing_email',
        'billing_phone',
    );

    foreach ( $fields['billing'] as $key => $field ) {
        if ( ! in_array( $key, $allowed ) ) {
            unset( $fields['billing'][ $key ] );
        }
    }

    return $fields;
});


// Custom checkout fields
add_filter( 'woocommerce_checkout_fields', function( $fields ) {

    $fields['billing']['shipping_country_custom'] = array(
        'type'        => 'text',
        'placeholder' => 'Country',
        'required'    => true,
        'class'       => array('form-row-wide'),
        'priority'    => 110,
    );

    $fields['billing']['shipping_city_custom'] = array(
        'type'        => 'text',
        'placeholder' => 'City',
        'required'    => true,
        'class'       => array('form-row-wide'),
        'priority'    => 120,
    );

    $fields['billing']['shipping_street'] = array(
        'type'        => 'text',
        'placeholder' => 'Street',
        'required'    => true,
        'class'       => array('form-row-wide'),
        'priority'    => 130,
    );

    $fields['billing']['shipping_house'] = array(
        'type'        => 'text',
        'placeholder' => 'House',
        'required'    => true,
        'class'       => array('form-row-wide'),
        'priority'    => 140,
    );

    $fields['billing']['shipping_apartment'] = array(
        'type'        => 'text',
        'placeholder' => 'Apartment',
        'required'    => true,
        'class'       => array('form-row-wide'),
        'priority'    => 150,
    );

    return $fields;
});


// Save custom fields
add_action( 'woocommerce_checkout_create_order', function( $order, $data ) {

    $fields = [
        'shipping_country_custom',
        'shipping_city_custom',
        'shipping_street',
        'shipping_house',
        'shipping_apartment'
    ];

    foreach ( $fields as $field ) {
        if ( isset( $_POST[$field] ) ) {
            $order->update_meta_data( $field, sanitize_text_field( $_POST[$field] ) );
        }
    }

}, 10, 2 );


// Show in admin
add_action( 'woocommerce_admin_order_data_after_billing_address', function( $order ) {

    echo '<p><strong>Recipient Address:</strong><br>';

    echo esc_html( $order->get_meta('shipping_country_custom') ) . '<br>';
    echo esc_html( $order->get_meta('shipping_city_custom') ) . '<br>';
    echo esc_html( $order->get_meta('shipping_street') ) . ' ';
    echo esc_html( $order->get_meta('shipping_house') ) . '<br>';
    echo esc_html( $order->get_meta('shipping_apartment') );

    echo '</p>';

});


// Clear email field
add_filter( 'woocommerce_checkout_get_value', function( $value, $input ) {
    if ( $input === 'billing_email' ) {
        return '';
    }
    return $value;
}, 10, 2 );


// Change order button text
add_filter( 'woocommerce_order_button_text', function( $text ) {
    return 'Place an order';
});


// Disable sidebar on checkout
add_filter( 'is_active_sidebar', function( $is_active, $index ) {
    if ( is_checkout() ) {
        return false;
    }
    return $is_active;
}, 10, 2 );


// Remove size/color from cart
add_filter( 'woocommerce_get_item_data', function( $item_data, $cart_item ) {

    foreach ( $item_data as $key => $data ) {
        if (
            strtolower( $data['name'] ) === 'size' ||
            strtolower( $data['name'] ) === 'color'
        ) {
            unset( $item_data[$key] );
        }
    }

    return $item_data;

}, 10, 2 );
