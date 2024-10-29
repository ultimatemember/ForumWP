import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, ToggleControl, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';
import { useSelect } from '@wordpress/data';

registerBlockType('fmwp-block/fmwp-forums-list', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { search, with_sub, category, order } = attributes;

		const categories = useSelect(select => {
			const { getEntityRecords } = select('core');
			return getEntityRecords('taxonomy', 'fmwp_forum_category') || [];
		}, []);

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_forums';
			shortcode += ` search="${search ? 1 : 0}"`;
			shortcode += ` with_sub="${with_sub ? 1 : 0}"`;
			if (category) shortcode += ` category="${category}"`;
			shortcode += ` order="${order || FMWP().options().get('default_forums_order')}"`;
			shortcode += ']';
			return shortcode;
		}, [search, with_sub, category, order]);

		const onToggleSearch = useCallback(value => setAttributes({ search: value }), [setAttributes]);
		const onToggleWithSub = useCallback(value => setAttributes({ with_sub: value }), [setAttributes]);
		const onCategoryChange = useCallback(value => setAttributes({ category: value }), [setAttributes]);
		const onOrderChange = useCallback(value => setAttributes({ order: value }), [setAttributes]);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-forums-list" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Forum Filter Settings', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Enable Search?', 'forumwp')}
							checked={search}
							onChange={onToggleSearch}
						/>
						<ToggleControl
							label={wp.i18n.__('Include Subcategories?', 'forumwp')}
							checked={with_sub}
							onChange={onToggleWithSub}
						/>
						<SelectControl
							label={wp.i18n.__('Category', 'forumwp')}
							value={category}
							options={[
								{ label: wp.i18n.__('Select a Category', 'forumwp'), value: '' },
								...categories.map(cat => ({ label: cat.name, value: cat.id })),
							]}
							onChange={onCategoryChange}
						/>
						<SelectControl
							label={wp.i18n.__('Order', 'forumwp')}
							value={order || FMWP().options().get('default_forums_order')}
							options={[
								{ value: 'date_desc', label: wp.i18n.__('Newest to Oldest', 'forumwp') },
								{ value: 'date_asc', label: wp.i18n.__('Oldest to Newest', 'forumwp') },
								{ value: 'order_desc', label: wp.i18n.__('Most Priority', 'forumwp') },
								{ value: 'order_asc', label: wp.i18n.__('Lower Priority', 'forumwp') }
							]}
							onChange={onOrderChange}
						/>
					</PanelBody>
				</InspectorControls>
			</div>
		);
	},

	save: () => null
});

jQuery(window).on('load', function () {
	const observer = new MutationObserver((mutations) => {
		mutations.forEach((mutation) => {
			jQuery(mutation.addedNodes)
			.find('.fmwp-archive-forums-wrapper')
			.each(function () {
				jQuery('.fmwp-archive-forums-wrapper').each( function() {
					var order = jQuery(this).parents('.fmwp-archive-forums-wrapper').data('order');
					fmwp_get_forums( jQuery(this).find('.fmwp-forums-wrapper'), {
						page: 1,
						order: order,
					});
				});
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction('fmwp_forums_load_finish', 'fmwp_forums_load_finish_block', () => {
	const wrapper = document.querySelector('.fmwp-archive-forums-wrapper');

	if (wrapper) {
		wrapper.addEventListener('click', (event) => {
			if (event.target !== wrapper) {
				event.preventDefault();
				event.stopPropagation();
			}
		});
	}
});