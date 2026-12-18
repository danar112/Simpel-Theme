<?php
/**
 * Halaman beranda (statis maupun daftar postingan).
 *
 * @package Simpel
 */

if ( is_home() ) {
	get_template_part( 'template-parts/content/hero' );
	return;
}
?>
<div class="container-page py-10 lg:py-14">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<h1 class="screen-reader-text"><?php echo esc_html( get_the_title() ); ?></h1>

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
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>
