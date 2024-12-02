import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, ToggleControl, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';
import { useSelect } from '@wordpress/data';

registerBlockType('fmwp-block/fmwp-topics-list', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { search, new_topic, show_forum, tag, status, type, order } = attributes;

		const tags = useSelect(select => {
			const { getEntityRecords } = select('core');
			return getEntityRecords('taxonomy', 'fmwp_topic_tag') || [];
		}, []);

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_topics_list';
			shortcode += ` search="${search ? 1 : 0}"`;
			shortcode += ` new_topic="${new_topic ? 1 : 0}"`;
			shortcode += ` show_forum="${show_forum ? 1 : 0}"`;
			if (tag) shortcode += ` tag="${tag}"`;
			if (status) shortcode += ` status="${status}"`;
			if (type) shortcode += ` type="${type}"`;
			shortcode += ` order="${order || FMWP().options().get('default_topics_order')}"`;
			shortcode += ']';
			console.log(shortcode)
			return shortcode;
		}, [search, new_topic, show_forum, tag, status, type, order]);

		const onToggleSearch = useCallback(value => setAttributes({ search: value }), [setAttributes]);
		const onToggleNewTopic = useCallback(value => setAttributes({ new_topic: value }), [setAttributes]);
		const onToggleShowForum = useCallback(value => setAttributes({ show_forum: value }), [setAttributes]);
		const onTagChange = useCallback(value => setAttributes({ tag: value }), [setAttributes]);
		const onStatusChange = useCallback(value => setAttributes({ status: value }), [setAttributes]);
		const onTypeChange = useCallback(value => setAttributes({ type: value }), [setAttributes]);
		const onOrderChange = useCallback(value => setAttributes({ order: value }), [setAttributes]);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-topics-list" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Topics List Settings', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Enable Search?', 'forumwp')}
							checked={search}
							onChange={onToggleSearch}
						/>
						<ToggleControl
							label={wp.i18n.__('Enable New Topic?', 'forumwp')}
							checked={new_topic}
							onChange={onToggleNewTopic}
						/>
						<ToggleControl
							label={wp.i18n.__('Show Forum?', 'forumwp')}
							checked={show_forum}
							onChange={onToggleShowForum}
						/>
						<SelectControl
							label={wp.i18n.__('Tag', 'forumwp')}
							value={tag}
							options={[
								{ label: wp.i18n.__('Select a Tag', 'forumwp'), value: '' },
								...tags.map(tag => ({ label: tag.name, value: tag.id })),
							]}
							onChange={onTagChange}
						/>
						<SelectControl
							label={wp.i18n.__('Status', 'forumwp')}
							value={status}
							options={[
								{ value: '', label: wp.i18n.__('Select a status', 'forumwp') },
								{ value: 'open', label: wp.i18n.__('Published', 'forumwp') },
								{ value: 'pending', label: wp.i18n.__('Pending', 'forumwp') },
								{ value: 'trash', label: wp.i18n.__('Trash', 'forumwp') },
								{ value: 'spam', label: wp.i18n.__('Spam', 'forumwp') },
								{ value: 'locked', label: wp.i18n.__('Locked', 'forumwp') },
							]}
							onChange={onStatusChange}
						/>
						<SelectControl
							label={wp.i18n.__('Type', 'forumwp')}
							value={type}
							options={[
								{ value: '', label: wp.i18n.__('Select a type', 'forumwp') },
								{ value: 'normal', label: wp.i18n.__('Normal topics', 'forumwp') },
								{ value: 'pinned', label: wp.i18n.__('Pinned topics', 'forumwp') },
								{ value: 'announcement', label: wp.i18n.__('Announcement topics', 'forumwp') },
								{ value: 'global', label: wp.i18n.__('Global topics', 'forumwp') }
							]}
							onChange={onTypeChange}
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
			.find('.fmwp-archive-topics-wrapper')
			.each(function () {
				jQuery('.fmwp-archive-topics-wrapper').each( function() {
					var order = jQuery(this).find('.fmwp-topics-sort:visible').val();
					fmwp_get_topics( jQuery(this).find('.fmwp-topics-wrapper'), {
						page: 1,
						order: order,
					});
				});
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction('fmwp_topics_load_finish', 'fmwp_topics_load_finish_block', () => {
	const wrapper = document.querySelector('.fmwp-archive-topics-wrapper');

	if (wrapper) {
		wrapper.addEventListener('click', (event) => {
			if (event.target !== wrapper) {
				event.preventDefault();
				event.stopPropagation();
			}
		});

		// fix for the JS template
		let wrap = jQuery('.fmwp-topics-wrapper');
		let show_forum = wrap.attr('data-show_forum');
		if ( 'no' === show_forum ) {
			wrap.find('.fmwp-topic-forum').remove();
		} else {
			wrap.find('.fmwp-topic-row').each(function() {
				let forum = jQuery(this).attr('data-forum');
				let forum_url = jQuery(this).attr('data-forum_url');
				if ( jQuery(this).find('.fmwp-topic-forum').length === 0 ) {
					jQuery(this).find('.fmwp-topic-tags-wrapper').after('<span class="fmwp-topic-forum"><strong>Forum:</strong> <a href="' + forum_url + '">' + forum + '</a></span>');
				}
			});
		}
	}
});
