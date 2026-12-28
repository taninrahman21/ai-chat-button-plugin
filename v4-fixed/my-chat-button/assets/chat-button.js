/* My Chat Button: open and close the panel. */
( function () {
	var root = document.querySelector( '.mychatbtn' );
	if ( ! root ) {
		return;
	}
	var toggle = root.querySelector( '.mychatbtn__toggle' );
	var start = root.querySelector( '.mychatbtn__start' );

	function isOpen() {
		return root.classList.contains( 'is-open' );
	}

	function setOpen( open, focusButton ) {
		root.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		if ( open ) {
			start.focus();
		} else if ( focusButton ) {
			toggle.focus();
		}
	}

	toggle.addEventListener( 'click', function () {
		setOpen( ! isOpen(), false );
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && isOpen() ) {
			setOpen( false, true );
		}
	} );

	// A click anywhere outside closes the panel.
	document.addEventListener( 'click', function ( e ) {
		if ( isOpen() && ! root.contains( e.target ) ) {
			setOpen( false, false );
		}
	} );
} )();
