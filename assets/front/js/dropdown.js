jQuery( document ).ready( function($) {

	$('.fmwp-dropdown').each( function() {
		var menu = $(this);
		var element = menu.data('element');
		var trigger = menu.data('trigger');

		$( document.body ).on( trigger, element, function(e) {
			var obj = $(this);
			if ( obj.data( 'fmwp-dropdown-show' ) === true ) {
				obj.data( 'fmwp-dropdown-show', false );
				obj.find( '.fmwp-dropdown' ).hide();
			} else {
				$('.fmwp-dropdown').hide();
				$('.fmwp-dropdown').parent().data( 'fmwp-dropdown-show', false );

				if ( ! obj.find( '.fmwp-dropdown' ).length ) {
					var dropdown_layout = menu.clone();

					dropdown_layout.css({
						top : '20px',
						width: '150px',
						right: 0
					});

					obj.append( dropdown_layout );

					obj.trigger( 'fmwp_dropdown_render', { dropdown_layout:dropdown_layout, trigger:trigger, element:element, obj:obj} );

					dropdown_layout.show();
				} else {
					obj.find( '.fmwp-dropdown' ).css({
						top : '20px',
						width: '150px',
						right: 0
					}).show();
				}

				obj.data( 'fmwp-dropdown-show', true );

				$( document.body ).bind( 'click', function( event ) {
					if ( typeof jQuery( event.target ).attr('class') === 'undefined' || ( jQuery('.fmwp-dropdown').find( '.' + jQuery( event.target ).attr('class').trim().replace( ' ', '.' ) ).length === 0 &&
                        '.' + jQuery( event.target ).attr('class').trim() !== element ) ) {

						//event = ev;
						$('.fmwp-dropdown').hide();
						$('.fmwp-dropdown').parent().data( 'fmwp-dropdown-show', false );
						$( document.body ).unbind( event );

					}
				});
			}
		});

		$( document.body ).on( 'click', '.fmwp-dropdown a', function(e) {
			$(this).parents('.fmwp-dropdown').hide();
			$(this).parents('.fmwp-dropdown').parent().data( 'fmwp-dropdown-show', false );
			$('body').trigger('click');
			e.stopPropagation();
		});
	});
});