var fmwp_user_bookmarks = {
	topics:{
		page: 2,
	},
	replies:{
		page: 2,
	}
};


jQuery( document ).ready( function($) {
	fmwp_embed_containers.push( ".fmwp-reply-content" );

	var sub_tab = $('.fmwp-user-bookmarks').data('active_tab');

	if ( sub_tab === 'topics' ) {
		fmwp_user_bookmarked_topics( $('.fmwp-topics-wrapper'), {
			page: 1,
			user_id: $('.fmwp-user-bookmarks').data('user_id')
		});
	} else if ( sub_tab === 'replies' ) {
		fmwp_user_bookmarked_replies( $('.fmwp-replies-wrapper'), {
			page: 1,
			user_id: $('.fmwp-user-bookmarks').data('user_id')
		});
	}


	$( window ).scroll( function() {
		var scrollHandling = {
			allow: true,
			reallow: function() {
				scrollHandling.allow = true;
			},
			delay: 400 //(milliseconds) adjust to the highest acceptable value
		};

		if ( $('.fmwp-user-topics-bookmarks-wrapper:visible').length ) {
			if ( ! fmwp_is_busy( 'bookmark_topics' ) && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-user-topics-bookmarks-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_user_bookmarked_topics( $('.fmwp-user-topics-bookmarks-wrapper .fmwp-topics-wrapper'), {
							page: fmwp_user_bookmarks.topics.page,
							user_id: $('.fmwp-user-bookmarks').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-user-replies-bookmarks-wrapper:visible').length ) {
			if( ! fmwp_is_busy( 'bookmark_replies' ) && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-user-replies-bookmarks-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_user_bookmarked_replies( $('.fmwp-user-replies-bookmarks-wrapper .fmwp-replies-wrapper'), {
							page: fmwp_user_bookmarks.replies.page,
							user_id: $('.fmwp-user-bookmarks').data('user_id')
						});
					}
				}
			}
		}
	});


	$( document.body ).on( 'click', '.fmwp-user-load-content-link', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_bookmarks' ) || fmwp_is_busy( 'bookmark_topics' ) || fmwp_is_busy( 'bookmark_replies' ) ) {
			return;
		}

		if ( $(this).parents( 'li' ).hasClass( 'fmwp-active-tab' ) ) {
			return;
		}

		window.history.pushState("string", "fmwp-user-tab",  $(this).attr('href') );

		var user_id = $(this).parents('.fmwp-user-bookmarks').data('user_id');

		var tabs_list = $(this).parents('ul');

		tabs_list.find( 'li' ).removeClass('fmwp-active-tab');
		$(this).parents( 'li' ).addClass('fmwp-active-tab');

		$(this).parents('.fmwp-user-bookmarks').attr( 'data-active_tab', $(this).data('tab') );

		if ( $(this).data('tab') === 'topics' ) {
			fmwp_user_bookmarked_topics( $('.fmwp-topics-wrapper'), {
				page: 1,
				user_id: user_id
			});
		} else if ( $(this).data('tab') === 'replies' ) {
			fmwp_user_bookmarked_replies( $('.fmwp-replies-wrapper'), {
				page: 1,
				user_id: user_id
			});
		}
	});


	$( document.body ).on( 'click', '.fmwp-topic-bookmark', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_bookmarks' ) || fmwp_is_busy( 'bookmark_topics' ) ) {
			return;
		}

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-row').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-bookmarked') ? 'remove' : 'add';

		fmwp_set_busy( 'bookmark_topics', true );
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
				fmwp_set_busy( 'bookmark_topics', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'bookmark_topics', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-bookmark', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_bookmarks' ) || fmwp_is_busy( 'bookmark_replies' ) ) {
			return;
		}

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-bookmarked') ? 'remove' : 'add';

		fmwp_set_busy( 'bookmark_replies', true );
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

				fmwp_set_busy( 'bookmark_replies', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'bookmark_replies', false );
			}
		});
	});
});


/**
 * Function for loading bookmarked topics
 *
 * @param obj
 * @param args
 */
function fmwp_user_bookmarked_topics( obj, args ) {
	fmwp_set_busy( 'bookmark_topics', true );
	fmwp_set_busy( 'user_bookmarks', true );
	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.html('');
	}

	wp.ajax.send( 'fmwp_profile_bookmarked_topics', {
		data: {
			user_id: args.user_id,
			page: args.page,
			nonce: fmwp_front_data.nonce
		},
		success: function( data ) {
			obj.find( '.fmwp-ajax-loading' ).hide();
			obj.find( '.fmwp-load-more' ).remove();

			if ( ! data.length ) {
				if ( args.page === 1 ) {
					obj.html( '<span class="fmwp-user-bookmarks-no-topics">' + wp.i18n.__( 'You have not bookmarked any topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-bookmarks-list' );
				var template_content = template({
					topics: data
				});

				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_user_bookmarks.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_set_busy( 'bookmark_topics', false );
			fmwp_set_busy( 'user_bookmarks', false );
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_set_busy( 'bookmark_topics', false );
			fmwp_set_busy( 'user_bookmarks', false );
		}
	});
}


/**
 * Function for loading bookmarked replies
 *
 * @param obj
 * @param args
 */
function fmwp_user_bookmarked_replies( obj, args ) {
	obj.find( '.fmwp-ajax-loading' ).show();
	fmwp_set_busy( 'bookmark_replies', true );
	fmwp_set_busy( 'user_bookmarks', true );

	if ( args.page === 1 ) {
		obj.html('');
	}

	wp.ajax.send( 'fmwp_profile_bookmarked_replies', {
		data: {
			user_id: args.user_id,
			page: args.page,
			nonce: fmwp_front_data.nonce
		},
		success: function( data ) {
			obj.find( '.fmwp-ajax-loading' ).hide();
			obj.find( '.fmwp-load-more' ).remove();

			if ( ! data.length ) {
				if ( args.page === 1 ) {
					obj.html( '<span class="fmwp-user-bookmarks-no-replies">' + wp.i18n.__( 'You have not bookmarked any replies', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-replies-bookmarks-list' );
				var template_content = template({
					replies: data
				});

				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_user_bookmarks.replies.page = parseInt( args.page ) + 1;
			}

			fmwp_set_busy( 'bookmark_replies', false );
			fmwp_set_busy( 'user_bookmarks', false );
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_set_busy( 'bookmark_replies', false );
			fmwp_set_busy( 'user_bookmarks', false );
		}
	});
}