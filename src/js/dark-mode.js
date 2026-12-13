/**
 * Pengelola mode gelap.
 *
 * Skrip kecil di <head> sudah memasang class .dark sebelum render untuk
 * mencegah kedipan. Modul ini hanya menangani tombol toggle.
 */

const STORAGE_KEY = 'simpel-color-mode';

/**
 * Terapkan mode dan simpan pilihan pengguna.
 *
 * @param {'light'|'dark'} mode Mode yang dipilih.
 * @returns {void}
 */
function applyMode( mode ) {
	const root = document.documentElement;
	root.classList.toggle( 'dark', mode === 'dark' );
	root.style.colorScheme = mode;

	try {
		window.localStorage.setItem( STORAGE_KEY, mode );
	} catch ( error ) {
		// localStorage bisa diblokir; abaikan.
	}

	document.querySelectorAll( '[data-simpel-dark-toggle]' ).forEach( ( button ) => {
		button.setAttribute( 'aria-pressed', String( mode === 'dark' ) );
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

	buttons.forEach( ( button ) => {
		button.setAttribute( 'aria-pressed', String( document.documentElement.classList.contains( 'dark' ) ) );
		button.addEventListener( 'click', () => {
			const isDark = document.documentElement.classList.contains( 'dark' );
			applyMode( isDark ? 'light' : 'dark' );
		} );
	} );
}
