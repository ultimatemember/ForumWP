import { registerBlockType } from '@wordpress/blocks';
import { PanelBody, SelectControl, TextControl, ToggleControl, Spinner } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';

registerBlockType('fmwp-block/fmwp-login-form', {
	edit: function (props) {
		const blockProps = useBlockProps();

		let redirect = props.attributes.redirect,
			is_popup = props.attributes.is_popup;

		function fmwpShortcode(is_popup, redirect) {
			let shortcode = '[fmwp_login_form';

			if (is_popup === true) {
				shortcode = shortcode + ' is_popup="' + 1 + '"';
			} else {
				shortcode = shortcode + ' is_popup="' + 0 + '"';
			}

			if (redirect !== undefined && redirect !== '') {
				shortcode = shortcode + ' redirect="' + redirect + '"';
			}

			shortcode = shortcode + ']';
			return shortcode;
		}

		return (
			<div {...blockProps}>
				<ServerSideRender block="fmwp-block/fmwp-login-form" attributes={props.attributes} />
				<InspectorControls>
					<PanelBody title={wp.i18n.__('Login form', 'forumwp')}>
						<ToggleControl
							label={wp.i18n.__('Is popup?', 'forumwp')}
							className="fmwp_is_popup"
							checked={props.attributes.is_popup}
							onChange={(value) => {
								props.setAttributes({is_popup: value});
								fmwpShortcode(value, redirect);
							}}
						/>
					</PanelBody>
					<TextControl
						label={wp.i18n.__('Redirect', 'forumwp')}
						className="fmwp_redirect"
						type="text"
						value={props.attributes.fmwp_redirect}
						onChange={(value) => {
							props.setAttributes({fmwp_redirect: value});
							fmwpShortcode(is_popup, value);
						}}
					/>
				</InspectorControls>
			</div>
		);

	},
	save: function save(props) {
		return null;
	}
});
