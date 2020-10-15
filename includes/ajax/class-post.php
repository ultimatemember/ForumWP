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
		function ajax_build_preview() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			$safe_content = '';
			if ( $orig_content = trim( $_POST['content'] ) ) {
				$safe_content = $this->sanitize_content( $orig_content );

				$safe_content = $this->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
			}

			wp_send_json_success( stripslashes( nl2br( $safe_content ) ) );
		}


		/**
		 * @param $content
		 *
		 * @return mixed
		 */
		function mention_links( $content ) {
			preg_match_all( '/\@([\S]+)/', $content, $matches );

			if ( isset( $matches[1] ) && is_array( $matches[1] ) ) {
				foreach ( $matches[1] as $match ) {
					$match = strip_tags( $match );
					$user_id = FMWP()->user()->get_user_by_permalink( $match );
					if ( empty( $user_id ) ) {
						continue;
					}
					$user = get_userdata( $user_id );
					if ( ! empty( $user ) && ! is_wp_error( $user ) ) {

						$args = apply_filters( 'fmwp_mention_link_args', array(), $user );
						$tag_args = array();
						foreach ( $args as $arg => $value ) {
							$value = esc_attr( $value );
							$tag_args[] = "{$arg}=\"{$value}\"";
						}

						$link = '<a href="' . esc_attr( FMWP()->user()->get_profile_link( $user->ID ) ) . '" class="fmwp-link fmwp-mention-link" ' . implode( ' ', $tag_args ) . '>' . $user->display_name . '</a>';
						$content = str_replace( '@' . $match, $link, $content );
					}
				}
			}

			return $content;
		}


		/**
		 * Sanitize post content
		 *
		 * @param $content
		 *
		 * @return string
		 */
		function sanitize_content( $content ) {
			if ( FMWP()->options()->get( 'raw_html_enabled' ) ) {
				$content = stripslashes( $content );
			} else {
				$content = wp_kses( $content, 'post' );
			}

			return $content;
		}
	}
}