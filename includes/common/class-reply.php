<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Reply' ) ) {


	/**
	 * Class Reply
	 *
	 * @package fmwp\common
	 */
	class Reply extends Post {


		/**
		 * @var array
		 */
		var $post_status;



		var $sort_by;


		/**
		 * Reply constructor.
		 */
		function __construct() {
			parent::__construct();

			add_action( 'save_post_fmwp_reply', array( &$this, 'save_post' ), 10, 3 );
			add_action( 'init', array( &$this, 'init_statuses' ), 10 );

			add_action( 'fmwp_core_loaded', array( &$this, 'init_variables' ), 2 );
		}


		function init_variables() {
			$this->sort_by = apply_filters( 'fmwp_replies_sorting', array(
				'date_asc'  => __( 'Oldest to Newest', 'forumwp' ),
				'date_desc' => __( 'Newest to Oldest', 'forumwp' ),
			) );
		}


		/**
		 * @param int $reply_id
		 *
		 * @return string
		 */
		function get_link( $reply_id ) {
			$reply_link = '';

			$topic_id = $this->get_topic_id( $reply_id );

			$topic_link = get_permalink( $topic_id );

			if ( empty( $topic_link ) ) {
				return $reply_link;
			}

			$reply_link = $topic_link . '#reply-' . $reply_id;

			return $reply_link;
		}


		/**
		 * Get total count of child replies
		 *
		 * @param int $reply_id Parent reply ID
		 *
		 * @return int
		 */
		function get_child_replies_count( $reply_id ) {
			$total_child = 0;

			$args = array(
				'post_parent'       => $reply_id,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
				'fields'            => 'ids',
			);
			$args = apply_filters( 'fmwp_ajax_get_sub_replies_args', $args, $reply_id );
			$subreplies = get_posts( $args );

			if ( ! empty( $subreplies ) && ! is_wp_error( $subreplies ) ) {
				$total_child += count( $subreplies );

				foreach ( $subreplies as $subpost_id ) {
					$total_child += $this->get_child_replies_count( $subpost_id );
				}
			}

			return $total_child;
		}


		/**
		 * @param \WP_Post $reply
		 *
		 * @return bool
		 */
		function is_subsub( $reply ) {
			$parent_post = get_post( $reply->post_parent );
			if ( empty( $parent_post ) || is_wp_error( $parent_post ) ) {
				return false;
			}

			if ( empty( $parent_post->post_parent ) ) {
				return false;
			}

			$subsub_post = get_post( $parent_post->post_parent );
			if ( empty( $subsub_post ) || is_wp_error( $subsub_post ) ) {
				return false;
			} else {
				return true;
			}
		}


		/**
		 * @param \WP_Post $reply
		 * @param bool $with_parent
		 *
		 * @return array
		 */
		function response_data( $reply, $with_parent = false ) {
			if ( is_numeric( $reply ) ) {
				$reply = get_post( $reply );

				if ( empty( $reply ) || is_wp_error( $reply ) ) {
					return array();
				}
			}

			$topic_id = $this->get_topic_id( $reply->ID );
			$topic = get_post( $topic_id );

			$total_child = $this->get_child_replies_count( $reply->ID );

			$child = $this->build_replies_avatars( $reply );
			if ( count( $child ) > 2 ) {
				$child = array_slice( $child, 0, 2 );
			}

			$author = get_userdata( $reply->post_author );

			$can_edit = false;
			if ( is_user_logged_in() ) {
				$can_edit = FMWP()->user()->can_edit_reply( get_current_user_id(), $reply );
			}

			$dropdown_actions = $this->actions_list( $reply, get_current_user_id() );

			$author_url = FMWP()->user()->get_profile_link( $author->ID );

			$username = get_user_meta( $author->ID, 'fmwp_permalink', true );
			if ( empty( $username ) ) {
				$username = FMWP()->user()->get_unique_permalink( $author );
				update_user_meta( $author->ID, 'fmwp_permalink', $username );
			}

			$reply_args = array(
				'reply_id'          => $reply->ID,
				'post_parent'       => $reply->post_parent,
				'content'           => nl2br( $reply->post_content ),
				'permalink'         => $this->get_link( $reply->ID ),
				'author'            => FMWP()->user()->display_name( $author ),
				'author_url'        => $author_url,
				'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
				'beauty_date'       => human_time_diff( strtotime( $reply->post_date ) ),
				'has_children'      => ( $total_child > 0 ),
				'likes'             => $this->get_likes_count( $reply->ID ),
				'liked'             => $this->is_liked( $reply->ID, get_current_user_id() ),
				'in_bookmark'       => $this->in_bookmarks( $reply->ID, get_current_user_id() ),
				'is_pending'        => $this->is_pending( $reply->ID ),
				'is_reported'       => false,
				'is_reported_ms'    => false,
				'answers'           => $child,
				'more_answers'      => count( $child ) > 2 ? true : false,
				'total_replies'     => $total_child,
				'mention'           => '@' . $username,
				'is_trashed'        => $this->is_trashed( $reply->ID ),
				'can_edit'          => $can_edit,
				'author_tags'       => $this->get_author_tags( $reply ),
				'author_card'       => FMWP()->user()->generate_card( $author->ID ),
				'is_locked'         => $topic->post_status == 'fmwp_locked',
				'is_author'         => ( is_user_logged_in() && $author->ID === get_current_user_id() ),
				'dropdown_actions'  => $dropdown_actions,
				'can_actions'       => count( $dropdown_actions ),
				'is_subsub'         => $this->is_subsub( $reply ),
				'is_spam'           => $reply->post_status == 'fmwp_spam',
				'title'             => $reply->post_title,
			);

			//Reports data
			if ( is_user_logged_in() ) {
				if ( FMWP()->reports()->is_reported_by_user( $reply->ID, get_current_user_id() ) ) {
					$reply_args['is_reported_ms'] = true;
				}

				if ( FMWP()->reports()->is_reported( $reply->ID ) && FMWP()->user()->can_unreport( get_current_user_id(), $reply->ID ) ) {
					$reply_args['is_reported'] = true;
				}
			}


			if ( $with_parent ) {
				if ( ! empty( $reply->post_parent ) ) {
					$parent_reply = get_post( $reply->post_parent );

					if ( ! empty( $parent_reply ) && ! is_wp_error( $parent_reply ) ) {
						$child = $this->build_replies_avatars( $parent_reply );
						if ( count( $child ) > 2 ) {
							$child = array_slice( $child, 0, 2 );
						}

						$total_child = $this->get_child_replies_count( $reply->post_parent );

						$reply_args['parent_data'] = array(
							'has_children'  => true,
							'total_replies' => $total_child,
							'answers'       => $child,
							'more_answers'  => count( $child ) > 2 ? true : false,
						);
					}
				}
			}

			$reply_args = apply_filters( 'fmwp_ajax_response_reply_args', $reply_args, $reply );
			return $reply_args;
		}


		/**
		 * AJAX get topics
		 */
		function ajax_get_replies() {
			FMWP()->check_ajax_nonce();

			$args = array(
				'meta_query' => array(
					'relation' => 'AND'
				),
			);

			if ( ! empty( $_REQUEST['topic_id'] ) ) {
				$topic = get_post( $_REQUEST['topic_id'] );

				if ( ! empty( $topic ) && ! is_wp_error( $topic ) ) {
					$args['meta_query'] = array_merge( $args['meta_query'], array( 'topic' => array(
						'key'      => 'fmwp_topic',
						'value'    => $_REQUEST['topic_id'],
					) ) );
				}
			}

			$orderby = 'date';
			$order = 'desc';
			if ( ! empty( $_POST['order'] ) ) {
				list( $orderby, $order ) = explode( '_', $_POST['order'] );

				$args = apply_filters( 'fmwp_get_replies_args_by_order', $args, $orderby );
			}

			$args['orderby'] = array( $orderby => $order );
			$args = apply_filters( 'fmwp_get_replies_sort_summary', $args, $orderby, $order );

			$page = ! empty( $_POST['page'] ) ? $_POST['page'] : 1;

			$search_by_anchor = false;
			if ( ! empty( $_POST['reply_id'] ) && 1 == $page && FMWP()->user()->can_view_reply( get_current_user_id(), $_POST['reply_id'] ) ) {
				$reply = get_post( $_POST['reply_id'] );
				if ( ! empty( $reply ) && ! is_wp_error( $reply ) ) {
					$search_by_anchor = true;
				}
			}

			if ( $search_by_anchor ) {
				global $wpdb;

				$scroll_to = $reply->ID;
				$expand_child = false;

				$left_join = '';
				$where = '';
				$topic_id = false;
				if ( ! empty( $_REQUEST['topic_id'] ) ) {
					$topic = get_post( $_REQUEST['topic_id'] );

					if ( ! empty( $topic ) && ! is_wp_error( $topic ) ) {
						$left_join = "LEFT JOIN {$wpdb->postmeta} pm ON pm.post_id = p.ID";
						$where = ' ( pm.meta_key = \'fmwp_topic\' AND pm.meta_value = %d ) AND ';
						$topic_id = $_REQUEST['topic_id'];
					}
				}

				if ( $reply->post_parent != 0 ) {
					$reply = get_post( $reply->post_parent );

					$scroll_to = $reply->ID;
					$expand_child = true;

					if ( $reply->post_parent != 0 ) {
						$reply = get_post( $reply->post_parent );

						$scroll_to = $reply->ID;
					}
				}

				$above_count = 0;

				switch ( $orderby ) {
					default: {
						$above_count = apply_filters( 'fmwp_pre_reply_count_by_anchor', $above_count, $orderby, $order, $reply, $left_join, $where, $topic_id );
						break;
					}
					case 'date': {
						if ( $order == 'desc' ) {
							if ( $topic_id ) {
								$above_count = $wpdb->get_var( $wpdb->prepare(
									"SELECT COUNT(p.ID) 
									FROM {$wpdb->posts} p 
									{$left_join}
									WHERE p.post_parent = 0 AND
										  p.post_date >= %s AND
										  {$where}
										  p.ID <> %d",
									$reply->post_date,
									$_REQUEST['topic_id'],
									$reply->ID
								) );
							} else {
								$above_count = $wpdb->get_var( $wpdb->prepare(
									"SELECT COUNT(p.ID) 
									FROM {$wpdb->posts} p 
									WHERE p.post_parent = 0 AND
										  p.post_date >= %s AND
										  p.ID <> %d",
									$reply->post_date,
									$reply->ID
								) );
							}
						} else {
							if ( $topic_id ) {
								$above_count = $wpdb->get_var( $wpdb->prepare(
									"SELECT COUNT(p.ID) 
									FROM {$wpdb->posts} p 
									{$left_join}
									WHERE p.post_parent = 0 AND
										  p.post_date <= %s AND
										  {$where}
										  p.ID <> %d",
									$reply->post_date,
									$_REQUEST['topic_id'],
									$reply->ID
								) );
							} else {
								$above_count = $wpdb->get_var( $wpdb->prepare(
									"SELECT COUNT(p.ID) 
									FROM {$wpdb->posts} p 
									WHERE p.post_parent = 0 AND
										  p.post_date <= %s AND
										  p.ID <> %d",
									$reply->post_date,
									$reply->ID
								) );
							}
						}
						break;
					}
				}

				$next_page = floor( ( $above_count + 1 ) / FMWP()->options()->get_variable( 'replies_per_page' ) );
				$next_page = ( $next_page == 0 ) ? 1 : $next_page;

				$next_offset = ( $above_count + 1 ) - FMWP()->options()->get_variable( 'replies_per_page' ) * ( ( $above_count + 1 ) % $next_page );

				$args = array_merge( $args, array(
					'post_type'         => 'fmwp_reply',
					'posts_per_page'    => $above_count + 1,
					'post_status'       => $this->post_status,
					'post_parent'       => 0,
					'paged'             => $page,
				) );
			} else {

				$args = array_merge( $args, array(
					'post_type'         => 'fmwp_reply',
					'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
					'post_status'       => $this->post_status,
					'post_parent'       => 0,
					'paged'             => $page,
				) );

				if ( ! empty( $_REQUEST['offset'] ) ) {
					$args['offset'] = $_REQUEST['offset'];
					$args['posts_per_page'] = FMWP()->options()->get_variable( 'replies_per_page' ) - $args['offset'];
					$args['paged'] = 1;
				}
			}

			$response = array();

			$args['suppress_filters'] = false;

			$args = apply_filters( 'fmwp_ajax_get_replies_args', $args, $_REQUEST['topic_id'] );

			$replies = get_posts( $args );
			if ( ! empty( $replies ) ) {
				foreach ( $replies as $reply ) {
					$skip = apply_filters( 'fmwp_skip_reply_response', false, $reply );
					if ( $skip ) {
						continue;
					}

					$response[ $reply->ID ] = $this->response_data( $reply );
				}
			}

			if ( $search_by_anchor ) {
				wp_send_json_success( array( 'replies' => array_values( $response ), 'scroll_to' => $scroll_to, 'expand_child' => $expand_child, 'next_page' => $next_page, 'next_offset' => $next_offset ) );
			} else {
				wp_send_json_success( array_values( $response ) );
			}
		}


		function ajax_get_child_replies() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_REQUEST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}

			$reply = get_post( $_REQUEST['reply_id'] );
			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}


			$search_by_anchor = false;
			if ( ! empty( $_POST['search_reply'] ) && FMWP()->user()->can_view_reply( get_current_user_id(), $_POST['search_reply'] ) ) {
				$search_reply = get_post( $_POST['search_reply'] );
				if ( ! empty( $search_reply ) && ! is_wp_error( $search_reply ) ) {
					$search_by_anchor = true;
				}
			}

			$args = array(
				'meta_query' => array(
					'relation' => 'AND'
				),
			);

			$orderby = 'date';
			$order = 'desc';
			if ( ! empty( $_POST['order'] ) ) {
				list( $orderby, $order ) = explode( '_', $_POST['order'] );

				$args = apply_filters( 'fmwp_get_child_replies_args_by_order', $args, $orderby );
			}

			$args['orderby'] = array( $orderby => $order );
			$args = apply_filters( 'fmwp_get_child_replies_sort_summary', $args, $orderby, $order );

			$args = array_merge( $args, array(
				'post_parent'       => $_REQUEST['reply_id'],
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
			) );
			$args = apply_filters( 'fmwp_ajax_get_sub_replies_args', $args, $_REQUEST['reply_id'] );

			$replies = get_posts( $args );

			$response = array();
			if ( ! empty( $replies ) ) {
				foreach ( $replies as $reply ) {
					$response[ $reply->ID ] = $this->response_data( $reply );
				}
			}

			if ( $search_by_anchor ) {
				$scroll_to = $search_reply->ID;
				$expand_child = false;

				if ( ! in_array( $search_reply->ID, array_keys( $response ) ) ) {
					$scroll_to = $search_reply->post_parent;
					$expand_child = true;
				}
			}

			if ( $search_by_anchor ) {
				wp_send_json_success( array( 'replies' => array_values( $response ), 'scroll_to' => $scroll_to, 'expand_child' => $expand_child ) );
			} else {
				wp_send_json_success( array_values( $response ) );
			}
		}


		/**
		 * AJAX handler for Create Reply
		 *
		 */
		function ajax_create() {
			FMWP()->check_ajax_nonce( 'fmwp-create-reply' );

			if ( empty( $_POST['fmwp-reply'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply_data = $_POST['fmwp-reply'];

			if ( empty( $reply_data['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_reply( $reply_data['topic_id'] ) ) {
				$text = apply_filters( 'fmwp_reply_disabled_reply_text', __( 'You haven\'t capabilities to make this action', 'forumwp' ), $reply_data['topic_id'] );
				wp_send_json_error( $text );
			}

			$forum_id = FMWP()->topic()->get_forum_id( $reply_data['topic_id'] );

			if ( empty( $forum_id ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			$errors = array();
			if ( empty( $reply_data['content'] ) ) {
				$errors[] = array( 'field' => 'wp-fmwpreplycontent-wrap', 'message' => __( 'Content is required', 'forumwp' ) );
			}

			if ( count( $errors ) ) {
				wp_send_json_error( array( 'errors' => $errors ) );
			}

			$last_reply_time = get_user_meta( get_current_user_id(), 'fmwp_latest_reply_date', true );
			$reply_delay = FMWP()->options()->get( 'reply_throttle' );
			if ( ! empty( $last_reply_time ) && $last_reply_time + $reply_delay > time() ) {
				wp_send_json_error( sprintf( __( 'You cannot leave replies faster than %s seconds', 'forumwp' ), $reply_delay ) );
			}

			$args = array(
				'forum_id'  => $forum_id,
				'topic_id'  => $reply_data['topic_id'],
				'content'   => $reply_data['content']
			);

			if ( ! empty( $reply_data['parent_id'] ) ) {
				$parent_reply = $this->exists( $reply_data['parent_id'] );
				if ( ! empty( $parent_reply ) ) {
					$args['post_parent'] = $reply_data['parent_id'];
				}
			}

			$args = apply_filters( 'fmwp_ajax_create_reply_args', $args, $reply_data );

			$reply_id = $this->create( $args );
			$reply = get_post( $reply_id );

			$response = $this->response_data( $reply, true );

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Edit Reply
		 *
		 */
		function ajax_edit() {
			FMWP()->check_ajax_nonce( 'fmwp-create-reply' );

			if ( empty( $_POST['fmwp-reply'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply_data = $_POST['fmwp-reply'];

			if ( empty( $reply_data['reply_id'] ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			$reply = get_post( $reply_data['reply_id'] );
			if ( ! FMWP()->user()->can_edit_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to edit this reply', 'forumwp' ) );
			}

			$errors = array();
			if ( empty( $reply_data['content'] ) ) {
				$errors[] = array( 'field' => 'wp-fmwpreplycontent-wrap', 'message' => __( 'Content is required', 'forumwp' ) );
			}

			if ( count( $errors ) ) {
				wp_send_json_error( array( 'errors' => $errors ) );
			}

			$args = array(
				'reply_id'  => $reply_data['reply_id'],
				'content'   => $reply_data['content']
			);

			if ( ! $this->edit( $args ) ) {
				wp_send_json_error( __( 'Something is wrong with the data', 'forumwp' ) );
			} else {
				do_action( 'fmwp_reply_edited', $reply_data['reply_id'], $reply_data );
			}

			$reply = get_post( $reply_data['reply_id'] );

			$response = $this->response_data( $reply );
			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Delete Reply
		 *
		 */
		function ajax_trash() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply = get_post( $_POST['reply_id'] );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to move this reply to trash', 'forumwp' ) );
			}

			$this->move_to_trash( $_POST['reply_id'] );

			$reply = get_post( $_POST['reply_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ) ) );
		}


		/**
		 * AJAX handler for Delete Reply
		 *
		 */
		function ajax_restore() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply = get_post( $_POST['reply_id'] );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to restore this reply', 'forumwp' ) );
			}

			$this->restore( $_POST['reply_id'] );

			$reply = get_post( $_POST['reply_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ), 'status' => $reply->post_status, ) );
		}


		/**
		 * AJAX handler for Delete Reply
		 *
		 */
		function ajax_delete() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply = get_post( $_POST['reply_id'] );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to delete this reply', 'forumwp' ) );
			}

			$topic_id = $this->get_topic_id( $_POST['reply_id'] );

			$sub_replies = $this->delete( $_POST['reply_id'] );

			$sub_delete = FMWP()->options()->get( 'reply_delete' );

			$child_replies = array();
			if ( $sub_delete == 'change_level' ) {
				if ( ! empty( $sub_replies ) ) {
					foreach ( $sub_replies as $reply_id ) {
						$reply = get_post( $reply_id );
						$child_replies[] = $this->response_data( $reply );
					}
				}
			}

			wp_send_json_success( array(
				'sub_delete'    => $sub_delete,
				'child_replies' => $child_replies,
				'statistic'     => array(
					'replies'   => FMWP()->topic()->get_statistics( $topic_id, 'replies' ),
				)
			) );
		}


		/**
		 * AJAX handler for get reply edit
		 *
		 */
		function ajax_get_reply() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid reply ID', 'forumwp' ) );
			}

			$reply = get_post( $_POST['reply_id'] );
			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_edit_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to edit this reply', 'forumwp' ) );
			}

			$response = array(
				'id'            => $reply->ID,
				'parent_id'     => $reply->post_parent,
				'orig_content'  => get_post_meta( $reply->ID, 'fmwp_original_content', true ),
				'content'       => nl2br( $reply->post_content ),
			);

			$response = apply_filters( 'fmwp_ajax_get_reply_args', $response, $reply );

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

			if ( $this->is_trashed( $_POST['reply_id'] ) || $this->is_spam( $_POST['reply_id'] ) || $this->is_pending( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$likes_author = get_current_user_id();
			if ( 'like' === $_POST['like_action'] ) {
				$this->like( $_POST['reply_id'], $likes_author );
			} elseif ( 'unlike' === $_POST['like_action'] ) {
				$this->unlike( $_POST['reply_id'], $likes_author );
			}

			$topic_id = $this->get_topic_id( $_POST['reply_id'] );

			wp_send_json_success( array(
				'count'         => $this->get_likes_count( $_POST['reply_id'] ),
			) );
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

			if ( $this->is_trashed( $_POST['reply_id'] ) || $this->is_spam( $_POST['reply_id'] ) || $this->is_pending( $_POST['reply_id'] ) ) {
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
		function ajax_report() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Empty Reply ID', 'forumwp' ) );
			}

			$user_id = get_current_user_id();

			$report_id = FMWP()->reports()->add( $_POST['reply_id'], $user_id );
			if ( ! empty( $report_id ) ) {
				$reply = get_post( $_POST['reply_id'] );
				wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ) ) );
			} else {
				wp_send_json_error( __( 'Something wrong with reports', 'forumwp' ) );
			}
		}


		/**
		 *
		 */
		function ajax_unreport() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Empty Reply ID', 'forumwp' ) );
			}

			$user_id = get_current_user_id();

			$removed = FMWP()->reports()->remove( $_POST['reply_id'], $user_id );

			if ( $removed ) {
				$reply = get_post( $_POST['reply_id'] );
				wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ) ) );
			} else {
				wp_send_json_error( __( 'Security Issue', 'forumwp' ) );
			}
		}


		/**
		 *
		 */
		function ajax_spam() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply = get_post( $_POST['reply_id'] );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_spam_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to mark this reply as spam', 'forumwp' ) );
			}

			$this->spam( $_POST['reply_id'] );

			$reply = get_post( $_POST['reply_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ) ) );
		}


		/**
		 *
		 */
		function ajax_restore_spam() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply = get_post( $_POST['reply_id'] );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_restore_spam_reply( get_current_user_id(), $reply ) ) {
				wp_send_json_error( __( 'You do not have the ability to restore this reply from spam', 'forumwp' ) );
			}

			$this->restore_spam( $_POST['reply_id'] );

			$reply = get_post( $_POST['reply_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ) ) );
		}


		/**
		 * Set statuses
		 */
		function init_statuses() {
			$this->post_status = array( 'publish' );
			if ( is_user_logged_in() ) {
				$this->post_status[] = 'pending';
				if ( current_user_can( 'manage_fmwp_replies_all' ) ) {
					$this->post_status[] = 'trash';
					$this->post_status[] = 'fmwp_spam';
					//$this->post_status[] = 'pending';
				} elseif ( current_user_can( 'manage_fmwp_replies_own' ) ) {
					//$this->post_status[] = 'pending';
				}
			}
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

			update_user_meta( $post->post_author, 'fmwp_latest_reply_date', time() );

			update_post_meta( $post_ID, 'fmwp_likes', array() );
			update_post_meta( $post_ID, 'fmwp_likes_count', 0 );
		}


		/**
		 * @param \WP_Post $reply
		 *
		 * @return array
		 */
		function build_replies_avatars( $reply ) {
			$child = array();

			$args = array(
				'post_parent'       => $reply->ID,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
				'order_by'          => 'post_date',
				'order'             => 'desc',
				'fields'            => array( 'post_author' )
			);
			$args = apply_filters( 'fmwp_ajax_get_sub_replies_args', $args, $reply->ID );
			$child_replies = get_posts( $args );

			if ( ! empty( $child_replies ) && ! is_wp_error( $child_replies ) ) {
				foreach ( $child_replies as $child_reply ) {

					$author = get_userdata( $child_reply->post_author );
					$child[ $author->ID ] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ) );

					if ( count( $child ) === 3 ) {
						break;
					}
				}
			}

			return array_values( $child );
		}


		/**
		 * Get replies topic ID
		 *
		 * @param $reply_id
		 *
		 * @return int
		 */
		function get_topic_id( $reply_id ) {
			$topic_id = get_post_meta( $reply_id, 'fmwp_topic', true );
			if ( empty( $topic_id ) ) {
				$topic_id = false;
			}
			return (int) $topic_id;
		}


		/**
		 * @param $reply_id
		 *
		 * @return bool
		 */
		function has_children( $reply_id ) {
			$args = array(
				'post_parent'       => $reply_id,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
				'fields'            => 'ids'
			);

			if ( $this->is_child( $reply_id ) ) {
				$args = apply_filters( 'fmwp_ajax_get_subsub_replies_args', $args, $reply_id );
			} else {
				$args = apply_filters( 'fmwp_ajax_get_sub_replies_args', $args, $reply_id );
			}

			$child_replies = get_posts( $args );

			if ( ! is_wp_error( $child_replies ) && ! empty( $child_replies ) ) {
				return true;
			}

			return false;
		}


		/**
		 * @param $reply_id
		 *
		 * @return bool
		 */
		function is_child( $reply_id ) {
			$reply = get_post( $reply_id );

			if ( empty( $reply ) || is_wp_error( $reply ) ) {
				return false;
			}

			if ( ! empty( $reply->post_parent ) ) {
				$post_parent = get_post( $reply->post_parent );

				if ( empty( $post_parent ) || is_wp_error( $post_parent ) ) {
					return false;
				} else {
					return true;
				}
			}

			return false;
		}


		/**
		 * @param array $data
		 *
		 * @return int
		 */
		function create( $data ) {
			$topic = get_post( $data['topic_id'] );
			$author = ! empty( $data['author_id'] ) ? $data['author_id'] : get_current_user_id();

			$args = array(
				'post_type'     => 'fmwp_reply',
				'post_status'   => 'publish',
				'post_title'    => sprintf( __( 'Reply To: %s', 'forumwp' ), $topic->post_title ),
				'post_content'  => $data['content'],
				'post_author'   => $author,
				'post_parent'   => isset( $data['post_parent'] ) ? $data['post_parent'] : 0,
			);

			$output['link'] = '';
			if ( $orig_content = trim( $data['content'] ) ) {
				$safe_content = $this->sanitize_content( $orig_content );

				$safe_content = $this->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );

				$args['post_content'] = $safe_content;
				$args['orig_content'] = $orig_content;
			}

			$args = apply_filters( 'fmwp_create_reply_args', $args );
			$reply_id = wp_insert_post( $args );

			update_post_meta( $reply_id, 'fmwp_forum', $data['forum_id'] );
			update_post_meta( $reply_id, 'fmwp_topic', $data['topic_id'] );


			do_action( 'fmwp_reply_created', $reply_id, $data );

			update_post_meta( $data['topic_id'], 'fmwp_last_update', time() );
			update_post_meta( $data['forum_id'], 'fmwp_last_update', time() );

			$replies_count = get_post_meta( $data['topic_id'], 'fmwp_count_replies', true );
			$replies_count = empty( $replies_count ) ? 0 : $replies_count;
			update_post_meta( $data['topic_id'], 'fmwp_count_replies', $replies_count + 1 );

			$this->update_mentions( $reply_id, $args['orig_content'] );

			if ( isset( $safe_content ) ) {
				update_post_meta( $reply_id, 'fmwp_original_content', $args['orig_content'] );
				$output['orig_content'] = stripslashes_deep( $args['orig_content'] );
			}

			do_action( 'fmwp_reply_create_completed', $reply_id );

			return $reply_id;
		}


		/**
		 * @param array $data
		 *
		 * @return int
		 */
		function edit( $data ) {
			$args = array(
				'ID'            => $data['reply_id'],
				'post_content'  => $data['content'],
			);

			if ( $orig_content = trim( $data['content'] ) ) {
				$safe_content = $this->sanitize_content( $orig_content );

				$safe_content = $this->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
				$args['post_content'] = $safe_content;
				$args['orig_content'] = $orig_content;
			}

			$args = apply_filters( 'fmwp_edit_reply_args', $args );
			$reply_id = wp_update_post( $args );

			if ( ! is_wp_error( $reply_id ) ) {
				$this->update_mentions( $reply_id, $args['orig_content'] );

				if ( isset( $safe_content ) ) {
					update_post_meta( $reply_id, 'fmwp_original_content', $args['orig_content'] );
				}

				$topic_id = get_post_meta( $reply_id, 'fmwp_topic', true );
				update_post_meta( $topic_id, 'fmwp_last_update', time() );

				$forum_id = FMWP()->topic()->get_forum_id( $topic_id );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

				do_action( 'fmwp_reply_edit_completed', $reply_id );
			}

			return $reply_id;
		}


		/**
		 * Spam Reply handler
		 *
		 * @param $reply_id
		 */
		function spam( $reply_id ) {
			$post = get_post( $reply_id );

			if ( empty( $post ) || is_wp_error( $post ) ) {
				return;
			}

			if ( $post->post_status === 'fmwp_spam' ) {
				return;
			}

			update_post_meta( $post->ID, 'fmwp_prev_status', $post->post_status );

			wp_update_post( array(
				'ID'            => $post->ID,
				'post_status'   => 'fmwp_spam'
			) );

			do_action( 'fmwp_after_spam_reply', $reply_id );
		}


		/**
		 * Restore from Trash Reply handler
		 *
		 * @param $reply_id
		 */
		function restore_spam( $reply_id ) {
			$post = get_post( $reply_id );

			if ( empty( $post ) || is_wp_error( $post ) ) {
				return;
			}

			if ( $post->post_status !== 'fmwp_spam' ) {
				return;
			}

			$prev_status = get_post_meta( $post->ID, 'fmwp_prev_status', true );
			if ( empty( $prev_status ) ) {
				$prev_status = 'publish';
			}

			wp_update_post( array(
				'ID'            => $post->ID,
				'post_status'   => $prev_status
			) );

			delete_post_meta( $post->ID, 'fmwp_prev_status' );

			do_action( 'fmwp_after_restore_spam_reply', $post->ID );
		}


		/**
		 * Delete Reply handler
		 *
		 * @param $reply_id
		 */
		function move_to_trash( $reply_id ) {
			$post = get_post( $reply_id );

			if ( empty( $post ) || is_wp_error( $post ) ) {
				return;
			}

			if ( $post->post_status === 'trash' ) {
				return;
			}

			update_post_meta( $post->ID, 'fmwp_prev_status', $post->post_status );

			wp_update_post( array(
				'ID'            => $post->ID,
				'post_status'   => 'trash'
			) );

			do_action( 'fmwp_after_trash_reply', $reply_id );
		}


		/**
		 * Restore from Trash Reply handler
		 *
		 * @param $reply_id
		 */
		function restore( $reply_id ) {
			$post = get_post( $reply_id );

			if ( empty( $post ) || is_wp_error( $post ) ) {
				return;
			}

			if ( $post->post_status !== 'trash' ) {
				return;
			}

			$prev_status = get_post_meta( $post->ID, 'fmwp_prev_status', true );
			if ( empty( $prev_status ) ) {
				$prev_status = 'publish';
			}

			wp_update_post( array(
				'ID'            => $post->ID,
				'post_status'   => $prev_status
			) );

			delete_post_meta( $post->ID, 'fmwp_prev_status' );

			do_action( 'fmwp_after_restore_reply', $post->ID );
		}


		/**
		 * Delete Reply handler
		 *
		 * @param $reply_id
		 * @return array
		 */
		function delete( $reply_id ) {
			$reply = get_post( $reply_id );

			$post_status = array( 'publish' );

			$replies_delta = 0;

			if ( ! empty( $reply ) && ! is_wp_error( $reply ) ) {
				$topic_id = get_post_meta( $reply_id, 'fmwp_topic', true );

				update_post_meta( $topic_id, 'fmwp_last_update', time() );
				$forum_id = FMWP()->topic()->get_forum_id( $topic_id );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

				$replies_count = get_post_meta( $topic_id, 'fmwp_count_replies', true );
				$replies_count = empty( $replies_count ) ? 0 : $replies_count;

				$replies_delta--;
				wp_delete_post( $reply_id );

				do_action( 'fmwp_after_delete_reply', $reply_id );

				$sub_delete = FMWP()->options()->get( 'reply_delete' );
				if ( $sub_delete === 'sub_delete' ) {
					$child_replies = get_posts( array(
						'post_parent'       => $reply_id,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'fields'            => 'ids'
					) );

					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $sub_id ) {
							$replies_delta--;
							wp_delete_post( $sub_id );

							do_action( 'fmwp_after_delete_reply', $sub_id );

							if ( empty( $reply->post_parent ) ) {
								$subsub_replies = get_posts( array(
									'post_parent'       => $sub_id,
									'post_type'         => 'fmwp_reply',
									'posts_per_page'    => -1,
									'post_status'       => $post_status,
									'fields'            => 'ids'
								) );

								if ( ! empty( $subsub_replies ) ) {
									foreach ( $subsub_replies as $subsub_id ) {
										$replies_delta--;
										wp_delete_post( $subsub_id );

										do_action( 'fmwp_after_delete_reply', $subsub_id );
									}
								}
							}
						}
					}

					update_post_meta( $topic_id, 'fmwp_count_replies', $replies_count + $replies_delta );

					return array();
				} elseif ( $sub_delete === 'change_level' ) {
					$child_replies = get_posts( array(
						'post_parent'       => $reply_id,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'fields'            => 'ids'
					) );

					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $sub_id ) {
							wp_update_post( array(
								'ID' => $sub_id,
								'post_parent' => $reply->post_parent
							) );
						}
					}

					update_post_meta( $topic_id, 'fmwp_count_replies', $replies_count + $replies_delta );

					return $child_replies;
				}
			}

			return array();
		}


		/**
		 * @param $reply_id
		 * @param $user_id
		 */
		function like( $reply_id, $user_id ) {
			if ( $this->is_trashed( $reply_id ) || $this->is_spam( $reply_id ) || $this->is_pending( $reply_id ) ) {
				return;
			}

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
			if ( $this->is_trashed( $reply_id ) || $this->is_spam( $reply_id ) || $this->is_pending( $reply_id ) ) {
				return;
			}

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
		 *
		 * @return array
		 */
		function get_likes_count( $reply_id ) {
			$likes = get_post_meta( $reply_id, 'fmwp_likes_count', true );
			if ( empty( $likes ) ) {
				$likes = 0;
			}
			return $likes;
		}


		/**
		 * @param $reply_id
		 * @param $likes
		 */
		function save_likes( $reply_id, $likes ) {
			update_post_meta( $reply_id, 'fmwp_likes', $likes );
			update_post_meta( $reply_id, 'fmwp_likes_count', count( $likes ) );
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


		/**
		 * @param $reply_id
		 * @param $user_id
		 */
		function add_bookmark( $reply_id, $user_id ) {
			if ( $this->is_trashed( $reply_id ) || $this->is_spam( $reply_id ) || $this->is_pending( $reply_id ) ) {
				return;
			}

			$bookmarks = $this->get_bookmarks( $user_id );
			if ( ! in_array( $reply_id, $bookmarks ) ) {
				$bookmarks[] = $reply_id;
				$this->save_bookmarks( $user_id, $bookmarks );
			}
		}


		/**
		 * @param $reply_id
		 * @param $user_id
		 */
		function remove_bookmark( $reply_id, $user_id ) {
			if ( $this->is_trashed( $reply_id ) || $this->is_spam( $reply_id ) || $this->is_pending( $reply_id ) ) {
				return;
			}

			$bookmarks = $this->get_bookmarks( $user_id );
			if ( in_array( $reply_id, $bookmarks ) ) {
				unset( $bookmarks[ array_search( $reply_id, $bookmarks ) ] );
				$this->save_bookmarks( $user_id, $bookmarks );
			}
		}


		/**
		 * @param $reply_id
		 * @param $user_id
		 *
		 * @return bool
		 */
		function in_bookmarks( $reply_id, $user_id ) {
			$bookmarks = $this->get_bookmarks( $user_id );
			return in_array( $reply_id, $bookmarks );
		}


		/**
		 * @param $user_id
		 *
		 * @return array
		 */
		function get_bookmarks( $user_id ) {
			$bookmarks = get_user_meta( $user_id, 'fmwp_bookmarks', true );
			if ( empty( $bookmarks ) ) {
				$bookmarks = array();
			}
			return $bookmarks;
		}


		/**
		 * @param $user_id
		 * @param $bookmarks
		 */
		function save_bookmarks( $user_id, $bookmarks ) {
			update_user_meta( $user_id, 'fmwp_bookmarks', $bookmarks );
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_replies_by_author( $user_id, $args = array() ) {
			$post_status = array( 'publish' );

			$args = array_merge( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'author'            => $user_id,
				'order'             => 'desc'
			), $args );

			$args = apply_filters( 'fmwp_ajax_get_replies_by_author_args', $args );

			$replies = get_posts( $args );

			if ( empty( $replies ) || is_wp_error( $replies ) ) {
				$replies = array();
			}

			return $replies;
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_bookmarks_by_author( $user_id, $args = array() ) {
			$bookmarks = array();

			$all_bookmark_ids = $this->get_bookmarks( $user_id );
			if ( empty( $all_bookmark_ids ) ) {
				return $bookmarks;
			}

			$args = array_merge( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => FMWP()->reply()->post_status,
				'include'           => $all_bookmark_ids,
				'order'             => 'desc'
			), $args );

			$args = apply_filters( 'fmwp_ajax_get_replies_args', $args, null );

			$bookmarks = get_posts( $args );
			if ( empty( $bookmarks ) || is_wp_error( $bookmarks ) ) {
				$bookmarks = array();
			}

			return $bookmarks;
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_likes_by_author( $user_id, $args ) {
			$args = array_merge( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => FMWP()->reply()->post_status,
				'meta_query'        => array(
					array(
						'key'       => 'fmwp_likes',
						'value'     => serialize( intval( $user_id ) ),
						'compare'   => 'LIKE'
					)
				),
				'order'             => 'desc'
			), $args );

			$args = apply_filters( 'fmwp_ajax_get_replies_args', $args, null );

			$likes = get_posts( $args );
			if ( empty( $likes ) || is_wp_error( $likes ) ) {
				$likes = array();
			}

			return $likes;
		}



		/**
		 * @param \WP_Post $reply
		 *
		 * @return array
		 */
		function get_author_tags( $reply ) {
			$tags = array();

			if ( FMWP()->options()->get( 'reply_user_role' ) ) {
				global $wp_roles;
				$user = get_userdata( $reply->post_author );
				$user_roles = FMWP()->user()->get_roles( $user );

				if ( ! empty( $user_roles ) ) {
					foreach ( $user_roles as $role ) {
						$name = translate_user_role( $wp_roles->roles[ $role ]['name'] );
						$tags[] = array(
							'title' => $name,
						);
					}
				}
			}

			return $tags;
		}


		function status_tags() {
			$tags = array();
			if ( is_user_logged_in() ) {
				$tags['pending'] = array(
					'title' => __( 'Pending', 'forumwp' )
				);
				if ( current_user_can( 'manage_fmwp_replies_all' ) ) {
					$tags['trashed'] = array(
						'title' => __( 'Trashed', 'forumwp' )
					);
					$tags['spam'] = array(
						'title' => __( 'Spam', 'forumwp' )
					);
				}
				$tags['reported'] = array(
					'title' => __( 'Reported', 'forumwp' )
				);
			}

			$statuses = apply_filters( 'fmwp_reply_status_tags', $tags );

			return $statuses;
		}


		/**
		 *
		 * @param \WP_Post $reply
		 * @param int|bool $user_id
		 *
		 * @return array
		 */
		function actions_list( $reply, $user_id = false ) {
			//Topic dropdown actions
			$items = array();

			if ( ! $user_id ) {
				if ( is_user_logged_in() ) {
					$user_id = get_current_user_id();
				} else {
					return $items;
				}
			}

			if ( $reply->post_status != 'trash' ) {
				if ( FMWP()->user()->can_edit_reply( $user_id, $reply ) ) {
					if ( $reply->post_author == $user_id ) {

						$topic_id = $this->get_topic_id( $reply->ID );
						$topic = get_post( $topic_id );

						if ( $topic->post_status != 'fmwp_locked' ) {
							$items = array_merge( $items, array(
								'fmwp-edit-reply' => __( 'Edit reply', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
							'fmwp-edit-reply'   => __( 'Edit reply', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
					$items = array_merge( $items, array(
						'fmwp-trash-reply'  => __( 'Move to trash', 'forumwp' ),
					) );

					if ( $user_id != $reply->post_author && $reply->post_status != 'fmwp_spam' ) {
						$items['fmwp-mark-spam-reply'] = __( 'Mark as spam', 'forumwp' );
					}

					if ( $user_id != $reply->post_author && $reply->post_status == 'fmwp_spam' ) {
						$items['fmwp-restore-spam-reply'] = __( 'Isn\'t spam', 'forumwp' );
					}
				}

				if ( $user_id != $reply->post_author ) {
					if ( ! FMWP()->reports()->is_reported_by_user( $reply->ID, $user_id ) ) {
						$items = array_merge( $items, array(
							'fmwp-report-reply' => __( 'Report reply', 'forumwp' ),
						) );
					}

					if ( FMWP()->reports()->is_reported( $reply->ID ) && FMWP()->user()->can_unreport( $user_id, $reply->ID ) ) {
						$items = array_merge( $items, array(
							'fmwp-unreport-reply' => __( 'Un-report reply', 'forumwp' ),
						) );
					}
				}
			} else {
				if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
					$items = array_merge( $items, array(
						'fmwp-restore-reply'    => __( 'Restore reply', 'forumwp' ),
						'fmwp-remove-reply'     => __( 'Remove reply', 'forumwp' ),
					) );
				}
			}

			$items = apply_filters( 'fmwp_reply_dropdown_actions', $items, $user_id, $reply );
			$items = array_unique( $items );

			return $items;
		}


		function get_reported_count() {
			return 0;
		}
	}
}