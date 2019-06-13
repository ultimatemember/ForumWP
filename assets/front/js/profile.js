var fmwp_profile = {
	topics:{
		page: 2,
		loading: false
	},
	replies:{
		page: 2,
		loading: false
	},
	likes:{
		topics:{
			page: 2,
			loading: false
		},
		replies:{
			page: 2,
			loading: false
		}
	},
	bookmarks:{
		topics:{
			page: 2,
			loading: false
		},
		replies:{
			page: 2,
			loading: false
		}
	},
	subscriptions:{
		forums:{
			page: 2,
			loading: false
		},
		topics:{
			page: 2,
			loading: false
		}
	}
};

jQuery( document ).ready( function($) {
	fmwp_embed_containers.push( ".fmwp-reply-content" );

	$( window ).on( 'load', function() {
		//set mobile indicator position
		$( '.fmwp-profile-wrapper' ).each( function() {
			var self = $(this).find( '.fmwp-profile-mobile .fmwp-profile-menu > .fmwp-active-tab' );
			var active_tab = self.find('a').data('tab');

			self.siblings('.fmwp-profile-menu-indicator').animate({
				left: self.position().left,
				width: self.outerWidth() + 'px'
			});

			if ( self.outerWidth() + self.offset().left >= self.parents('ul').outerWidth() ) {
				var leftOffset = self.outerWidth() - ( self.parents('nav').outerWidth() - self.offset().left - self.parents( 'nav' ).offset().left ) + self.parents( 'nav' ).scrollLeft();
				self.parents( 'nav' ).animate({ scrollLeft: leftOffset });
			}

			$(this).find( '.fmwp-profile-scroll-content .fmwp-profile-tab-content[data-tab="' + active_tab + '"]' );

			var position = $(this).find( '.fmwp-profile-scroll-content .fmwp-profile-tab-content[data-tab="' + active_tab + '"]' ).offset().left - $(this).find( '.fmwp-profile-scroll-content' ).offset().left + $(this).find( '.fmwp-profile-scroll-content' ).scrollLeft();
			$( '.fmwp-profile-scroll-content' ).scrollLeft( position );
		});
	});

	var first_tab = $('.fmwp-profile-menu').find('li.fmwp-active-tab > a').data('tab');
	var sub_tab = $('.fmwp-profile-tab-content[data-tab="' + first_tab + '"]').find('li.fmwp-active-tab > a').data('tab');
	var user_id = $('.fmwp-profile-wrapper').data('user_id');

	//first page load
	if ( first_tab === 'topics' ) {
		fmwp_profile_topics( $('.fmwp-profile-' + first_tab + '-content'), {
			page: 1,
			user_id: user_id
		});
	} else if ( first_tab === 'replies' ) {
		fmwp_profile_replies( $('.fmwp-profile-' + first_tab + '-content'), {
			page: 1,
			user_id: user_id
		});
	} else if ( first_tab === 'likes' ) {
		if ( sub_tab === 'topics' ) {
			fmwp_profile_liked_topics( $('.fmwp-profile-' + sub_tab + '-' + first_tab + '-wrapper'), {
				page: 1,
				user_id: user_id
			});
		} else if ( sub_tab === 'replies' ) {
			fmwp_profile_liked_replies( $('.fmwp-profile-' + sub_tab + '-' + first_tab + '-wrapper'), {
				page: 1,
				user_id: user_id
			});
		}
	} else if ( first_tab === 'bookmarks' ) {
		if ( sub_tab === 'topics' ) {
			fmwp_profile_bookmarked_topics( $('.fmwp-profile-' + sub_tab + '-' + first_tab + '-wrapper'), {
				page: 1,
				user_id: user_id
			});
		} else if ( sub_tab === 'replies' ) {
			fmwp_profile_bookmarked_replies( $('.fmwp-profile-' + sub_tab + '-' + first_tab + '-wrapper'), {
				page: 1,
				user_id: user_id
			});
		}
	} else if ( first_tab === 'subscriptions' ) {
		if ( sub_tab === 'forums' ) {
			fmwp_profile_subscribed_forums( $('.fmwp-profile-' + sub_tab + '-' + first_tab + '-wrapper'), {
				page: 1,
				user_id: user_id
			});
		} else if ( sub_tab === 'topics' ) {
			fmwp_profile_subscribed_topics( $('.fmwp-profile-' + sub_tab + '-' + first_tab + '-wrapper'), {
				page: 1,
				user_id: user_id
			});
		}
	}


	$( window ).scroll( function() {

		var scrollHandling = {
			allow: true,
			reallow: function() {
				scrollHandling.allow = true;
			},
			delay: 400 //(milliseconds) adjust to the highest acceptable value
		};

		if ( $('.fmwp-profile-topics-content:visible').length ) {
			if( ! fmwp_profile.topics.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-topics-content .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_topics( $('.fmwp-profile-topics-content'), {
							page: fmwp_profile.topics.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-replies-content:visible').length ) {
			if( ! fmwp_profile.replies.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-replies-content .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_replies( $('.fmwp-profile-replies-content'), {
							page: fmwp_profile.replies.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-topics-likes-wrapper:visible').length ) {
			if( ! fmwp_profile.likes.topics.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-topics-likes-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_liked_topics( $('.fmwp-profile-topics-likes-wrapper'), {
							page: fmwp_profile.likes.topics.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-replies-likes-wrapper:visible').length ) {
			if( ! fmwp_profile.likes.replies.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-replies-likes-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_liked_replies( $('.fmwp-profile-replies-likes-wrapper'), {
							page: fmwp_profile.likes.replies.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-topics-bookmarks-wrapper:visible').length ) {
			if( ! fmwp_profile.bookmarks.topics.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-topics-bookmarks-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_bookmarked_topics( $('.fmwp-profile-topics-bookmarks-wrapper'), {
							page: fmwp_profile.bookmarks.topics.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-replies-bookmarks-wrapper:visible').length ) {
			if( ! fmwp_profile.bookmarks.replies.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-replies-bookmarks-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_bookmarked_replies( $('.fmwp-profile-replies-bookmarks-wrapper'), {
							page: fmwp_profile.bookmarks.replies.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-forums-subscriptions-wrapper:visible').length ) {
			if( ! fmwp_profile.subscriptions.forums.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-forums-subscriptions-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_subscribed_forums( $('.fmwp-profile-forums-subscriptions-wrapper'), {
							page: fmwp_profile.subscriptions.forums.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		} else if ( $('.fmwp-profile-topics-subscriptions-wrapper:visible').length ) {
			if( ! fmwp_profile.subscriptions.topics.loading && scrollHandling.allow ) {
				scrollHandling.allow = false;

				var load_block = $('.fmwp-profile-topics-subscriptions-wrapper .fmwp-load-more');
				if ( load_block.length ) {
					setTimeout( scrollHandling.reallow, scrollHandling.delay );

					var offset = load_block.offset().top - $( window ).scrollTop();
					if ( 1000 > offset ) {
						fmwp_profile_subscribed_topics( $('.fmwp-profile-topics-subscriptions-wrapper'), {
							page: fmwp_profile.subscriptions.topics.page,
							user_id: load_block.parents('.fmwp-profile-wrapper').data('user_id')
						});
					}
				}
			}
		}
	});


	$( document.body ).on( 'click', '.fmwp-profile-load-content-link', function(e) {
		e.preventDefault();

		if ( $(this).parents( 'li' ).hasClass( 'fmwp-active-tab' ) ) {
			return;
		}

		window.history.pushState("string", "fmwp-profile-tab",  $(this).attr('href') );

		var profile_wrapper = $(this).parents('.fmwp-profile-wrapper');
		var user_id = profile_wrapper.data('user_id');
		var active_tab;

		var is_mobile = false;
		if ( $(this).parents( '.fmwp.fmwp-ui-xs' ).length ) {
			is_mobile = true;
		}

		var tabs_list = $(this).parents('ul');

		tabs_list.find( 'li' ).removeClass('fmwp-active-tab');
		$(this).parents( 'li' ).addClass('fmwp-active-tab');

		var is_tab = ! $(this).parents( '.fmwp-profile-submenu' ).length;

		if ( is_tab ) {
			profile_wrapper.find( '.fmwp-profile-content' ).attr( 'data-active_tab', $(this).data('tab') );
		} else {
			$(this).parents( '.fmwp-profile-tab-content' ).attr( 'data-active_subtab', $(this).data('tab') );
		}


		if ( is_tab ) {

			var is_ajax = $(this).data( 'ajax' );

			if ( ! is_ajax ) {
				if ( $(this).data('tab') === 'topics' ) {
					fmwp_profile_topics( $('.fmwp-profile-' + $(this).data('tab') + '-content'), {
						page: 1,
						user_id: user_id
					});
				} else if ( $(this).data('tab') === 'replies' ) {
					fmwp_profile_replies( $('.fmwp-profile-' + $(this).data('tab') + '-content'), {
						page: 1,
						user_id: user_id
					});
				} else if ( $(this).data('tab') === 'likes' || $(this).data('tab') === 'bookmarks' || $(this).data('tab') === 'subscriptions' ) {

					var container = $('.fmwp-profile-tab-content[data-tab="' + $(this).data('tab') + '"]');
					container.find('.fmwp-profile-submenu').find( 'li' ).removeClass('fmwp-active-tab');
					container.find('.fmwp-profile-submenu li:first a').trigger('click');
				}

			} else {
				active_tab = $(this).data('tab');
				insert_to = profile_wrapper.find( '.fmwp-profile-content' );

				if ( ! insert_to.find( '.fmwp-profile-' + active_tab + '-content' ).length ) {

					fmwp_profile_show_loader( insert_to );

					wp.ajax.send( 'fmwp_profile_get_content', {
						data: {
							tab: active_tab,
							user_id: user_id,
							nonce: fmwp_front_data.nonce
						},
						success: function( data ) {
							var template = wp.template( 'fmwp-profile-' + active_tab );
							var template_content = template( data );

							insert_to.append(
								'<div class="fmwp-profile-tab-content fmwp-profile-' + active_tab + '-content">' +
									template_content +
								'</div>'
							);

							insert_to.find('.fmwp-profile-' + active_tab + '-content').show();
							fmwp_profile_hide_loader( insert_to );

							insert_to.trigger( 'fmwp_profile_tab_loaded', {tab:active_tab, user_id: user_id} );
						},
						error: function( data ) {
							console.log( data );
							jQuery(this).fmwp_notice({
								message: data,
								type: 'error'
							});

							fmwp_profile_hide_loader( insert_to );
						}
					});
				}
			}

		} else {

			active_tab = profile_wrapper.find('.fmwp-profile-menu:visible .fmwp-active-tab a').data('tab');

			if ( active_tab === 'likes' ) {
				if ( $(this).data('tab') === 'topics' ) {
					fmwp_profile_liked_topics( $('.fmwp-profile-topics-likes-wrapper:visible'), {
						page: 1,
						user_id: user_id
					});
				} else if ( $(this).data('tab') === 'replies' ) {
					fmwp_profile_liked_replies( $('.fmwp-profile-replies-likes-wrapper:visible'), {
						page: 1,
						user_id: user_id
					});
				}
			} else if ( active_tab === 'bookmarks' ) {
				if ( $(this).data('tab') === 'topics' ) {
					fmwp_profile_bookmarked_topics( $('.fmwp-profile-topics-bookmarks-wrapper:visible'), {
						page: 1,
						user_id: user_id
					});
				} else if ( $(this).data('tab') === 'replies' ) {
					fmwp_profile_bookmarked_replies( $('.fmwp-profile-replies-bookmarks-wrapper:visible'), {
						page: 1,
						user_id: user_id
					});
				}
			} else if ( active_tab === 'subscriptions' ) {
				if ( $(this).data('tab') === 'forums' ) {
					fmwp_profile_subscribed_forums( $('.fmwp-profile-forums-subscriptions-wrapper:visible'), {
						page: 1,
						user_id: user_id
					});
				} else if ( $(this).data('tab') === 'topics' ) {
					fmwp_profile_subscribed_topics( $('.fmwp-profile-topics-subscriptions-wrapper:visible'), {
						page: 1,
						user_id: user_id
					});
				}
			}
		}
	});


	/**
	 * Mobile
	 *
	 */
	$( document.body ).on( 'click', '.fmwp-profile-mobile-tab-link', function(e) {
		e.preventDefault();

		if ( $(this).parents( 'li' ).hasClass( 'fmwp-active-tab' ) ) {
			return;
		}

		window.history.pushState("string", "fmwp-profile-tab",  $(this).attr('href') );

		var profile_wrapper = $(this).parents('.fmwp-profile-wrapper');
		var user_id = profile_wrapper.data('user_id');
		var active_tab = $(this).data('tab');

		var tabs_list = $(this).parents('ul');


		tabs_list.find( 'li' ).removeClass('fmwp-active-tab');
		$(this).parents( 'li' ).addClass('fmwp-active-tab');

		profile_wrapper.find( '.fmwp-profile-content' ).attr( 'data-active_tab', $(this).data('tab') );

		var self = $(this).parents( 'li' );
		var leftOffset;
		self.siblings('.fmwp-profile-menu-indicator').animate({ left: self.position().left, width: self.outerWidth() + 'px' });
		if ( self.outerWidth() + self.offset().left >= self.parents('ul').outerWidth() ) {
			leftOffset = self.outerWidth() - ( self.parents('nav').outerWidth() - self.offset().left - $(this).parents( 'nav' ).offset().left ) + $(this).parents( 'nav' ).scrollLeft();
			$(this).parents( 'nav' ).animate({ scrollLeft: leftOffset });
		} else if ( self.offset().left < 0 ) {
			leftOffset = ( self.offset().left - $(this).parents( 'nav' ).offset().left ) + $(this).parents( 'nav' ).scrollLeft() - ( self.parents( 'nav' ).outerWidth() - self.parents( 'nav' ).width() );
			$(this).parents( 'nav' ).animate({ scrollLeft: leftOffset });
		}

		//scroll data tabs
		/*var position = $('.fmwp-profile-tab-content[data-tab="' + active_tab + '"]').offset().left - $( '.fmwp-profile-scroll-content' ).offset().left + $( '.fmwp-profile-scroll-content' ).scrollLeft();
		$( '.fmwp-profile-scroll-content' ).animate({ scrollLeft: position } );
*/
		var is_ajax = $(this).data( 'ajax' );

		if ( ! is_ajax ) {

			//scroll data tabs
			var position = $('.fmwp-profile-tab-content[data-tab="' + active_tab + '"]').offset().left - $( '.fmwp-profile-scroll-content' ).offset().left + $( '.fmwp-profile-scroll-content' ).scrollLeft();
			$( '.fmwp-profile-scroll-content' ).animate({ scrollLeft: position } );


			if ( $(this).data('tab') === 'topics' ) {
				fmwp_profile_topics( $('.fmwp-profile-' + $(this).data('tab') + '-content'), {
					page: 1,
					user_id: user_id
				});
			} else if ( $(this).data('tab') === 'replies' ) {
				fmwp_profile_replies( $('.fmwp-profile-' + $(this).data('tab') + '-content'), {
					page: 1,
					user_id: user_id
				});
			} else if ( $(this).data('tab') === 'likes' || $(this).data('tab') === 'bookmarks' || $(this).data('tab') === 'subscriptions' ) {
				var container = $('.fmwp-profile-tab-content[data-tab="' + $(this).data('tab') + '"]:visible');
				container.find('.fmwp-profile-submenu').find( 'li' ).removeClass('fmwp-active-tab');
				container.find('.fmwp-profile-submenu li:first a').trigger('click');
			}

		} else {
			var insert_to = profile_wrapper.find( '.fmwp-profile-scroll-content' );

			var position = insert_to.find('.fmwp-profile-tab-content[data-tab="' + active_tab + '"]').offset().left - $( '.fmwp-profile-scroll-content' ).offset().left + $( '.fmwp-profile-scroll-content' ).scrollLeft();
			$( '.fmwp-profile-scroll-content' ).animate({ scrollLeft: position } );

			if ( insert_to.find( '.fmwp-profile-' + active_tab + '-content' ).hasClass('fmwp-profile-blank-content') ) {
				wp.ajax.send( 'fmwp_profile_get_content', {
					data: {
						tab: active_tab,
						user_id: user_id,
						nonce: fmwp_front_data.nonce
					},
					success: function( data ) {
						var template = wp.template( 'fmwp-profile-' + active_tab );
						var template_content = template( data );

						insert_to.find( '.fmwp-profile-' + active_tab + '-content' ).removeClass( 'fmwp-profile-blank-content' ).html( template_content );

						/*insert_to.append(
							'<div class="fmwp-profile-tab-content fmwp-profile-' + active_tab + '-content" data-ajax="1" data-tab="' + active_tab + '">' +
							template_content +
							'</div>'
						);*/

						//scroll data tabs




						fmwp_profile_hide_loader( insert_to );
					},
					error: function( data ) {
						console.log( data );
						jQuery(this).fmwp_notice({
							message: data,
							type: 'error'
						});
					}
				});
			}
		}
	});


	$( document.body ).on( 'click', '.fmwp-topic-like', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-row').data('topic_id');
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
		var topic_id = $(this).parents('.fmwp-topic-row').data('topic_id');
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
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('on_title') );
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-topic-bookmarked');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('off_title') );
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
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('on_title') );
				} else if ( action === 'add' ) {
					obj.addClass('fmwp-reply-bookmarked');
					obj.tipsy("hide");
					obj.attr( 'title', obj.data('off_title') );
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


	$( document.body ).on( 'click', '.fmwp-forum-subscribe', function(e) {
		e.preventDefault();

		var obj = $(this);
		var forum_id = $(this).parents('.fmwp-forum-row').data('forum_id');
		var action = $(this).hasClass('fmwp-forum-subscribed') ? 'unsubscribe' : 'subscribe';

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


	$( document.body ).on( 'click', '.fmwp-topic-subscribe', function(e) {
		e.preventDefault();

		var obj = $(this);
		var topic_id = $(this).parents('.fmwp-topic-row').data('topic_id');
		var action = $(this).hasClass('fmwp-topic-subscribed') ? 'unsubscribe' : 'subscribe';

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


/**
 *
 * @param wrapper
 */
function fmwp_profile_show_loader( wrapper ) {
	wrapper.find( '> .fmwp-ajax-loading' ).show();
}


/**
 *
 * @param wrapper
 */
function fmwp_profile_hide_loader( wrapper ) {
	wrapper.find( ' > .fmwp-ajax-loading' ).hide();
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

	if ( args.page === 1 ) {
		obj.find('.fmwp-replies-wrapper').html('');
	}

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
					obj.html( '<span class="fmwp-profile-no-replies">' + wp.i18n.__( 'You have no replies', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-replies-list' );
				var template_content = template({
					replies: data
				});

				if ( args.page === 1 ) {
					obj.find('.fmwp-replies-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-replies-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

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

	if ( args.page === 1 ) {
		obj.find('.fmwp-topics-wrapper').html('');
	}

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
					obj.find('.fmwp-topics-wrapper').html( '<span class="fmwp-profile-no-topics">' + wp.i18n.__( 'You have no topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-list' );
				var template_content = template({
					topics: data
				});

				if ( args.page === 1 ) {
					obj.find('.fmwp-topics-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-topics-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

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


/**
 * Function for loading liked topics
 *
 * @param obj
 * @param args
 */
function fmwp_profile_liked_topics( obj, args ) {
	fmwp_profile.likes.topics.loading = true;
	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.find('.fmwp-topics-wrapper').html('');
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
					obj.find('.fmwp-topics-wrapper').html( '<span class="fmwp-profile-topics-no-likes">' + wp.i18n.__( 'You have not liked any topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-likes-list' );
				var template_content = template( {topics: data} );

				if ( args.page === 1 ) {
					obj.find('.fmwp-topics-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-topics-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_profile.likes.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_profile.likes.topics.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.likes.topics.loading = false;
		}
	});
}


/**
 * Function for loading liked replies
 *
 * @param obj
 * @param args
 */
function fmwp_profile_liked_replies( obj, args ) {
	obj.find( '.fmwp-ajax-loading' ).show();
	fmwp_profile.likes.replies.loading = true;

	if ( args.page === 1 ) {
		obj.find('.fmwp-replies-wrapper').html('');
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
					obj.html( '<span class="fmwp-profile-replies-no-likes">' + wp.i18n.__( 'You have not liked any replies', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-replies-likes-list' );
				var template_content = template( {replies: data} );

				if ( args.page === 1 ) {
					obj.find('.fmwp-replies-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-replies-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_profile.likes.replies.page = parseInt( args.page ) + 1;
			}
			fmwp_profile.likes.replies.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.likes.replies.loading = false;
		}
	});
}


/**
 * Function for loading bookmarked topics
 *
 * @param obj
 * @param args
 */
function fmwp_profile_bookmarked_topics( obj, args ) {
	fmwp_profile.bookmarks.topics.loading = true;
	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.find('.fmwp-topics-wrapper').html('');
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
					obj.html( '<span class="fmwp-profile-no-topics">' + wp.i18n.__( 'You have not bookmarked any topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-bookmarks-list' );
				var template_content = template({
					topics: data
				});

				if ( args.page === 1 ) {
					obj.find('.fmwp-topics-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-topics-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_profile.bookmarks.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_profile.bookmarks.topics.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.bookmarks.topics.loading = false;
		}
	});
}


/**
 * Function for loading bookmarked replies
 *
 * @param obj
 * @param args
 */
function fmwp_profile_bookmarked_replies( obj, args ) {
	obj.find( '.fmwp-ajax-loading' ).show();
	fmwp_profile.bookmarks.replies.loading = true;

	if ( args.page === 1 ) {
		obj.find('.fmwp-replies-wrapper').html('');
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
					obj.html( '<span class="fmwp-profile-no-replies">' + wp.i18n.__( 'You have not bookmarked any replies', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-replies-bookmarks-list' );
				var template_content = template({
					replies: data
				});

				if ( args.page === 1 ) {
					obj.find('.fmwp-replies-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-replies-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_profile.bookmarks.replies.page = parseInt( args.page ) + 1;
			}
			fmwp_profile.bookmarks.replies.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.bookmarks.replies.loading = false;
		}
	});
}


/**
 * Function for loading subscribed forums
 *
 * @param obj
 * @param args
 */
function fmwp_profile_subscribed_forums( obj, args ) {
	obj.find( '.fmwp-ajax-loading' ).show();
	fmwp_profile.subscriptions.forums.loading = true;

	if ( args.page === 1 ) {
		obj.find('.fmwp-forums-wrapper').html('');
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
					obj.html( '<span class="fmwp-profile-no-forums">' + wp.i18n.__( 'You have not subscribed to any forums', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-forums-subscriptions-list' );
				var template_content = template({
					forums: data
				});

				if ( args.page === 1 ) {
					obj.find('.fmwp-forums-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-forums-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_profile.subscriptions.forums.page = parseInt( args.page ) + 1;
			}
			fmwp_profile.subscriptions.forums.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.subscriptions.forums.loading = false;
		}
	});
}


/**
 * Function for loading subscribed topics
 *
 * @param obj
 * @param args
 */
function fmwp_profile_subscribed_topics( obj, args ) {
	fmwp_profile.subscriptions.topics.loading = true;
	obj.find( '.fmwp-ajax-loading' ).show();

	if ( args.page === 1 ) {
		obj.find('.fmwp-topics-wrapper').html('');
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
					obj.html( '<span class="fmwp-profile-no-topics">' + wp.i18n.__( 'You have not subscribed to any topics', 'forumwp' ) + '</span>' );
				}
			} else {
				var template = wp.template( 'fmwp-topics-subscriptions-list' );
				var template_content = template({
					topics: data
				});

				if ( args.page === 1 ) {
					obj.find('.fmwp-topics-wrapper').html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.find('.fmwp-topics-wrapper').append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_embed_resize_async();

				fmwp_profile.subscriptions.topics.page = parseInt( args.page ) + 1;
			}

			fmwp_profile.subscriptions.topics.loading = false;
		},
		error: function( data ) {
			console.log( data );
			obj.find( '.fmwp-ajax-loading' ).hide();
			jQuery(this).fmwp_notice({
				message: data,
				type: 'error'
			});
			fmwp_profile.subscriptions.topics.loading = false;
		}
	});
}