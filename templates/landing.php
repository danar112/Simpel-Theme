<?php
/**
 * Template Name: Landing Page
 * Template Post Type: page
 *
 * Halaman tanpa judul, cocok untuk beranda atau halaman kampanye
 * yang dibangun dengan block pattern.
 *
 * @package Simpel
 */

get_header();
?>
<div class="landing-page">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<h1 class="screen-reader-text"><?php echo esc_html( get_the_title() ); ?></h1>

			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
