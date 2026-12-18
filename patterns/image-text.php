<?php
/**
 * Title: Image Text
 * Slug: simpel/image-text
 * Categories: simpel, image-text
 * Description: Gambar dengan teks di sampingnya.
 * Keywords: image, text, illustration
 * Viewport Width: 1000
 *
 * @package Simpel
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"border":{"radius":"16px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:image {"align":"center","width":50%} -->
	<figure class="wp-block-image aligncenter" style="width:50%"><img src="https://placehold.co/400x300" alt="Ilustrasi"/></figure>
	<!-- /wp:image -->

	<!-- wp:paragraph {"textColor":"contrast"} -->
	<p class="has-text-color has-contrast-color">Deskripsi singkat mengenai gambar ini, menjelaskan gambar tersebut adalah ilustrasi sederhana yang menggambarkan konsep utama.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->