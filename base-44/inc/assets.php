<?php
/**
 * Front-end assets, preloads and small performance wins.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version a theme file for cache busting (falls back to the theme version).
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function b44_asset_version( $relative ) {
	$file = B44_DIR . '/' . ltrim( $relative, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : B44_VERSION;
}

/**
 * Enqueue front-end styles and scripts.
 */
function b44_assets() {
	wp_enqueue_style( 'b44-base', get_stylesheet_uri(), array(), b44_asset_version( 'style.css' ) );
	wp_enqueue_style( 'b44-main', B44_URI . '/assets/css/main.css', array( 'b44-base' ), b44_asset_version( 'assets/css/main.css' ) );

	wp_enqueue_script(
		'b44-interaction',
		B44_URI . '/assets/js/interaction.js',
		array(),
		b44_asset_version( 'assets/js/interaction.js' ),
		true
	);

	wp_localize_script( 'b44-interaction', 'b44Data', array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'nonce'      => wp_create_nonce( 'b44_ajax' ),
		'homeUrl'    => home_url( '/' ),
		'archiveUrl' => get_post_type_archive_link( 'portfolio' ),
		'isRtl'      => is_rtl(),
		'maxFileBytes' => b44_effective_upload_limit(),
		'inquiryNote'  => b44_file_hint_text(),
		'i18n'       => array(
			'all'        => __( 'همه', 'base-44' ),
			'loading'    => __( 'در حال بارگذاری…', 'base-44' ),
			'empty'      => __( 'موردی در این دسته پیدا نشد.', 'base-44' ),
			'error'      => __( 'ارتباط برقرار نشد. لطفاً دوباره تلاش کنید.', 'base-44' ),
			'close'      => __( 'بستن', 'base-44' ),
			'next'       => __( 'بعدی', 'base-44' ),
			'prev'       => __( 'قبلی', 'base-44' ),
			'zoom'       => __( 'بزرگ‌نمایی', 'base-44' ),
			'sending'    => __( 'در حال ارسال…', 'base-44' ),
			'sent'       => __( 'درخواست شما ثبت شد.', 'base-44' ),
		),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'b44_assets' );

/**
 * Load the interaction script with defer.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle name.
 * @return string
 */
function b44_defer_script( $tag, $handle ) {
	if ( 'b44-interaction' === $handle && false === strpos( $tag, 'defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'b44_defer_script', 10, 2 );

/**
 * Preload the LCP assets: the hero image on the front page and the brand font.
 */
function b44_preloads() {
	$font = B44_URI . '/assets/fonts/Vazirmatn-Variable.woff2';
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( $font )
	);

	if ( is_front_page() ) {
		$hero = b44_hero_image_url();
		if ( $hero ) {
			printf(
				'<link rel="preload" href="%s" as="image" fetchpriority="high">' . "\n",
				esc_url( $hero )
			);
		}
	}
}
add_action( 'wp_head', 'b44_preloads', 1 );

/**
 * Trim front-end bloat that this theme does not use.
 */
function b44_clean_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'b44_clean_head' );

/**
 * Drop the wp-embed script (core embeds still render server-side).
 */
function b44_deregister_embed() {
	wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_footer', 'b44_deregister_embed' );

/**
 * Admin styles for the theme's meta boxes.
 *
 * @param string $hook Current admin page.
 */
function b44_admin_assets( $hook ) {
	$screen = get_current_screen();

	if ( $screen && in_array( $screen->post_type, array( 'portfolio', 'b44_inquiry' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_style( 'b44-admin', B44_URI . '/assets/css/admin.css', array(), b44_asset_version( 'assets/css/admin.css' ) );
		wp_enqueue_script( 'b44-admin', B44_URI . '/assets/js/admin.js', array( 'jquery' ), b44_asset_version( 'assets/js/admin.js' ), true );
	}

	if ( 'appearance_page_b44-guide' === $hook ) {
		wp_enqueue_style( 'b44-admin', B44_URI . '/assets/css/admin.css', array(), b44_asset_version( 'assets/css/admin.css' ) );
	}
}
add_action( 'admin_enqueue_scripts', 'b44_admin_assets' );
