<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Topic' ) ) {


	/**
	 * Class Topic
	 *
	 * @package fmwp\common
	 */
	class Topic {


		/**
		 * @var array
		 */
		var $statuses = array();


		/**
		 * @var array
		 */
		var $types = array();


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			$this->statuses = array(
				'open'      => __( 'Open', 'forumwp' ),
				'locked'    => __( 'Locked', 'forumwp' ),
				'pending'   => __( 'Pending', 'forumwp' ),
				'spam'      => __( 'Spam', 'forumwp' ),
				'trash'     => __( 'Trash', 'forumwp' )
			);

			$this->types = array(
				'normal'        => __( 'Normal', 'forumwp' ),
				'pinned'        => __( 'Pinned', 'forumwp' ),
				'announcement'  => __( 'Announcement', 'forumwp' ),
				'global'        => __( 'Global', 'forumwp' ),
			);
		}


		/**
		 * Get replies of topic
		 *
		 * @param $topic_id
		 *
		 * @return array
		 */
		function get_replies( $topic_id ) {
			$replies = get_posts( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => 'all',
				'meta_query'        => array(
					'topic'     => array(
						'key'      => 'fmwp_topic',
						'value'    => $topic_id,
					)
				),
				'fields'            => 'ids'
			) );

			if ( empty( $replies ) || is_wp_error( $replies ) ) {
				$replies = array();
			}

			return $replies;
		}


		/**
		 * @param int|\WP_Post $topic
		 *
		 * @return bool|null
		 */
		function is_locked( $topic ) {
			$locked = false;
			if ( is_numeric( $topic ) ) {
				$topic = get_post( $topic );

				if ( empty( $topic ) || is_wp_error( $topic ) ) {
					return null;
				}
			}

			if ( $topic->post_status == 'fmwp_locked' ) {
				$locked = true;
			}

			return $locked;
		}


		function ajax_build_preview() {
			FMWP()->check_ajax_nonce();

			$safe_content = '';
			if ( $orig_content = trim( $_POST['content'] ) ) {
				$safe_content = wp_kses( $orig_content, array(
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
				) );
				$safe_content = FMWP()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
			}

			wp_send_json_success( nl2br( $safe_content ) );
		}


		/**
		 * AJAX get topics
		 */
		function ajax_get_topics() {
			FMWP()->check_ajax_nonce();

			$orderby = 'date';
			$order = 'desc';
			if ( ! empty( $_POST['order'] ) ) {
				list( $orderby, $order ) = explode( '_', $_POST['order'] );
			}

			$args = array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
				'post_status'       => array( 'publish', 'fmwp_reported', 'fmwp_locked' ),
				'paged'             => $_REQUEST['page'],
				'orderby'           => $orderby,
				'order'             => $order,
			);


			if ( ! empty( $_POST['search'] ) ) {
				$args['s'] = $_POST['search'];
			}

			if ( ! empty( $_REQUEST['forum_id'] ) ) {
				$forum = get_post( $_REQUEST['forum_id'] );

				if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
					$args = array_merge( $args, array(
						'meta_key'      => 'fmwp_forum',
						'meta_value'    => $_REQUEST['forum_id'],
					) );
				}
			}

			if ( ! empty( $_POST['tag'] ) ) {
				$args['tax_query'] = array(
					array(
						'taxonomy'  => 'fmwp_topic_tag',
						'field'     => 'id',
						'terms'     => $_POST['tag'],
					),
				);
			}

			$response = array();
			$topics = get_posts( $args );

			if ( ! empty( $topics ) ) {
				foreach ( $topics as $topic ) {
					$author = get_userdata( $topic->post_author );

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => array( 'publish', 'fmwp_reported' ),
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic->ID,
					) );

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
					$respondents = array_slice( $respondents, 0, 3 );

					$topic_args = array(
						'topic_id'          => $topic->ID,
						'title'             => $topic->post_title,
						'permalink'         => get_permalink( $topic->ID ),
						'author'            => FMWP()->user()->display_name( $author ),
						'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'last_upgrade'      => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $topic->post_date ) ) ),
						'replies'           => $this->get_statistics( $topic->ID, 'replies' ),
						'respondents'       => array_values( $respondents ),
						'respondents_count' => $respondents_count,
						'likes'             => $this->get_statistics( $topic->ID, 'likes' ),
						'views'             => $this->get_statistics( $topic->ID, 'views' ),
						'can_actions'       => count( $this->actions_list( $topic, get_current_user_id() ) ),
						'locked'            => $this->is_locked( $topic ),
						'is_reported'       => $this->is_flagged( $topic->ID ),
						'is_trashed'        => $this->is_trashed( $topic->ID ),
						'avatar_tooltip'    => FMWP()->user()->generate_card( $topic->post_author ),
					);

					if ( FMWP()->options()->get('topic_tags') ) {
						$topic_tags = $this->get_tags( $topic->ID );

						$tags_data = array();
						foreach ( $topic_tags as $tag ) {
							$tags_data[] = array(
								'href' => get_term_link( $tag->term_id, 'fmwp_topic_tag' ),
								'name' => $tag->name
							);
						}
//						var_dump($tags_data);
						$topic_args['tags'] = $tags_data;
					}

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


		function status_tags() {
			$statuses = apply_filters( 'fmwp_topic_status_tags', array(
				'reported'  => __( 'Reported', 'forumwp' ),
			) );

			return $statuses;
		}


		/**
		 *
		 * @param $topic
		 * @param $user_id
		 *
		 * @return array
		 */
		function actions_list( $topic, $user_id ) {
			$actions = array();

			if ( FMWP()->user()->can_edit_topic( $user_id, $topic ) ) {
				$actions[] = 'edit';
			}

			if ( $this->is_flagged( $topic->ID ) ) {
				if ( FMWP()->user()->can_unreport( $user_id, $topic->ID ) ) {
					$actions[] = 'unreport';
				}
			} else {
				$actions[] = 'report';
			}

			if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
				if ( $this->is_trashed( $topic->ID ) ) {
					$actions[] = 'restore';
					$actions[] = 'delete';
				} else {
					$actions[] = 'move_to_trash';
				}
			}

			return $actions;
		}


		/**
		 * AJAX handler for Create Topic Form
		 *
		 */
		function ajax_create() {
			FMWP()->check_ajax_nonce( 'fmwp-create-topic' );

			if ( ! FMWP()->user()->can_create_topic() ) {
				wp_send_json_error( __( 'You haven\'t capabilities to make this action', 'forumwp' ) );
			}

			if ( empty( $_POST['fmwp-topic'] ) ) {
				wp_send_json_error( __( 'Invalid Data', 'forumwp' ) );
			}

			$request = $_POST['fmwp-topic'];

			if ( empty( $request['forum_id'] ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( empty( $request['title'] ) ) {
				wp_send_json_error( __( 'Title is required', 'forumwp' ) );
			}

			$topic_id = $this->create( array(
				'forum_id'  => $request['forum_id'],
				'title'     => $request['title'],
				'content'   => $request['content'],
				'type'      => 'normal',
				'status'    => 'open',
				'tags'      => $request['tags']
			) );

			if ( ! empty( $request['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $request['forum_id'] );
				FMWP()->user()->subscribe_topic( get_current_user_id(), $topic_id );
			}

			//$response = $this->get_data( $topic_id );

			$topic = get_post( $topic_id );

			$author = get_userdata( $topic->post_author );

			$replies = get_posts( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'meta_key'          => 'fmwp_topic',
				'meta_value'        => $topic->ID,
			) );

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
			$respondents = array_slice( $respondents, 0, 3 );

			$response = array(
				'topic_id'          => $topic->ID,
				'title'             => $topic->post_title,
				'permalink'         => get_permalink( $topic->ID ),
				'author'            => FMWP()->user()->display_name( $author ),
				'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'last_upgrade'      => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $topic->post_date ) ) ),
				'replies'           => $this->get_statistics( $topic->ID, 'replies' ),
				'respondents'       => array_values( $respondents ),
				'respondents_count' => $respondents_count,
				'likes'             => $this->get_statistics( $topic->ID, 'likes' ),
				'views'             => $this->get_statistics( $topic->ID, 'views' ),
				'can_actions'       => count( $this->actions_list( $topic, get_current_user_id() ) ),
				'locked'            => $this->is_locked( $topic ),
				'is_reported'       => $this->is_flagged( $topic->ID ),
				'is_trashed'        => $this->is_trashed( $topic->ID ),
				'avatar_tooltip'    => FMWP()->user()->generate_card( $topic->post_author ),
			);

			if ( FMWP()->options()->get('topic_tags') ) {
				$topic_tags = FMWP()->topic()->get_tags( $topic->ID );
				$response['tags'] = $topic_tags;
			}

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Topic Form
		 *
		 */
		function ajax_edit() {
			FMWP()->check_ajax_nonce( 'fmwp-create-topic' );

			if ( ! FMWP()->user()->can_create_topic() ) {
				wp_send_json_error( __( 'You haven\'t capabilities to make this action', 'forumwp' ) );
			}

			if ( empty( $_POST['fmwp-topic'] ) ) {
				wp_send_json_error( __( 'Invalid Data', 'forumwp' ) );
			}

			$request = $_POST['fmwp-topic'];

			if ( empty( $request['forum_id'] ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( empty( $request['title'] ) ) {
				wp_send_json_error( __( 'Title is required', 'forumwp' ) );
			}

			$topic_id = $this->create( array(
				'forum_id'  => $request['forum_id'],
				'title'     => $request['title'],
				'content'   => $request['content'],
				'type'      => $request['type'],
				'status'    => $request['status'],
				'tags'      => $request['tags']
			) );

			if ( ! empty( $request['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $request['forum_id'] );
				FMWP()->user()->subscribe_topic( get_current_user_id(), $topic_id );
			}

			$response = $this->get_data( $topic_id );

			wp_send_json_success( $response );
		}


		/**
		 * Create Topic
		 *
		 * @param array $data
		 *
		 * @return int
		 */
		function create( $data ) {
			$author = ! empty( $data['author_id'] ) ? $data['author_id'] : get_current_user_id();

			$topic_id = wp_insert_post( array(
				'post_type'     => 'fmwp_topic',
				'post_status'   => 'publish',
				'post_title'    => $data['title'],
				'post_content'  => $data['content'],
				'post_author'   => $author,
			) );

			update_post_meta( $topic_id, 'fmwp_forum', $data['forum_id'] );
			update_post_meta( $topic_id, 'fmwp_type', $data['type'] );
			update_post_meta( $topic_id, 'fmwp_status', $data['status'] );

			if ( ! empty( $data['tags'] ) ) {
				if ( ! is_array( $data['tags'] ) ) {
					$list = preg_split( '/[\s,]+/', trim( $data['tags'] ) );
					if ( is_array( $list ) ) {
						$data['tags'] = array_filter( $list );
					}
				} else {
					$data['tags'] = array_filter( $data['tags'] );
				}

				$ids = array();
				foreach ( $data['tags'] as $name ) {
					$term = get_term_by( 'name', $name, 'fmwp_topic_tag' );
					if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
						$ids[] = $term->term_id;
					}
				}

				wp_set_post_terms( $topic_id, $ids, 'fmwp_topic_tag' );
			}

			return $topic_id;
		}



		/**
		 * @param int $topic_id
		 * @param string $output
		 *
		 * @return bool
		 */
		function get_data( $topic_id, $output = ARRAY_A ) {
			if ( empty( $topic_id ) ) {
				return false;
			}

			$topic = get_post( $topic_id, $output );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				return false;
			}

			return $topic;
		}


		/**
		 * Get Topic subscribers
		 *
		 * @param $topic_id
		 *
		 * @return array
		 */
		function get_subscribers( $topic_id ) {
			$users = get_users( array(
				'meta_query'    => array(
					array(
						'key'      => 'fmwp_topic_subscriptions',
						'value'    => serialize( strval( $topic_id ) ),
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
		 * @param $topic_id
		 *
		 * @return bool|int
		 */
		function get_forum_id( $topic_id ) {
			$forum_id = get_post_meta( $topic_id, 'fmwp_forum', true );
			if ( empty( $forum_id ) ) {
				$forum_id = false;
			}
			return (int) $forum_id;
		}


		/**
		 * @param int $topic_id
		 * @param string $key
		 *
		 * @return int|array
		 */
		function get_statistics( $topic_id, $key = 'all' ) {
			$stats = array();

			switch ( $key ) {
				case 'replies':
					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => array( 'publish', 'fmwp_reported' ),
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic_id,
						'fields'            => 'ids',
					) );

					$stats = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;
					break;
				case 'likes':
					$stats = 0;
					$likes = get_post_meta( $topic_id, 'fmwp_likes', true );
					if ( empty( $likes ) ) {
						$likes = array();
					}
					$stats += count( $likes );

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => array( 'publish', 'fmwp_reported' ),
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic_id,
						'fields'            => 'ids',
					) );

					if ( ! empty( $replies ) && ! is_wp_error( $replies ) ) {
						foreach ( $replies as $reply_id ) {
							$likes = get_post_meta( $reply_id, 'fmwp_likes', true );
							if ( empty( $likes ) ) {
								$likes = array();
							}
							$stats += count( $likes );
						}
					}

					break;
				case 'views':
					$views = get_post_meta( $topic_id, 'fmwp_views', true );
					if ( empty( $views ) ) {
						$views = array();
					}

					$stats = count( $views );
					break;
				case 'all':
					$keys = array(
						'replies',
						'likes',
						'views',
					);
					foreach ( $keys as $attr ) {
						$stats[ $attr ] = $this->get_statistics( $topic_id, $attr );
					}

					break;
			}

			return $stats;
		}


		/**
		 *
		 */
		function ajax_like() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			if ( empty( $_POST['like_action'] ) || ! in_array( $_POST['like_action'], array( 'like', 'unlike' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$likes_author = get_current_user_id();
			if ( 'like' === $_POST['like_action'] ) {
				$this->like( $_POST['topic_id'], $likes_author );
			} elseif ( 'unlike' === $_POST['like_action'] ) {
				$this->unlike( $_POST['topic_id'], $likes_author );
			}

			$likes_count = count( $this->get_likes( $_POST['topic_id'] ) );

			wp_send_json_success( array(
				'count' => $likes_count,
				'likes' => FMWP()->topic()->get_statistics( $_POST['topic_id'], 'likes' )
			) );
		}


		/**
		 *
		 */
		function ajax_bookmark() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			if ( empty( $_POST['bookmark_action'] ) || ! in_array( $_POST['bookmark_action'], array( 'add', 'remove' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			if ( 'add' === $_POST['bookmark_action'] ) {
				$this->add_bookmark( $_POST['topic_id'], $user_id );
			} elseif ( 'remove' === $_POST['bookmark_action'] ) {
				$this->remove_bookmark( $_POST['topic_id'], $user_id );
			}

			wp_send_json_success();
		}


		/**
		 *
		 */
		function ajax_flag() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			$this->add_flag( $_POST['topic_id'], $user_id );

			wp_send_json_success();
		}


		/**
		 *
		 */
		function ajax_unflag() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			if ( ! FMWP()->user()->can_unreport( $user_id, $_POST['reply_id'] ) ) {
				wp_send_json_error( __( 'Security Issue', 'forumwp' ) );
			}

			$this->remove_flag( $_POST['topic_id'], $user_id );

			wp_send_json_success();
		}


		/**
		 *
		 */
		function ajax_subscribe() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			if ( empty( $_POST['subscribe_action'] ) || ! in_array( $_POST['subscribe_action'], array( 'subscribe', 'unsubscribe' ) ) ) {
				wp_send_json_error( __( 'Invalid action', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			if ( 'subscribe' === $_POST['subscribe_action'] ) {
				FMWP()->user()->subscribe_topic( $user_id, $_POST['topic_id'] );
			} elseif ( 'unsubscribe' === $_POST['subscribe_action'] ) {
				FMWP()->user()->unsubscribe_topic( $user_id, $_POST['topic_id'] );
			}

			wp_send_json_success();
		}


		/**
		 * AJAX handler for Delete Topic
		 *
		 */
		function ajax_trash() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Reply ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to move to trash this topic', 'forumwp' ) );
			}

			$this->move_to_trash( $_POST['topic_id'] );

			wp_send_json_success();
		}


		/**
		 * AJAX handler for Restore Topic
		 *
		 */
		function ajax_restore() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to restore this topic', 'forumwp' ) );
			}

			$this->restore( $_POST['topic_id'] );

			wp_send_json_success();
		}


		/**
		 * AJAX handler for Delete Reply
		 *
		 */
		function ajax_delete() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_delete_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You haven\'t an ability to delete this topic', 'forumwp' ) );
			}

			$forum_id = $this->get_forum_id( $_POST['topic_id'] );
			$forum_link = get_permalink( $forum_id );

			$this->delete( $_POST['topic_id'] );

			wp_send_json_success( array(
				'message'   => __( 'Topic was deleted sucessfully. You will be redirected to the Forum page', 'forumwp' ),
				'redirect'  => $forum_link,
			) );
		}


		/**
		 * Delete Topic handler
		 *
		 * @param $topic_id
		 */
		function move_to_trash( $topic_id ) {
			update_post_meta( $topic_id, 'fmwp_trashed', true );

			do_action( 'fmwp_after_trash_topic', $topic_id );
		}


		/**
		 * Restore from Trash Topic handler
		 *
		 * @param $topic_id
		 */
		function restore( $topic_id ) {
			update_post_meta( $topic_id, 'fmwp_trashed', false );

			do_action( 'fmwp_after_restore_topic', $topic_id );
		}


		/**
		 * Delete Topic handler
		 *
		 * @param $topic_id
		 */
		function delete( $topic_id ) {
			$topic = get_post( $topic_id );

			do_action( 'fmwp_before_delete_topic', $topic_id, $topic );

			if ( ! empty( $topic ) && ! is_wp_error( $topic ) ) {
				$replies = $this->get_replies( $topic_id );

				foreach ( $replies as $reply_id ) {
					wp_delete_post( $reply_id );
				}

				wp_delete_post( $topic_id );

				do_action( 'fmwp_after_delete_topic', $topic_id );
			}
		}


		/**
		 * @param $topic_id
		 *
		 * @return array
		 */
		function get_likes( $topic_id ) {
			$likes = get_post_meta( $topic_id, 'fmwp_likes', true );
			if ( empty( $likes ) ) {
				$likes = array();
			}
			return $likes;
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 */
		function like( $topic_id, $user_id ) {
			$likes = $this->get_likes( $topic_id );
			if ( ! in_array( $user_id, $likes ) ) {
				$likes[] = $user_id;
				$this->save_likes( $topic_id, $likes );
			}
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 */
		function unlike( $topic_id, $user_id ) {
			$likes = $this->get_likes( $topic_id );
			if ( in_array( $user_id, $likes ) ) {
				unset( $likes[ array_search( $user_id, $likes ) ] );
				$this->save_likes( $topic_id, $likes );
			}
		}


		/**
		 * @param $topic_id
		 * @param $likes
		 */
		function save_likes( $topic_id, $likes ) {
			update_post_meta( $topic_id, 'fmwp_likes', $likes );
		}

		/**
		 * @param int $topic_id
		 * @param int $user_id
		 *
		 * @return bool
		 */
		function is_liked( $topic_id, $user_id ) {
			$likes = get_post_meta( $topic_id, 'fmwp_likes', true );
			return in_array( $user_id, $likes );
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 */
		function add_bookmark( $topic_id, $user_id ) {
			$bookmarks = $this->get_bookmarks( $user_id );
			if ( ! in_array( $topic_id, $bookmarks ) ) {
				$bookmarks[] = $topic_id;
				$this->save_bookmarks( $user_id, $bookmarks );
			}
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 */
		function remove_bookmark( $topic_id, $user_id ) {
			$bookmarks = $this->get_bookmarks( $user_id );
			if ( in_array( $topic_id, $bookmarks ) ) {
				unset( $bookmarks[ array_search( $topic_id, $bookmarks ) ] );
				$this->save_bookmarks( $user_id, $bookmarks );
			}
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 *
		 * @return bool
		 */
		function in_bookmarks( $topic_id, $user_id ) {
			$bookmarks = $this->get_bookmarks( $user_id );
			return in_array( $topic_id, $bookmarks );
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
		 * @param $topic_id
		 *
		 * @return bool
		 */
		function is_flagged( $topic_id ) {
			$post = get_post( $topic_id );

			$is_flagged = false;
			if ( $post->post_status == 'fmwp_reported' ) {
				$is_flagged = true;
			}

			//$is_flagged = get_post_meta( $topic_id, 'fmwp_flagged', true );
			return $is_flagged;
		}


		/**
		 * @param $topic_id
		 *
		 * @return bool
		 */
		function is_trashed( $topic_id ) {
			$is_trashed = get_post_meta( $topic_id, 'fmwp_trashed', true );
			return ! empty( $is_trashed );
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 */
		function add_flag( $topic_id, $user_id ) {
			wp_update_post( array(
				'ID'            => $topic_id,
				'post_status'   => 'fmwp_reported',
			) );

			update_post_meta( $topic_id, 'fmwp_flagged', $user_id );
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 */
		function remove_flag( $topic_id, $user_id ) {
			$flagged_by = get_post_meta( $topic_id, 'fmwp_flagged', true );
			if ( $user_id == $flagged_by ) {
				wp_update_post( array(
					'ID'            => $topic_id,
					'post_status'   => 'publish',
				) );

				delete_post_meta( $topic_id, 'fmwp_flagged' );
			}
		}


		/**
		 * @param $topic_id
		 * @param $user_id
		 *
		 * @return bool
		 */
		function is_subscribed( $topic_id, $user_id ) {
			$subscribed_topics = FMWP()->user()->subscription_topics( $user_id );
			return in_array( $topic_id, $subscribed_topics );
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_topics_by_author( $user_id, $args = array() ) {

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'author'            => $user_id,
				'order'             => 'desc'
			), $args );

			$topics = get_posts( $args );

			if ( empty( $topics ) || is_wp_error( $topics ) ) {
				$topics = array();
			}

			return $topics;
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_bookmarks_by_author( $user_id, $args ) {
			$bookmarks = array();

			$all_bookmark_ids = $this->get_bookmarks( $user_id );
			if ( empty( $all_bookmark_ids ) ) {
				return $bookmarks;
			}

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'include'           => $all_bookmark_ids,
				'order'             => 'desc'
			), $args );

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
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'meta_query'        => array(
					array(
						'key'       => 'fmwp_likes',
						'value'     => serialize( intval( $user_id ) ),
						'compare'   => 'LIKE'
					)
				),
				'order'             => 'desc'
			), $args );

			$likes = get_posts( $args );
			if ( empty( $likes ) || is_wp_error( $likes ) ) {
				$likes = array();
			}

			return $likes;
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_subscription_by_user( $user_id, $args ) {

			$subscribed_topics = FMWP()->user()->subscription_topics( $user_id );

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'includes'          => $subscribed_topics,
				'order'             => 'desc',
			), $args );

			$subscriptions = get_posts( $args );
			if ( empty( $subscriptions ) || is_wp_error( $subscriptions ) ) {
				$subscriptions = array();
			}

			return $subscriptions;
		}


		/**
		 * @param \WP_Post $topic
		 *
		 * @return array
		 */
		function get_author_tags( $topic ) {
			$tags = array();

			if ( FMWP()->options()->get( 'reply_user_role' ) ) {
				global $wp_roles;
				$user = get_userdata( $topic->post_author );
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


		function get_tags( $id, $data = false ) {

			$args = array(
				'orderby'   => 'name',
				'order'     => 'ASC',
			);
			if ( $data === 'names' ) {
				$args['fields'] = 'names';
			}

			$terms = wp_get_post_terms(
				$id,
				'fmwp_topic_tag',
				$args
			);

			return $terms;
		}
	}
}