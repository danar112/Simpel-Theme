<?php
/**
 * Tampilan saat tidak ada konten.
 *
 * @package Simpel
 */

?>
<div class="border border-line bg-surface p-8 text-center">
	<h2 class="mb-2 text-xl"><?php esc_html_e( 'Tidak ada konten ditemukan', 'simpel' ); ?></h2>
	<p class="mb-6 text-muted">
		<?php
		if ( is_search() ) {
			esc_html_e( 'Coba gunakan kata kunci lain atau periksa ejaan pencarian Anda.', 'simpel' );
		} else {
			esc_html_e( 'Belum ada konten yang dipublikasikan di sini.', 'simpel' );
		}
		?>
	</p>
	<div class="mx-auto max-w-md"><?php get_search_form(); ?></div>
</div>
