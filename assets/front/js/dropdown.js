if ( typeof forumwp === 'undefined' )
	var forumwp = {};

/**
 * The constructor of the dropdown object
 * @param   {int|object}        i        The index if called in the "each" loop. The element if called manually.
 * @param   {object|undefined}  element  The element if called in the "each" loop. Empty if called manually.
 * @returns {object}                     The dropdown object
 */
forumwp.Dropdown = function (i, element) {
	var self = this;

	self.$menu = typeof element === 'object' ? jQuery(element) : typeof i === 'object' ? jQuery(i).first() : jQuery(this);

	self.data = self.$menu.data();

	self.$element = self.$menu.closest(self.data.element);

	self.show = function () {
		self.hideAll();

		/* add dropdown into the <body> */
		self.$menu = self.$element.find('.fmwp-dropdown');
		self.$dropdown = self.$menu.clone();
		self.$dropdown.data('$element', self.$element);
		self.$dropdown.on('click', 'li a', self.itemHandler); /* add the handler for menu items */
		jQuery(window).on('resize', self.updatePosition); /* update the position on window resize */
		jQuery(document.body).append(self.$dropdown);

		/* trigger event */
		self.$element.trigger('fmwp_dropdown_render', {
			dropdown_layout: self.$dropdown,
			trigger: self.data.trigger,
			element: self.data.elemen,
			obj: self.$element
		});

		/* set styles and show */
		self.$dropdown.css(self.calculatePosition()).show();
		self.$element.addClass('fmwp-dropdown-shown').data('fmwp-dropdown-show', true);
	};

	self.hide = function () {
		self.$dropdown.remove();
		self.$element.removeClass('fmwp-dropdown-shown').data('fmwp-dropdown-show', false);
	}

	self.hideAll = function () {
		jQuery('body > div.fmwp-dropdown').remove();
		jQuery('.fmwp-dropdown-shown').removeClass('fmwp-dropdown-shown').data('fmwp-dropdown-show', false);
	};

	self.calculatePosition = function () {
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
				css.borderRadius = '0px 5px 5px 5px';
				break;
			case 'bottom-left':
				css.borderRadius = '5px 0px 5px 5px';
				break;
			case 'top-right':
				css.borderRadius = '5px 5px 5px 0px';
				break;
			case 'top-left':
				css.borderRadius = '5px 5px 0px 5px';
				break;
		}

		return css;
	};

	self.updatePosition = function () {
		if ( self.$dropdown.is(':visible') ) {
			self.$dropdown.hide();
			setTimeout(function () { /* we must wait until the browser rebuild the page */
				self.$dropdown.css(self.calculatePosition()).show();
			}, 20);
		}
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


jQuery(document).on('ready', function () {
	jQuery('.fmwp-dropdown').each(forumwp.Dropdown);
});