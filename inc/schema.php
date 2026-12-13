<?php
/**
 * Data terstruktur JSON-LD.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deteksi plugin SEO populer agar skema tidak dobel.
 *
 * @return bool
 */
function simpel_schema_disabled() {
	$disabled = defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'AIOSEO_VERSION' );

	return (bool) apply_filters( 'simpel_schema_disabled', $disabled );
}

/**
 * Cetak JSON-LD WebSite, BreadcrumbList, dan Article/WebPage.
 *
 * @return void
 */
function simpel_print_schema() {
	if ( is_feed() || is_404() || simpel_schema_disabled() ) {
		return;
	}

	if ( is_singular() && post_password_required() ) {
		return;
	}

	$home    = home_url( '/' );
	$site_id = $home . '#website';
	$graph   = array();
	$graph[] = array(
		'@type'           => 'WebSite',
		'@id'             => $site_id,
		'url'             => $home,
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	$items = simpel_get_breadcrumb_items();

	if ( ! empty( $items ) ) {
		$item_list = array();

		foreach ( $items as $index => $item ) {
			$entry = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $item['label'],
			);

			if ( ! empty( $item['url'] ) ) {
				$entry['item'] = $item['url'];
			}

			$item_list[] = $entry;
		}

		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $home . '#breadcrumb',
			'itemListElement' => $item_list,
		);
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$post    = get_post( $post_id );

		if ( $post ) {
			$permalink = get_permalink( $post );
			$type      = 'post' === $post->post_type ? 'Article' : 'WebPage';

			$node = array(
				'@type'         => $type,
				'@id'           => $permalink . '#main',
				'url'           => $permalink,
				'name'          => get_the_title( $post ),
				'datePublished' => get_the_date( DATE_W3C, $post ),
				'dateModified'  => get_the_modified_date( DATE_W3C, $post ),
				'isPartOf'      => array( '@id' => $site_id ),
				'author'        => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', $post->post_author ),
					'url'   => get_author_posts_url( $post->post_author ),
				),
			);

			if ( has_post_thumbnail( $post ) ) {
				$node['image'] = get_the_post_thumbnail_url( $post, 'full' );
			}

			if ( 'Article' === $type ) {
				$node['headline']  = get_the_title( $post );
				$node['publisher'] = array(
					'@type' => 'Organization',
					'name'  => get_bloginfo( 'name' ),
					'url'   => $home,
				);

				$logo = get_theme_mod( 'custom_logo' );

				if ( $logo ) {
					$logo_url = wp_get_attachment_image_url( $logo, 'full' );
					if ( $logo_url ) {
						$node['publisher']['logo'] = array(
							'@type' => 'ImageObject',
							'url'   => $logo_url,
						);
					}
				}
			}

			$graph[] = $node;
		}
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	$json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );

	if ( ! $json ) {
		return;
	}

	echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'simpel_print_schema', 30 );
