jQuery( document ).ready( function($) {
    fmwp_init_categories_suggest( $('input[name="fmwp-forum[categories]"]') );

	$( document.body ).on( 'click', '.fmwp-create-forum', function(e) {
		e.preventDefault();

		var popup = $('#fmwp-forum-popup-wrapper');
		var popup_textarea = $('#fmwpforumcontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		popup.find('input[name="fmwp-action"]').val( 'create-forum' );
		popup.find('input[name="fmwp-forum[forum_id]"]').val( '' );

		popup_textarea.val( '' ).trigger('keyup');

		popup.show( 1, function() {
			popup_textarea.focus();
		});
	});


	$( document.body ).on( 'click', '.fmwp-edit-forum', function(e) {
		e.preventDefault();

		var popup = $('#fmwp-forum-popup-wrapper');
		var popup_textarea = $('#fmwpforumcontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		var forum_id = $(this).closest('.fmwp-forum-row').data('forum_id');

		wp.ajax.send( 'fmwp_get_forum', {
			data: {
                forum_id: forum_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_init_categories_suggest( $('input[name="fmwp-forum[categories]"]') );

				popup.find('input[name="fmwp-action"]').val( 'edit-forum' );
				popup.find('input[name="fmwp-forum[forum_id]"]').val( forum_id );

				popup.find('input[name="fmwp-forum[title]"]').val( data.title );
                popup.find('input[name="fmwp-forum[categories]"]').val( data.categories );

				if ( data.subscribe ) {
					popup.find('input[name="fmwp-forum[subscribe]"]').prop( 'checked', true ).attr( 'checked', true );
				} else {
					popup.find('input[name="fmwp-forum[subscribe]"]').prop( 'checked', false ).attr( 'checked', false );
				}

				popup_textarea.val( data.orig_content ).trigger('keyup');
				$('#fmwpforumcontent-preview').html( data.content );

				popup.trigger( 'fmwp_forum_popup_loaded', {data:data} );

				popup.show( 1, function() {
					popup_textarea.focus();
				});

				popup.data( 'fmwp-target', 'forums-page' );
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


	$( document.body ).on( 'click', '.fmwp-lock-forum', function(e) {
		e.preventDefault();
		var obj = $(this);
		var forum_row = $(this).closest('.fmwp-forum-row');
		var forum_id = forum_row.data('forum_id');

		wp.ajax.send( 'fmwp_lock_forum', {
			data: {
				forum_id: forum_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				forum_row.data('locked', true).addClass('fmwp-forum-locked');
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


	$( document.body ).on( 'click', '.fmwp-unlock-forum', function(e) {
		e.preventDefault();
		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-row');
		var topic_id = topic_row.data('topic_id');

		wp.ajax.send( 'fmwp_unlock_forum', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );

				topic_row.data('locked', false).removeClass('fmwp-topic-locked');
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


	$( document.body ).on( 'click', '.fmwp-trash-forum', function(e) {
		e.preventDefault();
		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-row');
		var topic_id = topic_row.data('topic_id');

		wp.ajax.send( 'fmwp_trash_forum', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				topic_row.addClass('fmwp-topic-trashed').removeClass('fmwp-topic-locked').data('trashed', true);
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


	$( document.body ).on( 'click', '.fmwp-restore-forum', function(e) {
		e.preventDefault();
		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-row');
		var topic_id = topic_row.data('topic_id');

		wp.ajax.send( 'fmwp_restore_forum', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				topic_row.removeClass('fmwp-topic-trashed').data('trashed', false);

				if ( data.status === 'fmwp_locked' ) {
					topic_row.addClass('fmwp-topic-locked');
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


	$( document.body ).on( 'click', '.fmwp-remove-forum', function() {
		if ( ! confirm( wp.i18n.__( 'Are you sure to delete permanently this forum. This operation can not be canceled.', 'forumwp' ) ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-row');
		var topic_id = topic_row.data('topic_id');

		wp.ajax.send( 'fmwp_delete_forum', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {

				if ( parseInt( data.statistic.topics ) === 0 ) {
					obj.parents('.fmwp-topics-wrapper').html( fmwp_no_topics_template );
				}
				topic_row.remove();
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


	function fmwp_rebuild_dropdown( data, obj ) {
		var dropdown_html = '';
		jQuery.each( data.dropdown_actions, function( key ) {
			dropdown_html += '<li><a href="javascript:void(0);" class="' + key + '">' + data.dropdown_actions[ key ] + '</a></li>';
		});
		obj.parents('.fmwp-dropdown ul').html( dropdown_html );
	}
});