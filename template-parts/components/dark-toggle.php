<?php
/**
 * Tombol mode gelap.
 *
 * @package Simpel
 */

?>
<button
	type="button"
	class="icon-button"
	data-simpel-dark-toggle
	aria-pressed="false"
	aria-label="<?php esc_attr_e( 'Mode gelap', 'simpel' ); ?>"
	title="<?php esc_attr_e( 'Mode gelap', 'simpel' ); ?>"
>
	<span class="icon-moon"><?php simpel_icon( 'moon' ); ?></span>
	<span class="icon-sun"><?php simpel_icon( 'sun' ); ?></span>
</button>
