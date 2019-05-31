jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '.fmwp-post-popup-action-fullsize', function() {
		var popup = $(this).parents( '.fmwp-post-popup-wrapper' );
		if ( popup.hasClass( 'fmwp-fullsize' ) ) {
			popup.removeClass( 'fmwp-fullsize' );
		} else {
			popup.addClass( 'fmwp-fullsize' );
		}
	});


	$(window).on( 'resize', function() {
		fmwp_resize_popup();
	}).on( 'load', fmwp_resize_popup() );

});

function fmwp_resize_popup() {
    var obj = [
        'reply',
        'topic',
        'forum'
    ];

    jQuery.each( obj, function( item ) {
        if ( ! jQuery('#fmwp-' + obj[ item ] + '-popup-editor').length ) {
            return;
        }
        var height = jQuery('#fmwp-' + obj[ item ] + '-popup-editor').outerHeight();

        height = height - jQuery('#fmwp-' + obj[ item ] + '-popup-editor').find( '.mce-statusbar' ).outerHeight() - jQuery('#fmwp-' + obj[ item ] + '-popup-editor').find( '.mce-top-part' ).outerHeight() - 1;
        jQuery('#fmwp' + obj[ item ] + 'content_ifr').css( 'height', height + 'px' );
    });
}