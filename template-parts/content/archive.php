<?php
/**
 * Daftar postingan untuk arsip.
 *
 * @package Simpel
 */

$simpel_is_grid = 'grid' === simpel_get_option( 'archive_layout' );
$simpel_posts   = $simpel_is_grid ? 'grid gap-x-10 sm:grid-cols-2' : '';
?>
<div class="container-page py-10 lg:py-14">
	<div class="<?php echo esc_attr( simpel_layout_class() ); ?>">
		<div class="layout-main">
			<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

			<header class="page-header mb-8">
				<h1 class="text-3xl font-bold sm:text-4xl">
					<?php
					if ( is_search() ) {
						printf(
							/* translators: %s: kata kunci pencarian. */
							esc_html__( 'Hasil pencarian: %s', 'simpel' ),
							esc_html( get_search_query() )
						);
					} else {
						echo wp_kses_post( get_the_archive_title() );
					}
					?>
				</h1>

				<?php
				$simpel_description = get_the_archive_description();

				if ( $simpel_description ) {
					echo '<div class="mt-3 text-muted">' . wp_kses_post( $simpel_description ) . '</div>';
				}
				?>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="entry-list" id="infinite-scroll-container">
					<div class="<?php echo esc_attr( $simpel_posts ); ?>">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content/list-item' );
						endwhile;
						?>
					</div>
				</div>

				<?php get_template_part( 'template-parts/components/pagination' ); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/none' ); ?>
			<?php endif; ?>
		</div>

		<?php
		if ( simpel_is_sidebar_active() ) {
			get_sidebar();
		}
		?>
	</div>
</div>
