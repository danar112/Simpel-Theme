/**
 * Navigasi: tombol menu mobile dan aksesibilitas submenu.
 */

/**
 * Inisialisasi navigasi.
 *
 * @returns {void}
 */
export function initNavigation() {
	const toggle = document.querySelector( '.menu-toggle' );
	const panel = document.getElementById( 'mobile-navigation' );

	if ( toggle && panel ) {
		const setOpen = ( open ) => {
			toggle.setAttribute( 'aria-expanded', String( open ) );
			panel.hidden = ! open;
			document.body.classList.toggle( 'menu-open', open );
		};

		toggle.addEventListener( 'click', () => {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		document.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		// Tutup panel saat viewport melebar ke desktop.
		window.matchMedia( '(min-width: 768px)' ).addEventListener( 'change', ( event ) => {
			if ( event.matches ) {
				setOpen( false );
			}
		} );
	}

	// Submenu: buka dengan Enter/Space pada tautan induk, tutup dengan Escape.
	document.querySelectorAll( '.nav-list .menu-item-has-children > a' ).forEach( ( link ) => {
		link.addEventListener( 'keydown', ( event ) => {
			const submenu = link.nextElementSibling;
			if ( ! submenu || ! submenu.classList.contains( 'sub-menu' ) ) {
				return;
			}

			if ( 'ArrowDown' === event.key ) {
				event.preventDefault();
				const first = submenu.querySelector( 'a' );
				if ( first ) {
					first.focus();
				}
			}
		} );
	} );
}
