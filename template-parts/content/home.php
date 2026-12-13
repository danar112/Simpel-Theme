<?php
/**
 * Daftar postingan pada halaman blog.
 *
 * @package Simpel
 */

$simpel_is_grid = 'grid' === simpel_get_option( 'archive_layout' );
$simpel_posts   = $simpel_is_grid ? 'grid gap-x-10 sm:grid-cols-2' : '';
$simpel_page_id = (int) get_option( 'page_for_posts' );
?>
<div class="container-page py-10 lg:py-14">
	<div class="<?php echo esc_attr( simpel_layout_class() ); ?>">
		<div class="layout-main">
			<?php if ( is_home() && ! is_front_page() && $simpel_page_id ) : ?>
				<header class="page-header mb-8">
					<h1 class="text-3xl font-bold"><?php echo esc_html( get_the_title( $simpel_page_id ) ); ?></h1>
				</header>
			<?php else : ?>
				<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="<?php echo esc_attr( $simpel_posts ); ?>">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content/list-item' );
					endwhile;
					?>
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
