<?php
namespace fmwp\ajax;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\ajax\Reply' ) ) {


	/**
	 * Class Reply
	 *
	 * @package fmwp\ajax
	 */
	class Reply extends \fmwp\common\Reply {


		/**
		 * Reply constructor.
		 */
		function __construct() {
			parent::__construct();
		}


		/**
		 *
		 */
		function ajax_get_replies() {
			FMWP()->check_ajax_nonce();

			$args = array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'post_parent'       => 0,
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

					$child_replies = get_posts( array(
						'post_parent'       => $reply->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
						'post_status'       => array( 'publish', 'fmwp_reported' ),
						'order_by'          => 'post_date',
						'order'             => 'desc',
						'fields'            => array( 'post_author' )
					) );

					$child = array();
					if ( ! empty( $child_replies ) ) {

						foreach ( $child_replies as $child_reply ) {

							$author = get_userdata( $child_reply->post_author );
							$child[] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ) );
							/*$reply_args = array(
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
							);*/

							if ( count( $child ) === 2 ) {
								break;
							}
						}
					}

					$likes = $this->get_likes( $reply->ID );
					$author = get_userdata( $reply->post_author );
					$reply_args = array(
						'reply_id'          => $reply->ID,
						'content'           => $reply->post_content,
						'permalink'         => get_permalink( $reply->ID ),
						'author'            => FMWP()->user()->display_name( $author ),
						'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
						'beauty_date'       => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
						'has_children'      => ! empty( $child_replies ),
						'likes'             => count( $likes ),
						'liked'             => $this->is_liked( $reply->ID, get_current_user_id() ),
						'in_bookmark'       => $this->in_bookmarks( $reply->ID, get_current_user_id() ),
						'is_flagged'        => $this->is_flagged( $reply->ID ),
						'answers'           => $child,
						'more_answers'      => count( $child_replies ) > 2 ? true : false,
						'last_reply_date'   => ! empty( $child_replies ) ? date_i18n( FMWP()->datetime_format(), strtotime( $child_replies[0]->post_date ) ) : '',
						'total_replies'     => ! empty( $child_replies ) ? count( $child_replies ) : 0,
						'mention'           => '@' . $author->user_login,
					);

					$response[ $reply->ID ] = $reply_args;
				}
			}

			wp_send_json_success( array_values( $response ) );
		}


		/**
		 *
		 */
		function ajax_get_child_replies() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_REQUEST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}

			$reply = get_post( $_REQUEST['reply_id'] );
			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}

			$response = array();
			$child_replies = get_posts( array(
				'post_parent'       => $_REQUEST['reply_id'],
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'order_by'          => 'post_date',
				'order'             => 'desc',
			) );

			if ( ! empty( $child_replies ) ) {
				foreach ( $child_replies as $child_reply ) {
					$likes = $this->get_likes( $child_reply->ID );
					$author = get_userdata( $child_reply->post_author );
					$reply_args = array(
						'reply_id'      => $child_reply->ID,
						'content'       => $child_reply->post_content,
						'permalink'     => get_permalink( $child_reply->ID ),
						'author'        => FMWP()->user()->display_name( $author ),
						'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'date'          => date_i18n( FMWP()->datetime_format(), strtotime( $child_reply->post_date ) ),
						'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $child_reply->post_date ) ) ),
						'likes'         => count( $likes ),
						'liked'         => $this->is_liked( $child_reply->ID, get_current_user_id() ),
						'in_bookmark'   => $this->in_bookmarks( $child_reply->ID, get_current_user_id() ),
						'is_flagged'    => $this->is_flagged( $child_reply->ID ),
					);

					$response[ $child_reply->ID ] = $reply_args;
				}
			}

			wp_send_json_success( array_values( $response ) );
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
		 *
		 */
		function ajax_bookmark() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Empty Reply ID', 'forumwp' ) );
			}

			if ( empty( $_POST['bookmark_action'] ) || ! in_array( $_POST['bookmark_action'], array( 'add', 'remove' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			if ( 'add' === $_POST['bookmark_action'] ) {
				$this->add_bookmark( $_POST['reply_id'], $user_id );
			} elseif ( 'remove' === $_POST['bookmark_action'] ) {
				$this->remove_bookmark( $_POST['reply_id'], $user_id );
			}

			wp_send_json_success();
		}


		/**
		 *
		 */
		function ajax_flag() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Empty Reply ID', 'forumwp' ) );
			}

			if ( empty( $_POST['flag_action'] ) || ! in_array( $_POST['flag_action'], array( 'add', 'remove' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			if ( 'add' === $_POST['flag_action'] ) {
				$this->add_flag( $_POST['reply_id'], $user_id );
			} elseif ( 'remove' === $_POST['flag_action'] ) {
				$this->remove_flag( $_POST['reply_id'], $user_id );
			}

			wp_send_json_success();
		}
	}
}