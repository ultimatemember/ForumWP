import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, ToggleControl, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';
import { useSelect } from '@wordpress/data';

registerBlockType('fmwp-block/fmwp-forum', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { show_header, order, id } = attributes;

		// Получение списка постов типа fmwp_forum
		const forums = useSelect(select => {
			const { getEntityRecords } = select('core');
			return getEntityRecords('postType', 'fmwp_forum') || [];
		}, []);

		// Генерация шорткода
		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_forum';
			shortcode += ` show_header="${show_header ? 1 : 0}"`;
			shortcode += ` order="${order || FMWP().options().get('default_topics_order')}"`;
			if (id) shortcode += ` id="${id}"`;
			shortcode += ']';
			return shortcode;
		}, [show_header, order, id]);

		// Обработчики атрибутов
		const onToggleShowHeader = useCallback(value => setAttributes({ show_header: value }), [setAttributes]);
		const onOrderChange = useCallback(value => setAttributes({ order: value }), [setAttributes]);
		const onIdChange = useCallback(value => setAttributes({ id: value }), [setAttributes]);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-forum" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Forum Settings', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Show Header?', 'forumwp')}
							checked={show_header}
							onChange={onToggleShowHeader}
						/>
						<SelectControl
							label={wp.i18n.__('Order', 'forumwp')}
							value={order || FMWP().options().get('default_topics_order')}
							options={[
								{ value: 'date_desc', label: wp.i18n.__('Newest to Oldest', 'forumwp') },
								{ value: 'date_asc', label: wp.i18n.__('Oldest to Newest', 'forumwp') },
								{ value: 'update_desc', label: wp.i18n.__('Recently updated', 'forumwp') },
								{ value: 'views_desc', label: wp.i18n.__('Most views', 'forumwp') },
								{ value: 'replies_desc', label: wp.i18n.__('Most replies', 'forumwp') },
								{ value: 'likes_desc', label: wp.i18n.__('Most likes (Likes module)', 'forumwp') },
								{ value: 'votes_desc', label: wp.i18n.__('Most votes (Votes module)', 'forumwp') }
							]}
							onChange={onOrderChange}
						/>
						<SelectControl
							label={wp.i18n.__('Forum ID', 'forumwp')}
							value={id}
							options={[
								{ label: wp.i18n.__('Select a Forum', 'forumwp'), value: '' },
								...forums.map(forum => ({ label: forum.title.rendered, value: forum.id }))
							]}
							onChange={onIdChange}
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
			.find('.fmwp-forum-wrapper')
			.each(function () {
				jQuery('.fmwp-forum-wrapper').each( function() {
					fmwp_get_topics_for_forum( jQuery(this).find('.fmwp-topics-wrapper'), {
						page: 1,
						order: jQuery(this).find('.fmwp-topics-wrapper').data('order')
					});
				});
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction('fmwp_topics_load_finish', 'fmwp_topics_load_finish_block', () => {
	const wrapper = document.querySelector('.fmwp-topics-wrapper');

	if (wrapper) {
		wrapper.addEventListener('click', (event) => {
			if (event.target !== wrapper) {
				event.preventDefault();
				event.stopPropagation();
			}
		});
	}
});