( function () {
	var field = document.getElementById( 'copos-image-id' );
	var preview = document.getElementById( 'copos-image-preview' );
	var select = document.getElementById( 'copos-image-select' );
	var remove = document.getElementById( 'copos-image-remove' );
	var frame;

	if ( ! field || ! select ) {
		return;
	}

	select.addEventListener( 'click', function () {
		if ( ! frame ) {
			frame = wp.media( {
				title: select.dataset.title,
				library: { type: 'image' },
				multiple: false
			} );

			frame.on( 'select', function () {
				var image = frame.state().get( 'selection' ).first().toJSON();
				var sizes = image.sizes || {};

				field.value = image.id;
				preview.src = ( sizes.thumbnail || sizes.full || image ).url;
				preview.hidden = false;
				remove.hidden = false;
				document.querySelector( 'input[value="imagen"]' ).checked = true;
			} );
		}

		frame.open();
	} );

	remove.addEventListener( 'click', function () {
		field.value = '0';
		preview.hidden = true;
		remove.hidden = true;
	} );
}() );
