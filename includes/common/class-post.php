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
		 * Post constructor.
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


		/**
		 * Update post meta with mentions for send mentions email notification
		 *
		 * @param int $post_id
		 * @param string $content
		 */
		function update_mentions( $post_id, $content ) {
			$mentions = $this->parse_mentions( $content );

			if ( ! empty( $mentions ) ) {
				update_post_meta( $post_id, 'fmwp_mentions', $mentions );
			}
		}


		/**
		 * Get mentions user IDs
		 *
		 * @param $content
		 *
		 * @return mixed
		 */
		function parse_mentions( $content ) {
			$content = $this->sanitize_content( $content );

			preg_match_all( '/\@([\S]+)/', $content, $matches );

			$users = array();
			if ( isset( $matches[1] ) && is_array( $matches[1] ) ) {
				foreach ( $matches[1] as $match ) {
					$match = strip_tags( $match );
					$user_id = FMWP()->user()->get_user_by_permalink( $match );
					if ( empty( $user_id ) ) {
						continue;
					}
					$user = get_userdata( $user_id );
					if ( ! empty( $user ) && ! is_wp_error( $user ) ) {
						$users[] = $user_id;
					}
				}
			}

			return array_unique( $users );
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


		/**
		 * Get File Name without path and extension
		 *
		 * @param $file
		 *
		 * @return mixed|string
		 */
		function get_template_name( $file ) {
			$file = basename( $file );
			$file = preg_replace( '/\\.[^.\\s]{3,4}$/', '', $file );
			return $file;
		}


		/**
		 * Get Templates
		 *
		 * @param string|\WP_Post $post
		 * @return mixed
		 */
		function get_templates( $post ) {

			if ( is_string( $post ) && in_array( $post, array( 'fmwp_topic', 'fmwp_forum' ) ) ) {
				if ( $post == 'fmwp_forum' ) {
					$prefix = 'Forum';
				} elseif ( $post == 'fmwp_topic' ) {
					$prefix = 'Topic';
				}
			} elseif ( is_object( $post ) ) {
				if ( isset( $post->post_type ) && $post->post_type == 'fmwp_forum' ) {
					$prefix = 'Forum';
				} elseif ( isset( $post->post_type ) && $post->post_type == 'fmwp_topic' ) {
					$prefix = 'Topic';
				}
			}

			if ( ! isset( $prefix ) ) {
				return array();
			}

			$dir = FMWP()->theme_templates;

			$templates = array();
			if ( is_dir( $dir ) ) {
				$handle = opendir( $dir );
				while ( false !== ( $filename = readdir( $handle ) ) ) {
					if ( $filename != '.' && $filename != '..' ) {

						$clean_filename = $this->get_template_name( $filename );

						$source = file_get_contents( $dir . DIRECTORY_SEPARATOR . $filename );
						$tokens = token_get_all( $source );
						$comment = array(
							T_COMMENT, // All comments since PHP5
							T_DOC_COMMENT, // PHPDoc comments
						);
						foreach ( $tokens as $token ) {
							if ( in_array( $token[0], $comment ) && strstr( $token[1], '/* ' . $prefix . ' Template:' ) ) {
								$txt = $token[1];
								$txt = str_replace('/* ' . $prefix . ' Template: ', '', $txt );
								$txt = str_replace(' */', '', $txt );
								$templates[ $clean_filename ] = $txt;
							}
						}
					}
				}
				closedir( $handle );

				asort( $templates );
			}

			return $templates;
		}


		/**
		 * @param int $post_id
		 *
		 * @return bool
		 */
		function is_spam( $post_id ) {
			$post = get_post( $post_id );

			if ( isset( $post->post_status ) && 'fmwp_spam' === $post->post_status ) {
				return true;
			}
			return false;
		}


		/**
		 * @param int $post_id
		 *
		 * @return bool
		 */
		function is_pending( $post_id ) {
			$post = get_post( $post_id );
			if ( empty( $post ) || is_wp_error( $post ) ) {
				return true;
			}

			if ( $post->post_status === 'pending' ) {
				return true;
			}

			return false;
		}


		/**
		 * @param int|\WP_Post $post
		 *
		 * @return int
		 */
		function get_author_id( $post ) {
			if ( is_numeric( $post ) ) {
				$post = get_post( $post );
			}

			return $post->post_author;
		}
	}
}