<?php
/**
 * Title: Newsletter Signup
 * Slug: simpel/newsletter
 * Categories: simpel, newsletter
 * Description: Formpendaftaran newsletter.
 * Keywords: newsletter, subscribe, email
 * Viewport Width: 800
 *
 * @package Simpel
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Daftar untuk memperbarui info</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color">Dapatkan info terbaru langsung ke email Anda</p>
	<!-- /wp:paragraph -->

	<!-- wp:form {"className":"has-background has-padding has-background has-text-color has-background-color has-text-color,"} -->
<form class="has-background has-padding" style="background-color:var(--wp--preset--surface--color);padding:40px;border-radius:8px;max-width:400px;margin:0 auto;">
	<input type="email" placeholder="Masukkan email" style="width:100%;padding:12px;margin-bottom:12px;border:1px solid #ccc;border-radius:4px;" required />
	<button type="submit" style="width:100%;padding:12px;background-color:var(--wp--preset--accent--color);color:white;border:none;border-radius:4px;font-weight:bold;">Daftar</button>
</form>
	<!-- /wp:form -->
</div>
<!-- /wp:group -->