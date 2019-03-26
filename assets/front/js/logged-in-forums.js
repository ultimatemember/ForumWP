jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '.fmwp-lock-forum', function(e) {
		e.preventDefault();
		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-row');
		var topic_id = topic_row.data('topic_id');

		wp.ajax.send( 'fmwp_lock_forum', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				topic_row.data('locked', true).addClass('fmwp-topic-locked');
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