if ( typeof forumwp === 'undefined' )
	var forumwp = {};

forumwp.Dropdown = function (i, element) {
	var self = this;

	self.$menu = typeof element === 'object' ? jQuery(element) : typeof i === 'object' ? jQuery(i).first() : jQuery(this);

	self.data = self.$menu.data();

	self.$element = self.$menu.closest( self.data.element );

	self.hideAll = function () {
		jQuery('body > div.fmwp-dropdown').remove();
		jQuery('.fmwp-dropdown-shown').removeClass('fmwp-dropdown-shown').data('fmwp-dropdown-show', false);
	};

	self.hide = function () {
		self.$dropdown.remove();
		self.$element.removeClass('fmwp-dropdown-shown').data('fmwp-dropdown-show', false);
	}

	self.show = function () {
		self.hideAll();

		/* add dropdown into the <body> */
		self.$menu = self.$element.find('.fmwp-dropdown');
		self.$dropdown = self.$menu.clone();
		self.$dropdown.data('$element', self.$element); /* link dropdown with the element */
		self.$dropdown.on('click', 'li a', self.itemHandler); /* add handler for menu items */
		jQuery(document.body).append(self.$dropdown);

		self.$element.trigger('fmwp_dropdown_render', {
			dropdown_layout: self.$dropdown,
			trigger: self.data.trigger,
			element: self.data.elemen,
			obj: self.$element
		});

		/* set styles and show */
		self.$dropdown.css(self.getPosition()).show();

		self.$element.data('fmwp-dropdown-show', true).addClass('fmwp-dropdown-shown');
	};

	self.getPosition = function () {
		var offset = self.$element.offset(),
						rect = self.$element.get(0).getBoundingClientRect(),
						height = self.$dropdown.innerHeight() || 150,
						width = self.data.width || 150,
						place = '';

		var css = {
			position: 'absolute',
			width: width + 'px'
		};

		/* vertical position */
		if ( window.innerHeight - rect.bottom > height ) {
			css.top = offset.top + rect.height + 'px';
			place += 'bottom';
		} else {
			place += 'top';
			css.top = offset.top - height + 'px';
		}

		/* horisontal position */
		if ( window.innerWidth - offset.left > width ) {
			css.left = offset.left + 'px';
			place += '-right';
		} else {
			css.left = offset.left + rect.width - width + 'px';
			place += '-left';
		}

		/* border */
		switch ( place ) {
			case 'bottom-right':
				css.borderTopLeftRadius = '0px';
				break;
			case 'bottom-left':
				css.borderTopRightRadius = '0px';
				break;
			case 'top-right':
				css.borderBottomLeftRadius = '0px';
				break;
			case 'top-left':
				css.borderBottomRightRadius = '0px';
				break;
		}

		return css;
	};

	self.itemHandler = function (e) {
		e.stopPropagation();

		/* trigger 'click' in the original menu */
		var attrClass = jQuery(e.currentTarget).attr('class');
		self.$menu.find('li a[class="' + attrClass + '"]').trigger('click');

		/* trigger 'click' in the <body> */
		jQuery(document.body).trigger('click');

		/* hide dropdown */
		self.hide();
	};

	self.triggerHandler = function (e) {
		e.stopPropagation();

		self.$element = jQuery(e.currentTarget);

		if ( self.$element.data('fmwp-dropdown-show') ) {
			self.hide();
		} else {
			self.show();
		}
	};

	jQuery(document.body).on(self.data.trigger, self.data.element, self.triggerHandler);

	return self;
};


jQuery(document).ready(function ($) {
	$('.fmwp-dropdown').each(forumwp.Dropdown);
});