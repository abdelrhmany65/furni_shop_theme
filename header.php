<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Furni
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>><?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e( 'Skip to content', 'furni' ); ?>
    </a>

<header id="masthead" class="site-header">
    <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Furni navigation bar">
        <div class="container">
            <!-- شعار الموقع -->
            <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php bloginfo( 'name' ); ?><span>.</span>
            </a>

            <!-- زر الموبايل -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'furni' ); ?>">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsFurni">
                <?php
                wp_nav_menu( array(
                    'theme_location'  => 'header',
                    'container'       => false,
                    'menu_class'      => 'custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0',
                    'fallback_cb'     => false,
                ) );
                ?>

                <!-- أيقونات CTA -->
<ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
    <li class="position-relative">
        <a class="nav-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cart.svg" alt="Cart">

            <span id="cart-count" class="cart-count">
                <?php echo WC()->cart->get_cart_contents_count(); ?>
            </span>
        </a>
    </li>
</ul>

            </div>
        </div>
    </nav>
</header>

