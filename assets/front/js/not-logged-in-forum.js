jQuery( document ).ready( function($) {

	$( document.body ).on( 'click', '.fmwp-login-to-action', function() {
        $(this).tipsy('hide');
		$('#fmwp-popup-overlay').show();
        $('#fmwp-login-popup-wrapper .fmwp-popup-header').html('').html( $(this).data('fmwp_popup_title') );
		$('#fmwp-login-popup-wrapper').show();

		fmwp_popup_resize();
	});

});