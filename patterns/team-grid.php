<?php
/**
 * Title: Team Grid
 * Slug: simpel/team-grid
 * Categories: simpel, team
 * Description: Grid tim dengan foto.
 * Keywords: team, grid, foto
 * Viewport Width: 1400
 *
 * @package Simpel
 */

?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">Tim Kami</h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-column">
		<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<img src="https://placehold.co/150x150" alt="Foto Tim"/>
			<h3 class="wp-block-heading has-large-font-size">Nama 1</h3>
			<p class="has-muted-color has-text-color has-small-font-size">Posisi</p>
		</div>
	</div>

	<!-- /wp:column -->

	<div class="wp-block-column">
		<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<img src="https://placehold.co/150x150" alt="Foto Tim"/>
			<h3 class="wp-block-heading has-large-font-size">Nama 2</h3>
			<p class="has-muted-color has-text-color has-small-font-size">Posisi</p>
		</div>
	</div>

	<!-- /wp:column -->
</div>
<!-- /wp:group -->