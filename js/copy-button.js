( function () {
	var clipboard = new ClipboardJS( '.has-copy-button .copy-button', {
		target: function ( trigger ) {
			return trigger.parentElement.querySelector( 'code' );
		},
	} );

	clipboard.on( 'success', function ( event ) {
		var button = event.trigger;

		// Ignore repeated clicks while the confirmation is showing.
		if ( button.dataset.label ) {
			return;
		}

		button.dataset.label = button.textContent;
		button.textContent = button.dataset.copied;

		setTimeout( function () {
			button.textContent = button.dataset.label;
			delete button.dataset.label;
			event.clearSelection();
		}, 2000 );
	} );
} )();
