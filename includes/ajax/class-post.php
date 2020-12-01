<?php
namespace fmwp\ajax;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\ajax\Post' ) ) {


	/**
	 * Class Post
	 *
	 * @package fmwp\ajax
	 */
	class Post {


		/**
		 * Post constructor.
		 */
		function __construct() {
		}


		/**
		 * Build preview via AJAX request
		 */
		function build_preview() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			$safe_content = '';
			if ( $orig_content = trim( $_POST['content'] ) ) {
				$safe_content = FMWP()->common()->post()->sanitize_content( $orig_content );

				$safe_content = FMWP()->common()->post()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
			}

			wp_send_json_success( stripslashes( nl2br( $safe_content ) ) );
		}
	}
}