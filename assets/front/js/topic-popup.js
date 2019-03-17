jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '#fmwp-topic-popup-fullsize', function() {
		var popup = $(this).parents( '#fmwp-topic-popup-wrapper' );
		if ( popup.hasClass( 'fmwp-fullsize' ) ) {
			popup.removeClass( 'fmwp-fullsize' );
		} else {
			popup.addClass( 'fmwp-fullsize' );
		}
	});


	$( document.body ).on( 'click', '#fmwp-topic-popup-preview-action', function() {
		var editors = $(this).parents( '#fmwp-topic-popup-editors' );
		if ( editors.hasClass( 'fmwp-topic-popup-preview-hidden' ) ) {
			editors.removeClass( 'fmwp-topic-popup-preview-hidden' );
			$(this).html( $(this).data( 'hide_label' ) );

			$('#fmwptopiccontent-preview').val( $('#fmwptopiccontent').val() );
		} else {
			editors.addClass( 'fmwp-topic-popup-preview-hidden' );
			$(this).html( $(this).data( 'show_label' ) );
		}
	});


	$( document.body ).on( 'click', '#fmwp-topic-popup-discard', function() {
		var popup = $(this).parents( '#fmwp-topic-popup-wrapper' );
		popup.hide( 1, function() {
			$('#fmwptopiccontent').val('');
			$('#fmwptopiccontent-preview').val('');
			popup.removeClass( 'fmwp-fullsize' );

			var editors_button = popup.find( '#fmwp-topic-popup-preview-action' );
			editors_button.html( editors_button.data( 'hide_label' ) );
			popup.find( '#fmwp-topic-popup-editors' ).removeClass( 'fmwp-topic-popup-preview-hidden' );
		});
	});


	$( document.body ).on( 'click', '#fmwp-topic-popup-submit', function(e) {
		e.preventDefault();

		var serialize_data = $(this).parents( 'form' ).serializeArray();

		var data = {};
		$.each( serialize_data, function( i ) {
			data[ serialize_data[ i ].name ] = serialize_data[ i ].value;
		});
		var forum_id = data[ 'fmwp-topic[forum_id]' ];
		var topic_id = data[ 'fmwp-topic[topic_id]' ];

		var ajax_action = data['fmwp-action'] === 'edit-topic' ? 'fmwp_edit_topic' : 'fmwp_create_topic';

		wp.ajax.send( ajax_action, {
			data: data,
			success: function( data ) {
				fmwp_create_topic_cb( data, forum_id );
				/*if ( ajax_action === 'fmwp_edit_reply' ) {
					fmwp_edit_reply_cb(data, forum_id, topic_id);
				} else {
					fmwp_create_reply_cb(data, topic_id);
				}*/

				embed_responsive();
			},
			error: function( data ) {
				console.log( data );
				jQuery(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				$('#fmwp-topic-popup-discard').trigger( 'click' );
			}
		});
	});


	function fmwp_create_topic_cb( data, forum_id ) {
		var post_template = wp.template( 'fmwp-topic' );
		var layout = post_template( data );

		var wrapper = $('.fmwp-topics-wrapper[data-fmwp_forum_id="' + forum_id + '"]');
		var order = wrapper.data('order');
		if ( order === 'date_desc' ) {
			wrapper.prepend( layout );
		} else if( order === 'date_asc' ) {
			wrapper.append( layout );
		}

		if ( wrapper.find('.fmwp-forum-no-topics').length ) {
			wrapper.find('.fmwp-forum-no-topics').remove();
		}

		//close popup
		$('#fmwp-topic-popup-discard').trigger('click');
	}


	/*function fmwp_edit_reply_cb( data, topic_id, reply_id  ) {
		if ( 0 === data.post_parent ) {
			var post_template = wp.template( 'fmwp-parent-reply' );
			var layout = post_template( data );

			var wrapper = $('.fmwp-topic-wrapper[data-fmwp_topic_id="' + topic_id + '"]');

			wrapper.find( '.fmwp-reply-row[data-reply_id="' + reply_id + '"]' ).replaceWith( layout );
		} else {
			var post_template = wp.template( 'fmwp-child-reply' );
			var layout = post_template( data );

			var wrapper = $('.fmwp-topic-wrapper[data-fmwp_topic_id="' + topic_id + '"]');
			var parent_reply = wrapper.find( '.fmwp-reply-row[data-reply_id="' + data.post_parent + '"]' ).find( '> .fmwp-reply-children' );

			parent_reply.find( '.fmwp-reply-row[data-reply_id="' + reply_id + '"]' ).replaceWith( layout );
		}

		//close popup
		$('#fmwp-reply-popup-discard').trigger('click');
	}*/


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


	$( document.body ).on( 'keyup', '#fmwptopiccontent', fmwp_build_preview(function(e) {
		var editors = $(this).parents( '#fmwp-topic-popup-editors' );
		if ( ! editors.hasClass( 'fmwp-topic-popup-preview-hidden' ) ) {

			wp.ajax.send( 'fmwp_topic_build_preview', {
				data: {
					content: this.value,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					$('#fmwptopiccontent-preview').html( data );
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