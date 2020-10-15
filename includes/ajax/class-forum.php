<?php
namespace fmwp\ajax;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\ajax\Forum' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\ajax
	 */
	class Forum extends Post {


		/**
		 * @var array
		 */
		var $statuses = array();


		/**
		 * @var array
		 */
		var $visibilities = array();


		/**
		 * Forum constructor.
		 */
		function __construct() {
			parent::__construct();
		}


		/**
		 * @param int|\WP_Post $forum
		 *
		 * @return array
		 */
		function response_data( $forum ) {
			if ( is_numeric( $forum ) ) {
				$forum = get_post( $forum );

				if ( empty( $forum ) || is_wp_error( $forum ) ) {
					return array();
				}
			}

			$author = get_userdata( $forum->post_author );
			$post_status = apply_filters( 'fmwp_forums_topics_statuses', array( 'publish', 'fmwp_locked' ), $forum );

			$topics = get_posts( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'meta_key'          => 'fmwp_forum',
				'meta_value'        => $forum->ID,
				'fields'            => 'ids',
				'orderby'           => 'date',
				'order'             => 'DESC',
			) );
			$topics_count = ( ! empty( $topics ) && ! is_wp_error( $topics ) ) ? count( $topics ) : 0;

			$replies = get_posts( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'meta_key'          => 'fmwp_forum',
				'meta_value'        => $forum->ID,
				'fields'            => array( 'ID', 'post_author' ),
				'orderby'           => 'date',
				'order'             => 'desc',
			) );
			$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

			$respondents = array();
			foreach ( $replies as $reply ) {
				if ( $reply->post_author == $forum->post_author ) {
					continue;
				}

				$respondents[] = $reply->post_author;
			}
			$respondents_count = count( array_unique( $respondents ) );

			$people = array();
			$people[ $forum->post_author ] = array(
				'avatar' => FMWP()->user()->get_avatar( $forum->post_author, 'inline', 60 ),
			);

			if ( ! empty( $replies[0] ) ) {
				$people[ $replies[0]->post_author ] = array(
					'avatar' => FMWP()->user()->get_avatar( $replies[0]->post_author, 'inline', 60 ),
				);
			}


			$last_topic = false;
			$last_topic_url = '';
			if ( ! empty( $topics ) ) {
				$last_topic = get_post( $topics[0] );
				$last_topic_url = get_permalink( $last_topic );
				$last_topic = $last_topic->post_title;
			}

			$dropdown_actions = FMWP()->common()->forum()->actions_list( $forum, get_current_user_id() );

			$thumbnail = get_the_post_thumbnail( $forum, 'thumbnail' );
			$icon = false;
			$icon_color = false;
			$icon_bgcolor = false;

			if ( empty( $thumbnail ) ) {
				$icon = get_post_meta( $forum->ID, 'fmwp_icon', true );
				if ( ! empty( $icon ) ) {
					$icon_bgcolor = get_post_meta( $forum->ID, 'fmwp_icon_bgcolor', true );
					$icon_bgcolor = empty( $icon_bgcolor ) ? '#000' : $icon_bgcolor;

					$icon_color = get_post_meta( $forum->ID, 'fmwp_icon_color', true );
					$icon_color = empty( $icon_color ) ? '#fff' : $icon_color;
				}
			}

			$last_upgrade = get_post_meta( $forum->ID, 'fmwp_last_update', true );
			$last_upgrade = ! empty( $last_upgrade ) ? human_time_diff( $last_upgrade ) : human_time_diff( strtotime( $forum->post_date ) );

			$forum_args = array(
				'forum_id'          => $forum->ID,
				'title'             => $forum->post_title,
				'permalink'         => get_permalink( $forum->ID ),
				'author'            => FMWP()->user()->display_name( $author ),
				'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'last_upgrade'      => $last_upgrade,
				'content'           => apply_filters( 'the_content', $forum->post_content, $forum->ID ),
				'strip_content'     => wp_strip_all_tags( apply_filters( 'the_content', $forum->post_content, $forum->ID ) ),
				'excerpt'           => get_the_excerpt( $forum ),
				'topics'            => $topics_count,
				'replies'           => $replies_count,
				'thumbnail'         => $thumbnail,
				'icon'              => $icon,
				'icon_color'        => $icon_color,
				'icon_bgcolor'      => $icon_bgcolor,
				'dropdown_actions'  => $dropdown_actions,
				'respondents_count' => $respondents_count,
				'latest_topic'      => $last_topic,
				'latest_topic_url'  => $last_topic_url,
				'people'            => $people,
				'is_trashed'        => FMWP()->common()->forum()->is_trashed( $forum->ID ),
				'is_locked'         => FMWP()->common()->forum()->is_locked( $forum->ID ),
			);

			if ( FMWP()->options()->get( 'forum_categories' ) ) {
				$forum_categories = FMWP()->common()->forum()->get_categories( $forum->ID );

				$categories_data = array();
				foreach ( $forum_categories as $tag ) {
					$categories_data[] = array(
						'href' => get_term_link( $tag->term_id, 'fmwp_forum_category' ),
						'name' => $tag->name
					);
				}
				$forum_args['categories'] = $categories_data;
			}

			return $forum_args;
		}


		function ajax_get_forums() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			$response = array();

			$post_status = array( 'publish', 'fmwp_locked' );
			if ( is_user_logged_in() ) {
				if ( current_user_can( 'manage_fmwp_forums_all' ) ) {
					$post_status[] = 'pending';
//					$post_status[] = 'trash';
				} else if ( current_user_can( 'manage_fmwp_forums_own' ) ) {
					$post_status[] = 'pending';
				}

			}

			$query_args = array(
				'post_type'         => 'fmwp_forum',
				'post_status'       => $post_status,
				'posts_per_page'    => FMWP()->options()->get_variable( 'forums_per_page' ),
				'paged'             => $_REQUEST['page'],
			);

			$query_args['meta_query'] = array(
				'relation'  => 'AND',
			);

			if ( is_user_logged_in() ) {
				$query_args['meta_query'][] = array(
					'key'       => 'fmwp_visibility',
					'value'     => 'hidden',
					'compare'   => '!=',
				);
			} else {
				$query_args['meta_query'][] = array(
					'key'       => 'fmwp_visibility',
					'value'     => 'public',
					'compare'   => '=',
				);
			}

			if ( ! empty( $_POST['search'] ) ) {
				$query_args['s'] = $_POST['search'];
			}

			if ( ! empty( $_POST['category'] ) ) {
				$query_args['tax_query'] = array(
					array(
						'taxonomy'          => 'fmwp_forum_category',
						'field'             => 'id',
						'terms'             => $_POST['category'],
						'include_children'  => isset( $_POST['with_sub'] ) ? (bool) $_POST['with_sub'] : true,
					),
				);
			}

			$query_args['orderby'] = array( 'date' => 'desc' );

			if ( ! empty( $_POST['order'] ) ) {
				list( $orderby, $order ) = explode( '_', $_POST['order'] );

				if ( $orderby === 'order' ) {
					$query_args['meta_query'][] = array(
						'relation'  => 'OR',
						array(
							'key'       => 'fmwp_order',
							'compare'   => 'EXISTS',
						),
						'order_meta'    => array(
							'key'       => 'fmwp_order',
							'compare'   => 'NOT EXISTS'
						),
					);

					$query_args['orderby'] = array( 'order_meta' => $order, 'date' => $order );
				}
			}

			$query_args['suppress_filters'] = false;
			$query_args = apply_filters( 'fmwp_pre_get_forums_arguments', $query_args );

			//get all forums not hidden
			$forums = get_posts( $query_args );

			if ( ! empty( $forums ) ) {
				foreach ( $forums as $forum ) {
					$response[] = $this->response_data( $forum );
				}
			}

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Delete Forum
		 *
		 */
		function ajax_trash() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You do not have the ability to move this forum to trash', 'forumwp' ) );
			}

			FMWP()->common()->forum()->move_to_trash( $_POST['forum_id'] );

			$forum = get_post( $_POST['forum_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => FMWP()->common()->forum()->actions_list( $forum, get_current_user_id() )
			) );
		}


		/**
		 * AJAX handler for Restore Forum
		 *
		 */
		function ajax_restore() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You do not have the ability to restore this forum', 'forumwp' ) );
			}

			FMWP()->common()->forum()->restore( $_POST['forum_id'] );

			$forum = get_post( $_POST['forum_id'] );
			wp_send_json_success( array(
				'status'            => $forum->post_status,
				'dropdown_actions'  => FMWP()->common()->forum()->actions_list( $forum, get_current_user_id() )
			) );
		}


		/**
		 * AJAX handler for Delete Forum
		 *
		 */
		function ajax_delete() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You do not have the ability to delete this forum', 'forumwp' ) );
			}

			FMWP()->common()->forum()->delete( $_POST['forum_id'] );

			$post_status = array( 'publish', 'fmwp_locked' );
			if ( is_user_logged_in() ) {
				if ( current_user_can( 'manage_fmwp_forums_all' ) ) {
					$post_status[] = 'pending';
//					$post_status[] = 'trash';
				} elseif ( current_user_can( 'manage_fmwp_forums_own' ) ) {
					$post_status[] = 'pending';
				}
			}

			$query_args = array(
				'post_type'         => 'fmwp_forum',
				'post_status'       => $post_status,
				'meta_query'        => array(
					array(
						'key'       => 'fmwp_visibility',
						'value'     => 'hidden',
						'compare'   => '!=',
					)
				),
				'posts_per_page'    => FMWP()->options()->get_variable( 'forums_per_page' ),
				'paged'             => 1,
			);

			//get all forums not hidden
			$forums = get_posts( $query_args );

			if ( ! empty( $forums ) ) {
				$forums = count( $forums );
			} else {
				$forums = 0;
			}

			wp_send_json_success( array(
				'message'   => __( 'Forum was deleted successfully.', 'forumwp' ),
				'statistic' => array( 'forums' => $forums ),
			) );
		}


		/**
		 * AJAX handler for get forum edit
		 *
		 */
		function ajax_get_forum() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid forum ID', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );
			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_edit_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to edit this forum', 'forumwp' ) );
			}

			$original_content = get_post_meta( $forum->ID, 'fmwp_original_content', true );
			$original_content = empty( $original_content ) ? $forum->post_content : $original_content;

			$response = array(
				'id'            => $forum->ID,
				'orig_content'  => $original_content,
				'content'       => nl2br( $forum->post_content ),
				'title'         => $forum->post_title,
				'categories'    => FMWP()->common()->forum()->get_categories( $forum->ID, 'names' ),
			);

			$response = apply_filters( 'fmwp_ajax_get_forum_args', $response, $forum );

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Forum Form
		 *
		 */
		function ajax_create() {
			FMWP()->ajax()->check_nonce( 'fmwp-create-forum' );

			if ( ! FMWP()->user()->can_create_forum() ) {
				wp_send_json_error( __( 'You haven\'t capabilities to make this action', 'forumwp' ) );
			}

			if ( empty( $_POST['fmwp-forum'] ) ) {
				wp_send_json_error( __( 'Invalid Data', 'forumwp' ) );
			}

			$request = $_POST['fmwp-forum'];

			if ( empty( $request['title'] ) ) {
				wp_send_json_error( __( 'Title is required', 'forumwp' ) );
			}

			if ( empty( $request['content'] ) ) {
				wp_send_json_error( __( 'Content is required', 'forumwp' ) );
			}

			//$post_status = array( 'publish' );

			$forum_id = FMWP()->common()->forum()->create( array(
				'title'         => $request['title'],
				'content'       => $request['content'],
				'categories'    => $request['categories'],
				'visibility'    => 'public'
			) );

			$forum = get_post( $forum_id );

			$response = $this->response_data( $forum );

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Forum Form
		 *
		 */
		function ajax_edit() {
			FMWP()->ajax()->check_nonce( 'fmwp-create-forum' );

			if ( empty( $_POST['fmwp-forum'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum_data = $_POST['fmwp-forum'];

			if ( empty( $forum_data['forum_id'] ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			$forum = get_post( $forum_data['forum_id'] );
			if ( ! FMWP()->user()->can_edit_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You do not have the ability to edit this forum', 'forumwp' ) );
			}

			if ( empty( $forum_data['title'] ) ) {
				wp_send_json_error( __( 'Title is required', 'forumwp' ) );
			}

			if ( empty( $forum_data['content'] ) ) {
				wp_send_json_error( __( 'Content is required', 'forumwp' ) );
			}

			$args = array(
				'forum_id'      => $forum_data['forum_id'],
				'title'         => $forum_data['title'],
				'content'       => $forum_data['content'],
				'categories'    => $forum_data['categories']
			);

			if ( ! FMWP()->common()->forum()->edit( $args ) ) {
				wp_send_json_error( __( 'Something is wrong with the data', 'forumwp' ) );
			} else {
				do_action( 'fmwp_forum_edited', $forum_data['forum_id'], $forum_data );
			}

			$forum = get_post( $forum_data['forum_id'] );

			$response = $this->response_data( $forum );

			wp_send_json_success( $response );
		}



		/**
		 *
		 */
		function ajax_lock() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			wp_update_post( array(
				'ID'            => $_POST['forum_id'],
				'post_status'   => 'fmwp_locked'
			) );

			$forum = get_post( $_POST['forum_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => FMWP()->common()->forum()->actions_list( $forum, get_current_user_id() )
			) );
		}


		/**
		 *
		 */
		function ajax_unlock() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			wp_update_post( array(
				'ID'            => $_POST['forum_id'],
				'post_status'   => 'publish'
			) );

			$forum = get_post( $_POST['forum_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => FMWP()->common()->forum()->actions_list( $forum, get_current_user_id() )
			) );
		}
	}
}