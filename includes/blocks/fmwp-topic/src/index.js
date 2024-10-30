import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, ToggleControl, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';
import { useSelect } from '@wordpress/data';

registerBlockType('fmwp-block/fmwp-topic', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { show_forum, show_header, order, id } = attributes;

		// Получение списка постов типа fmwp_topic
		const topics = useSelect(select => {
			const { getEntityRecords } = select('core');
			return getEntityRecords('postType', 'fmwp_topic', { per_page: 99999 } ) || [];
		}, []);

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_topic';
			shortcode += ` show_forum="${show_forum ? 1 : 0}"`;
			shortcode += ` show_header="${show_header ? 1 : 0}"`;
			shortcode += ` order="${order}"`;
			if (id) shortcode += ` id="${id}"`;
			shortcode += ']';
			return shortcode;
		}, [show_forum, show_header, order, id]);

		const onToggleShowForum = useCallback(value => setAttributes({ show_forum: value }), [setAttributes]);
		const onToggleShowHeader = useCallback(value => setAttributes({ show_header: value }), [setAttributes]);
		const onOrderChange = useCallback(value => setAttributes({ order: value }), [setAttributes]);
		const onIdChange = useCallback(value => setAttributes({ id: value }), [setAttributes]);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-topic" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Topic Settings', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Show Forum?', 'forumwp')}
							checked={show_forum}
							onChange={onToggleShowForum}
						/>
						<ToggleControl
							label={wp.i18n.__('Show Header?', 'forumwp')}
							checked={show_header}
							onChange={onToggleShowHeader}
						/>
						<SelectControl
							label={wp.i18n.__('Order', 'forumwp')}
							value={order}
							options={[
								{ value: 'date_desc', label: wp.i18n.__('Newest to Oldest', 'forumwp') },
								{ value: 'date_asc', label: wp.i18n.__('Oldest to Newest', 'forumwp') },
								{ value: 'likes_desc', label: wp.i18n.__('Most likes (Likes module)', 'forumwp') },
								{ value: 'votes_desc', label: wp.i18n.__('Most votes (Votes module)', 'forumwp') }
							]}
							onChange={onOrderChange}
						/>
						<SelectControl
							label={wp.i18n.__('Topic ID', 'forumwp')}
							value={id}
							options={[
								{ label: wp.i18n.__('Select a Topic', 'forumwp'), value: '' },
								...topics.map(topic => ({ label: topic.title.rendered, value: topic.id }))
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