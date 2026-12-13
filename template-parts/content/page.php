<?php
/**
 * Tampilan halaman statis.
 *
 * @package Simpel
 */

?>
<div class="container-page py-10 lg:py-14">
	<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry mx-auto max-w-[50rem]' ); ?>>
			<header class="entry-header">
				<h1 class="entry-title"><?php echo esc_html( get_the_title() ); ?></h1>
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
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="mx-auto mt-12 max-w-[50rem]">';
			comments_template();
			echo '</div>';
		}
		?>
	<?php endwhile; ?>
</div>
