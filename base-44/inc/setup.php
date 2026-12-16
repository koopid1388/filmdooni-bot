<?php
/**
 * Theme setup, supports and defaults.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core theme supports.
 */
function b44_setup() {
	load_theme_textdomain( 'base-44', B44_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'editor-color-palette', array(
		array(
			'name'  => __( 'شکری روشن', 'base-44' ),
			'slug'  => 'ivory',
			'color' => '#FAF8F4',
		),
		array(
			'name'  => __( 'کرم', 'base-44' ),
			'slug'  => 'cream',
			'color' => '#F5EFE7',
		),
		array(
			'name'  => __( 'شنی', 'base-44' ),
			'slug'  => 'sand',
			'color'  => '#E8DED2',
		),
		array(
			'name'  => __( 'بژ گرم', 'base-44' ),
			'slug'  => 'beige',
			'color' => '#D8C2AA',
		),
		array(
			'name'  => __( 'طلایی شامپاینی', 'base-44' ),
			'slug'  => 'gold',
			'color' => '#C5A477',
		),
		array(
			'name'  => __( 'قهوه‌ای اسپرسو', 'base-44' ),
			'slug'  => 'espresso',
			'color' => '#302923',
		),
	) );

	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'primary' => __( 'منوی اصلی', 'base-44' ),
		'footer'  => __( 'منوی پابرگ', 'base-44' ),
	) );

	// Portfolio card crops.
	add_image_size( 'b44-card', 900, 1100, false );
	add_image_size( 'b44-wide', 1600, 900, false );
	add_image_size( 'b44-hero', 1920, 1200, false );

	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'b44_setup' );

/**
 * Default portfolio categories, created once when the theme is activated.
 */
function b44_activate_theme() {
	$defaults = array(
		'brand-identity' => 'هویت بصری و برندینگ',
		'logo-design'    => 'طراحی لوگو',
		'poster-design'  => 'طراحی پوستر',
		'banner-design'  => 'طراحی بنر',
		'social-media'   => 'طراحی شبکه‌های اجتماعی',
		'advertising'    => 'طراحی تبلیغاتی',
		'video-editing'  => 'تدوین ویدئو',
	);

	foreach ( $defaults as $slug => $name ) {
		if ( ! term_exists( $slug, 'portfolio_category' ) ) {
			wp_insert_term( $name, 'portfolio_category', array( 'slug' => $slug ) );
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'b44_activate_theme' );

/**
 * Keep permalinks fresh the first time the CPTs are available.
 */
function b44_maybe_flush_rewrites() {
	if ( get_option( 'b44_rewrite_version' ) !== B44_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'b44_rewrite_version', B44_VERSION );
	}
}
add_action( 'init', 'b44_maybe_flush_rewrites', 99 );

/**
 * Body classes used by the layout.
 *
 * @param array $classes Body classes.
 * @return array
 */
function b44_body_classes( $classes ) {
	$classes[] = 'b44-theme';

	if ( is_front_page() ) {
		$classes[] = 'b44-front';
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'b44-no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'b44_body_classes' );

/**
 * Shorter, cleaner excerpts.
 *
 * @return string
 */
function b44_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'b44_excerpt_more' );

/**
 * Excerpt length tuned to the portfolio grid.
 *
 * @param int $length Default length.
 * @return int
 */
function b44_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'b44_excerpt_length', 20 );

/**
 * Widget areas (used by page templates and the footer).
 */
function b44_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'ستون کنار', 'base-44' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'ابزارک‌های ستون کنار صفحات و نوشته‌ها.', 'base-44' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'b44_widgets_init' );
