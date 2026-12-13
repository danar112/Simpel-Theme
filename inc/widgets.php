<?php
/**
 * Area widget.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftarkan sidebar dan area widget footer.
 *
 * @return void
 */
function simpel_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar Utama', 'simpel' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Tampil di blog, arsip, pencarian, dan halaman postingan.', 'simpel' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf(
					/* translators: %d: nomor kolom footer. */
					__( 'Footer %d', 'simpel' ),
					$i
				),
				'id'            => 'footer-' . $i,
				'description'   => __( 'Kolom widget di area footer.', 'simpel' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'simpel_widgets_init' );
