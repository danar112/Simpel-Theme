<?php
/**
 * Top bar di atas header.
 *
 * @package Simpel
 */

if ( ! simpel_get_option( 'enable_top_bar' ) ) {
	return;
}
?>
<div class="top-bar border-b border-line bg-surface">
	<div class="container-page py-2">
		<div class="flex flex-wrap items-center justify-between gap-2 text-sm text-muted">
			<p class="m-0"><?php echo wp_kses_post( simpel_top_bar_text() ); ?></p>

			<?php
			if ( has_nav_menu( 'top' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'top',
						'container'      => false,
						'menu_class'     => 'flex flex-wrap items-center gap-4',
						'depth'          => 1,
					)
				);
			}
			?>
		</div>
	</div>
</div>
