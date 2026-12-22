/* Live-Vorschau und Speichern per Tastatur. Nutzt die JavaScript-API von ACF. */
( function ( acf ) {
	if ( ! acf ) {
		return;
	}

	function preview() {
		const box = document.querySelector( '.acme-preview' );
		const palette = acf.getField( 'field_acme_palette' );
		const radius = acf.getField( 'field_acme_radius' );
		if ( ! box || ! palette || ! radius ) {
			return;
		}
		const colors = window.acmePalettes[ palette.val() ];
		if ( colors ) {
			box.style.setProperty( '--accent', colors.accent );
			box.style.setProperty( '--surface', colors.surface );
		}
		box.style.setProperty( '--radius', Number( radius.val() ) + 'px' );
	}

	acf.addAction( 'ready', function () {
		preview();
		const form = document.getElementById( 'post' );
		form?.addEventListener( 'input', preview );
		form?.addEventListener( 'change', preview );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( ( event.ctrlKey || event.metaKey ) && ! event.altKey && ! event.shiftKey && event.key.toLowerCase() === 's' ) {
			event.preventDefault();
			document.getElementById( 'publish' )?.click(); // Klick statt submit(): So läuft die ACF-Prüfung mit.
		}
	} );

	document.getElementById( 'acme-reset' )?.addEventListener( 'submit', function ( event ) {
		if ( ! window.confirm( 'Alle Werte dieser Seite auf Standard zurücksetzen?' ) ) {
			event.preventDefault();
		}
	} );
} )( window.acf );
