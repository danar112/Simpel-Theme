<?php
/**
 * Widget footer.
 *
 * @package Simpel
 */

$simpel_columns = (int) simpel_get_option( 'footer_columns' );
$simpel_columns = max( 1, min( 4, $simpel_columns ) );
$simpel_active  = false;

for ( $simpel_i = 1; $simpel_i <= $simpel_columns; $simpel_i++ ) {
	if ( is_active_sidebar( 'footer-' . $simpel_i ) ) {
		$simpel_active = true;
		break;
	}
}

if ( ! $simpel_active ) {
	return;
}
?>
<div class="footer-widgets footer-cols-<?php echo esc_attr( (string) $simpel_columns ); ?>">
	<?php for ( $simpel_i = 1; $simpel_i <= $simpel_columns; $simpel_i++ ) : ?>
		<?php if ( is_active_sidebar( 'footer-' . $simpel_i ) ) : ?>
			<div class="footer-column">
				<?php dynamic_sidebar( 'footer-' . $simpel_i ); ?>
			</div>
		<?php endif; ?>
	<?php endfor; ?>
</div>
