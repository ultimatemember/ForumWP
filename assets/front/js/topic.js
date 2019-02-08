var fmwp_replies_page = 2;
var fmwp_replies_loading = false;


jQuery( document ).ready( function($) {

	$('.fmwp-topic-wrapper').each( function() {
		fmwp_get_replies( $(this), {
			page: 1,
			order: $(this).data('order')
		});
	});


	$( window ).scroll( function() {
		var scrollHandling = {
			allow: true,
			reallow: function() {
				scrollHandling.allow = true;
			},
			delay: 400 //(milliseconds) adjust to the highest acceptable value
		};

		if( ! fmwp_replies_loading && scrollHandling.allow ) {
			scrollHandling.allow = false;

			var load_block = $('.fmwp-topic-wrapper .fmwp-load-more');
			if ( load_block.length ) {
				setTimeout( scrollHandling.reallow, scrollHandling.delay );

				var offset = load_block.offset().top - $( window ).scrollTop();
				if ( 1000 > offset ) {
					fmwp_get_replies( $('.fmwp-topic-wrapper'), {
						page: fmwp_replies_page,
						order: $('.fmwp-topic-wrapper').data('order')
					});
				}
			}
		}
	});


	$('#fmwp-reply-tags').suggest( wp.ajax.settings.url + "?action=ajax-tag-search&tax=fmwp_topic_tag", {
		multiple: true,
		multipleSep: ",",
		onSelect: function() {
			var value = this.value;
			$("#fmwp-reply-tags").val( value.substr( 0, value.indexOf( ' ' ) ) );
		},
		resultsClass: 'fmwp-ac-results',
		selectClass: 'fmwp-ac-over',
		matchClass: 'fmwp-ac-match'
	});


	$( document.body ).on( 'click', '.fmwp-topic-like', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-liked') ? 'unlike' : 'like';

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
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-bookmark', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-bookmarked') ? 'remove' : 'add';

		wp.ajax.send( 'fmwp_bookmark_topic', {
			data: {
				topic_id: topic_id,
				bookmark_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'remove' ) {
					obj.removeClass('fmwp-topic-bookmarked');
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-topic-bookmarked');
				}
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-flag', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-flagged') ? 'remove' : 'add';

		wp.ajax.send( 'fmwp_flag_topic', {
			data: {
				topic_id: topic_id,
				flag_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'remove' ) {
					obj.removeClass('fmwp-topic-flagged');
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-topic-flagged');
				}
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-subscribe', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-base').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-subscribed') ? 'unsubscribe' : 'subscribe';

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
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});



	$( document.body ).on( 'click', '.fmwp-topic-sort', function(e) {
		e.preventDefault();

		var wrapper = $(this).parents('.fmwp-topic-content').find('.fmwp-topic-wrapper');
		var order = wrapper.data('order');
		if ( order === 'desc' ) {
			order = 'asc'
		} else if ( order === 'asc' ) {
			order = 'desc';
		}

		fmwp_get_replies( wrapper, {
			page: 1,
			order: order
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-like', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-liked') ? 'unlike' : 'like';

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
				$('#fmwp-likes-total').html( data.topic_likes );
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-bookmark', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-bookmarked') ? 'remove' : 'add';

		wp.ajax.send( 'fmwp_bookmark_reply', {
			data: {
				reply_id: reply_id,
				bookmark_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'remove' ) {
					obj.removeClass('fmwp-reply-bookmarked');
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-reply-bookmarked');
				}
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	/*$( document.body ).on( 'click', '.fmwp-reply-flag', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-flagged') ? 'remove' : 'add';

		wp.ajax.send( 'fmwp_flag_reply', {
			data: {
				reply_id: reply_id,
				flag_action: action,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( action === 'remove' ) {
					obj.removeClass('fmwp-reply-flagged');
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-reply-flagged');
				}
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});*/


	$( document.body ).on( 'click', '.fmwp-write-reply', function(e) {
		e.preventDefault();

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
		} else {
			popup_textarea.val( '' );
			popup.find('input[name="fmwp-reply[parent_id]"]').val( '' );
		}

		popup.show( 1, function() {
			popup_textarea.focus();
		});
	});



	$( document.body ).on( 'click', '.fmwp-edit-reply', function(e) {
		e.preventDefault();

		var popup = $('#fmwp-reply-popup-wrapper');
		var popup_textarea = $('#fmwpreplycontent');

		if ( popup.is(':visible') ) {
			popup_textarea.focus();
			return;
		}

		var reply_id = $(this).closest('.fmwp-reply-row').data('reply_id');

		wp.ajax.send( 'fmwp_get_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				popup.find('input[name="fmwp-action"]').val( 'edit-reply' );
				popup.find('input[name="fmwp-reply[parent_id]"]').val( data.parent_id );
				popup.find('input[name="fmwp-reply[reply_id]"]').val( reply_id );
				popup_textarea.val( data.orig_content );
				$('#fmwpreplycontent-preview').html( data.content );

				popup.show( 1, function() {
					popup_textarea.focus();
				});
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-report-reply', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		wp.ajax.send( 'fmwp_flag_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-unreport-reply').show();
				obj.hide();
				reply_row.data('flagged', true);
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-unreport-reply', function(e) {
		e.preventDefault();
		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		wp.ajax.send( 'fmwp_unflag_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-report-reply').show();
				obj.hide();
				reply_row.data('flagged', false);
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-trash-reply', function(e) {
		e.preventDefault();
		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		wp.ajax.send( 'fmwp_trash_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-restore-reply').show();
				obj.parents('.fmwp-dropdown').find('.fmwp-remove-reply').show();
				obj.hide();
				reply_row.data('trashed', true);
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-restore-reply', function(e) {
		e.preventDefault();
		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		wp.ajax.send( 'fmwp_restore_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				obj.parents('.fmwp-dropdown').find('.fmwp-trash-reply').show();
				obj.parents('.fmwp-dropdown').find('.fmwp-remove-reply').hide();
				obj.hide();
				reply_row.data('trashed', false);
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-remove-reply', function(e) {
		e.preventDefault();
		var obj = $(this);
		var reply_row = $(this).closest('.fmwp-reply-row');
		var reply_id = reply_row.data('reply_id');

		var is_sub = reply_row.closest('.fmwp-reply-row').length;
		var is_sub_sub = reply_row.closest('.fmwp-reply-row').closest('.fmwp-reply-row').length;

		wp.ajax.send( 'fmwp_delete_reply', {
			data: {
				reply_id: reply_id,
				nonce: fmwp_front_data.nonce
			},
			success: function( data ) {
				if ( data.sub_delete === 'sub_delete' ) {
					reply_row.remove();
				} else if ( data.sub_delete === 'change_level' ) {
					if ( is_sub_sub ) {
						reply_row.remove();
					} else if ( is_sub ) {
						var replace_content = '';
						$.each( data.child_replies, function(i) {
							var post_template = wp.template( 'fmwp-child-reply' );
							replace_content += post_template( data.child_replies[ i ] );
						});
						reply_row.replaceWith( replace_content );
					} else {
						var replace_content = '';
						$.each( data.child_replies, function(i) {
							var post_template = wp.template( 'fmwp-parent-reply' );
							replace_content += post_template( data.child_replies[ i ] );
						});
						reply_row.replaceWith( replace_content );
					}
				}

				$('#fmwp-replies-total').html( data.statistic.replies );
				$('#fmwp-likes-total').html( data.statistic.likes );
			},
			error: function( data ) {
				console.log( data );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-show-child-replies', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_id = obj.closest('.fmwp-reply-row').data('reply_id');
		var child_wrapper = obj.closest('.fmwp-reply-row').find( '.fmwp-reply-children' );

		if ( obj.hasClass( 'fmwp-replies-loaded' ) ) {
			if ( child_wrapper.is( ':visible' ) ) {
				obj.closest('.fmwp-reply-row').find('> .fmwp-reply-child-connect').hide();
				child_wrapper.slideUp();
			} else {
				obj.closest('.fmwp-reply-row').find('> .fmwp-reply-child-connect').show();
				child_wrapper.slideDown();
			}
		} else {

			var wrapper = $(this).parents('.fmwp-topic-content').find('.fmwp-topic-wrapper');
			var order = wrapper.data('order');

			wp.ajax.send( 'fmwp_get_child_replies', {
				data: {
					reply_id:   reply_id,
					order:      order,
					nonce:      fmwp_front_data.nonce
				},
				success: function( data ) {

					if ( obj.closest('.fmwp-reply-row').hasClass('fmwp-child-reply') ) {
						var template = wp.template( 'fmwp-subsub-reply' );
					} else {
						var template = wp.template( 'fmwp-child-replies' );
					}

					var template_content = template({
						replies: data
					});

					child_wrapper.append( template_content );
					obj.closest('.fmwp-reply-row').find('> .fmwp-reply-child-connect').show();
					obj.addClass('fmwp-replies-loaded');
				},
				error: function( data ) {
					console.log( data );
				}
			});
		}
	});


	jQuery( document ).on( 'fmwp_dropdown_render', function(e, data) {
		if ( data.element === '.fmwp-reply-top-actions-dropdown' && data.trigger === 'click' ) {
			if ( data.obj.closest( '.fmwp-reply-row' ).data('flagged') ) {
				data.dropdown_layout.find('.fmwp-report-reply').hide();
				data.dropdown_layout.find('.fmwp-unreport-reply').show();
			} else {
				data.dropdown_layout.find('.fmwp-report-reply').show();
				data.dropdown_layout.find('.fmwp-unreport-reply').hide();
			}
			if ( data.obj.closest( '.fmwp-reply-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-trash-reply').hide();
				data.dropdown_layout.find('.fmwp-restore-reply').show();
				data.dropdown_layout.find('.fmwp-remove-reply').show();
			} else {
				data.dropdown_layout.find('.fmwp-trash-reply').show();
				data.dropdown_layout.find('.fmwp-restore-reply').hide();
				data.dropdown_layout.find('.fmwp-remove-reply').hide();
			}
		}
	});
});


/**
 * Function for loading topics
 *
 * @param obj
 * @param args
 */
function fmwp_get_replies( obj, args ) {
	fmwp_replies_loading = true;

	wp.ajax.send( 'fmwp_get_replies', {
		data: {
			topic_id: obj.data( 'fmwp_topic_id' ),
			page: args.page,
			order: args.order,
			/*offset: obj.data( 'fmwp_offset' ),
			child_offset: obj.data( 'fmwp_child_offset' ),*/
			nonce: fmwp_front_data.nonce
		},
		success: function( data ) {
			if ( ! data.length ) {
				obj.find( '.fmwp-load-more' ).remove();
			} else {
				var template = wp.template( 'fmwp-replies-list' );
				var template_content = template({
					replies: data
				});

				/*obj.data( 'fmwp_offset', data.pagination.offset );
				obj.data( 'fmwp_child_offset', data.pagination.child_offset );
*/
				obj.data( 'order', args.order );

				obj.find( '.fmwp-load-more' ).remove();
				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_replies_page = parseInt( args.page ) + 1;
			}

			fmwp_replies_loading = false;
		},
		error: function( data ) {
			console.log( data );
		}
	});
}