<?php
/**
 * Setup fitur tema.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftarkan dukungan tema, menu, dan ukuran gambar.
 *
 * @return void
 */
function simpel_setup() {
	load_theme_textdomain( 'simpel', SIMPEL_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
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
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style( 'assets/dist/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'simpel' ),
			'footer'  => __( 'Menu Footer', 'simpel' ),
		)
	);

	set_post_thumbnail_size( 1200, 675, true );
	add_image_size( 'simpel-card', 640, 360, true );
	add_image_size( 'simpel-hero', 1600, 900, true );
}
add_action( 'after_setup_theme', 'simpel_setup' );

/**
 * Tetapkan lebar konten.
 *
 * @return void
 */
function simpel_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'simpel_content_width', 720 );
}
add_action( 'after_setup_theme', 'simpel_content_width', 0 );

/**
 * Bersihkan output head yang tidak diperlukan.
 *
 * @return void
 */
function simpel_clean_head() {
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
}
add_action( 'init', 'simpel_clean_head' );

/**
 * Matikan skrip emoji bawaan WordPress.
 *
 * @return void
 */
function simpel_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'tiny_mce_plugins', 'simpel_disable_emoji_tinymce' );
}
add_action( 'init', 'simpel_disable_emoji' );

/**
 * Hapus plugin emoji dari TinyMCE.
 *
 * @param array $plugins Daftar plugin TinyMCE.
 * @return array
 */
function simpel_disable_emoji_tinymce( $plugins ) {
	return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
}

/**
 * Tambahkan class pada <html>.
 *
 * @param array $classes Class yang sudah ada.
 * @return array
 */
function simpel_html_classes( $classes = array() ) {
	$classes[] = 'no-js';

	if ( simpel_get_option( 'sticky_header' ) ) {
		$classes[] = 'has-sticky-header';
	}

	return array_filter( $classes );
}

/**
 * Kelas pembungkus tata letak (dengan/tanpa sidebar).
 *
 * @return string
 */
function simpel_layout_class() {
	if ( ! simpel_is_sidebar_active() ) {
		return 'layout';
	}

	return 'sidebar-left' === simpel_get_option( 'sidebar_position' ) ? 'layout layout--sidebar layout--sidebar-left' : 'layout layout--sidebar';
}

/**
 * Cek apakah sidebar perlu ditampilkan.
 *
 * @return bool
 */
function simpel_is_sidebar_active() {
	if ( 'none' === simpel_get_option( 'sidebar_position' ) ) {
		return false;
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		return false;
	}

	return is_home() || is_archive() || is_search() || is_single();
}

/**
 * Tetapkan class <body>.
 *
 * @param array $classes Class bawaan.
 * @return array
 */
function simpel_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'is-singular';
	}

	if ( has_post_thumbnail() && is_singular() ) {
		$classes[] = 'has-featured-image';
	}

	if ( ! simpel_is_sidebar_active() ) {
		$classes[] = 'no-sidebar';
	}

	if ( simpel_get_option( 'show_breadcrumb' ) ) {
		$classes[] = 'has-breadcrumb';
	}

	if ( simpel_get_option( 'enable_infinite_scroll' ) && ( is_archive() || is_home() || is_search() ) ) {
		$classes[] = 'infinite-scroll-enabled';
	}

	return $classes;
}
add_filter( 'body_class', 'simpel_body_classes' );

/**
 * Tampilkan data atribut rest base dan posts per page di <body>.
 *
 * @return string
 */
function simpel_body_data_attrs() {
	$attrs          = '';
	$rest_base      = rest_url();
	$posts_per_page = (int) simpel_get_option( 'posts_per_page', 6 );
	$attrs          = sprintf(
		' data-rest-base="%s" data-posts-per-page="%d"',
		esc_attr( $rest_base ),
		$posts_per_page
	);
	return $attrs;
}

/**
 * Apakah gambar termasuk thumbnail pertama pada daftar artikel.
 *
 * @param mixed $size Ukuran gambar.
 * @return bool
 */
