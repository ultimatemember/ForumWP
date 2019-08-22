jQuery( document ).ready( function($) {

	jQuery( document ).ready( function($) {

		if ( $('#fmwp-topic-tags').length ) {
			fmwp_init_tags_suggest( $('#fmwp-topic-tags') );
		}

		$( document.body ).on( 'click', '.fmwp-edit-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var popup = $('#fmwp-topic-popup-wrapper');
			var popup_textarea = $('#fmwptopiccontent');

			if ( popup.is(':visible') ) {
				popup_textarea.focus();
				return;
			}

			var topic_id = $(this).closest('.fmwp-topic-row').data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_get_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_init_tags_suggest( $('input[name="fmwp-topic[tags]"]') );

					popup.find('input[name="fmwp-action"]').val( 'edit-topic' );
					popup.find('input[name="fmwp-topic[topic_id]"]').val( topic_id );

					popup.find('input[name="fmwp-topic[title]"]').val( data.title );
					popup.find('input[name="fmwp-topic[tags]"]').val( data.tags );

					if ( data.subscribe ) {
						popup.find('input[name="fmwp-topic[subscribe]"]').prop( 'checked', true ).attr( 'checked', true );
					} else {
						popup.find('input[name="fmwp-topic[subscribe]"]').prop( 'checked', false ).attr( 'checked', false );
					}

					if ( typeof tinymce != "undefined" ) {
						var editor = tinymce.get( 'fmwptopiccontent' );
						if( editor && editor instanceof tinymce.Editor ) {
							editor.setContent( data.orig_content, {format : 'html'} );
						}
					}

					popup_textarea.val( data.orig_content ).trigger('keyup');
					$('#fmwptopiccontent-preview').html( data.content );

					popup.trigger( 'fmwp_topic_popup_loaded', {data:data} );

					popup.show( 1, function() {
						popup_textarea.focus();
						$( document ).trigger( 'fmwp_edit_topic' );
					});

					popup.data( 'fmwp-target', 'topics-page' );

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-create-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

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
				$( document ).trigger( 'fmwp_create_topic' );
			});
		});


		$( document.body ).on( 'click', '.fmwp-report-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_report_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('reported', true).addClass('fmwp-topic-reported');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-unreport-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_unreport_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('reported', false).removeClass('fmwp-topic-reported');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-mark-spam-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_mark_spam_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('spam', true).addClass('fmwp-topic-spam');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-restore-spam-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_restore_spam_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('spam', false).removeClass('fmwp-topic-spam');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-lock-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_lock_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('locked', true).addClass('fmwp-topic-locked');
                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});
                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-unlock-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_unlock_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('locked', false).removeClass('fmwp-topic-locked');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-pin-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');


            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_pin_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('pinned', true).addClass('fmwp-topic-pinned');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-unpin-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');


            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_unpin_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					fmwp_rebuild_dropdown( data, obj );
					topic_row.data('pinned', false).removeClass('fmwp-topic-pinned');

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-trash-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_trash_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					topic_row.remove();
                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});
                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-restore-topic', function(e) {
			e.preventDefault();

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );
			wp.ajax.send( 'fmwp_restore_topic', {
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

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});


		$( document.body ).on( 'click', '.fmwp-remove-topic', function() {

            if ( fmwp_is_busy( 'topics_list' ) ) {
                return;
            }

			if ( ! confirm( wp.i18n.__( 'Are you sure to delete permanently this topic. This operation can not be canceled.', 'forumwp' ) ) ) {
				return;
			}

			var obj = $(this);
			var topic_row = $(this).closest('.fmwp-topic-row');
			var topic_id = topic_row.data('topic_id');

            fmwp_set_busy( 'topics_list', true );

			wp.ajax.send( 'fmwp_delete_topic', {
				data: {
					topic_id: topic_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {

					if ( parseInt( data.statistic.topics ) === 0 ) {
						obj.parents('.fmwp-topics-wrapper').html( fmwp_no_topics_template );
					}
					topic_row.remove();

                    fmwp_set_busy( 'topics_list', false );
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});

                    fmwp_set_busy( 'topics_list', false );
				}
			});
		});
	});
});