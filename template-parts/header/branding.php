<?php
/**
 * Logo atau judul situs.
 *
 * @package Simpel
 */

?>
<div class="site-branding">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<div>
			<p class="site-title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
			</p>
			<?php
			$simpel_description = get_bloginfo( 'description', 'display' );

			if ( $simpel_description || is_customize_preview() ) {
				printf(
					'<p class="site-description">%s</p>',
					esc_html( $simpel_description )
				);
			}
			?>
		</div>
	<?php endif; ?>
</div>
