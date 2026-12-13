<?php
/**
 * Template fallback.
 *
 * @package Simpel
 */

get_header();

if ( is_home() ) {
	get_template_part( 'template-parts/content/home' );
} else {
	get_template_part( 'template-parts/content/archive' );
}

get_footer();
