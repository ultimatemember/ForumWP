<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Post' ) ) {


	/**
	 * Class Post
	 *
	 * @package fmwp\common
	 */
	class Post {


		/**
		 * Rewrite constructor.
		 */
		function __construct() {

		}


		/**
		 * Check if post exists
		 *
		 * @param int $post_id
		 *
		 * @return bool
		 */
		function exists( $post_id ) {
			if ( empty( $post_id ) ) {
				return false;
			}

			$post = get_post( $post_id );

			if ( empty( $post ) || is_wp_error( $post ) ) {
				return false;
			}

			return true;
		}


		/**
		 * Build preview via AJAX request
		 */
		function ajax_build_preview() {
			FMWP()->check_ajax_nonce();

			/*$safe_content = wp_kses( $orig_content, array(
				'br'                => array(),
				'iframe'            => array(
					'width'         => true,
					'height'        => true,
					'src'           => true,
					'frameborder'   => true,
					'scrolling'     => true,
				),
				'blockquote' => array(
					'class' => true,
					'lang'  => true,
					'data-id' => true,
				),
				'script' => array(
					'src' => true,
					'charset' => true,
					'async' => true,
				),
				'a' => array(
					'href' => true
				)
			) );*/

			$safe_content = '';
			if ( $orig_content = trim( $_POST['content'] ) ) {
				if ( FMWP()->options()->get( 'raw_html_enabled' ) ) {
					$safe_content = stripslashes( $orig_content );
				} else {
					$safe_content = wp_kses( $orig_content, 'post' );
				}

				$safe_content = FMWP()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
			}

			wp_send_json_success( stripslashes( nl2br( $safe_content ) ) );
		}


		/**
		 * @param $post_id
		 *
		 * @return bool
		 */
		function is_trashed( $post_id ) {
			$post = get_post( $post_id );
			if ( empty( $post ) || is_wp_error( $post ) ) {
				return true;
			}

			if ( $post->post_status === 'trash' ) {
				return true;
			}

			return false;
		}


		/**
		 * @param int|\WP_Post $post
		 *
		 * @return bool|null
		 */
		function is_locked( $post ) {
			$locked = false;
			if ( is_numeric( $post ) ) {
				$post = get_post( $post );

				if ( empty( $post ) || is_wp_error( $post ) ) {
					return null;
				}
			}

			if ( $post->post_status == 'fmwp_locked' ) {
				$locked = true;
			}

			return $locked;
		}
	}
}