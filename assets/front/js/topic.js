var fmwp_replies_page = 2;
var fmwp_replies_loading = false;
var $allVideos, $fluidEl;

var fmwp_no_replies_template = '<span class="fmwp-topic-no-replies">' + wp.i18n.__( 'No one has replied to this topic. Be the first and <a href="javascript:void(0);" class="fmwp-write-reply fmwp-login-to-action">leave a reply</a>.', 'forumwp' ) + '</span>';
var fmwp_no_replies_locked_template = '<span class="fmwp-topic-no-replies">' + wp.i18n.__( 'No one has replied to this topic.', 'forumwp' ) + '</span>';

jQuery( document ).ready( function($) {

	$(window).on('resize', function() {

		var newWidth = $fluidEl.width();
		$allVideos.each(function() {

			var $el = $(this);
			$el
				.width(newWidth)
				.height(newWidth * $el.attr('data-aspectRatio'));

		});

	});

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


	$( document.body ).on( 'change', '.fmwp-topic-sort', function(e) {
		e.preventDefault();

		var wrapper = $(this).parents('.fmwp-topic-content').find('.fmwp-topic-wrapper');
		var order = $(this).val();

		fmwp_get_replies( wrapper, {
			page: 1,
			order: order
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

					embed_responsive();

					obj.addClass('fmwp-replies-loaded');
				},
				error: function( data ) {
					console.log( data );
					$(this).fmwp_notice({
						message: data,
						type: 'error'
					});
				}
			});
		}
	});


	$( document ).on( 'fmwp_dropdown_render', function(e, data) {
		/*if ( data.element === '.fmwp-reply-top-actions-dropdown' && data.trigger === 'click' ) {

			if ( data.obj.closest( '.fmwp-reply-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-report-reply').hide();
				data.dropdown_layout.find('.fmwp-unreport-reply').hide();
			} else if ( data.obj.closest( '.fmwp-reply-row' ).data('is_author') ) {
				data.dropdown_layout.find('.fmwp-report-reply').hide();
				data.dropdown_layout.find('.fmwp-unreport-reply').hide();
			} else {
				if ( data.obj.closest( '.fmwp-reply-row' ).data('reported') ) {
					data.dropdown_layout.find('.fmwp-report-reply').hide();

					if ( data.obj.closest( '.fmwp-reply-row' ).data('unreport') ) {
						data.dropdown_layout.find('.fmwp-unreport-reply').show();
					} else {
						data.dropdown_layout.find('.fmwp-unreport-reply').hide();
					}

				} else {
					data.dropdown_layout.find('.fmwp-report-reply').show();
					data.dropdown_layout.find('.fmwp-unreport-reply').hide();
				}

				//for admin if reply reported
				if ( data.dropdown_layout.find('.fmwp-trash-reply').length > 0 ) {
					if ( data.obj.closest( '.fmwp-reply-row' ).hasClass('fmwp-reply-reported') ) {
						data.dropdown_layout.find('.fmwp-report-reply').hide();
					}
				}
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

			if ( data.obj.closest( '.fmwp-reply-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-edit-reply').hide();
			} else {
				if ( data.obj.closest( '.fmwp-reply-row' ).data('editable') ) {
					data.dropdown_layout.find('.fmwp-edit-reply').show();
				} else {
					data.dropdown_layout.find('.fmwp-edit-reply').hide();
				}
			}

			if ( data.obj.closest( '.fmwp-reply-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-mark-spam-reply').hide();
			} else if ( data.obj.closest( '.fmwp-reply-row' ).data('is_author') ) {
				data.dropdown_layout.find('.fmwp-mark-spam-reply').hide();
			} else {
				if ( data.obj.closest( '.fmwp-reply-row' ).data('spam') ) {
					data.dropdown_layout.find('.fmwp-mark-spam-reply').hide();
				} else {
					data.dropdown_layout.find('.fmwp-mark-spam-reply').show();
				}
			}

		} else */if ( data.element === '.fmwp-topic-top-actions-dropdown' && data.trigger === 'click' ) {

			if ( data.obj.closest( '.fmwp-topic-base' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-report-topic').hide();
				data.dropdown_layout.find('.fmwp-unreport-topic').hide();
			} else if ( data.obj.closest( '.fmwp-topic-base' ).data('is_author') ) {
				data.dropdown_layout.find('.fmwp-report-topic').hide();
				data.dropdown_layout.find('.fmwp-unreport-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-base' ).data('reported') ) {
					data.dropdown_layout.find('.fmwp-report-topic').hide();
					data.dropdown_layout.find('.fmwp-unreport-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-report-topic').show();
					data.dropdown_layout.find('.fmwp-unreport-topic').hide();
				}

				//for admin if topic reported
				if ( data.dropdown_layout.find('.fmwp-trash-topic').length > 0 ) {
					if ( data.obj.closest( '.fmwp-topic-base' ).hasClass('fmwp-topic-reported') ) {
						data.dropdown_layout.find('.fmwp-report-topic').hide();
					}
				}
			}

			if ( data.obj.closest( '.fmwp-topic-base' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-trash-topic').hide();
				data.dropdown_layout.find('.fmwp-restore-topic').show();
				data.dropdown_layout.find('.fmwp-remove-topic').show();
			} else {
				data.dropdown_layout.find('.fmwp-trash-topic').show();
				data.dropdown_layout.find('.fmwp-restore-topic').hide();
				data.dropdown_layout.find('.fmwp-remove-topic').hide();
			}

			if ( data.obj.closest( '.fmwp-topic-base' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-mark-spam-topic').hide();
			} else if ( data.obj.closest( '.fmwp-topic-base' ).data('is_author') ) {
				data.dropdown_layout.find('.fmwp-mark-spam-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-base' ).data('spam') ) {
					data.dropdown_layout.find('.fmwp-mark-spam-topic').hide();
				} else {
					data.dropdown_layout.find('.fmwp-mark-spam-topic').show();
				}
			}

			if ( data.obj.closest( '.fmwp-topic-base' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-pin-topic').hide();
				data.dropdown_layout.find('.fmwp-unpin-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-base' ).data('pinned') ) {
					data.dropdown_layout.find('.fmwp-pin-topic').hide();
					data.dropdown_layout.find('.fmwp-unpin-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-pin-topic').show();
					data.dropdown_layout.find('.fmwp-unpin-topic').hide();
				}
			}

			if ( data.obj.closest( '.fmwp-topic-base' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-lock-topic').hide();
				data.dropdown_layout.find('.fmwp-unlock-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-base' ).data('locked') ) {
					data.dropdown_layout.find('.fmwp-lock-topic').hide();
					data.dropdown_layout.find('.fmwp-unlock-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-lock-topic').show();
					data.dropdown_layout.find('.fmwp-unlock-topic').hide();
				}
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
			nonce: fmwp_front_data.nonce
		},
		success: function( data ) {
			if ( ! data.length ) {
				obj.find( '.fmwp-load-more' ).remove();
				if ( args.page === 1 ) {
					obj.html( fmwp_no_replies_template );
				}
			} else {
				var template = wp.template( 'fmwp-replies-list' );
				var template_content = template({
					replies: data
				});

				obj.data( 'order', args.order );

				obj.find( '.fmwp-load-more' ).remove();
				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_replies_page = parseInt( args.page ) + 1;
			}
            embed_responsive();
			fmwp_replies_loading = false;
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



function embed_responsive() {
	$allVideos = jQuery("iframe[src*='//player.vimeo.com'], iframe[src*='//www.youtube.com'], object, embed");
	$fluidEl = jQuery(".fmwp-reply-content");

	$allVideos.each(function() {

		jQuery(this)
		// jQuery .data does not work on object/embed elements
			.attr('data-aspectRatio', this.height / this.width)
			.removeAttr('height')
			.removeAttr('width');

	});

	jQuery(window).trigger('resize');
}