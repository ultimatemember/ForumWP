<?php
namespace fmwp\common;

use WP_Block_Type_Registry;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'fmwp\common\Blocks' ) ) {


	/**
	 * Class Blocks
	 *
	 * @package fmwp\common
	 */
	class Blocks {

		/**
		 * Blocks constructor.
		 */
		public function __construct() {
//			add_action( 'init', array( &$this, 'block_editor_render' ), 11 );
//			add_filter( 'allowed_block_types_all', array( &$this, 'fmwp_allowed_block_types' ), 10, 2 );
			add_action( 'init', array( &$this, 'wp_register_block_metadata_collection' ), 11 );
		}

		public function wp_register_block_metadata_collection() {
			wp_register_block_metadata_collection(
				FMWP_PATH . 'build',
				FMWP_PATH . 'build/blocks-manifest.php'
			);

			$blocks = array(
				'fmwp-block/fmwp-login-form'             => array(
					'render_callback' => array( $this, 'fmwp_login_form_render' ),
					'attributes'      => array(
						'redirect' => array(
							'type' => 'string',
						),
						'is_popup' => array(
							'type'    => 'boolean',
							'default' => false,
						),
					),
				),
				'fmwp-block/fmwp-registration-form'             => array(
					'render_callback' => array( $this, 'fmwp_registration_form_render' ),
					'attributes'      => array(
						'redirect'   => array(
							'type' => 'string',
						),
						'first_name' => array(
							'type'    => 'boolean',
							'default' => true,
						),
						'last_name'  => array(
							'type'    => 'boolean',
							'default' => true,
						),
					),
				),
				'fmwp-block/fmwp-new-forum'             => array(
					'render_callback' => array( $this, 'fmwp_new_forum_render' ),
				),
				'fmwp-block/fmwp-user-profile'          => array(
					'render_callback' => array( $this, 'fmwp_user_profile_render' ),
				),
			);

			foreach ( $blocks as $k => $block_data ) {
				$block_type = str_replace( 'fmwp-block/', '', $k );
				register_block_type_from_metadata( FMWP_PATH . 'build/' . $block_type, $block_data );
			}
		}

		public function fmwp_login_form_render( $atts ) {
			$shortcode = '[fmwp_login_form';

			if ( isset( $atts['redirect'] ) && '' !== $atts['redirect'] ) {
				$shortcode .= ' redirect="' . $atts['redirect'] . '"';
			}

			if ( isset( $atts['is_popup'] ) && true === $atts['is_popup'] ) {
				$shortcode .= ' is_popup="1"';
			}

			$shortcode .= ']';

			return apply_shortcodes( $shortcode );
		}

		public function fmwp_registration_form_render( $atts ) {
			$shortcode = '[fmwp_registration_form';

			if ( isset( $atts['redirect'] ) && '' !== $atts['redirect'] ) {
				$shortcode .= ' redirect="' . $atts['redirect'] . '"';
			}

			if ( isset( $atts['first_name'] ) && true === $atts['first_name'] ) {
				$shortcode .= ' first_name="hide"';
			}

			if ( isset( $atts['last_name'] ) && true === $atts['last_name'] ) {
				$shortcode .= ' last_name="hide"';
			}

			$shortcode .= ']';

			return apply_shortcodes( $shortcode );
		}

		public function fmwp_new_forum_render() {
			$shortcode = '[fmwp_new_forum]';

			return apply_shortcodes( $shortcode );
		}

		public function fmwp_user_profile_render() {
			$shortcode = '[fmwp_user_profile]';

			return apply_shortcodes( $shortcode );
		}
	}
}
