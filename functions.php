<?php
/**
 * Furni functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Furni
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function furni_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Furni, use a find and replace
		* to change 'furni' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'furni', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(

			'header' => esc_html__( 'Header Menu', 'furni' ),
			'footer' => esc_html__( 'Footer Menu', 'furni' ),

		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'furni_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'furni_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function furni_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'furni_content_width', 640 );
}
add_action( 'after_setup_theme', 'furni_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function furni_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'furni' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'furni' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'furni_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function furni_scripts() {
    // ملف style.css الأساسي للثيم
    wp_enqueue_style( 'furni-style', get_stylesheet_uri(), array(), _S_VERSION );
    wp_style_add_data( 'furni-style', 'rtl', 'replace' );

    // Bootstrap CSS
    wp_enqueue_style( 'bootstrap-css', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.0' );

    // Font Awesome من CDN
    wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css', array(), '6.0.0' );

    // Tiny Slider CSS
    wp_enqueue_style( 'tiny-slider-css', get_template_directory_uri() . '/assets/css/tiny-slider.css', array(), '2.9.4' );

    // Style إضافي (style.css داخل مجلد assets)
    wp_enqueue_style( 'furni-custom-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION );

    // --- Scripts ---
    // تحميل jQuery الافتراضي من ووردبريس
    // wp_enqueue_script( 'jquery' );

    // Bootstrap JS
    wp_enqueue_script( 'bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '5.0', true );

    // Tiny Slider JS
    wp_enqueue_script( 'tiny-slider-js', get_template_directory_uri() . '/assets/js/tiny-slider.js', array('jquery'), '2.9.4', true );

    // ملف الـ main.js اللي طلبته
    wp_enqueue_script( 'furni-main', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), _S_VERSION, true );

    // ملف navigation.js الافتراضي
    wp_enqueue_script( 'furni-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), _S_VERSION, true );
    wp_enqueue_script(
        'furni-aja',
        get_template_directory_uri() . '/assets/js/aja.js',
        ['jquery'],
        null,
        true
    );

    wp_localize_script('furni-aja','furniAjax',[
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('ajax_add_to_cart')
    ]);
    // دعم التعليقات المتداخلة
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'furni_scripts' );

function furni_add_to_cart_ajax() {

    check_ajax_referer('ajax_add_to_cart','nonce');

    $product_id = absint($_POST['product_id']);

    if ( ! $product_id ) {
        wp_send_json_error();
    }

    WC()->cart->add_to_cart($product_id);

    wp_send_json_success([
        'cart_count' => WC()->cart->get_cart_contents_count()
    ]);
}

add_action('wp_ajax_furni_add_to_cart','furni_add_to_cart_ajax');
add_action('wp_ajax_nopriv_furni_add_to_cart','furni_add_to_cart_ajax');

// Return the appropriate hero title per context
function furni_get_hero_title() {

    // Use page title outside the front page
    if ( ! is_front_page() ) {

        // Blog posts index
        if ( is_home() ) {
            $posts_page_id = get_option( 'page_for_posts' );
            return $posts_page_id ? get_the_title( $posts_page_id ) : __( 'Blog', 'furni' );
        }

        // WooCommerce shop
        if ( function_exists( 'is_shop' ) && is_shop() ) {
            $shop_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
            return $shop_id ? get_the_title( $shop_id ) : __( 'Shop', 'furni' );
        }

        // Singular (pages, posts, CPT)
        if ( is_singular() ) {
            return get_the_title();
        }

        // Archives
        if ( is_archive() ) {
            return get_the_archive_title();
        }

        // Search
        if ( is_search() ) {
            return sprintf( __( 'Search results for “%s”', 'furni' ), get_search_query() );
        }

        // 404
        if ( is_404() ) {
            return __( 'Page not found', 'furni' );
        }
    }

    // Front page or fallback: use Customizer value
    return get_theme_mod( 'furni_hero_title', __( 'Modern Interior Design Studio', 'furni' ) );
}

// Db fro Contact Page 
function create_contact_messages_table() {
    global $wpdb;
    $table = $wpdb->prefix . 'contact_messages';
    $charset = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        fname varchar(100),
        lname varchar(100),
        email varchar(150),
        message text,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
add_action('after_switch_theme','create_contact_messages_table');


/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/customizer/hero-customizer.php';
require get_template_directory() . '/inc/customizer/product-section.php';
require get_template_directory() . '/inc/customizer/why-choose-customizer.php';
require get_template_directory() . '/inc/customizer/we-help-customizer.php';
require get_template_directory() . '/inc/cpt/cpt-testimonials.php';
require get_template_directory() . '/inc/customizer/blog-customizer.php';
require get_template_directory() . '/inc/customizer/footer-customizer.php';
require get_template_directory() . '/inc/contact/contact-admin-page.php';
require get_template_directory() . '/inc/contact/contact-form-handler.php';
require get_template_directory() . '/inc/contact/contact-customizer.php';


/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load WooCommerce compatibility file.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}


add_filter('woocommerce_form_field_args','custom_wc_form_field',10,3);
function custom_wc_form_field($args,$key,$value){
    $args['input_class'][] = 'form-control';
    $args['label_class'][] = 'text-black';
    return $args;
}






