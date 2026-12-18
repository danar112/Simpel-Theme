<?php
/**
 * Title: Tabel Harga
 * Slug: simpel/pricing-table
 * Categories: simpel, products
 * Description: Tabel harga produk.
 * Keywords: harga, table, product
 * Viewport Width: 1400
 *
 * @package Simpel
 */

?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">Tabel Harga</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
	<p class="has-text-align-center has-muted-color has-text-color has-small-font-size">Detail harga produk.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"border":{"radius":"16px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
	<div class="wp-block-column" style="margin-top:var(--wp--preset--spacing--40)">
		<div class="wp-block-group has-surface-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<h3 class="wp-block-heading has-large-font-size">Produk 1</h3>
			<p class="has-muted-color has-text-color has-small-font-size">Harga: $10.00</p>
			<hr/>
			<div class="wp-block-column"></div>
		</div>
	</div>

	<!-- /wp:column -->

	<div class="wp-block-column" style="margin-top:var(--wp--preset--spacing--40)">
		<div class="wp-block-group has-surface-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<h3 class="wp-block-heading has-large-font-size">Produk 2</h3>
			<p class="has-muted-color has-text-color has-small-font-size">Harga: $20.00</p>
			<hr/>
			<div class="wp-block-column"></div>
		</div>
	</div>

	<!-- /wp:column -->
</div>
<!-- /wp:group -->