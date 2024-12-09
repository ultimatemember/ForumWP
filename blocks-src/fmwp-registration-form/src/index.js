import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';

registerBlockType('fmwp-block/fmwp-registration-form', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { first_name, last_name, redirect = '' } = attributes;

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_registration_form';
			shortcode += ` first_name="${first_name ? 1 : 0}"`;
			shortcode += ` last_name="${last_name ? 1 : 0}"`;
			if (redirect) shortcode += ` redirect="${redirect}"`;
			shortcode += ']';
			return shortcode;
		}, [first_name, last_name, redirect]);

		const onTogglePopup_first_name = useCallback(
			(value) => setAttributes({ first_name: value }),
			[setAttributes]
		);
		const onTogglePopup_last_name = useCallback(
			(value) => setAttributes({ last_name: value }),
			[setAttributes]
		);
		const onRedirectChange = useCallback(
			(value) => setAttributes({ redirect: value }),
			[setAttributes]
		);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-registration-form" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Registation form', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Hide first name?', 'forumwp')}
							checked={first_name}
							onChange={onTogglePopup_first_name}
						/>
						<ToggleControl
							label={wp.i18n.__('Hide last name?', 'forumwp')}
							checked={last_name}
							onChange={onTogglePopup_last_name}
						/>
						<TextControl
							label={wp.i18n.__('Redirect', 'forumwp')}
							value={redirect}
							onChange={onRedirectChange}
						/>
					</PanelBody>
				</InspectorControls>
			</div>
		);
	},

	save: () => null
});
