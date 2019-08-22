var fmwp_user_subscriptions = {
	forums:{
		page: 2,
	},
	topics:{
		page: 2,
	}
};


jQuery( document ).ready( function($) {

	var sub_tab = $('.fmwp-user-subscriptions').data('active_tab');

	if ( sub_tab === 'forums' ) {
		fmwp_user_subscribed_forums( $('.fmwp-forums-wrapper'), {
			page: 1,
			user_id: $('.fmwp-user-subscriptions').data('user_id')
		});
	} else if ( sub_tab === 'topics' ) {
		fmwp_user_subscribed_topics( $('.fmwp-topics-wrapper'), {
			page: 1,
			user_id: $('.fmwp-user-subscriptions').data('user_id')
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

		if ( $('.fmwp-user-forums-subscriptions-wrapper:visible').length ) {
			if ( ! fmwp_is_busy( 'subscriptions_forums' ) && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-user-forums-subscriptions-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_user_subscribed_forums( $('.fmwp-user-forums-subscriptions-wrapper .fmwp-forums-wrapper'), {
							page: fmwp_user_subscriptions.forums.page,
							user_id: $('.fmwp-user-subscriptions').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-user-topics-subscriptions-wrapper:visible').length ) {
			if ( ! fmwp_is_busy( 'subscriptions_topics' ) && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-user-topics-subscriptions-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_user_subscribed_topics( $('.fmwp-user-topics-subscriptions-wrapper .fmwp-topics-wrapper'), {
							page: fmwp_user_subscriptions.topics.page,
							user_id: $('.fmwp-user-subscriptions').data('user_id')
						});
					}
				}
			}
		}
	});


	$( document.body ).on( 'click', '.fmwp-user-load-content-link', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_subscriptions' ) || fmwp_is_busy( 'subscriptions_forums' ) || fmwp_is_busy( 'subscriptions_topics' ) ) {
			return;
		}

		if ( $(this).parents( 'li' ).hasClass( 'fmwp-active-tab' ) ) {
			return;
		}

		window.history.pushState("string", "fmwp-user-tab",  $(this).attr('href') );

		var user_id = $(this).parents('.fmwp-user-subscriptions').data('user_id');

		var tabs_list = $(this).parents('ul');

		tabs_list.find( 'li' ).removeClass('fmwp-active-tab');
		$(this).parents( 'li' ).addClass('fmwp-active-tab');

		$(this).parents('.fmwp-user-subscriptions').attr( 'data-active_tab', $(this).data('tab') );

		if ( $(this).data('tab') === 'forums' ) {
			fmwp_user_subscribed_forums( $('.fmwp-forums-wrapper'), {
				page: 1,
				user_id: user_id
			});
		} else if ( $(this).data('tab') === 'topics' ) {
			fmwp_user_subscribed_topics( $('.fmwp-topics-wrapper'), {
				page: 1,
				user_id: user_id
			});
		}
	});


	$( document.body ).on( 'click', '.fmwp-forum-subscribe', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_subscriptions' ) || fmwp_is_busy( 'subscriptions_forums' ) ) {
			return;
		}

		var obj = $(this);
		var forum_id = $(this).parents('.fmwp-forum-row').data('forum_id');
		var action = $(this).hasClass('fmwp-forum-subscribed') ? 'unsubscribe' : 'subscribe';

		fmwp_set_busy( 'subscriptions_forums', true );
		wp.ajax.send( 'fmwp_subscribe_forum', {
			data: {
				forum_id:           forum_id,
				subscribe_action:   action,
				nonce:              fmwp_front_data.nonce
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

				fmwp_set_busy( 'subscriptions_forums', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'subscriptions_forums', false );
			}
		});
	});


	$( document.body ).on( 'click', '.fmwp-topic-subscribe', function(e) {
		e.preventDefault();

		if ( fmwp_is_busy( 'user_subscriptions' ) || fmwp_is_busy( 'subscriptions_topics' ) ) {
			return;
		}

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-row').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-subscribed') ? 'unsubscribe' : 'subscribe';

		fmwp_set_busy( 'subscriptions_topics', true );
		wp.ajax.send( 'fmwp_subscribe_topic', {
			data: {
				topic_id:           topic_id,
				subscribe_action:   action,
				nonce:              fmwp_front_data.nonce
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

				fmwp_set_busy( 'subscriptions_topics', false );
			},
			error: function( data ) {
				console.log( data );
				$(this).fmwp_notice({
					message: data,
					type: 'error'
				});

				fmwp_set_busy( 'subscriptions_topics', false );
			}
		});
	});
});


/**
 * Function for loading subscribed forums
 *
 * @param obj
 * @param args
 */
function fmwp_user_subscribed_forums( obj, args ) {
	obj.find( '.fmwp-ajax-loading' ).show();

	fmwp_set_busy( 'subscriptions_forums', true );
	fmwp_set_busy( 'user_subscriptions', true );

	if ( args.page === 1 ) {
		obj.html('');
	}

	wp.ajax.send( 'fmwp_profile_subscribed_forums', {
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
					obj.html( '<span class="fmwp-user-subscriptions-no-forums">' + wp.i18n.__( 'You have not subscribed to any forums', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-forums-subscriptions-list' );
				var template_content = template({
					forums: data
				});

				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_user_subscriptions.forums.page = parseInt( args.page ) + 1;
			}

			fmwp_set_busy( 'subscriptions_forums', false );
			fmwp_set_busy( 'user_subscriptions', false );
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});

			fmwp_set_busy( 'subscriptions_forums', false );
			fmwp_set_busy( 'user_subscriptions', false );
		}
	});
}


/**
 * Function for loading subscribed topics
 *
 * @param obj
 * @param args
 */
function fmwp_user_subscribed_topics( obj, args ) {
	fmwp_set_busy( 'subscriptions_topics', true );
	fmwp_set_busy( 'user_subscriptions', true );

	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.html('');
	}

	wp.ajax.send( 'fmwp_profile_subscribed_topics', {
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
					obj.html( '<span class="fmwp-user-subscriptions-no-topics">' + wp.i18n.__( 'You have not subscribed to any topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-subscriptions-list' );
				var template_content = template({
					topics: data
				});

				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_user_subscriptions.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_set_busy( 'subscriptions_topics', false );
			fmwp_set_busy( 'user_subscriptions', false );
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});

			fmwp_set_busy( 'subscriptions_topics', false );
			fmwp_set_busy( 'user_subscriptions', false );
		}
	});
}