jQuery( document ).ready( function($) {


	$( document.body ).on( 'click', '.fmwp-edit-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var popup = $('#fmwp-topic-popup-wrapper');
		var popup_textarea = $('#fmwptopiccontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		var topic_id = $(this).closest('.fmwp-topic-base').data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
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
					fmwp_resize_popup();
					fmwp_autocomplete_mentions();

					$( document ).trigger( 'fmwp_edit_topic' );
				});

				popup.data( 'fmwp-target', 'topic-page' );

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-like', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( $(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-trashed') ||
			$(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-spam') ||
			$(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-pending') ) {
			return;
		}

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-liked') ? 'unlike' : 'like';

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_like_topic', {
			data: {
				topic_id: topic_id,
				like_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'unlike' ) {
					obj.removeClass('fmwp-topic-liked');
				} else if ( action === 'like' ) {
					obj.addClass('fmwp-topic-liked');
				}

				obj.parents('.fmwp-topic-likes-wrapper').find( '.fmwp-topic-likes-counter' ).html( data.count );

				$('#fmwp-likes-total').html( data.likes );

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-bookmark', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( $(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-trashed') ||
			$(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-spam') ||
			$(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-pending') ) {
			return;
		}

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-bookmarked') ? 'remove' : 'add';

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_bookmark_topic', {
			data: {
				topic_id: topic_id,
				bookmark_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'remove' ) {
					obj.removeClass('fmwp-topic-bookmarked');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('on_title') );
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-topic-bookmarked');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('off_title') );
				}

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-subscribe', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( $(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-trashed') ||
			$(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-spam') ||
			$(this).parents('.fmwp-topic-main-wrapper').hasClass('fmwp-topic-pending') ) {
			return;
		}

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-subscribed') ? 'unsubscribe' : 'subscribe';

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_subscribe_topic', {
			data: {
				topic_id: topic_id,
				subscribe_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'unsubscribe' ) {
					obj.removeClass('fmwp-topic-subscribed');
					obj.tipsy("hide");
					obj.removeClass('fmwp-topic-subscribed');
					obj.attr( 'title', obj.data('on_title') ).attr( 'original-title', obj.data('on_title') );
				} else if ( action === 'subscribe' ) {
					obj.addClass('fmwp-topic-subscribed');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('off_title') ).attr( 'original-title', obj.data('off_title') );
				}

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-like', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( $(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-trashed') ||
			$(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-spam') ||
			$(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-pending') ) {
			return;
		}

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-liked') ? 'unlike' : 'like';


		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_like_reply', {
			data: {
				reply_id: reply_id,
				like_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'unlike' ) {
					obj.removeClass('fmwp-reply-liked');
				} else if ( action === 'like' ) {
					obj.addClass('fmwp-reply-liked');
				}

				obj.parents('.fmwp-reply-likes-wrapper').find( '.fmwp-reply-likes-counter' ).html( data.count );

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-bookmark', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( $(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-trashed') ||
			$(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-spam') ||
			$(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-pending') ) {
			return;
		}

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-bookmarked') ? 'remove' : 'add';

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_bookmark_reply', {
			data: {
				reply_id: reply_id,
				bookmark_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'remove' ) {
					obj.removeClass('fmwp-reply-bookmarked');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('on_title') );
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-reply-bookmarked');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('off_title') );
				}

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-write-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( $(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-trashed') ||
			$(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-spam') ||
			$(this).parents('.fmwp-reply-row').hasClass('fmwp-reply-pending') ) {
			return;
		}

		var popup = $('#fmwp-reply-popup-wrapper');
		var popup_textarea = $('#fmwpreplycontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		popup.find('input[name="fmwp-action"]').val( 'create-reply' );
		popup.find('input[name="fmwp-reply[reply_id]"]').val( '' );

		var mention = $(this).data( 'mention' );
		if ( typeof mention !== 'undefined' ) {
			popup_textarea.val( mention + ' ' ).trigger('keyup');
			popup.find('input[name="fmwp-reply[parent_id]"]').val( $(this).data( 'reply_id' ) );


			if ( $('.fmwp-reply-row[data-reply_id="' + $(this).data( 'reply_id' ) + '"] .fmwp-reply-children' ).html() === '' ||
				! $('.fmwp-reply-row[data-reply_id="' + $(this).data( 'reply_id' ) + '"] .fmwp-reply-children' ).is(':visible') ) {
				$('.fmwp-reply-row[data-reply_id="' + $(this).data( 'reply_id' ) + '"] .fmwp-reply-base').find( '.fmwp-show-child-replies' ).trigger('click');
			}
		} else {
			popup_textarea.val( '' ).trigger('keyup');
			popup.find('input[name="fmwp-reply[parent_id]"]').val( '' );
		}

		popup.show( 1, function() {
			fmwp_responsive();
			popup_textarea.focus();
			if ( typeof tinymce != "undefined" ) {
				var editor = tinymce.get( 'fmwpreplycontent' );
				if( editor && editor instanceof tinymce.Editor ) {
					editor.setContent( popup_textarea.val(), {format : 'html'} );
				}

				tinymce.execCommand('mceFocus',false,'fmwpreplycontent');
				tinymce.activeEditor.focus();
				tinymce.activeEditor.selection.select(tinymce.activeEditor.getBody(), true);
				tinymce.activeEditor.selection.collapse(false);
			}

			fmwp_resize_popup();
			fmwp_autocomplete_mentions();

			$( document ).trigger( 'fmwp_create_reply' );
		});
	});


	$( document.body ).on( 'click', '.fmwp-edit-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var popup = $('#fmwp-reply-popup-wrapper');
		var popup_textarea = $('#fmwpreplycontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		var reply_id = $(this).closest('.fmwp-reply-row').data('reply_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_get_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				popup.find('input[name="fmwp-action"]').val( 'edit-reply' );
				popup.find('input[name="fmwp-reply[parent_id]"]').val( data.parent_id );
				popup.find('input[name="fmwp-reply[reply_id]"]').val( reply_id );

				if ( typeof tinymce != "undefined" ) {
					var editor = tinymce.get( 'fmwpreplycontent' );
					if( editor && editor instanceof tinymce.Editor ) {
						editor.setContent( data.orig_content, {format : 'html'} );
					}
				}

				popup_textarea.val( data.orig_content ).trigger('keyup');
				$('#fmwpreplycontent-preview').html( data.content );

				popup.trigger( 'fmwp_reply_popup_loaded', {data:data} );

				popup.show( 1, function() {
					popup_textarea.focus();
					fmwp_resize_popup();
					fmwp_autocomplete_mentions();

					$( document ).trigger( 'fmwp_edit_reply' );
				});

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-report-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');


		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_report_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				reply_row.data('reported', true).addClass('fmwp-reply-reported');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-unreport-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_unreport_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				reply_row.data('reported', false).removeClass('fmwp-reply-reported');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-mark-spam-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_mark_spam_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				reply_row.data('spam', true).addClass('fmwp-reply-spam');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-restore-spam-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_restore_spam_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				reply_row.data('spam', false).removeClass('fmwp-reply-spam');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-trash-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_trash_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				reply_row.addClass('fmwp-reply-trashed').data('trashed', true);
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-restore-reply', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_restore_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				reply_row.removeClass('fmwp-reply-trashed').data('trashed', false);

				if ( data.status === 'pending' ) {
					reply_row.addClass('fmwp-reply-pending');
				}

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-remove-reply', function() {
		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( ! confirm( wp.i18n.__( 'Are you sure to delete permanently this reply. This operation can not be canceled.', 'forumwp' ) ) ) {
			return;
		}

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		var is_sub = reply_row.closest('.fmwp-reply-row').length;
		var is_sub_sub = reply_row.closest('.fmwp-reply-row').closest('.fmwp-reply-row').length;

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_delete_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				var wrapper = reply_row.parents('.fmwp-topic-wrapper');

				if ( data.sub_delete === 'sub_delete' ) {

					if ( parseInt( data.statistic.replies ) === 0 ) {
						obj.parents('.fmwp-topic-wrapper').html( fmwp_no_replies_template );
					}
					reply_row.remove();

				} else if ( data.sub_delete === 'change_level' ) {
					if ( is_sub_sub ) {
						reply_row.remove();
					} else if ( is_sub ) {
						var replace_content = '';
						$.each( data.child_replies, function(i) {
							var post_template = wp.template( 'fmwp-parent-reply' );
							data.child_replies[ i ]['sub_template'] = true;
							replace_content += post_template( data.child_replies[ i ] );
						});
						reply_row.replaceWith( replace_content );
					} else {
						var replace_content = '';
						$.each( data.child_replies, function(i) {
							var post_template = wp.template( 'fmwp-parent-reply' );
							data.child_replies[ i ]['sub_template'] = false;
							replace_content += post_template( data.child_replies[ i ] );
						});

						if ( parseInt( data.statistic.replies ) === 0 ) {
							obj.parents('.fmwp-topic-wrapper').html( fmwp_no_replies_template );
						}
						reply_row.replaceWith( replace_content );
					}

					fmwp_embed_resize_async();
				}

				$('#fmwp-replies-total').html( data.statistic.replies );

				fmwp_change_topic_sorting_visibility( wrapper );

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-report-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_report_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-unreport-topic').show();
				obj.hide();
				topic_row.data('reported', true);
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-unreport-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_unreport_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-report-topic').show();
				obj.hide();
				topic_row.data('reported', false);
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-mark-spam-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_mark_spam_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				fmwp_rebuild_dropdown( data, obj );
				topic_row.data('spam', true);
				topic_row.parents('.fmwp-topic-main-wrapper').addClass('fmwp-topic-spam');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-lock-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_lock_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-unlock-topic').show();
				obj.hide();
				topic_row.data('locked', true);
				topic_row.parents('.fmwp-topic-main-wrapper').addClass('fmwp-topic-locked');

				fmwp_set_busy( 'individual_topic', false );

				window.location.reload( true );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-unlock-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_unlock_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-lock-topic').show();
				obj.hide();
				topic_row.data('locked', false);
				topic_row.parents('.fmwp-topic-main-wrapper').removeClass('fmwp-topic-locked');

				fmwp_set_busy( 'individual_topic', false );

				window.location.reload( true );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-pin-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_pin_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-unpin-topic').show();
				obj.hide();
				topic_row.data('pinned', true);
				topic_row.parents('.fmwp-topic-main-wrapper').addClass('fmwp-topic-pinned');

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-unpin-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_unpin_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-pin-topic').show();
				obj.hide();
				topic_row.data('pinned', false);
				topic_row.parents('.fmwp-topic-main-wrapper').removeClass('fmwp-topic-pinned');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-trash-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_trash_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-restore-topic').show();
				obj.parents('.fmwp-dropdown').find('.fmwp-remove-topic').show();
				obj.hide();
				topic_row.data('trashed', true);
				topic_row.parents('.fmwp-topic-main-wrapper').addClass('fmwp-topic-trashed');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-restore-topic', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_restore_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-trash-topic').show();
				obj.parents('.fmwp-dropdown').find('.fmwp-remove-topic').hide();
				obj.hide();
				topic_row.data('trashed', false);
				topic_row.parents('.fmwp-topic-main-wrapper').removeClass('fmwp-topic-trashed');
				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-remove-topic', function() {
		if ( fmwp_is_busy( 'individual_topic' ) ) {
			return;
		}

		if ( ! confirm( wp.i18n.__( 'Are you sure to delete permanently this topic. This operation can not be canceled.', 'forumwp' ) ) ) {
			return;
		}

		var obj = $(this);
		var topic_row = $(this).closest('.fmwp-topic-base');
		var topic_id = topic_row.data('topic_id');

		fmwp_set_busy( 'individual_topic', true );
		wp.ajax.send( 'fmwp_delete_topic', {
			data: {
				topic_id: topic_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				$(this).fmwp_notice({
					message: data.message,
					type: 'update'
				});

				setTimeout(function () {
					window.location = data.redirect;
				}, 3000 );

				fmwp_set_busy( 'individual_topic', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'individual_topic', false );
			}
		});
	});
});