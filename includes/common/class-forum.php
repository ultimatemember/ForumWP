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
				'fmwp-edit-forum'       => __( 'Edit Forum', 'forumwp' ),
			);

			if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
				$actions = array_merge( $actions, array(
					'fmwp-lock-forum'       => __( 'Lock Forum', 'forumwp' ),
					'fmwp-unlock-forum'     => __( 'Unlock Forum', 'forumwp' ),
					'fmwp-trash-forum'      => __( 'Move to Trash', 'forumwp' ),
					'fmwp-restore-forum'    => __( 'Restore Forum', 'forumwp' ),
					'fmwp-remove-forum'     => __( 'Remove Forum', 'forumwp' ),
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
								'fmwp-edit-forum' => __( 'Edit Forum', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
							'fmwp-edit-forum'   => __( 'Edit Forum', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {

					if ( $this->is_locked( $forum ) ) {
						$items = array_merge( $items, array(
							'fmwp-unlock-forum' => __( 'Unlock Forum', 'forumwp' ),
						) );
					} else {
						$items = array_merge( $items, array(
							'fmwp-lock-forum'   => __( 'Lock Forum', 'forumwp' ),
						) );
					}

					$items = array_merge( $items, array(
						'fmwp-trash-forum'  => __( 'Move to Trash', 'forumwp' ),
					) );
				}
			} else {
				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
					$items = array_merge( $items, array(
						'fmwp-restore-forum'    => __( 'Restore Forum', 'forumwp' ),
						'fmwp-remove-forum'     => __( 'Remove Forum', 'forumwp' ),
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
	}
}