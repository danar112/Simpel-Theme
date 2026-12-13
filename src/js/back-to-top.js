/**
 * Tombol kembali ke atas.
 */

/**
 * Inisialisasi tombol kembali ke atas.
 *
 * @returns {void}
 */
export function initBackToTop() {
	const button = document.querySelector( '.back-to-top' );
	if ( ! button ) {
		return;
	}

	let ticking = false;

	/**
	 * Perbarui visibilitas tombol.
	 *
	 * @returns {void}
	 */
	const update = () => {
		button.classList.toggle( 'is-visible', window.scrollY > 480 );
		ticking = false;
	};

	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking ) {
				window.requestAnimationFrame( update );
				ticking = true;
			}
		},
		{ passive: true }
	);

	button.addEventListener( 'click', () => {
		const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
	} );

	update();
}
