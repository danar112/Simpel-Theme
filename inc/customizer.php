<?php
/**
 * Opsi tema melalui Customizer.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nilai default semua opsi tema.
 *
 * @return array
 */
function simpel_option_defaults() {
	$defaults = array(
		'accent_color'           => '#1e73be',
		'light_base'             => '#ffffff',
		'light_surface'          => '#f7f7f7',
		'light_ink'              => '#222222',
		'light_contrast'         => '#222222',
		'light_muted'            => '#666666',
		'light_line'             => '#e6e6e6',
		'dark_base'              => '#0b1220',
		'dark_surface'           => '#111a2c',
		'dark_ink'               => '#cbd5e1',
		'dark_contrast'          => '#f8fafc',
		'dark_muted'             => '#94a3b8',
		'dark_line'              => '#26344d',
		'container_width'        => 1200,
		'border_radius'          => 4,
		'sidebar_position'       => 'right',
		'sticky_header'          => true,
		'show_breadcrumb'        => true,
		'back_to_top'            => true,
		'dark_mode'              => true,
		'dark_mode_default'      => 'auto',
		'archive_layout'         => 'list',
		'show_date'              => true,
		'show_author'            => true,
		'show_category'          => true,
		'show_reading_time'      => true,
		'show_featured_image'    => true,
		'footer_columns'         => 3,
		'footer_text'            => '',
		'show_copyright'         => true,
		'enable_top_bar'         => false,
		'top_bar_text'           => '',
		'top_bar_background'     => '#f8fafc',
		'top_bar_menu'           => 'none',
		'hero_background'        => '#ffffff',
		'hero_title'             => '',
		'hero_description'       => '',
		'hero_button_text'       => '',
		'hero_button_url'        => '',
		'enable_infinite_scroll' => false,
		'show_social_share'      => true,
		'show_header_search'     => true,
		'container_padding'      => 20,
		'body_font_size'         => 16,
		'button_radius'          => 4,
		'button_alignment'       => 'center',
	);

	return apply_filters( 'simpel_option_defaults', $defaults );
}

/**
 * Ambil nilai opsi tema.
 *
 * @param string $key Nama opsi.
 * @return mixed
 */
function simpel_get_option( $key ) {
	$defaults = simpel_option_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : null;

	return get_theme_mod( $key, $default );
}

/**
 * CSS variabel warna dan ukuran untuk frontend maupun editor.
 *
 * @return string
 */
function simpel_color_vars_css() {
	$defaults = simpel_option_defaults();
	$map      = array(
		'--simpel-accent'         => 'accent_color',
		'--simpel-light-base'     => 'light_base',
		'--simpel-light-surface'  => 'light_surface',
		'--simpel-light-ink'      => 'light_ink',
		'--simpel-light-contrast' => 'light_contrast',
		'--simpel-light-muted'    => 'light_muted',
		'--simpel-light-line'     => 'light_line',
		'--simpel-dark-base'      => 'dark_base',
		'--simpel-dark-surface'   => 'dark_surface',
		'--simpel-dark-ink'       => 'dark_ink',
		'--simpel-dark-contrast'  => 'dark_contrast',
		'--simpel-dark-muted'     => 'dark_muted',
		'--simpel-dark-line'      => 'dark_line',
	);

	$vars = array();

	foreach ( $map as $property => $key ) {
		$value = get_theme_mod( $key, $defaults[ $key ] );
		$value = sanitize_hex_color( $value );

		if ( $value ) {
			$vars[] = $property . ':' . $value;
		}
	}

	$width  = absint( get_theme_mod( 'container_width', $defaults['container_width'] ) );
	$radius = absint( get_theme_mod( 'border_radius', $defaults['border_radius'] ) );

	$vars[] = '--simpel-container:' . max( 720, min( 1680, $width ) ) . 'px';
	$vars[] = '--simpel-radius:' . max( 0, min( 32, $radius ) ) . 'px';

	return ':root{' . implode( ';', $vars ) . '}';
}

/**
 * Cetak CSS variabel ke head.
 *
 * @return void
 */
function simpel_print_customizer_css() {
	printf(
		'<style id="simpel-customizer-css">%s</style>',
		esc_html( simpel_color_vars_css() )
	);
}
add_action( 'wp_head', 'simpel_print_customizer_css', 20 );

