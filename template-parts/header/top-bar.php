<?php
/**
 * Top bar di atas header.
 *
 * @package Simpel
 */

if ( ! simpel_get_option( 'enable_top_bar' ) ) {
	return;
}

$top_bar_bg       = get_theme_mod( 'top_bar_background', '#f8fafc' );
$top_bar_menu_loc = get_theme_mod( 'top_bar_menu', 'none' );
$top_bar_text_col = get_theme_mod( 'top_bar_text_color', '#666666' );
$top_bar_text     = simpel_top_bar_text();
?>
<div class="top-bar border-b border-line text-muted text-sm" style="background-color:<?php echo esc_html( $top_bar_bg ); ?>;">
	<div class="container-page py-2">
		<div class="flex flex-wrap items-center justify-between gap-2" style="color:<?php echo esc_html( $top_bar_text_col ); ?>;">
			<?php
			if ( 'none' !== $top_bar_menu_loc ) {
				wp_nav_menu(
					array(
						'theme_location' => $top_bar_menu_loc,
						'container'      => false,
						'menu_class'     => 'flex flex-wrap items-center gap-4',
						'depth'          => 1,
					)
				);
			}

			if ( $top_bar_text ) {
				echo '<p class="m-0 text-left">' . wp_kses_post( $top_bar_text ) . '</p>';
			}
			?>
		</div>
	</div>
</div>