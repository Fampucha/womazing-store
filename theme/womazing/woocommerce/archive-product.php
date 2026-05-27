<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme-assets will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );
?>
    <section class="head-shop" id="head-shop">
        <div class="container">
            <div class="head-page head-shop__content">
                <h2 class="page-title head-shop__title">
                    <?php woocommerce_page_title(); ?>
                </h2>
                <div class="breadcrumb head-shop__breadcrumb">
                    <?php
                    if ( function_exists( 'woocommerce_breadcrumb' ) ) {
                        woocommerce_breadcrumb();
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <section class="shop-items" id="shop-items">
        <div class="container">
            <div class="row">
                <?php
                if ( is_shop() || is_product_category() ) :

                    $tabs = [
                        'all' => [
                            'label' => 'All',
                            'url'   => get_permalink( wc_get_page_id( 'shop' ) )
                        ],
                        'coat' => [
                            'label' => 'Coat',
                            'url'   => get_term_link( 'coat', 'product_cat' )
                        ],
                        'sweatshirts' => [
                            'label' => 'Sweatshirts',
                            'url'   => get_term_link( 'sweatshirts', 'product_cat' )
                        ],
                        'cardigans' => [
                            'label' => 'Cardigans',
                            'url'   => get_term_link( 'cardigans', 'product_cat' )
                        ],
                        't-shirts' => [
                            'label' => 'T-shirts',
                            'url'   => get_term_link( 't-shirts', 'product_cat' )
                        ],
                    ];
                    ?>

                    <div class="shop-tabs">
                        <?php foreach ( $tabs as $slug => $tab ) :
                            $active =
                                ( $slug === 'all' && is_shop() ) ||
                                is_product_category( $slug );
                            ?>
                            <a href="<?= esc_url( $tab['url'] ); ?>"
                               class="shop-tab <?= $active ? 'is-active' : ''; ?>">
                                <?= esc_html( $tab['label'] ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

            </div>

            <?php
            /**
             * @hooked woocommerce_output_all_notices - 10
             */
            do_action( 'woocommerce_before_shop_loop' );
            ?>

            <?php if ( woocommerce_product_loop() ) : ?>

                <div class="products-grid">

                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php wc_get_template_part( 'content', 'product' ); ?>
                    <?php endwhile; ?>

                </div>

                <?php woocommerce_result_count(); ?>

                <?php
                /**
                 * @hooked woocommerce_result_count - 20
                 * @hooked woocommerce_pagination - 10
                 */
                do_action( 'woocommerce_after_shop_loop' );
                ?>


            <?php endif; ?>

        </div>
    </section>
<?php

if ( woocommerce_product_loop() ) {

	/**
	 * Hook: woocommerce_before_shop_loop.
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 * @hooked woocommerce_result_count - 20
	 * @hooked woocommerce_catalog_ordering - 30
	 */
	//do_action( 'woocommerce_before_shop_loop' );

	woocommerce_product_loop_start();

	if ( wc_get_loop_prop( 'total' ) ) {
		while ( have_posts() ) {
			the_post();

			/**
			 * Hook: woocommerce_shop_loop.
			 */
			//do_action( 'woocommerce_shop_loop' );

			//wc_get_template_part( 'content', 'product' );
		}
	}

	woocommerce_product_loop_end();

//	/**
//	 * Hook: woocommerce_after_shop_loop.
//	 *
//	 * @hooked woocommerce_pagination - 10
//	 */
//	do_action( 'woocommerce_after_shop_loop' );
} else {
	/**
	 * Hook: woocommerce_no_products_found.
	 *
	 * @hooked wc_no_products_found - 10
	 */
	do_action( 'woocommerce_no_products_found' );
}

/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar.
 *
 * @hooked woocommerce_get_sidebar - 10
 */
do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );
