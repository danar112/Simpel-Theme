<?php
/**
 * Footer situs.
 *
 * @package Simpel
 */

?>
<footer id="colophon" class="site-footer">
	<div class="container-page">
		<?php get_template_part( 'template-parts/footer/footer-widgets' ); ?>

		<div class="footer-bottom">
			<?php if ( simpel_get_option( 'show_copyright' ) ) : ?>
				<p class="m-0 text-center sm:text-left"><?php echo wp_kses_post( simpel_copyright_text() ); ?></p>
			<?php endif; ?>

			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'flex flex-wrap items-center justify-center gap-4 text-sm',
						'depth'          => 1,
					)
				);
			}
			?>
		</div>
	</div>
</footer>
