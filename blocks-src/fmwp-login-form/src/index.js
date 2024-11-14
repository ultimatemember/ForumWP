import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { useCallback, useMemo } from '@wordpress/element';

registerBlockType('fmwp-block/fmwp-login-form', {
	edit: function (props) {
		const blockProps = useBlockProps();
		const { attributes, setAttributes } = props;
		const { redirect = '' } = attributes;

		const fmwpShortcode = useMemo(() => {
			let shortcode = '[fmwp_login_form';
			if (redirect) shortcode += ` redirect="${redirect}"`;
			shortcode += ']';
			return shortcode;
		}, [redirect]);

		const onRedirectChange = useCallback(
			(value) => setAttributes({ redirect: value }),
			[setAttributes]
		);

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-login-form" attributes={attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Login form', 'forumwp')}>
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