/**
 * Sanitasi HTML terbatas untuk teks footer.
 *
 * @param string $value Nilai mentah.
 * @return string
 */
function simpel_sanitize_html( $value ) {
	return wp_kses_post( $value );
}

/**
 * Sanitasi checkbox.
 *
 * @param mixed $value Nilai mentah.
 * @return bool
 */
function simpel_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitasi pilihan select berdasarkan opsi kontrol.
 *
 * @param string               $value   Nilai mentah.
 * @param WP_Customize_Setting $setting Objek setting.
 * @return string
 */
function simpel_sanitize_select( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );

	if ( $control && isset( $control->choices[ $value ] ) ) {
		return $value;
	}

	return $setting->default;
}

/**
 * Sanitasi angka dalam rentang.
 *
 * @param mixed                $value   Nilai mentah.
 * @param WP_Customize_Setting $setting Objek setting.
 * @return int
 */
function simpel_sanitize_number( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );

	if ( is_null( $control ) || empty( $control->input_attrs ) ) {
		$value = absint( $value );
		$min   = 0;
		$max   = 2000;
	} else {
		$value       = absint( $value );
		$input_attrs = $control->input_attrs;
		$min         = isset( $input_attrs['min'] ) ? $input_attrs['min'] : 0;
		$max         = isset( $input_attrs['max'] ) ? $input_attrs['max'] : 2000;
	}

	return max( $min, min( $max, $value ) );
}

/**
 * Teks footer dengan placeholder.
 *
 * @return string
 */
function simpel_footer_text() {
	$defaults = simpel_option_defaults();
	$text     = get_theme_mod( 'footer_text', $defaults['footer_text'] );

	if ( '' === trim( (string) $text ) ) {
		$text = __( '© {year} {site}. Hak cipta dilindungi.', 'simpel' );
	}

	$replacements = array(
		'{year}' => wp_date( 'Y' ),
		'{site}' => get_bloginfo( 'name' ),
	);

	return wp_kses_post( str_replace( array_keys( $replacements ), array_values( $replacements ), $text ) );
}

/**
 * Teks copyright dengan placeholder.
 *
 * @return string
 */
function simpel_copyright_text() {
	$defaults = simpel_option_defaults();
	$text     = get_theme_mod( 'footer_copyright', '' );

	if ( '' === trim( (string) $text ) ) {
		$text = __( '© {year} {site}. Hak cipta dilindungi.', 'simpel' );
	}

	$replacements = array(
		'{year}' => wp_date( 'Y' ),
		'{site}' => get_bloginfo( 'name' ),
	);

	return wp_kses_post( str_replace( array_keys( $replacements ), array_values( $replacements ), $text ) );
}

/**
 * Teks top bar dengan placeholder.
 *
 * @return string
 */
function simpel_top_bar_text() {
	$defaults = simpel_option_defaults();
	$text     = get_theme_mod( 'top_bar_text', $defaults['footer_text'] );

	if ( '' === trim( (string) $text ) ) {
		$text = __( '© {year} {site}. Hak cipta dilindungi.', 'simpel' );
	}

	$replacements = array(
		'{year}' => wp_date( 'Y' ),
		'{site}' => get_bloginfo( 'name' ),
	);

	return wp_kses_post( str_replace( array_keys( $replacements ), array_values( $replacements ), $text ) );
}
/**
 * Daftarkan pengaturan Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Manajer Customizer.
 * @return void
 */
