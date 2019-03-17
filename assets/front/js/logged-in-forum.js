jQuery( document ).ready( function($) {

	$('#fmwp-topic-tags').suggest( wp.ajax.settings.url + "?action=ajax-tag-search&tax=fmwp_topic_tag", {
		multiple: true,
		multipleSep: ",",
		onSelect: function() {
			var value = this.value;
			$("#fmwp-topic-tags").val( value.substr( 0, value.indexOf( ' ' ) ) );
		},
		resultsClass: 'fmwp-ac-results',
		selectClass: 'fmwp-ac-over',
		matchClass: 'fmwp-ac-match'
	});


	$( document.body ).on( 'click', '#fmwp-create-topic-submit', function(e) {
		e.preventDefault();

		var serialize_data = $(this).parents( 'form' ).serializeArray();

		var data = {};
		$.each( serialize_data, function( i ) {
			data[ serialize_data[ i ].name ] = serialize_data[ i ].value;
		});

		wp.ajax.send( 'fmwp_create_topic', {
			data: data,
			success: function( data ) {

			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-forum-subscribe', function(e) {
		e.preventDefault();

		var obj = $(this);
		var forum_id = $(this).parents('.fmwp-forum-head').data('fmwp_forum_id');
		var action = $(this).hasClass('fmwp-forum-subscribed') ? 'unsubscribe' : 'subscribe';

		wp.ajax.send( 'fmwp_subscribe_forum', {
			data: {
				forum_id: forum_id,
				subscribe_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'unsubscribe' ) {
					obj.removeClass('fmwp-forum-subscribed');
					obj.tipsy("hide");
					obj.removeClass('fmwp-forum-subscribed');
					obj.attr( 'title', obj.data('on_title') ).attr( 'original-title', obj.data('on_title') );
				} else if ( action === 'subscribe' ) {
					obj.addClass('fmwp-forum-subscribed');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('off_title') ).attr( 'original-title', obj.data('off_title') );
				}
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-create-topic', function(e) {
		e.preventDefault();

		var popup = $('#fmwp-topic-popup-wrapper');
		var popup_textarea = $('#fmwptopiccontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		popup.find('input[name="fmwp-action"]').val( 'create-topic' );
		popup.find('input[name="fmwp-topic[topic_id]"]').val( '' );

		popup_textarea.val( '' ).trigger('keyup');

		popup.show( 1, function() {
			popup_textarea.focus();
		});
	});

});