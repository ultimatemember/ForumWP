import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, ToggleControl, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';

registerBlockType('fmwp-block/fmwp-forum-categories', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { search } = attributes;

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_forum_categories';
			shortcode += ` search="${search ? 1 : 0}"`;
			shortcode += ']';
			return shortcode;
		}, [search]);

		const onToggleSearch = useCallback(value => setAttributes({ search: value }), [setAttributes]);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-forum-categories" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Forum Categories Settings', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Enable Search?', 'forumwp')}
							checked={search}
							onChange={onToggleSearch}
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
			.find('.fmwp-archive-forum-categories-wrapper')
			.each(function () {
				jQuery('.fmwp-archive-forum-categories-wrapper').each( function() {
					fmwp_get_forum_categories( jQuery(this).find('.fmwp-forum-categories-wrapper'), {
						page: 1
					});
				});
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction('fmwp_forum_categories_load_finish', 'fmwp_forum_categories_load_finish_block', () => {
	const wrapper = document.querySelector('.fmwp-forum-categories-wrapper');

	if (wrapper) {
		wrapper.addEventListener('click', (event) => {
			if (event.target !== wrapper) {
				event.preventDefault();
				event.stopPropagation();
			}
		});
	}
});