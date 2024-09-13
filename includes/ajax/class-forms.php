<?php
namespace fmwp\ajax;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'fmwp\ajax\Forms' ) ) {

	/**
	 * Class Forms
	 *
	 * @package fmwp\ajax
	 */
	class Forms {

		/**
		 *
		 */
		public function get_icons() {
			if ( empty( $_REQUEST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( $_REQUEST['nonce'] ), 'fmwp-backend-nonce' ) ) {
				wp_send_json_error( __( 'Wrong AJAX Nonce', 'forumwp' ) );
			}

			$response = wp_remote_get( FMWP_URL . 'assets/common/libs/fontawesome/metadata/icons.json' );

			if ( is_array( $response ) ) {
				$result = json_decode( $response['body'] );
				wp_send_json_success( $result );
			}

			wp_send_json_error();
		}
	}
}
