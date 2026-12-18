<?php
/**
 * Bootstrap tema Simpel.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SIMPEL_VERSION', '1.4.0' );
define( 'SIMPEL_DIR', get_template_directory() );
define( 'SIMPEL_URI', get_template_directory_uri() );

$simpel_includes = array(
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/template-tags.php',
	'inc/customizer.php',
	'inc/widgets.php',
	'inc/schema.php',
	'inc/patterns.php',
);

foreach ( $simpel_includes as $simpel_file ) {
	require_once SIMPEL_DIR . '/' . $simpel_file;
}

unset( $simpel_includes, $simpel_file );

if ( class_exists( 'WooCommerce' ) ) {
	require_once SIMPEL_DIR . '/inc/woocommerce.php';
}
