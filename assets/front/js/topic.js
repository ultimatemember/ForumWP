var fmwp_replies_page = 2;
var fmwp_replies_loading = false;


jQuery( document ).ready( function($) {

	$('.fmwp-topics-wrapper').each( function() {
		fmwp_get_replies( $(this), {
			page: 1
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

			var load_block = $('.fmwp-topics-wrapper .fmwp-load-more');
			if ( load_block.length ) {
				setTimeout( scrollHandling.reallow, scrollHandling.delay );

				var offset = load_block.offset().top - $( window ).scrollTop();
				if ( 1000 > offset ) {
					fmwp_get_replies( $('.fmwp-topics-wrapper'), {
						page: fmwp_replies_page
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

	$( document.body ).on( 'click', '#fmwp-create-reply-submit', function(e) {
		e.preventDefault();

		var serialize_data = $(this).parents( 'form' ).serializeArray();

		var data = {};
		$.each( serialize_data, function( i ) {
			data[ serialize_data[ i ].name ] = serialize_data[ i ].value;
		});

		wp.ajax.send( 'fmwp_create_reply', {
			data: data,
			success: function( data ) {

			},
			error: function( data ) {
				console.log( data );
			}
		});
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
			nonce: fmwp_front_data.nonce
		},
		success: function( data ) {
			if ( ! data.length ) {
				obj.find( '.fmwp-load-more' ).remove();
			} else {
				var template = wp.template( 'fmwp-replies-list' );
				var template_content = template({
					topics: data
				});

				obj.find( '.fmwp-load-more' ).remove();
				obj.append( template_content + '<span class="fmwp-load-more"></span>' );

				fmwp_replies_page = parseInt( args.page ) + 1;
			}

			fmwp_replies_loading = false;
		},
		error: function( data ) {
			console.log( data );
		}
	});
}