/**
 * Entry point JavaScript tema Simpel.
 */
import '../css/main.css';
import { initDarkMode } from './dark-mode.js';
import { initNavigation } from './navigation.js';
import { initBackToTop } from './back-to-top.js';
import { initInfiniteScroll } from './infinite-scroll.js';
import { initSocialShare } from './social-share.js';

/**
 * Jalankan semua modul setelah DOM siap.
 *
 * @returns {void}
 */
function init() {
	initDarkMode();
	initNavigation();
	initBackToTop();
	initInfiniteScroll();
	initSocialShare();
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', init );
} else {
	init();
}
