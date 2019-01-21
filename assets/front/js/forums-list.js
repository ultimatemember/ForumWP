var fmwp_forums_page = 2;
var fmwp_forums_loading = false;


jQuery( document ).ready( function($) {
	fmwp_get_forums({
		page: 1
	});

	$( window ).scroll( function() {
		var scrollHandling = {
			allow: true,
			reallow: function() {
				scrollHandling.allow = true;
			},
			delay: 400 //(milliseconds) adjust to the highest acceptable value
		};

		if( ! fmwp_forums_loading && scrollHandling.allow ) {
			scrollHandling.allow = false;

			var load_block = $('.fmwp-forums-wrapper .fmwp-load-more');
			if ( load_block.length ) {
				setTimeout( scrollHandling.reallow, scrollHandling.delay );

				var offset = load_block.offset().top - $( window ).scrollTop();
				if ( 1000 > offset ) {
					fmwp_get_forums({
						page: fmwp_forums_page
					});
				}
			}
		}
	});
});


/**
 * Function for loading forums
 *
 * @param args
 */
function fmwp_get_forums( args ) {
	fmwp_forums_loading = true;

	wp.ajax.send( 'fmwp_get_forums', {
		data: {
			page: args.page,
			nonce: fmwp_front_data.nonce
		},
		success: function( data ) {
			if ( ! data.length ) {
				jQuery( '.fmwp-forums-wrapper .fmwp-load-more' ).remove();
			} else {
				var template = wp.template( 'fmwp-forums-list' );
				var template_content = template({
					forums: data
				});

				jQuery( '.fmwp-forums-wrapper .fmwp-load-more' ).remove();
				jQuery( '.fmwp-forums-wrapper' ).append( template_content + '<span class="fmwp-load-more"></span>' );

				fmwp_forums_page = parseInt( args.page ) + 1;
			}

			fmwp_forums_loading = false;
		},
		error: function( data ) {
			console.log( data );
		}
	});
}