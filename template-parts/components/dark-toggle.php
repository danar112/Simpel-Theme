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
	data-label-enable="<?php esc_attr_e( 'Aktifkan mode gelap', 'simpel' ); ?>"
	data-label-disable="<?php esc_attr_e( 'Nonaktifkan mode gelap', 'simpel' ); ?>"
	aria-pressed="false"
	aria-label="<?php esc_attr_e( 'Aktifkan mode gelap', 'simpel' ); ?>"
	title="<?php esc_attr_e( 'Aktifkan mode gelap', 'simpel' ); ?>"
>
	<span class="icon-moon"><?php simpel_icon( 'moon' ); ?></span>
	<span class="icon-sun"><?php simpel_icon( 'sun' ); ?></span>
</button>
