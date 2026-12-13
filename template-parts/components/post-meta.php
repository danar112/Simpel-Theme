<?php
/**
 * Meta postingan.
 *
 * @package Simpel
 */

if ( 'post' === get_post_type() ) {
	simpel_post_meta( is_singular() ? 'single' : 'archive' );
}
