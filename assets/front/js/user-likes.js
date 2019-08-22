var fmwp_user_likes = {
	topics:{
		page: 2,
	},
	replies:{
		page: 2,
	}
};

jQuery( document ).ready( function($) {
	fmwp_embed_containers.push( ".fmwp-reply-content" );

	var sub_tab = $('.fmwp-user-likes').data('active_tab');

	if ( sub_tab === 'topics' ) {
		fmwp_user_liked_topics( $('.fmwp-topics-wrapper'), {
			page: 1,
			user_id: $('.fmwp-user-likes').data('user_id')
		});
	} else if ( sub_tab === 'replies' ) {
		fmwp_user_liked_replies( $('.fmwp-replies-wrapper'), {
			page: 1,
			user_id: $('.fmwp-user-likes').data('user_id')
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

		if ( $('.fmwp-user-topics-likes-wrapper:visible').length ) {
			if ( ! fmwp_is_busy( 'likes_topics' ) && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-user-topics-likes-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_user_liked_topics( $('.fmwp-user-topics-likes-wrapper .fmwp-topics-wrapper'), {
							page: fmwp_user_likes.topics.page,
							user_id: $('.fmwp-user-likes').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-user-replies-likes-wrapper:visible').length ) {
			if ( ! fmwp_is_busy( 'likes_replies' ) && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-user-replies-likes-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_user_liked_replies( $('.fmwp-user-replies-likes-wrapper .fmwp-replies-wrapper'), {
							page: fmwp_user_likes.replies.page,
							user_id: $('.fmwp-user-likes').data('user_id')
						});
					}
				}
			}
		}
	});


	$( document.body ).on( 'click', '.fmwp-user-load-content-link', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_likes' ) || fmwp_is_busy( 'likes_topics' ) || fmwp_is_busy( 'likes_replies' ) ) {
			return;
		}

		if ( $(this).parents( 'li' ).hasClass( 'fmwp-active-tab' ) ) {
			return;
		}

		window.history.pushState("string", "fmwp-user-tab",  $(this).attr('href') );

		var user_id = $(this).parents('.fmwp-user-likes').data('user_id');

		var tabs_list = $(this).parents('ul');

		tabs_list.find( 'li' ).removeClass('fmwp-active-tab');
		$(this).parents( 'li' ).addClass('fmwp-active-tab');

		$(this).parents('.fmwp-user-likes').attr( 'data-active_tab', $(this).data('tab') );

		if ( $(this).data('tab') === 'topics' ) {
			fmwp_user_liked_topics( $('.fmwp-topics-wrapper'), {
				page: 1,
				user_id: user_id
			});
		} else if ( $(this).data('tab') === 'replies' ) {
			fmwp_user_liked_replies( $('.fmwp-replies-wrapper'), {
				page: 1,
				user_id: user_id
			});
		}
	});


	$( document.body ).on( 'click', '.fmwp-topic-like', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_likes' ) || fmwp_is_busy( 'likes_topics' ) ) {
			return;
		}

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-row').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-liked') ? 'unlike' : 'like';

		fmwp_set_busy( 'likes_topics', true );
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
				fmwp_set_busy( 'likes_topics', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'likes_topics', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-like', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_likes' ) || fmwp_is_busy( 'likes_replies' ) ) {
			return;
		}

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-reply-row').data('reply_id');
		var action = $(this).hasClass('fmwp-reply-liked') ? 'unlike' : 'like';

		fmwp_set_busy( 'likes_replies', true );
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
				fmwp_set_busy( 'likes_replies', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
				fmwp_set_busy( 'likes_replies', false );
			}
		});
	});
});


/**
 * Function for loading liked topics
 *
 * @param obj
 * @param args
 */
function fmwp_user_liked_topics( obj, args ) {
	fmwp_set_busy( 'likes_topics', true );
	fmwp_set_busy( 'user_likes', true );

	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.html('');
	}

	wp.ajax.send( 'fmwp_profile_liked_topics', {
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
					obj.html( '<span class="fmwp-user-likes-no-topics">' + wp.i18n.__( 'You have not liked any topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-likes-list' );
				var template_content = template( {topics: data} );

				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_user_likes.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_set_busy( 'likes_topics', false );
			fmwp_set_busy( 'user_likes', false );
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});

			fmwp_set_busy( 'likes_topics', false );
			fmwp_set_busy( 'user_likes', false );
		}
	});
}


/**
 * Function for loading liked replies
 *
 * @param obj
 * @param args
 */
function fmwp_user_liked_replies( obj, args ) {
	fmwp_set_busy( 'likes_replies', true );
	fmwp_set_busy( 'user_likes', true );
	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.html('');
	}

	wp.ajax.send( 'fmwp_profile_liked_replies', {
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
					obj.html( '<span class="fmwp-user-likes-no-replies">' + wp.i18n.__( 'You have not liked any replies', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-replies-likes-list' );
				var template_content = template( {replies: data} );


				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_user_likes.replies.page = parseInt( args.page ) + 1;
			}

			fmwp_set_busy( 'likes_replies', false );
			fmwp_set_busy( 'user_likes', false );
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});

			fmwp_set_busy( 'likes_replies', false );
			fmwp_set_busy( 'user_likes', false );
		}
	});
}