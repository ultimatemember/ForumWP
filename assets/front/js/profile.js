var fmwp_profile = {
	topics:{
		page: 2,
		loading: false
	},
	replies:{
		page: 2,
		loading: false
	}
};

jQuery( document ).ready( function($) {
	$( document.body ).on( 'click', '.fmwp-profile-tab-link', function(e) {
		e.preventDefault();

		if ( $(this).parents( 'li' ).hasClass('fmwp-active-tab') ) {
			return;
		}

		window.history.pushState("string", "fmwp-profile-tab",  $(this).attr('href') );

		$('.fmwp-profile-menu li').removeClass('fmwp-active-tab');
		$(this).parents( 'li' ).addClass('fmwp-active-tab');

		var active_tab = $('.fmwp-active-tab a' ).data('tab');

		var wrapper = $(this).parents('.fmwp-profile-wrapper');
		var user_id = wrapper.data('user_id');

		wrapper.find('.fmwp-profile-tab-content').hide();
		fmwp_profile_show_loader( wrapper );

		if ( ! $( wrapper.find( '#fmwp-profile-' + active_tab + '-content' ) ).length ) {
			wp.ajax.send( 'fmwp_profile_get_content', {
				data: {
					tab: active_tab,
					user_id: user_id,
					nonce: fmwp_front_data.nonce
				},
				success: function( data ) {
					var template = wp.template( 'fmwp-profile-' + active_tab );
					var template_content = template( data );

					wrapper.find( '.fmwp-profile-content' ).append(
						'<div id="fmwp-profile-' + active_tab + '-content" class="fmwp-profile-tab-content">' +
							template_content +
						'</div>'
					);
					wrapper.find('#fmwp-profile-' + active_tab + '-content').show();
					fmwp_profile_hide_loader( wrapper );

					wrapper.trigger( 'fmwp_profile_tab_loaded', {tab:active_tab, user_id: user_id} );
				},
				error: function( data ) {
					console.log( data );
					jQuery(this).fmwp_notice({
						message: data,
						type: 'error'
					});

					fmwp_profile_hide_loader( wrapper );
				}
			});
		} else {
			wrapper.find('#fmwp-profile-' + active_tab + '-content').show();
			fmwp_profile_hide_loader( wrapper );
		}
	});


	$(document).on( 'fmwp_profile_tab_loaded', function(e, data) {
		if ( data.tab === 'topics' ) {
			fmwp_profile_topics( $('.fmwp-profile-' + data.tab + '-wrapper'), {
				page: 1,
				user_id: data.user_id
			});
		} else if ( data.tab === 'replies' ) {
			fmwp_profile_replies( $('.fmwp-profile-' + data.tab + '-wrapper'), {
				page: 1,
				user_id: data.user_id
			});
		}
	});


	$( window ).scroll( function() {
		var scrollHandling = {
			allow: true,
			reallow: function() {
				scrollHandling.allow = true;
			},
			delay: 400 //(milliseconds) adjust to the highest acceptable value
		};

		if ( $('.fmwp-profile-topics-wrapper:visible').length ) {
			if( ! fmwp_profile.topics.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-topics-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_topics( $('.fmwp-profile-topics-wrapper'), {
							page: fmwp_profile.topics.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-replies-wrapper:visible').length ) {
			if( ! fmwp_profile.replies.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-replies-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_replies( $('.fmwp-profile-replies-wrapper'), {
							page: fmwp_profile.replies.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		}
	});


	$( document.body ).on( 'click', '.fmwp-topic-like', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-profile-liked-topic-row').data('topic_id');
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


	$( document.body ).on( 'click', '.fmwp-reply-like', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-profile-liked-reply-row').data('reply_id');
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


	$( document.body ).on( 'click', '.fmwp-topic-bookmark', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-profile-bookmark-topic-row').data('topic_id');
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
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-reply-bookmark', function(e) {
		e.preventDefault();

		var obj = $(this);
		var reply_id = $(this).parents('.fmwp-profile-bookmark-reply-row').data('reply_id');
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
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});
			}
		});
	});
});

function fmwp_profile_show_loader( wrapper ) {
	wrapper.find( '.fmwp-profile-content > .fmwp-ajax-loading' ).show();
}

function fmwp_profile_hide_loader( wrapper ) {
	wrapper.find( '.fmwp-profile-content > .fmwp-ajax-loading' ).hide();
}


/**
 * Function for loading replies
 *
 * @param obj
 * @param args
 */
function fmwp_profile_replies( obj, args ) {
	obj.find( '.fmwp-ajax-loading' ).show();
	fmwp_profile.replies.loading = true;

	wp.ajax.send( 'fmwp_profile_replies', {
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
					obj.html( '<span class="fmwp-profile-no-replies">' + wp.i18n.__( 'There is no replies', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-profile-replies-list' );
				var template_content = template({
					replies: data
				});

				obj.append( template_content + '<span class="fmwp-load-more"></span>' );

				fmwp_profile.replies.page = parseInt( args.page ) + 1;
			}
			fmwp_profile.replies.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.replies.loading = false;
		}
	});
}


/**
 * Function for loading topics
 *
 * @param obj
 * @param args
 */
function fmwp_profile_topics( obj, args ) {
	fmwp_profile.topics.loading = true;
	obj.find( '.fmwp-ajax-loading' ).show();

	wp.ajax.send( 'fmwp_profile_topics', {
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
					obj.html( '<span class="fmwp-profile-no-topics">' + wp.i18n.__( 'There is no topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-profile-topics-list' );
				var template_content = template({
					topics: data
				});

				obj.append( template_content + '<span class="fmwp-load-more"></span>' );

				fmwp_profile.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_profile.topics.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.topics.loading = false;
		}
	});
}