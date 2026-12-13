/**
 * Pratinjau langsung judul dan tagline situs di Customizer.
 *
 * @param {Object} wp Objek wp global.
 */
( function ( wp ) {
	if ( ! wp || ! wp.customize ) {
		return;
	}

	wp.customize( 'blogname', function ( setting ) {
		setting.bind( function ( value ) {
			document.querySelectorAll( '.site-title a' ).forEach( function ( element ) {
				element.textContent = value;
			} );
		} );
	} );

	wp.customize( 'blogdescription', function ( setting ) {
		setting.bind( function ( value ) {
			document.querySelectorAll( '.site-description' ).forEach( function ( element ) {
				element.textContent = value;
				element.style.display = value ? '' : 'none';
			} );
		} );
	} );
} )( window.wp );
