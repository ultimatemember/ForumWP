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
			if ( load_block.length ) {
				setTimeout( scrollHandling.reallow, scrollHandling.delay );

				var offset = load_block.offset().top - $( window ).scrollTop();
				if ( 1000 > offset ) {
					fmwp_get_topics( $('.fmwp-topics-wrapper'), {
						page: fmwp_topics_page,
						order: $('.fmwp-topics-wrapper').data('order')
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

		fmwp_get_topics( wrapper, {
			page: 1,
			order: order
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