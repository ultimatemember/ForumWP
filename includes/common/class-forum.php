<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Forum' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\common
	 */
	class Forum {


		/**
		 * @var array
		 */
		var $statuses = array();


		/**
		 * @var array
		 */
		var $visibilities = array();


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			$this->statuses = array(
				'publish'       => __( 'Unlocked', 'forumwp' ),
				'fmwp_locked'   => __( 'Locked', 'forumwp' ),
			);

			$this->visibilities = array(
				'public'    => __( 'Public', 'forumwp' ),
				'private'   => __( 'Private', 'forumwp' ),
				'hidden'    => __( 'Hidden', 'forumwp' ),
			);
		}


		/**
		 *
		 */
		function ajax_subscribe() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( empty( $_POST['subscribe_action'] ) || ! in_array( $_POST['subscribe_action'], array( 'subscribe', 'unsubscribe' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			if ( 'subscribe' === $_POST['subscribe_action'] ) {
				FMWP()->user()->subscribe_forum( $user_id, $_POST['forum_id'] );
			} elseif ( 'unsubscribe' === $_POST['subscribe_action'] ) {
				FMWP()->user()->unsubscribe_forum( $user_id, $_POST['forum_id'] );
			}

			wp_send_json_success();
		}


		function ajax_get_forums() {
			FMWP()->check_ajax_nonce();

			$response = array();

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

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
				'paged'             => $_REQUEST['page'],
			);

			if ( ! empty( $_POST['search'] ) ) {
				$query_args['s'] = $_POST['search'];
			}

			if ( ! empty( $_POST['category'] ) ) {
				$query_args['tax_query'] = array(
					array(
						'taxonomy'  => 'fmwp_forum_category',
						'field'     => 'id',
						'terms'     => $_POST['category'],
					),
				);
			}

			//get all forums not hidden
			$forums = get_posts( $query_args );

			if ( ! empty( $forums ) ) {
				foreach ( $forums as $forum ) {
					$author = get_userdata( $forum->post_author );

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
					) );
					$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

					$respondents = array();
					foreach ( $replies as $reply ) {
						if ( isset( $respondents[ $reply->post_author ] ) ) {
							continue;
						}

						if ( count( $respondents ) < 3 ) {
							$respondents[ $reply->post_author ] = array(
								'avatar' => FMWP()->user()->get_avatar( $reply->post_author, 'inline', 60 ),
							);
						} else {
							$respondents[ $reply->post_author ] = true;
						}
					}
					$respondents_count = count( $respondents );
					$respondents = array_slice( $respondents, 0, 2 );

					$last_topic = false;
					$last_topic_url = '';
					if ( ! empty( $topics ) ) {
						$last_topic = get_post( $topics[0] );
						$last_topic_url = get_permalink( $last_topic );
						$last_topic = $last_topic->post_title;
					}

					$dropdown_actions = $this->actions_list( $forum, get_current_user_id() );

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

					$forum_args = array(
						'forum_id'      => $forum->ID,
						'title'         => $forum->post_title,
						'permalink'     => get_permalink( $forum->ID ),
						'author'        => FMWP()->user()->display_name( $author ),
						'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $forum->post_date ) ),
						'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $forum->post_date ) ) ),
						'topics'        => $topics_count,
						'replies'       => $replies_count,
						'content'       => apply_filters( 'the_content', $forum->post_content, $forum->ID ),
						'strip_content' => wp_strip_all_tags( apply_filters( 'the_content', $forum->post_content, $forum->ID ) ),
						'excerpt'       => get_the_excerpt( $forum ),
						'thumbnail'     => $thumbnail,
						'icon'          => $icon,
						'icon_color'    => $icon_color,
						'icon_bgcolor'  => $icon_bgcolor,
						'dropdown_actions' => $dropdown_actions,
						'respondents'       => array_values( $respondents ),
						'respondents_count' => $respondents_count,
						'more_answers'      => $respondents_count > 2 ? true : false,
						'latest_topic'      => $last_topic,
						'latest_topic_url'  => $last_topic_url,
					);

					if ( FMWP()->options()->get('forum_categories') ) {
						$forum_categories = $this->get_categories( $forum->ID );

						$categories_data = array();
						foreach ( $forum_categories as $tag ) {
							$categories_data[] = array(
								'href' => get_term_link( $tag->term_id, 'fmwp_forum_category' ),
								'name' => $tag->name
							);
						}
						$forum_args['categories'] = $categories_data;
					}

					$response[] = $forum_args;
				}
			}

			wp_send_json_success( $response );
		}


		/**
		 * @return array
		 */
		function status_tags() {
			$tags = array();
			if ( is_user_logged_in() ) {
				if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
					$tags['trashed'] = __( 'Trashed', 'forumwp' );
				}
//				$tags['reported'] = __( 'Reported', 'forumwp' );
			}

			$statuses = apply_filters( 'fmwp_forum_status_tags', $tags );

			return $statuses;
		}


		function all_actions( $user_id = false ) {
			$actions = array();

			if ( ! $user_id ) {
				if ( is_user_logged_in() ) {
					$user_id = get_current_user_id();
				} else {
					return $actions;
				}
			}

			//Topics dropdown actions
			$actions = array(
				'fmwp-edit-forum'       => __( 'Edit forum', 'forumwp' ),
			);

			if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
				$actions = array_merge( $actions, array(
					'fmwp-lock-forum'       => __( 'Lock forum', 'forumwp' ),
					'fmwp-unlock-forum'     => __( 'Unlock forum', 'forumwp' ),
					'fmwp-trash-forum'      => __( 'Move to trash', 'forumwp' ),
					'fmwp-restore-forum'    => __( 'Restore forum', 'forumwp' ),
					'fmwp-remove-forum'     => __( 'Remove forum', 'forumwp' ),
				) );
			}

			return $actions;
		}


		/**
		 * @param \WP_Post $forum
		 * @param bool|int $user_id
		 *
		 * @return array
		 */
		function actions_list( $forum, $user_id = false ) {
			//Topic dropdown actions
			$items = array();

			if ( ! $user_id ) {
				if ( is_user_logged_in() ) {
					$user_id = get_current_user_id();
				} else {
					return $items;
				}
			}

			if ( $forum->post_status != 'trash' ) {
				if ( FMWP()->user()->can_edit_forum( $user_id, $forum ) ) {
					if ( $forum->post_author == $user_id ) {
						if ( $forum->post_status != 'fmwp_locked' ) {
							$items = array_merge( $items, array(
								'fmwp-edit-forum' => __( 'Edit forum', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
							'fmwp-edit-forum'   => __( 'Edit forum', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {

					if ( $this->is_locked( $forum ) ) {
						$items = array_merge( $items, array(
							'fmwp-unlock-forum' => __( 'Unlock forum', 'forumwp' ),
						) );
					} else {
						$items = array_merge( $items, array(
							'fmwp-lock-forum'   => __( 'Lock forum', 'forumwp' ),
						) );
					}

					$items = array_merge( $items, array(
						'fmwp-trash-forum'  => __( 'Move to trash', 'forumwp' ),
					) );
				}
			} else {
				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
					$items = array_merge( $items, array(
						'fmwp-restore-forum'    => __( 'Restore forum', 'forumwp' ),
						'fmwp-remove-forum'     => __( 'Remove forum', 'forumwp' ),
					) );
				}
			}

			$items = array_unique( $items );

			return $items;
		}


		/**
		 * @param int|\WP_Post $forum
		 *
		 * @return bool|null
		 */
		function is_locked( $forum ) {
			$locked = false;
			if ( is_numeric( $forum ) ) {
				$forum = get_post( $forum );

				if ( empty( $forum ) || is_wp_error( $forum ) ) {
					return null;
				}
			}

			if ( $forum->post_status == 'fmwp_locked' ) {
				$locked = true;
			}

			return $locked;
		}


		/**
		 * @param $forum_id
		 * @param string $output
		 *
		 * @return bool
		 */
		function get_data( $forum_id, $output = ARRAY_A ) {
			if ( empty( $forum_id ) ) {
				return false;
			}

			$forum = get_post( $forum_id, $output );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				return false;
			}

			return $forum;
		}


		/**
		 * Get Forum subscribers
		 *
		 * @param $forum_id
		 *
		 * @return array
		 */
		function get_subscribers( $forum_id ) {
			$users = get_users( array(
				'meta_query'    => array(
					array(
						'key'      => 'fmwp_forum_subscriptions',
						'value'    => serialize( strval( $forum_id ) ),
						'compare'  => 'LIKE'
					),
				),
				'fields'        => 'ids'
			) );

			if ( empty( $users ) || is_wp_error( $users ) ) {
				return array();
			}

			return $users;
		}


		/**
		 * @param int $forum_id
		 * @param int $user_id
		 *
		 * @return bool
		 */
		function is_subscribed( $forum_id, $user_id ) {
			$subscribed_forums = FMWP()->user()->subscription_forums( $user_id );
			return in_array( $forum_id, $subscribed_forums );
		}


		/**
		 * @param int $forum_id
		 * @param string $key
		 *
		 * @return int|array
		 */
		function get_statistics( $forum_id, $key = 'all' ) {
			$stats = array();

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

			switch ( $key ) {
				case 'topics':
					$topics = get_posts( array(
						'post_type'         => 'fmwp_topic',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'meta_key'          => 'fmwp_forum',
						'meta_value'        => $forum_id,
						'fields'            => 'ids',
					) );

					$stats = ( ! empty( $topics ) && ! is_wp_error( $topics ) ) ? count( $topics ) : 0;
					break;
				case 'posts':
					$posts = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'meta_key'          => 'fmwp_forum',
						'meta_value'        => $forum_id,
						'fields'            => 'ids',
					) );

					$stats = ( ! empty( $posts ) && ! is_wp_error( $posts ) ) ? count( $posts ) : 0;
					break;
				case 'all':
					$keys = array(
						'topics',
						'all',
					);
					foreach ( $keys as $attr ) {
						$stats[ $attr ] = $this->get_statistics( $forum_id, $attr );
					}

					break;
			}

			return $stats;
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_subscription_by_user( $user_id, $args ) {

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

			$subscribed_forums = FMWP()->user()->subscription_forums( $user_id );

			$args = array_merge( array(
				'post_type'         => 'fmwp_forum',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'includes'          => $subscribed_forums,
				'order'             => 'desc',
			), $args );

			$subscriptions = get_posts( $args );
			if ( empty( $subscriptions ) || is_wp_error( $subscriptions ) ) {
				$subscriptions = array();
			}

			return $subscriptions;
		}


		/**
		 * @param int $forum_id
		 * @param bool|string $data
		 *
		 * @return array|\WP_Error
		 */
		function get_categories( $forum_id, $data = false ) {
			$args = array(
				'orderby'   => 'name',
				'order'     => 'ASC',
			);
			if ( $data === 'names' ) {
				$args['fields'] = 'names';
			}

			$terms = wp_get_post_terms(
				$forum_id,
				'fmwp_forum_category',
				$args
			);

			//var_dump( get_the_terms( $forum_id,'fmwp_forum_category' ) );

			/*var_dump( $terms );
			exit;*/

			return $terms;
		}



		/**
		 * AJAX handler for Delete Forum
		 *
		 */
		function ajax_trash() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to move to trash this forum', 'forumwp' ) );
			}

			$this->move_to_trash( $_POST['forum_id'] );

			$forum = get_post( $_POST['forum_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $forum, get_current_user_id() )
			) );
		}


		/**
		 * AJAX handler for Restore Forum
		 *
		 */
		function ajax_restore() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to restore this forum', 'forumwp' ) );
			}

			$this->restore( $_POST['forum_id'] );

			$forum = get_post( $_POST['forum_id'] );
			wp_send_json_success( array(
				'status'            => $forum->post_status,
				'dropdown_actions'  => $this->actions_list( $forum, get_current_user_id() )
			) );
		}


		/**
		 * AJAX handler for Delete Forum
		 *
		 */
		function ajax_delete() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum = get_post( $_POST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Forum ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to delete this forum', 'forumwp' ) );
			}

			$this->delete( $_POST['forum_id'] );

			wp_send_json_success( array(
				'message'   => __( 'Forum was deleted successfully.', 'forumwp' ),
			) );
		}


		/**
		 * Delete Forum handler
		 *
		 * @param $forum_id
		 */
		function move_to_trash( $forum_id ) {
			$post = get_post( $forum_id );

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

			do_action( 'fmwp_after_trash_forum', $forum_id );
		}


		/**
		 * Restore from Trash Forum handler
		 *
		 * @param $forum_id
		 */
		function restore( $forum_id ) {
			$post = get_post( $forum_id );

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

			do_action( 'fmwp_after_restore_forum', $forum_id );
		}


		/**
		 * Delete Forum handler
		 *
		 * @param $forum_id
		 */
		function delete( $forum_id ) {
			$forum = get_post( $forum_id );

			do_action( 'fmwp_before_delete_forum', $forum_id, $forum );

			if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
				$topics = $this->get_topics( $forum_id );
				foreach ( $topics as $topic_id ) {
					FMWP()->topic()->delete( $topic_id );
				}

				/*$replies = $this->get_replies( $forum_id );
				foreach ( $replies as $reply_id ) {
					wp_delete_post( $reply_id );
				}*/

				wp_delete_post( $forum_id );

				do_action( 'fmwp_after_delete_forum', $forum_id );
			}
		}


		/**
		 * @param $forum_id
		 *
		 * @return array|int[]|\WP_Post[]
		 */
		function get_topics( $forum_id ) {
			$topics = get_posts( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => 'all',
				'meta_query'        => array(
					'topic'     => array(
						'key'      => 'fmwp_forum',
						'value'    => $forum_id,
					)
				),
				'fields'            => 'ids'
			) );

			if ( empty( $topics ) || is_wp_error( $topics ) ) {
				$topics = array();
			}

			return $topics;
		}


		/**
		 * @param $forum_id
		 *
		 * @return array|int[]|\WP_Post[]
		 */
		function get_replies( $forum_id ) {
			$replies = get_posts( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => 'all',
				'meta_query'        => array(
					'topic'     => array(
						'key'      => 'fmwp_forum',
						'value'    => $forum_id,
					)
				),
				'fields'            => 'ids'
			) );

			if ( empty( $replies ) || is_wp_error( $replies ) ) {
				$replies = array();
			}

			return $replies;
		}


		function ajax_build_preview() {
			FMWP()->check_ajax_nonce();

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

			wp_send_json_success( nl2br( $safe_content ) );
		}


		/**
		 * AJAX handler for get forum edit
		 *
		 */
		function ajax_get_forum() {
			FMWP()->check_ajax_nonce();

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
				'subscribe'     => $this->is_subscribed( $forum->ID, get_current_user_id() ),
				'categories'    => $this->get_categories( $forum->ID, 'names' ),
			);

			$response = apply_filters( 'fmwp_ajax_get_forum_args', $response, $forum );

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Forum Form
		 *
		 */
		function ajax_create() {
			FMWP()->check_ajax_nonce( 'fmwp-create-forum' );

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

			$post_status = array( 'publish' );

			$forum_id = $this->create( array(
				'title'         => $request['title'],
				'content'       => $request['content'],
				'categories'    => $request['categories'],
				'visibility'    => 'public'
			) );

			if ( ! empty( $request['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $forum_id );
			}

			$forum = get_post( $forum_id );

			$author = get_userdata( $forum->post_author );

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
			) );
			$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

			$respondents = array();
			foreach ( $replies as $reply ) {
				if ( isset( $respondents[ $reply->post_author ] ) ) {
					continue;
				}

				if ( count( $respondents ) < 3 ) {
					$respondents[ $reply->post_author ] = array(
						'avatar' => FMWP()->user()->get_avatar( $reply->post_author, 'inline', 60 ),
					);
				} else {
					$respondents[ $reply->post_author ] = true;
				}
			}
			$respondents_count = count( $respondents );
			$respondents = array_slice( $respondents, 0, 2 );

			$last_topic = false;
			$last_topic_url = '';
			if ( ! empty( $topics ) ) {
				$last_topic = get_post( $topics[0] );
				$last_topic_url = get_permalink( $last_topic );
				$last_topic = $last_topic->post_title;
			}

			$dropdown_actions = $this->actions_list( $forum, get_current_user_id() );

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

			$response = array(
				'forum_id'      => $forum->ID,
				'title'         => $forum->post_title,
				'permalink'     => get_permalink( $forum->ID ),
				'author'        => FMWP()->user()->display_name( $author ),
				'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $forum->post_date ) ),
				'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $forum->post_date ) ) ),
				'topics'        => $topics_count,
				'replies'       => $replies_count,
				'content'       => apply_filters( 'the_content', $forum->post_content, $forum->ID ),
				'strip_content' => wp_strip_all_tags( apply_filters( 'the_content', $forum->post_content, $forum->ID ) ),
				'excerpt'       => get_the_excerpt( $forum ),
				'thumbnail'     => $thumbnail,
				'icon'          => $icon,
				'icon_color'    => $icon_color,
				'icon_bgcolor'  => $icon_bgcolor,
				'dropdown_actions' => $dropdown_actions,
				'respondents'       => array_values( $respondents ),
				'respondents_count' => $respondents_count,
				'more_answers'      => $respondents_count > 2 ? true : false,
				'latest_topic'      => $last_topic,
				'latest_topic_url'  => $last_topic_url,
			);

			if ( FMWP()->options()->get('forum_categories') ) {
				$forum_categories = $this->get_categories( $forum->ID );

				$categories_data = array();
				foreach ( $forum_categories as $tag ) {
					$categories_data[] = array(
						'href' => get_term_link( $tag->term_id, 'fmwp_forum_category' ),
						'name' => $tag->name
					);
				}
				$response['categories'] = $categories_data;
			}

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Forum Form
		 *
		 */
		function ajax_edit() {
			FMWP()->check_ajax_nonce( 'fmwp-create-forum' );

			if ( empty( $_POST['fmwp-forum'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$forum_data = $_POST['fmwp-forum'];

			if ( empty( $forum_data['forum_id'] ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			$forum = get_post( $forum_data['forum_id'] );
			if ( ! FMWP()->user()->can_edit_forum( get_current_user_id(), $forum ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to edit this forum', 'forumwp' ) );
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

			if ( ! $this->edit( $args ) ) {
				wp_send_json_error( __( 'Something wrong with data', 'forumwp' ) );
			} else {
				do_action( 'fmwp_forum_edited', $forum_data['forum_id'], $forum_data );
			}

			if ( ! empty( $forum_data['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $forum_data['forum_id'] );
			} else {
				FMWP()->user()->unsubscribe_forum( get_current_user_id(), $forum_data['forum_id'] );
			}

			$forum = get_post( $forum_data['forum_id'] );

			$author = get_userdata( $forum->post_author );

			$post_status = array( 'publish' );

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
			) );
			$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

			$respondents = array();
			foreach ( $replies as $reply ) {
				if ( isset( $respondents[ $reply->post_author ] ) ) {
					continue;
				}

				if ( count( $respondents ) < 3 ) {
					$respondents[ $reply->post_author ] = array(
						'avatar' => FMWP()->user()->get_avatar( $reply->post_author, 'inline', 60 ),
					);
				} else {
					$respondents[ $reply->post_author ] = true;
				}
			}
			$respondents_count = count( $respondents );
			$respondents = array_slice( $respondents, 0, 2 );

			$last_topic = false;
			$last_topic_url = '';
			if ( ! empty( $topics ) ) {
				$last_topic = get_post( $topics[0] );
				$last_topic_url = get_permalink( $last_topic );
				$last_topic = $last_topic->post_title;
			}

			$dropdown_actions = $this->actions_list( $forum, get_current_user_id() );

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

			$response = array(
				'forum_id'      => $forum->ID,
				'title'         => $forum->post_title,
				'permalink'     => get_permalink( $forum->ID ),
				'author'        => FMWP()->user()->display_name( $author ),
				'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $forum->post_date ) ),
				'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $forum->post_date ) ) ),
				'topics'        => $topics_count,
				'replies'       => $replies_count,
				'content'       => apply_filters( 'the_content', $forum->post_content, $forum->ID ),
				'strip_content' => wp_strip_all_tags( apply_filters( 'the_content', $forum->post_content, $forum->ID ) ),
				'excerpt'       => get_the_excerpt( $forum ),
				'thumbnail'     => $thumbnail,
				'icon'          => $icon,
				'icon_color'    => $icon_color,
				'icon_bgcolor'  => $icon_bgcolor,
				'dropdown_actions' => $dropdown_actions,
				'respondents'       => array_values( $respondents ),
				'respondents_count' => $respondents_count,
				'more_answers'      => $respondents_count > 2 ? true : false,
				'latest_topic'      => $last_topic,
				'latest_topic_url'  => $last_topic_url,
			);

			if ( FMWP()->options()->get('forum_categories') ) {
				$forum_categories = $this->get_categories( $forum->ID );

				$categories_data = array();
				foreach ( $forum_categories as $tag ) {
					$categories_data[] = array(
						'href' => get_term_link( $tag->term_id, 'fmwp_forum_category' ),
						'name' => $tag->name
					);
				}
				$response['categories'] = $categories_data;
			}

			wp_send_json_success( $response );
		}


		/**
		 * @param array $data
		 *
		 * @return int
		 */
		function edit( $data ) {
			$args = array(
				'ID'            => $data['forum_id'],
				'post_title'    => $data['title'],
				'post_content'  => $data['content'],
			);

			if ( trim( $data['content'] ) ) {
				$orig_content = trim( $data['content'] );
				if ( FMWP()->options()->get( 'raw_html_enabled' ) ) {
					$safe_content = stripslashes( $orig_content );
				} else {
					$safe_content = wp_kses( $orig_content, 'post' );
				}

				$safe_content = FMWP()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
				$args['post_content'] = $safe_content;
			}

			$args = apply_filters( 'fmwp_edit_forum_args', $args );
			$forum_id = wp_update_post( $args );

			if ( ! is_wp_error( $forum_id ) ) {

				if ( ! empty( $data['categories'] ) ) {

					$terms = $this->get_categories( $forum_id );

					$terms_ids = array();
					foreach ( $terms as $term ) {
						$terms_ids[] = $term->term_id;
					}

					wp_remove_object_terms( $forum_id, $terms_ids, 'fmwp_forum_category' );

					if ( ! is_array( $data['categories'] ) ) {
						$list = explode( ',', trim( $data['categories'], ', ' ) );
						$list = array_map( 'trim', $list );
						if ( is_array( $list ) ) {
							$data['categories'] = array_filter( $list );
						}
					} else {
						$data['categories'] = array_filter( $data['categories'] );
					}

					$ids = array();
					foreach ( $data['categories'] as $name ) {
						$term = get_term_by( 'name', $name, 'fmwp_forum_category' );
						if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
							$ids[] = $term->term_id;
						}
					}

					wp_set_post_terms( $forum_id, $ids, 'fmwp_forum_category' );
				} else {
					$terms = $this->get_categories( $forum_id );
					$terms_ids = array();
					foreach ( $terms as $term ) {
						$terms_ids[] = $term->term_id;
					}
					wp_remove_object_terms( $forum_id, $terms_ids, 'fmwp_forum_category' );
				}

				if ( isset( $safe_content ) ) {
					update_post_meta( $forum_id, 'fmwp_original_content', $orig_content );
				}
			}

			return $forum_id;
		}


		/**
		 * Create Forum
		 *
		 * @param array $data
		 *
		 * @return int
		 */
		function create( $data ) {
			$author = ! empty( $data['author_id'] ) ? $data['author_id'] : get_current_user_id();

			$args = array(
				'post_type'     => 'fmwp_forum',
				'post_status'   => 'publish',
				'post_title'    => $data['title'],
				'post_content'  => $data['content'],
				'post_author'   => $author,
			);

			if ( trim( $data['content'] ) ) {
				$orig_content = trim( $data['content'] );

				if ( FMWP()->options()->get( 'raw_html_enabled' ) ) {
					$safe_content = stripslashes( $orig_content );
				} else {
					$safe_content = wp_kses( $orig_content, 'post' );
				}
				$safe_content = FMWP()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );

				$args['post_content'] = $safe_content;
			}

			$forum_id = wp_insert_post( $args );

			update_post_meta( $forum_id, 'fmwp_visibility', $data['visibility'] );

			if ( ! empty( $data['categories'] ) ) {
				if ( ! is_array( $data['categories'] ) ) {
					$list = explode( ',', trim( $data['categories'], ', ' ) );
					$list = array_map( 'trim', $list );
					if ( is_array( $list ) ) {
						$data['categories'] = array_filter( $list );
					}
				} else {
					$data['categories'] = array_filter( $data['categories'] );
				}

				$ids = array();
				foreach ( $data['categories'] as $name ) {
					$term = get_term_by( 'name', $name, 'fmwp_forum_category' );
					if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
						$ids[] = (int) $term->term_id;
					}
				}

				wp_set_post_terms( $forum_id, $ids, 'fmwp_forum_category' );
			}

			if ( isset( $safe_content ) ) {
				update_post_meta( $forum_id, 'fmwp_original_content', $orig_content );
			}

			return $forum_id;
		}
	}
}