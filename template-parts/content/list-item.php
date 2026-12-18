<?php
/**
 * Item daftar artikel gaya GeneratePress.
 *
 * @package Simpel
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-list-item' ); ?>>
	<?php if ( has_post_thumbnail() && simpel_get_option( 'show_featured_image' ) ) : ?>
		<a class="post-list-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'large',
				array(
					'class' => 'h-auto w-full',
					'alt'   => '',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<header class="entry-header">
		<h2 class="post-list-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a>
		</h2>

		<?php get_template_part( 'template-parts/components/post-meta' ); ?>
	</header>

	<p class="post-list-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '…' ) ); ?></p>

	<a class="post-list-more" href="<?php the_permalink(); ?>">
		<?php esc_html_e( 'Baca selengkapnya', 'simpel' ); ?>
	</a>

	<?php if ( simpel_get_option( 'show_social_share' ) ) : ?>
		<div class="post-list-share mt-2">
			<button type="button" class="share-btn" data-share-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="Bagikan postingan">
				<?php esc_html_e( 'Bagikan', 'simpel' ); ?>
			</button>
		</div>
	<?php endif; ?>
</article>