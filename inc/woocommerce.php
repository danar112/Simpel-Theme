<?php
/**
 * Integrasi dasar WooCommerce.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deklarasikan dukungan WooCommerce.
 *
 * @return void
 */
function simpel_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 640,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);

	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'simpel_woocommerce_setup' );

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Pembuka pembungkus halaman WooCommerce.
 *
 * @return void
 */
function simpel_woocommerce_wrapper_start() {
	echo '<div class="container-page py-10 lg:py-14">';
}
add_action( 'woocommerce_before_main_content', 'simpel_woocommerce_wrapper_start', 10 );

/**
 * Penutup pembungkus halaman WooCommerce.
 *
 * @return void
 */
function simpel_woocommerce_wrapper_end() {
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'simpel_woocommerce_wrapper_end', 10 );
