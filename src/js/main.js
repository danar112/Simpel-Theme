/**
 * Entry point JavaScript tema Simpel.
 */
import '../css/main.css';
import { initDarkMode } from './dark-mode.js';
import { initNavigation } from './navigation.js';
import { initBackToTop } from './back-to-top.js';

/**
 * Jalankan semua modul setelah DOM siap.
 *
 * @returns {void}
 */
function init() {
	initDarkMode();
	initNavigation();
	initBackToTop();
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', init );
} else {
	init();
}
