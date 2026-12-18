<?php
/**
 * Title: Countdown Timer
 * Slug: simpel/countdown
 * Categories: simpel, banner
 * Description: Penghitung mundur hingga waktu tertentu.
 * Keywords: countdown, timer, sisa waktu
 * Viewport Width: 1000
 *
 * @package Simpel
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Hitung Mundur</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
	<p class="has-text-align-center has-muted-color has-text-color has-small-font-size">Berikutnya berakhir dalam:</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"layout":{"type":"constrained","contentSize":"100%"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|20"}}}} -->
	<div class="wp-block-column">
		<!-- wp:paragraph {"align":"center","fontSize":"huge","textColor":"accent"} -->
		<p class="has-text-align-center has-accent-color has-text-color has-huge-font-size">00</p>
		<!-- /wp:paragraph -->
	</div>

	<div class="wp-block-column">
		<!-- wp:paragraph {"align":"center","fontSize":"huge","textColor":"accent"} -->
		<p class="has-text-align-center has-accent-color has-text-color has-huge-font-size">00</p>
		<!-- /wp:paragraph -->
	</div>

	<div class="wp-block-column">
		<!-- wp:paragraph {"align":"center","fontSize":"huge","textColor":"accent"} -->
		<p class="has-text-align-center has-accent-color has-text-color has-huge-font-size">00</p>
		<!-- /wp:paragraph -->
	</div>

	<div class="wp-block-column">
		<!-- wp:paragraph {"align":"center","fontSize":"huge","textColor":"accent"} -->
		<p class="has-text-align-center has-accent-color has-text-color has-huge-font-size">00</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->