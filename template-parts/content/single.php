<?php
/**
 * Tampilan postingan tunggal.
 *
 * @package Simpel
 */

?>
<div class="container-page py-10 lg:py-14">
	<div class="<?php echo esc_attr( simpel_layout_class() ); ?>">
		<div class="layout-main">
			<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
					<header class="entry-header">
						<h1 class="entry-title"><?php echo esc_html( get_the_title() ); ?></h1>
						<?php get_template_part( 'template-parts/components/post-meta' ); ?>
					</header>

					<?php if ( has_post_thumbnail() && simpel_get_option( 'show_featured_image' ) ) : ?>
						<figure class="mb-8">
							<?php
							the_post_thumbnail(
								'simpel-hero',
								array(
									'class' => 'h-auto w-full object-cover',
								)
							);
							?>
						</figure>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<nav class="pagination">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php simpel_entry_tags(); ?>

				<?php if ( simpel_get_option( 'show_social_share' ) ) : ?>
					<div class="single-post-share mt-8">
						<button type="button" class="share-btn" data-share-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="Bagikan postingan">
							<?php esc_html_e( 'Bagikan di media sosial', 'simpel' ); ?>
						</button>
					</div>
				<?php endif; ?>
				</article>

				<?php if ( get_previous_post() || get_next_post() ) : ?>
					<div class="mt-12 border-t border-line pt-8">
						<?php
						the_post_navigation(
							array(
								'prev_text' => '<span class="block text-sm text-muted">' . esc_html__( 'Sebelumnya', 'simpel' ) . '</span><span class="mt-1 block font-medium text-contrast">%title</span>',
								'next_text' => '<span class="block text-sm text-muted">' . esc_html__( 'Berikutnya', 'simpel' ) . '</span><span class="mt-1 block font-medium text-contrast">%title</span>',
								'class'     => 'post-navigation',
							)
						);
						?>
					</div>
				<?php endif; ?>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			<?php endwhile; ?>
		</div>

		<?php
		if ( simpel_is_sidebar_active() ) {
			get_sidebar();
		}
		?>
	</div>
</div>
