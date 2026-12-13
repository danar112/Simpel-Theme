/**
 * Pengelola mode gelap.
 *
 * Skrip kecil di <head> sudah memasang class .dark sebelum render untuk
 * mencegah kedipan. Modul ini hanya menangani tombol toggle.
 */

const STORAGE_KEY = 'simpel-color-mode';

/**
 * Ambil label tombol berdasarkan mode aktif.
 *
 * @param {HTMLElement} button Tombol toggle.
 * @param {boolean}     isDark Status mode gelap.
 * @returns {string} Label aksesibel.
 */
function getButtonLabel( button, isDark ) {
	if ( isDark ) {
		return button.dataset.labelDisable || 'Nonaktifkan mode gelap';
	}

	return button.dataset.labelEnable || 'Aktifkan mode gelap';
}

/**
 * Terapkan mode dan simpan pilihan pengguna.
 *
 * @param {'light'|'dark'} mode Mode yang dipilih.
 * @returns {void}
 */
function applyMode( mode ) {
	const root = document.documentElement;
	const isDark = mode === 'dark';

	root.classList.toggle( 'dark', isDark );
	root.style.colorScheme = mode;

	try {
		window.localStorage.setItem( STORAGE_KEY, mode );
	} catch ( error ) {
		// localStorage bisa diblokir; abaikan.
	}

	document.querySelectorAll( '[data-simpel-dark-toggle]' ).forEach( ( button ) => {
		const label = getButtonLabel( button, isDark );

		button.setAttribute( 'aria-pressed', String( isDark ) );
		button.setAttribute( 'aria-label', label );
		button.setAttribute( 'title', label );
	} );
}

/**
 * Inisialisasi tombol toggle mode gelap.
 *
 * @returns {void}
 */
export function initDarkMode() {
	const buttons = document.querySelectorAll( '[data-simpel-dark-toggle]' );
	if ( ! buttons.length ) {
		return;
	}

	const isDark = document.documentElement.classList.contains( 'dark' );

	buttons.forEach( ( button ) => {
		const label = getButtonLabel( button, isDark );

		button.setAttribute( 'aria-pressed', String( isDark ) );
		button.setAttribute( 'aria-label', label );
		button.setAttribute( 'title', label );

		button.addEventListener( 'click', () => {
			applyMode( document.documentElement.classList.contains( 'dark' ) ? 'light' : 'dark' );
		} );
	} );
}
