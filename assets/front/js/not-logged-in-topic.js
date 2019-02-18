jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '.fmwp-login-to-action', function() {
		$('#fmwp-popup-overlay').show();
		$('#fmwp-login-popup-wrapper').show();

		fmwp_popup_resize();
	});

});