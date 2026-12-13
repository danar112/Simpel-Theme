<?php
/**
 * Template komentar.
 *
 * @package Simpel
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="mt-12 border-t border-line pt-8">
	<?php if ( have_comments() ) : ?>
		<h2 class="mb-6 text-xl">
			<?php
			$simpel_count = get_comments_number();
			printf(
				/* translators: %s: jumlah komentar. */
				esc_html( _n( '%s komentar', '%s komentar', $simpel_count, 'simpel' ) ),
				esc_html( number_format_i18n( $simpel_count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => esc_html__( 'Komentar sebelumnya', 'simpel' ),
				'next_text' => esc_html__( 'Komentar berikutnya', 'simpel' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="rounded-xl bg-surface p-4 text-sm text-muted">
			<?php esc_html_e( 'Komentar ditutup untuk postingan ini.', 'simpel' ); ?>
		</p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'    => 'comment-form',
			'title_reply'   => __( 'Tinggalkan komentar', 'simpel' ),
			'label_submit'  => __( 'Kirim komentar', 'simpel' ),
			'comment_field' => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Komentar', 'simpel' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
		)
	);
	?>
</div>
