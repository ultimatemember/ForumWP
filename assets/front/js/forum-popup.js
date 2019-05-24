jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '#fmwp-forum-popup-fullsize', function() {
		var popup = $(this).parents( '#fmwp-forum-popup-wrapper' );
		if ( popup.hasClass( 'fmwp-fullsize' ) ) {
			popup.removeClass( 'fmwp-fullsize' );
		} else {
			popup.addClass( 'fmwp-fullsize' );
		}
	});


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


	$( document.body ).on( 'click', '.fmwp-forum-subscribe-checkbox', function(e) {
		if ( $(this).is(':checked') ) {
			$('.fmwp-forum-subscribe-checkbox').attr('checked', true).prop('checked', true);
		} else {
			$('.fmwp-forum-subscribe-checkbox').attr('checked', false).prop('checked', false);
		}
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

				embed_responsive();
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
		/*var order = wrapper.data('order');
		if ( order === 'date_desc' ) {
			wrapper.prepend( layout );
		} else if( order === 'date_asc' ) {
			wrapper.append( layout );
		}*/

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
		}/* else if ( target === 'forum-page' ) {

			$('.fmwp-topic-title').html( data.title );
			$('.fmwp-topic-data-content').html( data.content );

			if ( $('.fmwp-topic-stats.fmwp-tags-stats').length ) {
				var tags_line = wp.template( 'fmwp-topic-tags-line' );
				var tags_line_content = tags_line( data.tags );
				$('.fmwp-topic-stats.fmwp-tags-stats').html( tags_line_content );
			}

			if ( data.is_subscribed ) {
				$('.fmwp-topic-action.fmwp-topic-subscribe').addClass( 'fmwp-topic-subscribed' );
			} else {
				$('.fmwp-topic-action.fmwp-topic-subscribe').removeClass( 'fmwp-topic-subscribed' );
			}
		}*/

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