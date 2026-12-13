<?php
/**
 * Formulir pencarian.
 *
 * @package Simpel
 */

$simpel_search_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $simpel_search_id ); ?>" class="screen-reader-text">
		<?php esc_html_e( 'Cari:', 'simpel' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $simpel_search_id ); ?>"
		class="search-field"
		placeholder="<?php esc_attr_e( 'Cari artikel…', 'simpel' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( 'Cari', 'simpel' ); ?>">
		<?php simpel_icon( 'search' ); ?>
	</button>
</form>
