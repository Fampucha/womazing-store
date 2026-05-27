<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package womazing
 */

?>
</main>

<footer class="footer" id="footer">
    <div class="container">
        <div class="footer__content">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="footer-content__item_left">
                        <div class="logo footer-content__logo">
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                <?php
                                the_custom_logo();
                                ?>
                            </a>
                        </div>
                        <ul class="links footer-content__links">
                            <li><a href="#" class="link link-footer">© All rights reserved</a></li>
                            <li><a href="#" class="link link-footer">Privacy Policy</a></li>
                            <li><a href="#" class="link link-footer">Public offer</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <div class="footer-content__item_center">
                        <div class="main-menu footer-content__menu">
                            <nav>
                                <?php
                                wp_nav_menu(
                                    array(
                                        'theme_location' => 'menu-1',
                                        'menu_id'        => 'primary-menu',
                                    )
                                );
                                ?>
                            </nav>

                        </div>
                        <div class="category footer-content__category">
                            <ul>
                                <li><a href="#" class="link link-footer">Coat</a></li>
                                <li><a href="#" class="link link-footer">Sweatshirts</a></li>
                                <li><a href="#" class="link link-footer">Cardigans</a></li>
                                <li><a href="#" class="link link-footer">T-shirts</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="footer-content__item_right">
                        <div class="contact footer-content__contact">
                            <a href="tel:+380448235412" class="call footer-content__call">
                                +38 (044) 823-54-12
                            </a>
                            <a href="mailto:hello@womazing.com" class="footer-content__mail">
                                hello@womazing.com
                            </a>
                        </div>
                        <div class="footer-content__social-media">
                            <?php if( have_rows( 'social_media', 'option') ): ?>
                                <?php while( have_rows( 'social_media', 'option') ): the_row();?>
                                    <a href="<?php echo esc_attr( get_field('url','option') ); ?> "class="social-media">
                                        <img src="<?php echo acf_esc_html( get_sub_field('image', 'option') ); ?>" />
                                    </a>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                        <img src="<?php the_field('visa_mastercard_image', 'options'); ?>" class="footer-content__payment"/>
                    </div>
                </div>
            </div>

        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
