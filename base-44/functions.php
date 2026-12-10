<?php
/**
 * Base 44 — theme bootstrap.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'B44_VERSION', '1.0.0' );
define( 'B44_DIR', get_template_directory() );
define( 'B44_URI', get_template_directory_uri() );

require_once B44_DIR . '/inc/setup.php';
require_once B44_DIR . '/inc/assets.php';
require_once B44_DIR . '/inc/cpt.php';
require_once B44_DIR . '/inc/meta.php';
require_once B44_DIR . '/inc/customizer.php';
require_once B44_DIR . '/inc/template-tags.php';
require_once B44_DIR . '/inc/portfolio-ajax.php';
require_once B44_DIR . '/inc/inquiry.php';
require_once B44_DIR . '/inc/schema.php';
