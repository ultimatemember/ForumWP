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

		fmwp_responsive();
	});

	$( window ).on( 'load',function() {
		fmwp_responsive();
	});
});


/**
 *
 * @param animation
 */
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
	}

}


//important order by ASC
var fmwp_resolutions = {
	xs: 320,
	s:  576,
	m:  768,
	l:  992,
	xl: 1024
};


/**
 *
 * @param number
 * @returns {*}
 */
function fmwp_get_size( number ) {
	for ( var key in fmwp_resolutions ) {
		if ( fmwp_resolutions.hasOwnProperty( key ) && fmwp_resolutions[ key ] === number ) {
			return key;
		}
	}

	return false;
}


/**
 *
 */
function fmwp_responsive() {

	var $resolutions = Object.values( fmwp_resolutions );
	$resolutions.sort( function(a, b){ return b-a; });

	jQuery('.fmwp').each( function() {
		var obj = jQuery(this);
		var element_width = obj.outerWidth();

		jQuery.each( $resolutions, function( index ) {
			var $class = fmwp_get_size( $resolutions[ index ] );
			obj.removeClass('fmwp-ui-' + $class );
		});

		jQuery.each( $resolutions, function( index ) {
			if ( element_width > $resolutions[ index ] ) {
				var $class = fmwp_get_size( $resolutions[ index ] );
				obj.addClass('fmwp-ui-' + $class );
				return false;
			}
		});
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
        onSelect: function() {},
        resultsClass: 'fmwp-ac-results',
        selectClass: 'fmwp-ac-over',
        matchClass: 'fmwp-ac-match'
    });
}


/**
 * Init tags suggestions
 * @param obj
 */
function fmwp_init_categories_suggest( obj ) {
    obj.suggest( wp.ajax.settings.url + "?action=ajax-tag-search&tax=fmwp_forum_category", {
        multiple: true,
        multipleSep: ",",
        onSelect: function() {},
        resultsClass: 'fmwp-ac-results',
        selectClass: 'fmwp-ac-over',
        matchClass: 'fmwp-ac-match'
    });
}


/**
 * Rebuild dropdown actions for post row in templates
 *
 * @param data
 * @param obj
 */
function fmwp_rebuild_dropdown( data, obj ) {
    var dropdown_html = '';
    jQuery.each( data.dropdown_actions, function( key ) {
        dropdown_html += '<li><a href="javascript:void(0);" class="' + key + '">' + data.dropdown_actions[ key ] + '</a></li>';
    });
    obj.parents('.fmwp-dropdown ul').html( dropdown_html );
}