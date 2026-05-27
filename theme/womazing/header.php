<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package womazing
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="description" content="Стильная женская одежда для уверенных в себе.">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body>
<header>
    <div class="header-area">
        <div class="header-sticky">
            <div class="container">
                <div class="menu-wrapper">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-6">
                            <div class="logo">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                    <?php
                                    the_custom_logo();
                                    ?>
                                </a>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="site-header">
                                <nav class="navbar navbar-expand-lg">
                                    <button class="navbar-toggler d-lg-none"
                                            type="button"
                                            aria-label="Toggle navigation"
                                            id="burgerBtn">
                                        <span class="navbar-toggler-icon"></span>
                                    </button>

                                    <div class="main-menu d-none d-lg-flex">
                                        <?php
                                        wp_nav_menu([
                                            'theme_location' => 'menu-1',
                                            'menu_id'        => 'primary-menu-desktop',
                                            'container'      => false,
                                            'menu_class'     => 'desktop-menu__list',
                                            'fallback_cb'    => false,
                                        ]);
                                        ?>
                                    </div>
                                </nav>
                                <div class="mobile-dropdown d-lg-none" id="primaryMenu">
                                    <?php
                                    wp_nav_menu([
                                        'theme_location' => 'menu-1',
                                        'menu_id'        => 'primary-menu-mobile',
                                        'container'      => false,
                                        'menu_class'     => 'mobile-dropdown__list',
                                        'fallback_cb'    => false,
                                    ]);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="d-flex justify-content-between header-right">
                                <a href="#" class="call call-header js-open-callback">
                                    +38 (044) 823-54-12
                                </a>
                                <a href="<?php echo wc_get_cart_url(); ?>" class="header-cart">
                                    <span class="shopping-bag"></span>
                                    <?php if ( WC()->cart->get_cart_contents_count() > 0 ) : ?>
                                        <span class="cart-count">
                                            <?php echo WC()->cart->get_cart_contents_count(); ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="callback-modal" id="callbackModal">
        <div class="callback-modal__overlay"></div>
        <div class="callback-modal__content">
            <button class="callback-modal__close" aria-label="Close modal"></button>
            <?php echo do_shortcode('[gravityform id="3" title="true" ajax="true"] '); ?>
        </div>
    </div>

</header>

<main>
