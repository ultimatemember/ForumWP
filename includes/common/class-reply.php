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

			$args = array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
				'post_status'       => 'publish',
				'paged'             => $_REQUEST['page'],
			);

			if ( ! empty( $_REQUEST['forum_id'] ) ) {
				$forum = get_post( $_REQUEST['forum_id'] );

				if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
					$args = array_merge( $args, array(
						'meta_key'      => 'fmwp_forum',
						'meta_value'    => $_REQUEST['forum_id'],
					) );
				}
			}

			$response = array();
			$topics = get_posts( $args );

			if ( ! empty( $topics ) ) {
				foreach ( $topics as $topic ) {
					$author = get_userdata( $topic->post_author );

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic->ID,
						'fields'            => array('ID', 'post_author'),
					) );
					$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

					$respondents = array();
					foreach ( $replies as $reply ) {
						if ( isset( $respondents[ $reply->post_author ] ) ) {
							continue;
						}

						$respondents[ $reply->post_author ] = array(
							'avatar' => get_avatar( $reply->post_author ),
						);

						if ( count( $respondents ) > 3 ) {
							break;
						}
					}

					$topic_args = array(
						'topic_id'      => $topic->ID,
						'title'         => $topic->post_title,
						'permalink'     => get_permalink( $topic->ID ),
						'author'        => FMWP()->me_or_display_name( $author ),
						'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $topic->post_date ) ),
						'replies'       => $replies_count,
						'respondents'   => array_values( $respondents )
					);

					if ( empty( $_REQUEST['forum_id'] ) ) {
						$forum_id = get_post_meta( $topic->ID, 'fmwp_forum', true );
						$forum = get_post( $forum_id );

						$topic_args['forum'] = $forum->post_title;
						$topic_args['forum_permalink'] = get_permalink( $forum->ID );
					}

					$response[] = $topic_args;
				}
			}

			wp_send_json_success( $response );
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
	}
}