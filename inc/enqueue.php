<?php
/**
 * Pemuatan aset frontend dan editor.
 *
 * @package Simpel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apakah mode pengembangan Vite aktif.
 *
 * Aktifkan dengan menambahkan define( 'SIMPEL_VITE_DEV', true ); di wp-config.php.
 *
 * @return bool
 */
function simpel_vite_is_dev() {
	return defined( 'SIMPEL_VITE_DEV' ) && SIMPEL_VITE_DEV;
}

/**
 * URL dasar hasil build.
 *
 * @return string
 */
function simpel_dist_url() {
	return SIMPEL_URI . '/assets/dist/';
}

/**
 * Ambil entri manifest Vite.
 *
 * @param string $entry Path sumber, misalnya "src/js/main.js".
 * @return array
 */
function simpel_manifest_entry( $entry ) {
	static $manifest = null;

	if ( null === $manifest ) {
		$manifest = array();
		$file     = SIMPEL_DIR . '/assets/dist/manifest.json';

		if ( is_readable( $file ) ) {
			$data = wp_json_file_decode( $file, array( 'associative' => true ) );
			if ( is_array( $data ) ) {
				$manifest = $data;
			}
		}
	}

	if ( isset( $manifest[ $entry ] ) ) {
		return $manifest[ $entry ];
	}

	foreach ( $manifest as $key => $item ) {
		if ( is_string( $key ) && str_ends_with( $key, $entry ) ) {
			return $item;
		}
	}

	return array();
}

/**
 * Tambahkan type="module" pada skrip Vite.
 *
 * @param string $tag    Tag skrip.
 * @param string $handle Handle skrip.
 * @return string
 */
function simpel_module_script( $tag, $handle ) {
	if ( in_array( $handle, array( 'simpel-main', 'simpel-vite-client' ), true ) ) {
		return str_replace( '<script ', '<script type="module" ', $tag );
	}

	return $tag;
}

/**
 * Muat aset frontend.
 *
 * @return void
 */
function simpel_enqueue_assets() {
	if ( simpel_vite_is_dev() ) {
		add_filter( 'script_loader_tag', 'simpel_module_script', 10, 2 );
		wp_enqueue_script( 'simpel-vite-client', 'http://localhost:5173/@vite/client', array(), SIMPEL_VERSION, false );
		wp_enqueue_script( 'simpel-main', 'http://localhost:5173/src/js/main.js', array(), SIMPEL_VERSION, true );
		return;
	}

	$entry = simpel_manifest_entry( 'src/js/main.js' );

	if ( empty( $entry['file'] ) ) {
		return;
	}

	$base = simpel_dist_url();

	if ( ! empty( $entry['css'] ) && is_array( $entry['css'] ) ) {
		foreach ( $entry['css'] as $index => $css ) {
			$handle = 0 === $index ? 'simpel-main' : 'simpel-main-' . $index;
			wp_enqueue_style( $handle, $base . ltrim( $css, '/' ), array(), SIMPEL_VERSION );
		}
	}

	add_filter( 'script_loader_tag', 'simpel_module_script', 10, 2 );
	wp_enqueue_script( 'simpel-main', $base . ltrim( $entry['file'], '/' ), array(), SIMPEL_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'simpel_enqueue_assets' );

/**
 * Skrip kecil untuk memasang mode gelap sebelum render (mencegah flash).
 *
 * @return void
 */
function simpel_color_mode_script() {
	if ( ! simpel_get_option( 'dark_mode' ) ) {
		return;
	}

	$default = simpel_get_option( 'dark_mode_default' );
	?>
	<script>
		(function () {
			try {
				var stored = window.localStorage.getItem( 'simpel-color-mode' );
				var mode = stored || '<?php echo esc_js( $default ); ?>';
				var dark = mode === 'dark' || ( mode === 'auto' && window.matchMedia( '(prefers-color-scheme: dark)' ).matches );
				document.documentElement.classList.toggle( 'dark', dark );
			} catch ( e ) {}
		})();
	</script>
	<?php
}
add_action( 'wp_head', 'simpel_color_mode_script', 1 );

/**
 * Muat aset editor blok.
 *
 * @return void
 */
function simpel_enqueue_editor_assets() {
	$entry = simpel_manifest_entry( 'src/css/editor.css' );

	if ( empty( $entry ) ) {
		return;
	}

	$file = ! empty( $entry['css'][0] ) ? $entry['css'][0] : ( isset( $entry['file'] ) ? $entry['file'] : '' );

	if ( ! $file || ! str_ends_with( $file, '.css' ) ) {
		return;
	}

	wp_enqueue_style( 'simpel-editor', simpel_dist_url() . ltrim( $file, '/' ), array(), SIMPEL_VERSION );
	wp_add_inline_style( 'simpel-editor', simpel_color_vars_css() );
}
add_action( 'enqueue_block_editor_assets', 'simpel_enqueue_editor_assets' );

/**
 * Terapkan variabel warna hasil Customizer di dalam kanvas editor.
 *
 * @param array $settings Pengaturan editor.
 * @return array
 */
function simpel_editor_settings( $settings ) {
	$settings['styles'][] = array(
		'css' => simpel_color_vars_css(),
	);

	return $settings;
}
add_filter( 'block_editor_settings_all', 'simpel_editor_settings' );
