<?php
/**
 * Title: Image Slider
 * Slug: simpel/slider
 * Categories: simpel, slider
 * Description: Ticker/galeri gambar dengan tombol navigasi.
 * Keywords: slider, carousel, gambar
 * Viewport Width: 1200
 *
 * @package Simpel
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"align":"center","fontSize":"huge","textColor":"accent"} -->
	<p class="has-text-align-center has-accent-color has-text-color has-huge-font-size"><strong>▲▼</strong></p>
	<!-- /wp:paragraph -->

	<!-- wp:image {"align":"center","url":"https://placehold.co/600x300/EEE/CCC"} -->
	<figure class="wp-block-image"><img src="https://placehold.co/600x300/EEE/CCC" alt="Slide 1"/></figure>
	<!-- /wp:image -->

	<!-- wp:image {"align":"center","url":"https://placehold.co/600x300/EEE/CCC"} -->
	<figure class="wp-block-image"><img src="https://placehold.co/600x300/EEE/CCC" alt="Slide 2"/></figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->