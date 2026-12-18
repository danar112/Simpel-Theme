<?php
/**
 * Title: Testimoni Carousel
 * Slug: simpel/testimonial-carousel
 * Categories: simpel, text
 * Description: Testimoni pelanggan dengan efek carousel sederhana.
 * Keywords: testimoni, quote, carousel
 * Viewport Width: 1000
 *
 * @package Simpel
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"border":{"radius":"16px"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"align":"center","fontSize":"huge","textColor":"accent"} -->
	<p class="has-text-align-center has-accent-color has-text-color has-huge-font-size"><strong>“</strong></p>
	<!-- /wp:paragraph -->

	<!-- wp:quote -->
	<blockquote class="wp-block-quote">
		<!-- wp:paragraph -->
		<p>Testimoni pelanggan 1.</p>
		<!-- /wp:paragraph -->
		<cite>Pelanggan 1</cite>
	</blockquote>
	<!-- /wp:quote -->

	<!-- wp:separator {"align":"wide","style":{"border":{"color":"accent"}}} /-->

	<!-- wp:quote -->
	<blockquote class="wp-block-quote">
		<!-- wp:paragraph -->
		<p>Testimoni pelanggan 2.</p>
		<!-- /wp:paragraph -->
		<cite>Pelanggan 2</cite>
	</blockquote>
	<!-- /wp:quote -->
</div>
<!-- /wp:group -->