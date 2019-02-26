jQuery( document ).ready( function($) {

	$('.fmwp-tip-n').tipsy({gravity: 'n', opacity: 1, live: 'a.live', offset: 3 });
	$('.fmwp-tip-w').tipsy({gravity: 'w', opacity: 1, live: 'a.live', offset: 3 });
	$('.fmwp-tip-e').tipsy({gravity: 'e', opacity: 1, live: 'a.live', offset: 3 });
	$('.fmwp-tip-s').tipsy({gravity: 's', opacity: 1, live: 'a.live', offset: 3 });


	$(document.body).on( 'click', '#fmwp-popup-overlay', function() {
		$('.fmwp-popup').hide();
		$(this).hide();
	});

	$(document.body).on( 'click', '.fmwp-popup-close', function() {
		$('#fmwp-popup-overlay').hide();
		$(this).parents('.fmwp-popup').hide();
	});

	$(window).on( 'resize', function() {
		fmwp_popup_resize( false );
	});

});

function fmwp_popup_resize( animation ) {

	var w = window.innerWidth
		|| document.documentElement.clientWidth
		|| document.body.clientWidth;

	var h = window.innerHeight
		|| document.documentElement.clientHeight
		|| document.body.clientHeight;

	var popup = jQuery('.fmwp-popup:visible');

	if ( popup.length ) {

		if ( animation ) {
			popup.animate({
				'left': ( w - popup.width() ) / 2 + 'px',
				'top': ( h - popup.height() ) / 2 + 'px'
			}, 300);
		} else {
			popup.css({
				'left': ( w - popup.width() ) / 2 + 'px',
				'top': ( h - popup.height() ) / 2 + 'px'
			});
		}

		/*popup.css({
			'left': ( w - popup.width() ) / 2 + 'px',
			'top': ( h - popup.height() ) / 2 + 'px'
		});*/

		/*popup.removeClass('uimob340');
		popup.removeClass('uimob500');

		if ( w <= 340 ) {

			popup.addClass('uimob340');
			popup.animate({ 'bottom' : 0 }, 300);

		} else if ( w <= 500 ) {

			popup.addClass('uimob500');
			popup.animate({ 'bottom' : 0 }, 300);

		} else if ( w <= 800 ) {

			var half_gap = ( h - popup.innerHeight() ) / 2 + 'px';
			popup.animate({ 'bottom' : half_gap }, 300);

		} else if ( w <= 960 ) {

			var half_gap = ( h - popup.innerHeight() ) / 2 + 'px';
			popup.animate({ 'bottom' : half_gap }, 300);

		} else if ( w > 960 ) {

			var half_gap = ( h - popup.innerHeight() ) / 2 + 'px';
			popup.animate({ 'bottom' : half_gap }, 300);

		}*/

	}

}