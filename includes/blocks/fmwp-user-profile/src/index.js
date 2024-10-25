import { registerBlockType } from '@wordpress/blocks';
import ServerSideRender from '@wordpress/server-side-render';
import { useBlockProps } from '@wordpress/block-editor';
// import { useEffect } from '@wordpress/element';


registerBlockType('fmwp-block/fmwp-user-profile', {
	edit: function (props) {
		const blockProps = useBlockProps();

		// useEffect(() => {
		// 	// Отключаем ссылки только в редакторе
		// 	const blockElement = document.querySelector('.fmwp-profile-wrapper');
		// 	if (blockElement) {
		// 		blockElement.addEventListener('click', (event) => {
		// 			if (event.target.tagName === 'A') {
		// 				event.preventDefault(); // Отключаем переход по ссылке
		// 			}
		// 		});
		// 	}
		// }, []);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-user-profile" />
			</div>
		);

	},
	save: function save(props) {
		return null;
	}
});

jQuery(window).on( 'load', function($) {
	var observer = new MutationObserver(function(mutations) {
		mutations.forEach(function(mutation) {
			jQuery(mutation.addedNodes).find('.fmwp-profile-wrapper').each(function() {
				// fmwp_responsive();
				var first_tab = jQuery('.fmwp-profile-menu').find('li.fmwp-active-tab > a').data('tab');
				var sub_tab = jQuery('.fmwp-profile-tab-content[data-tab="' + first_tab + '"]').find('li.fmwp-active-tab > a').data('tab');
				var user_id = jQuery('.fmwp-profile-wrapper').data('user_id');
				if ( first_tab === 'topics' ) {
					fmwp_profile_topics( jQuery('.fmwp-profile-' + first_tab + '-content'), {
						page: 1,
						user_id: user_id
					});
				} else if ( first_tab === 'replies' ) {
					fmwp_profile_replies( jQuery('.fmwp-profile-' + first_tab + '-content'), {
						page: 1,
						user_id: user_id
					});
				} else {
					wp.hooks.doAction( 'fmwp_user_profile_tab_loading', first_tab, sub_tab, user_id );
				}
			});
		});
	});

	observer.observe(document, {attributes: false, childList: true, characterData: false, subtree:true});
});

wp.hooks.addAction( 'fmwp_profile_load_finish', 'fmwp_profile_load_finish_block', function() {
	jQuery('.fmwp-profile-wrapper a').attr('href', '');
});