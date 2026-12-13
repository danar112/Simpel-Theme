<?php
/**
 * Template 404.
 *
 * @package Simpel
 */

get_header();
?>
<div class="container-page py-20 text-center lg:py-28">
	<p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-accent"><?php esc_html_e( 'Error 404', 'simpel' ); ?></p>
	<h1 class="mb-4 text-5xl sm:text-6xl"><?php esc_html_e( 'Halaman tidak ditemukan', 'simpel' ); ?></h1>
	<p class="mx-auto mb-8 max-w-xl text-lg text-muted">
		<?php esc_html_e( 'Tautan yang Anda tuju mungkin sudah dipindahkan atau tidak pernah ada. Coba pencarian di bawah.', 'simpel' ); ?>
	</p>

	<div class="mx-auto mb-12 max-w-md">
		<?php get_search_form(); ?>
	</div>

	<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php esc_html_e( 'Kembali ke beranda', 'simpel' ); ?>
	</a>

	<?php
	$simpel_recent = new WP_Query(
		array(
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $simpel_recent->have_posts() ) :
		?>
		<div class="mx-auto mt-16 max-w-4xl text-left">
			<h2 class="mb-6 text-center text-2xl"><?php esc_html_e( 'Artikel terbaru', 'simpel' ); ?></h2>
			<ul class="divide-y divide-line border-y border-line">
				<?php
				while ( $simpel_recent->have_posts() ) :
					$simpel_recent->the_post();
					?>
					<li class="flex flex-wrap items-baseline justify-between gap-2 py-3">
						<a class="font-medium text-contrast no-underline hover:text-accent" href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a>
						<span class="text-xs text-muted"><?php echo esc_html( get_the_date() ); ?></span>
					</li>
				<?php endwhile; ?>
			</ul>
		</div>
		<?php
		wp_reset_postdata();
	endif;
	?>
</div>
<?php
get_footer();
