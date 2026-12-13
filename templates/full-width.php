<?php
/**
 * Template Name: Full Width
 * Template Post Type: page
 *
 * @package Simpel
 */

get_header();
?>
<div class="container-page py-12 lg:py-16">
	<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<header class="entry-header">
				<h1 class="entry-title"><?php echo esc_html( get_the_title() ); ?></h1>
			</header>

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
	<?php endwhile; ?>
</div>
<?php
get_footer();
