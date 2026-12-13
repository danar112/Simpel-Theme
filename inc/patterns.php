<?php
/**
 * Kategori block pattern.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftarkan kategori pola khusus tema.
 *
 * @return void
 */
function simpel_register_pattern_category() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'simpel',
		array(
			'label'       => __( 'Simpel', 'simpel' ),
			'description' => __( 'Pola siap pakai dari tema Simpel.', 'simpel' ),
		)
	);
}
add_action( 'init', 'simpel_register_pattern_category' );