function simpel_customize_register( $wp_customize ) {
	$defaults = simpel_option_defaults();

	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	// --- Warna.
	$wp_customize->add_section(
		'simpel_colors',
		array(
			'title'    => __( 'Warna & Identitas', 'simpel' ),
			'priority' => 40,
		)
	);

	$colors = array(
		'accent_color'   => __( 'Warna Aksen', 'simpel' ),
		'light_base'     => __( 'Latar Terang', 'simpel' ),
		'light_surface'  => __( 'Permukaan Terang', 'simpel' ),
		'light_ink'      => __( 'Teks Terang', 'simpel' ),
		'light_contrast' => __( 'Judul Terang', 'simpel' ),
		'light_muted'    => __( 'Teks Redup Terang', 'simpel' ),
		'light_line'     => __( 'Garis Terang', 'simpel' ),
		'dark_base'      => __( 'Latar Gelap', 'simpel' ),
		'dark_surface'   => __( 'Permukaan Gelap', 'simpel' ),
		'dark_ink'       => __( 'Teks Gelap', 'simpel' ),
		'dark_contrast'  => __( 'Judul Gelap', 'simpel' ),
		'dark_muted'     => __( 'Teks Redup Gelap', 'simpel' ),
		'dark_line'      => __( 'Garis Gelap', 'simpel' ),
	);

	foreach ( $colors as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$key,
				array(
					'label'   => $label,
					'section' => 'simpel_colors',
				)
			)
		);
	}

	// --- Tata letak.
	$wp_customize->add_section(
		'simpel_layout',
		array(
			'title'    => __( 'Tata Letak', 'simpel' ),
			'priority' => 45,
		)
	);

	$wp_customize->add_setting(
		'container_width',
		array(
			'default'           => $defaults['container_width'],
			'sanitize_callback' => 'simpel_sanitize_number',
		)
	);

	$wp_customize->add_control(
		'container_width',
		array(
			'label'       => __( 'Lebar Maksimal Kontainer (px)', 'simpel' ),
			'section'     => 'simpel_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 960,
				'max'  => 1680,
				'step' => 8,
			),
		)
	);

	$wp_customize->add_setting(
		'border_radius',
		array(
			'default'           => $defaults['border_radius'],
			'sanitize_callback' => 'simpel_sanitize_number',
		)
	);

	$wp_customize->add_control(
		'border_radius',
		array(
			'label'       => __( 'Sudut Melengkung (px)', 'simpel' ),
			'section'     => 'simpel_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 32,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'sidebar_position',
		array(
			'default'           => $defaults['sidebar_position'],
			'sanitize_callback' => 'simpel_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'sidebar_position',
		array(
			'label'   => __( 'Posisi Sidebar', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'select',
			'choices' => array(
				'right' => __( 'Kanan', 'simpel' ),
				'left'  => __( 'Kiri', 'simpel' ),
				'none'  => __( 'Tanpa sidebar', 'simpel' ),
			),
		)
	);

	$checkboxes = array(
		'sticky_header'   => __( 'Header menempel saat scroll', 'simpel' ),
		'show_breadcrumb' => __( 'Tampilkan breadcrumb', 'simpel' ),
		'back_to_top'     => __( 'Tampilkan tombol kembali ke atas', 'simpel' ),
	);

	foreach ( $checkboxes as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'simpel_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'simpel_layout',
				'type'    => 'checkbox',
			)
		);
	}

	// --- Blog.
	$wp_customize->add_section(
		'simpel_blog',
		array(
			'title'    => __( 'Blog & Arsip', 'simpel' ),
			'priority' => 50,
		)
	);

	$wp_customize->add_setting(
		'archive_layout',
		array(
			'default'           => $defaults['archive_layout'],
			'sanitize_callback' => 'simpel_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'archive_layout',
		array(
			'label'   => __( 'Gaya Daftar Postingan', 'simpel' ),
			'section' => 'simpel_blog',
			'type'    => 'select',
			'choices' => array(
				'list' => __( 'Daftar artikel', 'simpel' ),
				'grid' => __( 'Grid (2 kolom)', 'simpel' ),
			),
		)
	);

	$blog_checks = array(
		'show_date'           => __( 'Tampilkan tanggal', 'simpel' ),
		'show_author'         => __( 'Tampilkan penulis', 'simpel' ),
		'show_category'       => __( 'Tampilkan kategori', 'simpel' ),
		'show_reading_time'   => __( 'Tampilkan estimasi waktu baca', 'simpel' ),
		'show_featured_image' => __( 'Tampilkan gambar unggulan', 'simpel' ),
	);

	foreach ( $blog_checks as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'simpel_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $label,
				'section' => 'simpel_blog',
				'type'    => 'checkbox',
			)
		);
	}

	// --- Mode gelap.
	$wp_customize->add_section(
		'simpel_dark_mode',
		array(
			'title'    => __( 'Mode Gelap', 'simpel' ),
			'priority' => 55,
		)
	);

	$wp_customize->add_setting(
		'dark_mode',
		array(
			'default'           => $defaults['dark_mode'],
			'sanitize_callback' => 'simpel_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'dark_mode',
		array(
			'label'   => __( 'Aktifkan tombol mode gelap', 'simpel' ),
			'section' => 'simpel_dark_mode',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'dark_mode_default',
		array(
			'default'           => $defaults['dark_mode_default'],
			'sanitize_callback' => 'simpel_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'dark_mode_default',
		array(
			'label'           => __( 'Mode awal', 'simpel' ),
			'section'         => 'simpel_dark_mode',
			'type'            => 'select',
			'choices'         => array(
				'auto'  => __( 'Ikuti pengaturan sistem', 'simpel' ),
				'light' => __( 'Terang', 'simpel' ),
				'dark'  => __( 'Gelap', 'simpel' ),
			),
			'active_callback' => function () {
				return (bool) simpel_get_option( 'dark_mode' );
			},
		)
	);

	// --- Footer.
	$wp_customize->add_section(
		'simpel_footer',
		array(
			'title'    => __( 'Footer', 'simpel' ),
			'priority' => 60,
		)
	);

	$wp_customize->add_setting(
		'footer_columns',
		array(
			'default'           => $defaults['footer_columns'],
			'sanitize_callback' => 'simpel_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'footer_columns',
		array(
			'label'   => __( 'Jumlah Kolom Widget Footer', 'simpel' ),
			'section' => 'simpel_footer',
			'type'    => 'select',
			'choices' => array(
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
			),
		)
	);

	$wp_customize->add_setting(
		'footer_text',
		array(
			'default'           => $defaults['footer_text'],
			'sanitize_callback' => 'simpel_sanitize_html',
		)
	);

	$wp_customize->add_setting(
		'footer_copyright',
		array(
			'default'           => '',
			'sanitize_callback' => 'simpel_sanitize_html',
		)
	);

	$wp_customize->add_control(
		'footer_copyright',
		array(
			'label'       => __( 'Copyright', 'simpel' ),
			'description' => __( 'Menggunakan {year} untuk tahun dan {site} untuk nama situs.', 'simpel' ),
			'section'     => 'simpel_footer',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'hero_background',
		array(
			'default'           => $defaults['hero_background'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_setting(
		'hero_title',
		array(
			'default'           => $defaults['hero_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_setting(
		'hero_description',
		array(
			'default'           => $defaults['hero_description'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_setting(
		'hero_button_text',
		array(
			'default'           => $defaults['hero_button_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_setting(
		'hero_button_url',
		array(
			'default'           => $defaults['hero_button_url'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'hero_background',
		array(
			'label'   => __( 'Hero Background Color', 'simpel' ),
			'section' => 'simpel_colors',
			'type'    => 'color',
		)
	);

	$wp_customize->add_control(
		'hero_title',
		array(
			'label'       => __( 'Hero Title', 'simpel' ),
			'description' => __( 'Judul utama hero section.', 'simpel' ),
			'section'     => 'simpel_colors',
			'type'        => 'text',
		)
	);

	$wp_customize->add_control(
		'hero_description',
		array(
			'label'       => __( 'Hero Description', 'simpel' ),
			'description' => __( 'Deskripsi singkat di bawah judul hero.', 'simpel' ),
			'section'     => 'simpel_colors',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_control(
		'hero_button_text',
		array(
			'label'   => __( 'Hero Button Text', 'simpel' ),
			'section' => 'simpel_colors',
			'type'    => 'text',
		)
	);

	$wp_customize->add_control(
		'hero_button_url',
		array(
			'label'   => __( 'Hero Button URL', 'simpel' ),
			'section' => 'simpel_colors',
			'type'    => 'url',
		)
	);

	// --- Footer.

	$wp_customize->add_setting(
		'show_copyright',
		array(
			'default'           => $defaults['show_copyright'],
			'sanitize_callback' => 'simpel_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'show_copyright',
		array(
			'label'   => __( 'Tampilkan Copyright di Footer', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'top_bar_background',
		array(
			'default'           => $defaults['top_bar_background'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		'top_bar_background',
		array(
			'label'   => __( 'Latar Belakang Top Bar', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'color',
		)
	);

	$wp_customize->add_setting(
		'top_bar_menu',
		array(
			'default'           => $defaults['top_bar_menu'],
			'sanitize_callback' => 'simpel_sanitize_text',
		)
	);

	$wp_customize->add_control(
		'top_bar_menu',
		array(
			'label'   => __( 'Menu Top Bar', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'select',
			'choices' => array(
				'none'    => __( 'Tidak ada', 'simpel' ),
				'primary' => __( 'Menu Utama', 'simpel' ),
				'footer'  => __( 'Menu Footer', 'simpel' ),
			),
		)
	);

	$wp_customize->add_control(
		'top_bar_text_color',
		array(
			'label'   => __( 'Warna Teks Top Bar', 'simpel' ),
			'section' => 'simpel_colors',
			'type'    => 'color',
		)
	);

	$wp_customize->add_setting(
		'container_padding',
		array(
			'default'           => $defaults['container_padding'],
			'sanitize_callback' => 'simpel_sanitize_number',
		)
	);

	$wp_customize->add_control(
		'container_padding',
		array(
			'label'       => __( 'Padding Kontainer', 'simpel' ),
			'section'     => 'simpel_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 200,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'body_font_size',
		array(
			'default'           => $defaults['body_font_size'],
			'sanitize_callback' => 'simpel_sanitize_number',
		)
	);

	$wp_customize->add_control(
		'body_font_size',
		array(
			'label'       => __( 'Ukuran Font Body', 'simpel' ),
			'section'     => 'simpel_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 12,
				'max'  => 24,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'button_radius',
		array(
			'default'           => $defaults['button_radius'],
			'sanitize_callback' => 'simpel_sanitize_number',
		)
	);

	$wp_customize->add_control(
		'button_radius',
		array(
			'label'       => __( 'Radius Tombol', 'simpel' ),
			'section'     => 'simpel_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 50,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'button_alignment',
		array(
			'default'           => $defaults['button_alignment'],
			'sanitize_callback' => 'simpel_sanitize_select',
		)
	);

	$wp_customize->add_control(
		'button_alignment',
		array(
			'label'   => __( 'Align Tombol', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'select',
			'choices' => array(
				'left'   => __( 'Kiri', 'simpel' ),
				'center' => __( 'Tengah', 'simpel' ),
				'right'  => __( 'Kanan', 'simpel' ),
			),
		)
	);

	$wp_customize->add_setting(
		'top_bar_text',
		array(
			'default'           => $defaults['top_bar_text'],
			'sanitize_callback' => 'simpel_sanitize_html',
		)
	);

	$wp_customize->add_control(
		'top_bar_text',
		array(
			'label'           => __( 'Teks Top Bar', 'simpel' ),
			'description'     => __( 'Gunakan {year} untuk tahun dan {site} untuk nama situs.', 'simpel' ),
			'section'         => 'simpel_layout',
			'type'            => 'textarea',
			'active_callback' => function () {
				return (bool) simpel_get_option( 'enable_top_bar' );
			},
		)
	);

	$wp_customize->add_setting(
		'enable_infinite_scroll',
		array(
			'default'           => $defaults['enable_infinite_scroll'],
			'sanitize_callback' => 'simpel_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'enable_infinite_scroll',
		array(
			'label'   => __( 'Aktifkan Infinite Scroll', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'show_header_search',
		array(
			'default'           => $defaults['show_header_search'],
			'sanitize_callback' => 'simpel_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'show_header_search',
		array(
			'label'   => __( 'Tampilkan Pencarian di Header', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'show_social_share',
		array(
			'default'           => $defaults['show_social_share'],
			'sanitize_callback' => 'simpel_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'show_social_share',
		array(
			'label'   => __( 'Tampilkan Tombol Bagikan di Daftar Postingan', 'simpel' ),
			'section' => 'simpel_layout',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'simpel_customize_register' );

/**
 * Skrip pratinjau untuk judul situs.
 *
 * @return void
 */
function simpel_customize_preview_js() {
	wp_enqueue_script(
		'simpel-customize-preview',
		SIMPEL_URI . '/assets/js/customize-preview.js',
		array( 'customize-preview' ),
		SIMPEL_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'simpel_customize_preview_js' );
