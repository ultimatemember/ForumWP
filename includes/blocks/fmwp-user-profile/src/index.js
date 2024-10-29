import { registerBlockType } from '@wordpress/blocks';
import ServerSideRender from '@wordpress/server-side-render';
import { useBlockProps } from '@wordpress/block-editor';
import { useMemo } from '@wordpress/element';

registerBlockType('fmwp-block/fmwp-user-profile', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const serverRender = useMemo(
			() => <ServerSideRender block="fmwp-block/fmwp-user-profile" attributes={props.attributes} />,
			[props.attributes]
		);

		return (
			<div {...blockProps}>
				{serverRender}
			</div>
		);
	},

	save: function save(props) {
		return null;
	}
});

jQuery(window).on('load', function () {
	const observer = new MutationObserver((mutations) => {
		mutations.forEach((mutation) => {
			jQuery(mutation.addedNodes)
			.find('.fmwp-profile-wrapper')
			.each(function () {
				const firstTab = jQuery('.fmwp-profile-menu').find('li.fmwp-active-tab > a').data('tab');
				const subTab = jQuery(`.fmwp-profile-tab-content[data-tab="${firstTab}"]`).find('li.fmwp-active-tab > a').data('tab');
				const userId = jQuery('.fmwp-profile-wrapper').data('user_id');

				if (firstTab === 'topics') {
					fmwp_profile_topics(jQuery(`.fmwp-profile-${firstTab}-content`), {
						page: 1,
						user_id: userId,
					});
				} else if (firstTab === 'replies') {
					fmwp_profile_replies(jQuery(`.fmwp-profile-${firstTab}-content`), {
						page: 1,
						user_id: userId,
					});
				} else {
					wp.hooks.doAction('fmwp_user_profile_tab_loading', firstTab, subTab, userId);
				}
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction('fmwp_profile_load_finish', 'fmwp_profile_load_finish_block', () => {
	const wrapper = document.querySelector('.fmwp-profile-wrapper');

	if (wrapper) {
		wrapper.addEventListener('click', (event) => {
			if (event.target !== wrapper) {
				event.preventDefault();
				event.stopPropagation();
			}
		});
	}
});
