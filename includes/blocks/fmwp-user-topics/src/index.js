import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';
import { useSelect } from '@wordpress/data';

registerBlockType('fmwp-block/fmwp-user-topics', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { user_id } = attributes;

		const users = useSelect((select) => {
			return select('core').getEntityRecords('root', 'user', {
				per_page: -1,
				_fields: ['id', 'name', 'username']
			});
		}, []);

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_user_topics';
			if (user_id) shortcode += ` user_id="${user_id}"`;
			shortcode += ']';
			return shortcode;
		}, [user_id]);

		// const onUserIdChange = useCallback(value => setAttributes({ user_id: value }), [setAttributes]);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-user-topics" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('User Topics Settings', 'forumwp')}>
						<SelectControl
							label={wp.i18n.__('User', 'forumwp')}
							value={user_id}
							options={[
								{ label: wp.i18n.__('Select a User', 'forumwp'), value: '' },
								...(users ? users.map(user => ({
									label: user.name || user.username,
									value: user.id
								})) : [])
							]}
							onChange={(value) => setAttributes({ user_id: value })}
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
			.find('.fmwp-user-topics')
			.each(function () {
				jQuery('.fmwp-user-topics').each( function() {
					fmwp_user_topics( jQuery(this).find('.fmwp-topics-wrapper'), {
						page: 1,
						user_id: jQuery(this).data('user_id')
					});
				});
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction('fmwp_user_topics_load_finish', 'fmwp_user_topics_load_finish_block', () => {
	const wrapper = document.querySelector('.fmwp-user-topics');

	if (wrapper) {
		wrapper.addEventListener('click', (event) => {
			if (event.target !== wrapper) {
				event.preventDefault();
				event.stopPropagation();
			}
		});
	}
});