/**
 * Navigasi: tombol menu mobile, fokus, dan aksesibilitas submenu.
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
		const labelOpen = toggle.dataset.labelOpen || 'Buka menu';
		const labelClose = toggle.dataset.labelClose || 'Tutup menu';
		const desktop = window.matchMedia( '(min-width: 768px)' );

		/**
		 * Cari elemen pertama yang bisa difokuskan di panel.
		 *
		 * @returns {HTMLElement|null} Elemen fokus pertama.
		 */
		const firstFocusable = () =>
			panel.querySelector( 'a[href], button:not([disabled]), input, select, textarea' );

		/**
		 * Buka atau tutup panel navigasi mobile.
		 *
		 * @param {boolean} open         Status panel.
		 * @param {boolean} returnFocus  Kembalikan fokus ke tombol.
		 * @returns {void}
		 */
		const setOpen = ( open, returnFocus = false ) => {
			toggle.setAttribute( 'aria-expanded', String( open ) );
			toggle.setAttribute( 'aria-label', open ? labelClose : labelOpen );

			panel.hidden = ! open;
			document.body.classList.toggle( 'menu-open', open );

			if ( open ) {
				window.requestAnimationFrame( () => firstFocusable()?.focus() );
			} else if ( returnFocus ) {
				toggle.focus();
			}
		};

		toggle.addEventListener( 'click', () => {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		document.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false, true );
			}
		} );

		desktop.addEventListener( 'change', ( event ) => {
			if ( event.matches ) {
				setOpen( false );
			}
		} );
	}

	// Submenu desktop: ArrowDown membuka, Escape kembali ke induk.
	document.querySelectorAll( '.nav-list .menu-item-has-children > a' ).forEach( ( link ) => {
		const submenu = link.nextElementSibling;

		if ( ! submenu || ! submenu.classList.contains( 'sub-menu' ) ) {
			return;
		}

		link.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'ArrowDown' ) {
				event.preventDefault();

				const first = submenu.querySelector( 'a' );

				if ( first ) {
					first.focus();
				}
			}
		} );

		submenu.querySelectorAll( 'a' ).forEach( ( item ) => {
			item.addEventListener( 'keydown', ( event ) => {
				if ( event.key === 'Escape' ) {
					event.preventDefault();
					link.focus();
				}
			} );
		} );
	} );
}
