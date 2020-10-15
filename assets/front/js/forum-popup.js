jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '#fmwp-forum-popup-preview-action', function() {
		var editors = $(this).parents( '#fmwp-forum-popup-editors' );
		if ( editors.hasClass( 'fmwp-forum-popup-preview-hidden' ) ) {
			editors.removeClass( 'fmwp-forum-popup-preview-hidden' );
			$(this).html( $(this).data( 'hide_label' ) );

			$('#fmwpforumcontent-preview').val( $('#fmwpforumcontent').val() );
		} else {
			editors.addClass( 'fmwp-forum-popup-preview-hidden' );
			$(this).html( $(this).data( 'show_label' ) );
		}
	});


	$( document.body ).on( 'click', '#fmwp-forum-popup-discard', function() {
		var popup = $(this).parents( '#fmwp-forum-popup-wrapper' );
		popup.hide( 1, function() {
			$('#fmwpforumcontent').val('');
			$('#fmwpforumcontent-preview').val('');
			popup.removeClass( 'fmwp-fullsize' );

			var editors_button = popup.find( '#fmwp-forum-popup-preview-action' );
			editors_button.html( editors_button.data( 'hide_label' ) );
			popup.find( '#fmwp-forum-popup-editors' ).removeClass( 'fmwp-forum-popup-preview-hidden' );
		});
	});


	$( document.body ).on( 'click', '#fmwp-forum-popup-submit', function(e) {
		e.preventDefault();

		var popup = $('#fmwp-forum-popup-wrapper');
		var serialize_data = $(this).parents( 'form' ).serializeArray();

		var data = {};
		$.each( serialize_data, function( i ) {
			data[ serialize_data[ i ].name ] = serialize_data[ i ].value;
		});

		var forum_id = data[ 'fmwp-forum[forum_id]' ];

		var ajax_action = data['fmwp-action'] === 'edit-forum' ? 'fmwp_edit_forum' : 'fmwp_create_forum';

		wp.ajax.send( ajax_action, {
			data: data,
			success: function( data ) {
				if ( ajax_action === 'fmwp_edit_forum' ) {

					var target = popup.data( 'fmwp-target' );
					//check target and make different actions

					fmwp_edit_forum_cb( data, forum_id, target );
				} else {
					fmwp_create_forum_cb( data, forum_id );
				}

                fmwp_embed_resize_async();
			},
			error: function( data ) {
				console.log( data );
				jQuery(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				$('#fmwp-forum-popup-discard').trigger( 'click' );
			}
		});
	});


	function fmwp_create_forum_cb( data, forum_id ) {
		var post_template = wp.template( 'fmwp-forum' );
		var layout = post_template( data );

		var wrapper = $('.fmwp-forums-wrapper');
        wrapper.prepend( layout );

		if ( wrapper.find('.fmwp-no-forums').length ) {
			wrapper.find('.fmwp-no-forums').remove();
		}

		//close popup
		$('#fmwp-forum-popup-discard').trigger('click');
	}


	function fmwp_edit_forum_cb( data, forum_id, target ) {
		if ( target === 'forums-page' ) {
			var post_template = wp.template( 'fmwp-forum' );
			var layout = post_template( data );

			$('.fmwp-forums-wrapper').find( '.fmwp-forum-row[data-forum_id="' + forum_id + '"]' ).replaceWith( layout );
		}

		//close popup
		$('#fmwp-forum-popup-discard').trigger('click');
	}


	function fmwp_build_preview( callback, ms ) {
		var timer = 0;
		return function() {
			var context = this, args = arguments;
			clearTimeout( timer );
			timer = setTimeout(function () {
				callback.apply( context, args );
			}, ms || 0);
		};
	}


	$( document.body ).on( 'keyup', '#fmwpforumcontent', fmwp_build_preview(function(e) {
		var editors = $(this).parents( '#fmwp-forum-popup-editors' );
		if ( ! editors.hasClass( 'fmwp-forum-popup-preview-hidden' ) ) {

			wp.ajax.send( 'fmwp_forum_build_preview', {
				data: {
					content: this.value,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					$('#fmwpforumcontent-preview').html( data );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});
				}
			});

		}
	}, 1000 ));
});