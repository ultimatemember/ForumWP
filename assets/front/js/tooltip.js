jQuery( document ).ready( function() {
	var offsetfromcursorY = 10;
	var body = jQuery('body');

	var hidetimeout;
	var hidetimeout2;
	var tooltip;

	body.append( '<div id="fmwp-user-card-tooltip" class="fmwp-tooltip"></div>' );

	/**
	 * Sanitize an HTML string and return a DocumentFragment that is safe to insert into the live DOM.
	 *
	 * The markup is parsed into an inert document (created via document.implementation), so no
	 * resources are loaded and no event handlers fire during parsing. Only allow-listed elements and
	 * attributes are then imported into the live document.
	 *
	 * @param {string} html
	 * @returns {DocumentFragment}
	 */
	function fmwp_sanitizeHTML( html ) {
		var allowed  = ( 'undefined' !== typeof fmwp_front_data && fmwp_front_data.allowed_html ) ? fmwp_front_data.allowed_html : {};
		var fragment = document.createDocumentFragment();

		if ( 'string' !== typeof html || '' === html ) {
			return fragment;
		}

		// Elements that are dropped together with their content.
		var dropWithContent = [ 'script', 'noscript', 'template', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'base', 'meta' ];
		// Attributes that may contain URLs.
		var urlAttributes = [ 'href', 'src', 'action', 'formaction', 'xlink:href', 'srcset', 'data', 'poster', 'background' ];

		var inertDoc = document.implementation.createHTMLDocument( '' );
		inertDoc.body.innerHTML = html;

		function isSafeUrl( value ) {
			// Remove whitespace and control characters that browsers ignore inside URL schemes.
			var normalized = String( value ).replace( /[\u0000- \u007F-\u009F]/g, '' ).toLowerCase();
			return ! /^(javascript|vbscript|data):/.test( normalized );
		}

		function cleanNode( node ) {
			if ( 3 === node.nodeType ) { // Text node.
				return document.createTextNode( node.nodeValue );
			}

			if ( 1 !== node.nodeType ) { // Comments, processing instructions, etc.
				return null;
			}

			var tag = node.nodeName.toLowerCase();
			var i;

			if ( -1 !== dropWithContent.indexOf( tag ) ) {
				return null;
			}

			var children = document.createDocumentFragment();
			for ( i = 0; i < node.childNodes.length; i++ ) {
				var cleanChild = cleanNode( node.childNodes[ i ] );
				if ( cleanChild ) {
					children.appendChild( cleanChild );
				}
			}

			// Not allowed tag: keep only its (sanitized) contents.
			if ( ! Object.prototype.hasOwnProperty.call( allowed, tag ) || ! allowed[ tag ] ) {
				return children;
			}

			var el;
			if ( 'http://www.w3.org/2000/svg' === node.namespaceURI ) {
				el = document.createElementNS( node.namespaceURI, node.nodeName );
			} else {
				el = document.createElement( tag );
			}

			var allowedAttrs = allowed[ tag ];
			for ( i = 0; i < node.attributes.length; i++ ) {
				var attrName  = node.attributes[ i ].name.toLowerCase();
				var attrValue = node.attributes[ i ].value;

				if ( 0 === attrName.indexOf( 'on' ) ) {
					continue; // Never allow inline event handlers.
				}
				if ( 'object' !== typeof allowedAttrs || ! Object.prototype.hasOwnProperty.call( allowedAttrs, attrName ) || ! allowedAttrs[ attrName ] ) {
					continue;
				}
				if ( -1 !== urlAttributes.indexOf( attrName ) && ! isSafeUrl( attrValue ) ) {
					continue;
				}

				try {
					el.setAttribute( node.attributes[ i ].name, attrValue );
				} catch ( e ) {
					// Invalid attribute name - skip it.
				}
			}

			el.appendChild( children );
			return el;
		}

		for ( var n = 0; n < inertDoc.body.childNodes.length; n++ ) {
			var cleaned = cleanNode( inertDoc.body.childNodes[ n ] );
			if ( cleaned ) {
				fragment.appendChild( cleaned );
			}
		}

		return fragment;
	}

	jQuery( document.body ).on('mousemove', "[data-fmwp_tooltip]", function( eventObject ) {
		var tipobj = jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) );

		$data_tooltip = jQuery(this).attr( "data-fmwp_tooltip" );

		var winheight = jQuery(window).innerHeight() - 20;

		var coord = this.getBoundingClientRect();

		if ( ! tipobj.is(':visible') ) {
			tooltip = jQuery('<div>').append( tipobj.clone() );
			tipobj.replaceWith('<div id="fmwp_tooltip_placeholder"></div>');

			jQuery('body').append( tooltip.html() )
				.find( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) ).empty().append( fmwp_sanitizeHTML( $data_tooltip ) );

			var css = {};

			css.left = parseInt( coord.left );

			var tooltip_height = jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) ).outerHeight()*1;

			if ( coord.y + tooltip_height + offsetfromcursorY < winheight ) {
				css.top = parseInt( coord.height ) + offsetfromcursorY + parseInt( coord.top );
				css.bottom = 'auto';
			} else {
				css.top = 'auto';
				css.bottom = parseInt( coord.height ) + offsetfromcursorY + winheight - parseInt( coord.top ) - 20;
			}

			jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) ).css( css ).show();
		}

		clearTimeout( hidetimeout );
		clearTimeout( hidetimeout2 );
	}).on('mouseout', "[data-fmwp_tooltip]", function() {
		var tipobj = jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) );

		hidetimeout = setTimeout( function() {
			tipobj.remove();
			jQuery('#fmwp_tooltip_placeholder').replaceWith( jQuery( tooltip ).html() );
		}, 100 );
	});


	jQuery( document.body ).on('mousemove', "#fmwp-user-card-tooltip", function() {
		clearTimeout( hidetimeout );
		clearTimeout( hidetimeout2 );
	}).on('mouseout', "#fmwp-user-card-tooltip", function() {
		var tipobj = jQuery( "#fmwp-user-card-tooltip" );

		hidetimeout2 = setTimeout( function() {
			tipobj.remove();
			jQuery('#fmwp_tooltip_placeholder').replaceWith( jQuery( tooltip ).html() );
		}, 100 );
	});




	/*jQuery( document.body ).on('click', "[data-fmwp_tooltip]", function( eventObject ) {
		eventObject.preventDefault();

		var tipobj = jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) );

		$data_tooltip = jQuery(this).attr( "data-fmwp_tooltip" );

		var winheight = jQuery(window).innerHeight() - 20;

		var coord = this.getBoundingClientRect();

		if ( ! tipobj.is(':visible') ) {
			tooltip = jQuery('<div>').append( tipobj.clone() );
			tipobj.replaceWith('<div id="fmwp_tooltip_placeholder"></div>');

			jQuery('body').append( tooltip.html() )
				.find( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) ).html( $data_tooltip );

			var css = {};

			css.left = parseInt( coord.left );

			var tooltip_height = jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) ).outerHeight()*1;

			if ( coord.y + tooltip_height + offsetfromcursorY < winheight ) {
				css.top = parseInt( coord.height ) + offsetfromcursorY + parseInt( coord.top );
				css.bottom = 'auto';
			} else {
				css.top = 'auto';
				css.bottom = parseInt( coord.height ) + offsetfromcursorY + winheight - parseInt( coord.top ) - 20;
			}

			jQuery( "#" + jQuery(this).data( 'fmwp_tooltip_id' ) ).css( css ).show();
		}

		clearTimeout( hidetimeout );
		clearTimeout( hidetimeout2 );
	});*/
});
