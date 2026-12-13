<?php
/**
 * Helper tampilan: ikon, meta, breadcrumb, paginasi.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cetak ikon SVG inline (tanpa request tambahan).
 *
 * @param string $name       Nama ikon.
 * @param string $class_name Class tambahan untuk elemen svg.
 * @return void
 */
function simpel_icon( $name, $class_name = 'h-5 w-5' ) {
	$icons = array(
		'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
		'moon'     => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
		'menu'     => '<line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/>',
		'close'    => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
		'search'   => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'arrow-up' => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}

	$svg = sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="%1$s" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $class_name ),
		$icons[ $name ]
	);

	// Markup SVG berasal dari daftar statis di atas, bukan input pengguna.
	echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Hilangkan awalan "Category:", "Tag:", dan sejenisnya pada judul arsip.
 *
 * @return string
 */
function simpel_archive_title_prefix() {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'simpel_archive_title_prefix' );

/**
 * Batasi panjang kutipan.
 *
 * @return int
 */
function simpel_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'simpel_excerpt_length' );

/**
 * Akhiran kutipan.
 *
 * @return string
 */
function simpel_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'simpel_excerpt_more' );

/**
 * Fallback menu ketika belum ada menu yang dipilih.
 *
 * @param array $args Argumen wp_nav_menu.
 * @return void
 */
function simpel_nav_fallback( $args = array() ) {
	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'nav-list';

	echo '<ul class="' . esc_attr( $class ) . '">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}

/**
 * Tampilkan tanggal publikasi.
 *
 * @return void
 */
function simpel_posted_on() {
	printf(
		'<time class="entry-date published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Tampilkan nama penulis.
 *
 * @return void
 */
function simpel_posted_by() {
	printf(
		'<a class="author" href="%1$s" rel="author">%2$s</a>',
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Estimasi waktu baca dalam menit.
 *
 * @param int|null $post_id ID postingan.
 * @return int
 */
function simpel_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$words   = str_word_count( wp_strip_all_tags( (string) $content ) );

	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Tampilkan meta postingan sesuai pengaturan Customizer.
 *
 * @param string $context "archive" atau "single".
 * @return void
 */
function simpel_post_meta( $context = 'archive' ) {
	$items = array();

	if ( simpel_get_option( 'show_date' ) ) {
		$items[] = sprintf(
			'<span class="meta-item"><time class="entry-date published" datetime="%1$s">%2$s</time></span>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);
	}

	if ( simpel_get_option( 'show_author' ) && '' !== trim( (string) get_the_author() ) ) {
		$items[] = sprintf(
			/* translators: %s: nama penulis. */
			esc_html__( 'oleh %s', 'simpel' ),
			'<a class="author" href="' . esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ) . '" rel="author">' . esc_html( get_the_author() ) . '</a>'
		);
		$items[ count( $items ) - 1 ] = '<span class="meta-item">' . $items[ count( $items ) - 1 ] . '</span>';
	}

	if ( simpel_get_option( 'show_category' ) && 'post' === get_post_type() ) {
		$categories = get_the_category();

		if ( ! empty( $categories ) ) {
			$items[] = sprintf(
				'<span class="meta-item"><a href="%1$s" rel="category tag">%2$s</a></span>',
				esc_url( get_category_link( $categories[0]->term_id ) ),
				esc_html( $categories[0]->name )
			);
		}
	}

	if ( 'single' === $context ) {
		$items[] = '<span class="meta-item">' . sprintf(
			/* translators: %d: jumlah menit. */
			esc_html__( '%d menit baca', 'simpel' ),
			(int) simpel_reading_time()
		) . '</span>';
	}

	if ( empty( $items ) ) {
		return;
	}

	echo '<div class="entry-meta">';

	$last = count( $items ) - 1;

	foreach ( $items as $index => $item ) {
		echo wp_kses_post( $item );

		if ( $index < $last ) {
			echo '<span class="sep" aria-hidden="true">·</span>';
		}
	}

	echo '</div>';
}

/**
 * Ambil item breadcrumb.
 *
 * @return array<int,array{label:string,url?:string}>
 */
function simpel_get_breadcrumb_items() {
	$items = array();

	if ( is_front_page() ) {
		return $items;
	}

	$items[] = array(
		'label' => __( 'Beranda', 'simpel' ),
		'url'   => home_url( '/' ),
	);

	if ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );

		if ( $page_for_posts ) {
			$items[] = array( 'label' => get_the_title( $page_for_posts ) );
		} else {
			$items[] = array( 'label' => __( 'Blog', 'simpel' ) );
		}
	} elseif ( is_singular( 'page' ) ) {
		$ancestors = array_reverse( get_post_ancestors( get_queried_object_id() ) );

		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}

		$items[] = array( 'label' => get_the_title( get_queried_object_id() ) );
	} elseif ( is_singular() ) {
		$post_type = get_post_type();

		if ( 'post' === $post_type ) {
			$categories = get_the_category();

			if ( ! empty( $categories ) ) {
				$category = $categories[0];
				$items[]  = array(
					'label' => $category->name,
					'url'   => get_category_link( $category->term_id ),
				);
			}
		} elseif ( 'page' !== $post_type ) {
			$type_object = get_post_type_object( $post_type );

			if ( $type_object ) {
				$items[] = array(
					'label' => $type_object->labels->name,
					'url'   => get_post_type_archive_link( $post_type ),
				);
			}
		}

		$items[] = array( 'label' => get_the_title( get_queried_object_id() ) );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term && $term->parent ) {
			$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );

			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );
				if ( $ancestor instanceof WP_Term ) {
					$items[] = array(
						'label' => $ancestor->name,
						'url'   => get_term_link( $ancestor ),
					);
				}
			}
		}

		$items[] = array( 'label' => single_term_title( '', false ) );
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf(
				/* translators: %s: kata kunci pencarian. */
				__( 'Hasil pencarian: %s', 'simpel' ),
				get_search_query()
			),
		);
	} elseif ( is_author() ) {
		$items[] = array( 'label' => get_the_author() );
	} elseif ( is_404() ) {
		$items[] = array( 'label' => __( 'Halaman tidak ditemukan', 'simpel' ) );
	} elseif ( is_archive() ) {
		$items[] = array( 'label' => wp_strip_all_tags( get_the_archive_title() ) );
	}

	return apply_filters( 'simpel_breadcrumb_items', $items );
}

