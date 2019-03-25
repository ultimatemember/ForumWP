var fmwp_topics_page = 2;
var fmwp_topics_loading = false;

var fmwp_no_topics_template = '<span class="fmwp-forum-no-topics">' + wp.i18n.__( 'No one has created the topic in this forum. Be the first and <a href="javascript:void(0);" class="fmwp-create-topic fmwp-login-to-action">create a topic</a>.', 'forumwp' ) + '</span>';

jQuery( document ).ready( function($) {

	$('.fmwp-topics-wrapper').each( function() {
		fmwp_get_topics( $(this), {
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

		if( ! fmwp_topics_loading && scrollHandling.allow ) {
			scrollHandling.allow = false;

			var load_block = $('.fmwp-topics-wrapper .fmwp-load-more');
			var search_line = $('.fmwp-topics-wrapper').parents('.fmwp-forum-content').siblings('.fmwp-forum-head').data( 'fmwp_search' );
			if ( load_block.length ) {
				setTimeout( scrollHandling.reallow, scrollHandling.delay );

				var offset = load_block.offset().top - $( window ).scrollTop();
				if ( 1000 > offset ) {
					fmwp_get_topics( $('.fmwp-topics-wrapper'), {
						page: fmwp_topics_page,
						order: $('.fmwp-topics-wrapper').data('order'),
						search: search_line
					});
				}
			}
		}
	});


	$( document.body ).on( 'change', '.fmwp-forum-sort', function(e) {
		e.preventDefault();

		var forum_id = $(this).parents('.fmwp-forum-head').data('fmwp_forum_id');
		var wrapper = $('.fmwp-topics-wrapper[data-fmwp_forum_id="' + forum_id + '"]');
		var order = $(this).val();
		var search_line = wrapper.parents('.fmwp-forum-content').siblings('.fmwp-forum-head').data( 'fmwp_search' );

		fmwp_get_topics( wrapper, {
			page: 1,
			order: order,
			search: search_line
		});
	});


	$( document.body ).on( 'click', '.fmwp-search-topic', function(e) {
		e.preventDefault();

		var search_line = $(this).siblings('.fmwp-forum-search-line').val();
		var search_data = $(this).parents('.fmwp-forum-head').data( 'fmwp_search' );
		if ( typeof search_data == 'undefined' && search_line === '' || search_data === search_line ) {
			return false;
		}

		$(this).parents('.fmwp-forum-head').data( 'fmwp_search', search_line );

		var forum_id = $(this).parents('.fmwp-forum-head').data('fmwp_forum_id');
		var wrapper = $('.fmwp-topics-wrapper[data-fmwp_forum_id="' + forum_id + '"]');
		var order = $(this).parents('.fmwp-forum-head').find('.fmwp-forum-sort').val();

		fmwp_get_topics( wrapper, {
			page: 1,
			order: order,
			search: search_line
		});
	});


	$( document.body ).on( 'keypress', '.fmwp-forum-search-line', function(e) {
		if ( e.which === 13 ) {
			$(this).siblings('.fmwp-search-topic').trigger('click');
		}
	});


	/*$( document ).on( 'fmwp_dropdown_render', function(e, data) {
		if ( data.element === '.fmwp-topic-actions-dropdown' && data.trigger === 'click' ) {

			if ( data.obj.closest( '.fmwp-topic-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-report-topic').hide();
				data.dropdown_layout.find('.fmwp-unreport-topic').hide();
			} else if ( data.obj.closest( '.fmwp-topic-row' ).data('is_author') ) {
				data.dropdown_layout.find('.fmwp-report-topic').hide();
				data.dropdown_layout.find('.fmwp-unreport-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-row' ).data('reported') ) {
					data.dropdown_layout.find('.fmwp-report-topic').hide();
					data.dropdown_layout.find('.fmwp-unreport-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-report-topic').show();
					data.dropdown_layout.find('.fmwp-unreport-topic').hide();
				}

				//for admin if topic reported
				if ( data.dropdown_layout.find('.fmwp-trash-topic').length > 0 ) {
					if ( data.obj.closest( '.fmwp-topic-row' ).hasClass('fmwp-topic-reported') ) {
						data.dropdown_layout.find('.fmwp-report-topic').hide();
					}
				}
			}

			if ( data.obj.closest( '.fmwp-topic-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-trash-topic').hide();
				data.dropdown_layout.find('.fmwp-restore-topic').show();
				data.dropdown_layout.find('.fmwp-remove-topic').show();
			} else {
				data.dropdown_layout.find('.fmwp-trash-topic').show();
				data.dropdown_layout.find('.fmwp-restore-topic').hide();
				data.dropdown_layout.find('.fmwp-remove-topic').hide();
			}


			if ( data.obj.closest( '.fmwp-topic-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-mark-spam-topic').hide();
			} else if ( data.obj.closest( '.fmwp-topic-row' ).data('is_author') ) {
				data.dropdown_layout.find('.fmwp-mark-spam-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-row' ).data('spam') ) {
					data.dropdown_layout.find('.fmwp-mark-spam-topic').hide();
				} else {
					data.dropdown_layout.find('.fmwp-mark-spam-topic').show();
				}
			}

			if ( data.obj.closest( '.fmwp-topic-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-edit-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-row' ).data('editable') ) {
					data.dropdown_layout.find('.fmwp-edit-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-edit-topic').hide();
				}
			}


			if ( data.obj.closest( '.fmwp-topic-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-pin-topic').hide();
				data.dropdown_layout.find('.fmwp-unpin-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-row' ).data('pinned') ) {
					data.dropdown_layout.find('.fmwp-pin-topic').hide();
					data.dropdown_layout.find('.fmwp-unpin-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-pin-topic').show();
					data.dropdown_layout.find('.fmwp-unpin-topic').hide();
				}
			}

			if ( data.obj.closest( '.fmwp-topic-row' ).data('trashed') ) {
				data.dropdown_layout.find('.fmwp-lock-topic').hide();
				data.dropdown_layout.find('.fmwp-unlock-topic').hide();
			} else {
				if ( data.obj.closest( '.fmwp-topic-row' ).data('locked') ) {
					data.dropdown_layout.find('.fmwp-lock-topic').hide();
					data.dropdown_layout.find('.fmwp-unlock-topic').show();
				} else {
					data.dropdown_layout.find('.fmwp-lock-topic').show();
					data.dropdown_layout.find('.fmwp-unlock-topic').hide();
				}
			}
		}
	});*/
});


/**
 * Function for loading topics
 *
 * @param obj
 * @param args
 */
function fmwp_get_topics( obj, args ) {
	fmwp_topics_loading = true;

	var ajax_data = {
		forum_id: obj.data( 'fmwp_forum_id' ),
		page: args.page,
		order: args.order,
		nonce: fmwp_front_data.nonce
	};

	if ( args.search ) {
		ajax_data.search = args.search;
	}

	wp.ajax.send( 'fmwp_get_topics', {
		data: ajax_data,
		success: function( data ) {
			if ( ! data.length ) {
				obj.find( '.fmwp-load-more' ).remove();
				if ( args.page === 1 ) {
					obj.html( fmwp_no_topics_template );
				}
			} else {
				var template = wp.template( 'fmwp-topics-list' );
				var template_content = template({
					topics: data
				});

				obj.data( 'order', args.order );

				obj.find( '.fmwp-load-more' ).remove();
				if ( args.page === 1 ) {
					obj.html( template_content + '<span class="fmwp-load-more"></span>' );
				} else {
					obj.append( template_content + '<span class="fmwp-load-more"></span>' );
				}

				fmwp_topics_page = parseInt( args.page ) + 1;
			}

			fmwp_topics_loading = false;
		},
		error: function( data ) {
			console.log( data );
		}
	});
}


/**
 * Init tags suggestions
 * @param obj
 */
function fmwp_init_tags_suggest( obj ) {
	obj.suggest( wp.ajax.settings.url + "?action=ajax-tag-search&tax=fmwp_topic_tag", {
		multiple: true,
		multipleSep: ",",
		onSelect: function() {
			var value = this.value;
			obj.val( value.substr( 0, value.indexOf( ' ' ) ) );
		},
		resultsClass: 'fmwp-ac-results',
		selectClass: 'fmwp-ac-over',
		matchClass: 'fmwp-ac-match'
	});
}