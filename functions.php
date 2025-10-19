<?php
/**
 * yetheme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package yetheme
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
function yetheme_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on yetheme, use a find and replace
		* to change 'yetheme' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'yetheme', get_template_directory() . '/languages' );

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
			'menu-1' => esc_html__( 'Primary', 'yetheme' ),
			'menu-2' => esc_html__( 'Subsidiary', 'yetheme' ),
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
			'yetheme_custom_background_args',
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
add_action( 'after_setup_theme', 'yetheme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function yetheme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'yetheme_content_width', 640 );
}
add_action( 'after_setup_theme', 'yetheme_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function yetheme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'yetheme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'yetheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'yetheme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function yetheme_scripts() {
    wp_deregister_script('jquery');
    wp_register_script('jquery', get_template_directory_uri() . '/assets/js/min/jquery-3.7.1.min.js', false, '1.11.5');
    wp_enqueue_script('jquery');

    wp_enqueue_style( 'yetheme-bootstrap', get_template_directory_uri() . '/assets/css/min/bootstrap.min.css',false,'1.0','all');
    wp_enqueue_style( 'yetheme-owl', get_template_directory_uri() . '/assets/css/min/owl.carousel.min.css',false,'1.0','all');
    wp_enqueue_style( 'yetheme-animate', get_template_directory_uri() . '/assets/css/min/aos.min.css',false,'1.0','all');
    wp_enqueue_style( 'yetheme-style', get_template_directory_uri() . '/assets/css/partials/styles.css',false,'1.2','all');

    wp_enqueue_script( 'yetheme-popper', 'https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js', array ( 'jquery' ), 1.1, true);
    wp_enqueue_script( 'yetheme-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js', array ( 'jquery' ), 1.1, true);
	wp_enqueue_script( 'yetheme-animate', get_template_directory_uri() . '/assets/js/min/aos.min.js', array ( 'jquery' ), 1.2, true);
	wp_enqueue_script( 'yetheme-scripts', get_template_directory_uri() . '/assets/js/min/scripts.min.js', array ( 'jquery' ), 1.2, true);

    // wp_enqueue_script('ajax-script', get_template_directory_uri() . '/assets/js/min/ajax.js', array('jquery'), 1.0);
    // wp_localize_script('ajax-script', 'ajax_object', array('ajaxurl' => admin_url('admin-ajax.php'))); // setting ajaxurl
}
add_action( 'wp_enqueue_scripts', 'yetheme_scripts' );

/**
 * Registers ACF blocks.
 */
add_action( 'init', 'register_acf_blocks' );
function register_acf_blocks() {

	$path = strtolower(dirname(__FILE__));

	register_block_type( $path . '/blocks/boxes' );
	register_block_type( $path . '/blocks/info-block' );
    register_block_type( $path . '/blocks/text-image' );
    register_block_type( $path . '/blocks/text' );
    register_block_type( $path . '/blocks/slider' );
    register_block_type( $path . '/blocks/slider-home' );
    register_block_type( $path . '/blocks/slider-text-image' );
    register_block_type( $path . '/blocks/baner' );
    register_block_type( $path . '/blocks/accordion' );
    register_block_type( $path . '/blocks/cols' );
    register_block_type( $path . '/blocks/latest-news' );
    register_block_type( $path . '/blocks/categories-list' );
    register_block_type( $path . '/blocks/map' );
    register_block_type( $path . '/blocks/newsletter' );
    register_block_type( $path . '/blocks/logotypes' );
    register_block_type( $path . '/blocks/form' );
    register_block_type( $path . '/blocks/count' );
}

add_filter( 'allowed_block_types_all', 'allowed_block_types', 25, 2 );
function allowed_block_types( $allowed_blocks, $editor_context ) {
 
    return array(
        'acf/text-image',
        'acf/text',
        'acf/slider',
        'acf/slider-home',
        'acf/slider-text-image',
        'acf/baner',
        'acf/info-block',
        'acf/boxes',
        'acf/accordion',
        'acf/cols',
		'acf/latest-news',
		'acf/categories-list',
		'acf/map',
		'acf/newsletter',
		'acf/logotypes',
		'acf/form',
		'acf/count',
        'core/shortcode',
        'core/gallery',
    );
 
}

/**
 * Registers an editor stylesheet for the theme.
 */
function lr_theme_features() {
	
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
 
	add_editor_style( get_template_directory_uri() . '/assets/css/min/bootstrap.min.css' );
	add_editor_style( get_template_directory_uri() . '/assets/css/partials/styles.css' );
 
}
add_action('after_setup_theme', 'lr_theme_features');

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Remove after
 */
// show_admin_bar(false);