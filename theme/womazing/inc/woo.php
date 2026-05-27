<?php

if(in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    function womazing_add_woocommerce_support() {
        add_theme_support( 'woocommerce' );
    }

    add_action( 'after_setup_theme', 'womazing_add_woocommerce_support' );

    remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', '20');
    remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', '30');
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', '10');
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', '5');
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', '40');
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', '10');
}
