jQuery( document ).ready( function() {
	jQuery(document.body).on( 'click', '.fmwp-admin-notice.is-dismissible .notice-dismiss', function() {
		var notice_key = jQuery(this).parents('.um-admin-notice').data('key');

		wp.ajax.send( 'fmwp_dismiss_notice', {
			data: {
				key: notice_key,
				nonce: um_admin_scripts.nonce
			},
			success: function( data ) {
				return true;
			},
			error: function( data ) {
				return false;
			}
		});
	});
});