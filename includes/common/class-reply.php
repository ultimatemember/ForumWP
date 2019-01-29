<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Reply' ) ) {


	/**
	 * Class Reply
	 *
	 * @package fmwp\common
	 */
	class Reply {


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			add_action( 'save_post_fmwp_reply', array( &$this, 'save_post' ), 10, 3 );
		}


		/**
		 * @param int $post_ID
		 * @param \WP_Post $post
		 * @param bool $update
		 */
		function save_post( $post_ID, $post, $update ) {
			if ( $update ) {
				return;
			}

			$ip = ! empty( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
			update_post_meta( $post_ID, 'fmwp-author-ip', $ip );
		}


		/**
		 * AJAX get topics
		 */
		function ajax_get_replies() {
			FMWP()->check_ajax_nonce();

			$child_offset = ! empty( $_POST['child_offset'] ) ? $_POST['child_offset'] : 0;
			$offset = ! empty( $_POST['offset'] ) ? $_POST['offset'] : 0;

			$skip_parent = false;
			if ( ! empty( $child_offset ) ) {
				$offset--;
				$skip_parent = true;
			}

			$args = array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => FMWP()->options()->get( 'replies_per_page' ),
				'post_status'       => 'publish',
				'post_parent'       => 0,
				'offset'            => $offset,
			);

			if ( ! empty( $_REQUEST['topic_id'] ) ) {
				$topic = get_post( $_REQUEST['topic_id'] );

				if ( ! empty( $topic ) && ! is_wp_error( $topic ) ) {
					$args = array_merge( $args, array(
						'meta_key'      => 'fmwp_topic',
						'meta_value'    => $_REQUEST['topic_id'],
					) );
				}
			}

			$response = array();
			$replies = get_posts( $args );
			if ( ! empty( $replies ) ) {
				foreach ( $replies as $reply ) {

					if ( count( $response ) >= FMWP()->options()->get( 'replies_per_page' ) ) {
						break;
					}

					if ( ! $skip_parent ) {
						$author = get_userdata( $reply->post_author );
						$reply_args = array(
							'reply_id'      => $reply->ID,
							'content'       => $reply->post_content,
							'permalink'     => get_permalink( $reply->ID ),
							'author'        => FMWP()->me_or_display_name( $author ),
							'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
							'author_avatar' => get_avatar( $author->ID ),
							'date'          => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
							'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
							'child'         => false,
							'has_children'  => false,
							'liked'         => $this->is_liked( $reply->ID, get_current_user_id() ),
						);

						$response[ $reply->ID ] = $reply_args;
					}

					$offset++;

					$child_replies = get_posts( array(
						'post_parent'       => $reply->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => FMWP()->options()->get( 'replies_per_page' ),
						'post_status'       => 'publish',
						'paged'             => $_REQUEST['page'],
						'offset'            => $child_offset,
					) );

					$child_offset = 0;

					if ( ! empty( $child_replies ) ) {

						if ( ! $skip_parent ) {
							$response[ $reply->ID ]['has_children'] = true;
						}
						foreach ( $child_replies as $child_reply ) {
							if ( count( $response ) >= FMWP()->options()->get( 'replies_per_page' ) ) {
								break;
							}

							$author = get_userdata( $child_reply->post_author );
							$reply_args = array(
								'reply_id'      => $child_reply->ID,
								'content'       => $child_reply->post_content,
								'permalink'     => get_permalink( $child_reply->ID ),
								'author'        => FMWP()->me_or_display_name( $author ),
								'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
								'author_avatar' => get_avatar( $author->ID ),
								'date'          => date_i18n( FMWP()->datetime_format(), strtotime( $child_reply->post_date ) ),
								'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $child_reply->post_date ) ) ),
								'child'         => true,
								'has_children'  => false,
								'liked'         => $this->is_liked( $child_reply->ID, get_current_user_id() ),
							);

							$response[ $child_reply->ID ] = $reply_args;
							$child_offset++;
						}
					}

					$skip_parent = false;
				}
			}

			wp_send_json_success( array(
				'replies'       => array_values( $response ),
				'pagination'    => array(
					'offset'        => $offset,
					'child_offset'  => $child_offset,
				)
			) );
		}


		/**
		 * @param array $data
		 *
		 * @return int
		 */
		function create( $data ) {
			$topic = get_post( $data['topic_id'] );
			$author = ! empty( $data['author_id'] ) ? $data['author_id'] : get_current_user_id();

			$reply_id = wp_insert_post( array(
				'post_type'     => 'fmwp_reply',
				'post_status'   => 'publish',
				'post_title'    => sprintf( __( 'Reply To: %s', 'forumwp' ), $topic->post_title ),
				'post_content'  => $data['content'],
				'post_author'   => $author,
				'post_parent'   => isset( $data['post_parent'] ) ? $data['post_parent'] : 0,
			) );

			update_post_meta( $reply_id, 'fmwp_forum', $data['forum_id'] );
			update_post_meta( $reply_id, 'fmwp_topic', $data['topic_id'] );

			return $reply_id;
		}


		/**
		 * AJAX handler for Create Reply
		 *
		 */
		function ajax_create() {
			FMWP()->check_ajax_nonce( 'fmwp-create-reply' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			if ( empty( $_POST['content'] ) ) {
				wp_send_json_error( __( 'Content is required', 'forumwp' ) );
			}

			$reply_id = $this->create( array(
				'forum_id'  => $_POST['forum_id'],
				'topic_id'  => $_POST['topic_id'],
				'content'   => $_POST['content']
			) );

			$response = $this->get_data( $reply_id );

			wp_send_json_success( $response );
		}


		/**
		 * @param int $reply_id
		 * @param string $output
		 *
		 * @return bool
		 */
		function get_data( $reply_id, $output = ARRAY_A ) {
			if ( empty( $reply_id ) ) {
				return false;
			}

			$reply = get_post( $reply_id, $output );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				return false;
			}

			return $reply;
		}


		/**
		 *
		 */
		function ajax_like() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Empty Reply ID', 'forumwp' ) );
			}

			if ( empty( $_POST['like_action'] ) || ! in_array( $_POST['like_action'], array( 'like', 'unlike' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$likes_author = get_current_user_id();
			if ( 'like' === $_POST['like_action'] ) {
				$this->like( $_POST['reply_id'], $likes_author );
			} elseif ( 'unlike' === $_POST['like_action'] ) {
				$this->unlike( $_POST['reply_id'], $likes_author );
			}

			wp_send_json_success();
		}


		/**
		 * @param $reply_id
		 * @param $user_id
		 */
		function like( $reply_id, $user_id ) {
			$likes = $this->get_likes( $reply_id );
			if ( ! in_array( $user_id, $likes ) ) {
				$likes[] = $user_id;
				$this->save_likes( $reply_id, $likes );
			}
		}


		/**
		 * @param $reply_id
		 * @param $user_id
		 */
		function unlike( $reply_id, $user_id ) {
			$likes = $this->get_likes( $reply_id );
			if ( in_array( $user_id, $likes ) ) {
				unset( $likes[ array_search( $user_id, $likes ) ] );
				$this->save_likes( $reply_id, $likes );
			}
		}


		/**
		 * @param $reply_id
		 *
		 * @return array
		 */
		function get_likes( $reply_id ) {
			$likes = get_post_meta( $reply_id, 'fmwp_likes', true );
			if ( empty( $likes ) ) {
				$likes = array();
			}
			return $likes;
		}


		/**
		 * @param $reply_id
		 * @param $likes
		 */
		function save_likes( $reply_id, $likes ) {
			update_post_meta( $reply_id, 'fmwp_likes', $likes );
		}


		/**
		 * @param int $reply_id
		 * @param int $user_id
		 *
		 * @return bool
		 */
		function is_liked( $reply_id, $user_id ) {
			$likes = get_post_meta( $reply_id, 'fmwp_likes', true );
			return in_array( $user_id, $likes );
		}
	}
}