/**
 * Tampilkan breadcrumb.
 *
 * @return void
 */
function simpel_breadcrumb() {
	if ( ! simpel_get_option( 'show_breadcrumb' ) ) {
		return;
	}

	$items = simpel_get_breadcrumb_items();

	if ( count( $items ) < 2 ) {
		return;
	}

	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'simpel' ) . '">';
	echo '<ol class="breadcrumb-list">';

	$last = count( $items ) - 1;

	foreach ( $items as $index => $item ) {
		if ( $index > 0 ) {
			echo '<li aria-hidden="true"><span class="separator">/</span></li>';
		}

		echo '<li>';

		if ( ! empty( $item['url'] ) && $index !== $last ) {
			printf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $item['url'] ),
				esc_html( $item['label'] )
			);
		} else {
			printf(
				'<span aria-current="page">%s</span>',
				esc_html( $item['label'] )
			);
		}

		echo '</li>';
	}

	echo '</ol>';
	echo '</nav>';
}

/**
 * Paginasi arsip.
 *
 * @return void
 */
function simpel_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Sebelumnya', 'simpel' ),
			'next_text'          => esc_html__( 'Berikutnya', 'simpel' ),
			'screen_reader_text' => esc_html__( 'Navigasi halaman', 'simpel' ),
			'aria_label'         => esc_html__( 'Navigasi halaman', 'simpel' ),
			'class'              => 'pagination',
		)
	);
}

/**
 * Tampilkan tag postingan.
 *
 * @return void
 */
function simpel_entry_tags() {
	$tags = get_the_tags();

	if ( empty( $tags ) ) {
		return;
	}

	echo '<div class="entry-tags mt-8 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-muted">';
	echo '<span>' . esc_html__( 'Tag:', 'simpel' ) . '</span>';

	foreach ( $tags as $tag ) {
		printf(
			'<a class="text-accent no-underline hover:underline" href="%1$s" rel="tag">%2$s</a>',
			esc_url( get_tag_link( $tag->term_id ) ),
			esc_html( $tag->name )
		);
	}

	echo '</div>';
}