function simpel_is_first_list_image( $size ) {
	if ( 'large' !== $size || ! in_the_loop() ) {
		return false;
	}

	if ( ! is_home() && ! is_archive() && ! is_search() ) {
		return false;
	}

	$query = isset( $GLOBALS['wp_query'] ) ? $GLOBALS['wp_query'] : null;

	return is_object( $query ) && isset( $query->current_post ) && 0 === (int) $query->current_post;
}

/**
 * Atur atribut loading gambar secara kondisional.
 *
 * @param array  $attr       Atribut gambar.
 * @param object $attachment Objek lampiran.
 * @param mixed  $size       Ukuran gambar.
 * @return array
 */
function simpel_image_loading_attr( $attr, $attachment, $size ) {
	if ( simpel_is_first_list_image( $size ) ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
		$attr['decoding']      = 'async';

		return $attr;
	}

	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}

	if ( empty( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'simpel_image_loading_attr', 10, 3 );

/**
 * Beri atribut fetchpriority tinggi pada gambar utama single post.
 *
 * @param array  $attr       Atribut gambar.
 * @param object $attachment Objek lampiran.
 * @param mixed  $size       Ukuran gambar.
 * @return array
 */
function simpel_featured_image_priority( $attr, $attachment, $size ) {
	if ( is_singular() && has_post_thumbnail() && get_post_thumbnail_id() === $attachment->ID && 'simpel-hero' === $size ) {
		$attr['fetchpriority'] = 'high';
		$attr['loading']       = 'eager';
	}

	if ( (int) get_theme_mod( 'custom_logo' ) === (int) $attachment->ID ) {
		$attr['fetchpriority'] = 'high';
		$attr['loading']       = 'eager';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'simpel_featured_image_priority', 10, 3 );

/**
 * Sembunyikan pembaruan wordpress.org untuk slug "simpel".
 *
 * Slug ini juga dipakai tema lain di wordpress.org sehingga pembaruan
 * dapat menimpa tema kustom ini.
 *
 * @param object $transient Transient pembaruan tema.
 * @return object
 */
function simpel_exclude_theme_updates( $transient ) {
	$theme = get_template();

	if ( is_object( $transient ) && isset( $transient->response[ $theme ] ) ) {
		unset( $transient->response[ $theme ] );
	}

	return $transient;
}
add_filter( 'site_transient_update_themes', 'simpel_exclude_theme_updates' );

/**
 * Nonaktifkan pembaruan otomatis tema ini.
 *
 * @param bool|null $update Status pembaruan otomatis.
 * @param object    $item   Objek pembaruan tema.
 * @return bool|null
 */
function simpel_disable_auto_update( $update, $item ) {
	$theme = '';

	if ( is_object( $item ) && isset( $item->theme ) ) {
		$theme = $item->theme;
	} elseif ( is_array( $item ) && isset( $item['theme'] ) ) {
		$theme = $item['theme'];
	}

	if ( get_template() === $theme ) {
		return false;
	}

	return $update;
}
add_filter( 'auto_update_theme', 'simpel_disable_auto_update', 10, 2 );

/**
 * Tambahkan placeholder pada blok pencarian agar kolom tidak kosong.
 *
 * @param string $content Isi blok.
 * @param array  $block   Data blok.
 * @return string
 */
function simpel_search_block_placeholder( $content, $block ) {
	if ( isset( $block['blockName'] ) && 'core/search' === $block['blockName'] && false !== strpos( $content, 'placeholder=""' ) ) {
		$content = str_replace( 'placeholder=""', 'placeholder="' . esc_attr__( 'Cari…', 'simpel' ) . '"', $content );
	}

	return $content;
}
add_filter( 'render_block', 'simpel_search_block_placeholder', 10, 2 );

/**
 * Ganti class no-js menjadi js sebelum CSS dirender.
 *
 * Berfungsi juga sebagai penanda untuk fallback tanpa JavaScript.
 *
 * @return void
 */
function simpel_js_class_script() {
	echo '<script>document.documentElement.classList.remove( "no-js" );</script>' . "\n";
}
add_action( 'wp_head', 'simpel_js_class_script', 0 );
