<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Topic' ) ) {


	/**
	 * Class Topic
	 *
	 * @package fmwp\common
	 */
	class Topic extends Post {


		/**
		 * @var array
		 */
		var $statuses = array();


		/**
		 * @var array
		 */
		var $types = array();


		/**
		 * @var array
		 */
		var $status_markers = array();


		var $already_filtered = false;


		/**
		 * @var array
		 */
		var $sort_by = array();


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			parent::__construct();

			add_action( 'fmwp_core_loaded', array( &$this, 'init_variables' ), 2 );

			add_action( 'save_post_fmwp_topic', array( &$this, 'save_post' ), 10, 3 );

			add_action( 'wp_head', array( &$this, 'views_increment' ) );
			add_action( 'template_redirect', array( &$this, 'cookies_for_views' ) );
		}


		function init_variables() {
			$this->statuses = apply_filters( 'fmwp_topic_statuses', array(
				'publish'       => __( 'Open', 'forumwp' ),
				'fmwp_locked'   => __( 'Locked', 'forumwp' ),
				'pending'       => __( 'Pending', 'forumwp' ),
				'fmwp_spam'     => __( 'Spam', 'forumwp' ),
				'trash'         => __( 'Trash', 'forumwp' ),
			) );

			$this->types = array(
				'normal'        => array(
					'title' => __( 'Normal', 'forumwp' ),
					'order' => 4,
				),
				'pinned'        => array(
					'title' => __( 'Pinned', 'forumwp' ),
					'order' => 2,
				),
				'announcement'  => array(
					'title' => __( 'Announcement', 'forumwp' ),
					'order' => 3,
				),
				'global'        => array(
					'title' => __( 'Global', 'forumwp' ),
					'order' => 1,
				),
			);


			$this->status_markers = apply_filters( 'fmwp_topic_status_markers', array(
				'fmwp-topic-locked-marker' => array(
					'icon'  => 'fas fa-lock',
					'title' => __( 'Locked', 'forumwp' ),
				),
				'fmwp-topic-pinned-marker' => array(
					'icon'  => 'fas fa-thumbtack',
					'title' => __( 'Pinned', 'forumwp' ),
				),
				'fmwp-topic-announcement-marker' => array(
					'icon'  => 'fas fa-bullhorn',
					'title' => __( 'Announcement', 'forumwp' ),
				),
				'fmwp-topic-global-marker' => array(
					'icon'  => 'fas fa-globe-americas',
					'title' => __( 'Global', 'forumwp' ),
				),
			) );


			$this->sort_by = apply_filters( 'fmwp_topics_sorting', array(
				'date_asc'      => __( 'Oldest to Newest', 'forumwp' ),
				'date_desc'     => __( 'Newest to Oldest', 'forumwp' ),
				'update_desc'   => __( 'Recently updated', 'forumwp' ),
				'views_desc'    => __( 'Most views', 'forumwp' ),
				'replies_desc'  => __( 'Most replies', 'forumwp' ),
			) );
		}


		/**
		 * @param int|\WP_Post $topic
		 *
		 * @return array
		 */
		function response_data( $topic, $post_status ) {
			if ( is_numeric( $topic ) ) {
				$topic = get_post( $topic );

				if ( empty( $topic ) || is_wp_error( $topic ) ) {
					return array();
				}
			}

			$author = get_userdata( $topic->post_author );

			$replies = get_posts( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'meta_key'          => 'fmwp_topic',
				'meta_value'        => $topic->ID,
				'orderby'           => 'date',
				'order'             => 'desc',
			) );

			$respondents = array();

			$first_response = null;
			foreach ( $replies as $reply ) {
				if ( $reply->post_author == $topic->post_author ) {
					continue;
				}

				$first_response = $reply;

				$respondents[] = $reply->post_author;
			}

			$respondents_count = count( array_unique( $respondents ) );

			$dropdown_actions = $this->actions_list( $topic, get_current_user_id() );

			$people = array();
			$people[] = array(
				'id'        => $topic->post_author,
				'avatar'    => FMWP()->user()->get_avatar( $topic->post_author, 'inline', 60, array(
					'class' => 'fmwp-tip-n',
					'title' => sprintf( __( 'Created by %s', 'forumwp' ), FMWP()->user()->display_name( $author ) )
				) ),
				'url'       => FMWP()->user()->get_profile_link( $topic->post_author ),
			);

			if ( ! empty( $first_response ) ) {
				$last_reply_author = get_userdata( $first_response->post_author );

				if ( $people[0]['id'] !== $first_response->post_author ) {
					$people[] = array(
						'id'        => $first_response->post_author,
						'avatar'    => FMWP()->user()->get_avatar( $first_response->post_author, 'inline', 60, array(
							'class' => 'fmwp-tip-n',
							'title' => sprintf( __( 'Last reply by %s', 'forumwp' ), FMWP()->user()->display_name( $last_reply_author ) )
						) ),
						'url'       => FMWP()->user()->get_profile_link( $first_response->post_author ),
					);
				}
			}

			$forum_id = $this->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id );

			$last_upgrade = get_post_meta( $topic->ID, 'fmwp_last_update', true );
			$last_upgrade = ! empty( $last_upgrade ) ? human_time_diff( $last_upgrade ) : human_time_diff( strtotime( $topic->post_date ) );

			$topic_args = array(
				'topic_id'          => $topic->ID,
				'title'             => $topic->post_title,
				'permalink'         => get_permalink( $topic->ID ),
				'author'            => FMWP()->user()->display_name( $author ),
				'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 40 ),
				'author_card'       => FMWP()->user()->generate_card( $author->ID ),
				'last_upgrade'      => $last_upgrade,
				'replies'           => $this->get_statistics( $topic->ID, 'replies' ),
				'respondents_count' => $respondents_count,
				'likes'             => $this->get_statistics( $topic->ID, 'likes' ),
				'views'             => $this->get_statistics( $topic->ID, 'views' ),
				'content'           => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
				'dropdown_actions'  => $dropdown_actions,
				'can_edit'          => FMWP()->user()->can_edit_topic( get_current_user_id(), $topic ),
				'can_actions'       => count( $dropdown_actions ),
				'avatar_tooltip'    => FMWP()->user()->generate_card( $topic->post_author ),
				'people'            => $people,
				'is_locked'         => $this->is_locked( $topic ),
				'is_reported'       => false,
				'is_reported_ms'    => false,
				'is_trashed'        => $this->is_trashed( $topic->ID ),
				'is_pending'        => $this->is_pending( $topic->ID ),
				'is_pinned'         => $this->is_pinned( $topic->ID ),
				'is_announcement'   => $this->is_announcement( $topic->ID ),
				'is_global'         => $this->is_global( $topic->ID ),
				'is_author'         => ( is_user_logged_in() && $author->ID === get_current_user_id() ),
				'is_subscribed'     => $this->is_subscribed( $topic->ID, get_current_user_id() ),
				'liked'             => $this->is_liked( $topic->ID, get_current_user_id() ),
				'in_bookmark'       => $this->in_bookmarks( $topic->ID, get_current_user_id() ),
				'forum_title'       => $forum->post_title,
				'forum_url'         => get_permalink( $forum->ID ),
				'is_spam'           => $topic->post_status == 'fmwp_spam',
			);

			//Reports data
			if ( is_user_logged_in() ) {
				if ( FMWP()->reports()->is_reported_by_user( $topic->ID, get_current_user_id() ) ) {
					$topic_args['is_reported'] = true;
					$topic_args['is_reported_ms'] = true;
				} elseif ( current_user_can( 'fmwp_see_reports' ) ) {
					if ( FMWP()->reports()->is_reported( $topic->ID ) ) {
						$topic_args['is_reported'] = true;
					}
				}
			}


			if ( FMWP()->options()->get( 'topic_tags' ) ) {
				$topic_tags = $this->get_tags( $topic->ID );

				$tags_data = array();
				foreach ( $topic_tags as $tag ) {
					$tags_data[] = array(
						'href' => get_term_link( $tag->term_id, 'fmwp_topic_tag' ),
						'name' => $tag->name
					);
				}
				$topic_args['tags'] = $tags_data;
			}

			if ( empty( $_REQUEST['forum_id'] ) ) {
				$forum_id = get_post_meta( $topic->ID, 'fmwp_forum', true );
				$forum = get_post( $forum_id );

				if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
					$topic_args['forum'] = $forum->post_title;
					$topic_args['forum_permalink'] = get_permalink( $forum->ID );
				}
			}

			$topic_args = apply_filters( 'fmwp_ajax_response_topic_args', $topic_args, $topic );
			return $topic_args;
		}


		/**
		 *
		 */
		function ajax_increment_views() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_REQUEST['post_id'] ) ) {
				wp_send_json_error();
			}

			if ( ! defined( 'WP_CACHE' ) || ! WP_CACHE ) {
				wp_send_json_error();
			}

			if ( ! FMWP()->options()->get( 'ajax_increment_views' ) ) {
				wp_send_json_error();
			}

			$post_id = (int) sanitize_key( $_REQUEST['post_id'] );

			$views = array();
			if ( ! empty( $_COOKIE['fmwp_topic_views'] ) ) {
				$views = maybe_unserialize( $_COOKIE['fmwp_topic_views'] );
			}
			$views[] = $post_id;
			$views = array_unique( $views );

			setcookie( 'fmwp_topic_views', serialize( $views ), time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );

			$post = get_post( $post_id );
			if ( $post_id > 0 && $post->post_type == 'fmwp_topic' ) {
				if ( ! $post_views = get_post_meta( $post_id, 'fmwp_views', true ) ) {
					$post_views = 0;
				}

				$should_count = true;
				if ( ! empty( $_COOKIE['fmwp_topic_views'] ) ) {
					$views = maybe_unserialize( $_COOKIE['fmwp_topic_views'] );

					if ( is_array( $views ) && in_array( $post_id, $views ) ) {
						$should_count = false;
					}
				}

				if ( $should_count ) {
					update_post_meta( $post_id, 'fmwp_views', ( $post_views + 1 ) );
					wp_send_json_success( $post_views + 1 );
				}
			}

			wp_send_json_error();
		}


		/**
		 * AJAX handler for get topic edit
		 *
		 */
		function ajax_get_topic() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid topic ID', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );
			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Invalid reply', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_edit_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You do not have the ability to edit this topic', 'forumwp' ) );
			}

			$original_content = get_post_meta( $topic->ID, 'fmwp_original_content', true );
			$original_content = empty( $original_content ) ? $topic->post_content : $original_content;

			$response = array(
				'id'            => $topic->ID,
				'parent_id'     => $topic->post_parent,
				'orig_content'  => $original_content,
				'content'       => nl2br( $topic->post_content ),
				'title'         => $topic->post_title,
				'subscribe'     => $this->is_subscribed( $topic->ID, get_current_user_id() ),
			);

			if ( FMWP()->options()->get( 'topic_tags' ) ) {
				$response['tags'] = $this->get_tags( $topic->ID, 'names' );
			}

			$response = apply_filters( 'fmwp_ajax_get_topic_args', $response, $topic );

			wp_send_json_success( $response );
		}


		/**
		 * AJAX get topics
		 */
		function ajax_get_topics() {
			FMWP()->check_ajax_nonce();

			$args = array();

			$orderby = 'date';
			$order = 'desc';
			if ( ! empty( $_POST['order'] ) ) {
				list( $orderby, $order ) = explode( '_', $_POST['order'] );

				switch ( $orderby ) {
					default:
						$args = apply_filters( 'fmwp_get_topics_args_by_order', $args, $orderby );
						break;
					case 'views':
						$args['meta_query'] = array(
							'views' => array(
								'key'     => 'fmwp_views',
								'compare' => 'EXISTS',
							),
						);
						break;
					case 'update':
						$args['meta_query'] = array(
							'update' => array(
								'key'     => 'fmwp_last_update',
								'compare' => 'EXISTS',
							),
						);
						break;
					case 'replies':
						$args['meta_query'] = array(
							'replies' => array(
								'key'     => 'fmwp_count_replies',
								'compare' => 'EXISTS',
							),
						);
						break;
				}
			}

			if ( ! empty( $_REQUEST['type'] ) ) {
				$args['meta_query']['relation'] = 'AND';
				$args['meta_query']['type'] = array(
					'key'       => 'fmwp_type',
					'value'     => $_REQUEST['type'],
				);

				$args['orderby'] = array( $orderby => $order );
			} else {
				$args['meta_query']['relation'] = 'AND';
				$args['meta_query']['type_order'] = array(
					'key'       => 'fmwp_type_order',
					'compare'   => 'EXISTS',
				);

				$args['orderby'] = array( 'type_order' => 'ASC', $orderby => $order );
			}

			$args = apply_filters( 'fmwp_get_topics_sort_summary', $args, $orderby, $order );

			if ( ! empty( $_REQUEST['status'] ) ) {
				switch ( $_REQUEST['status'] ) {
					case 'open':
						$_REQUEST['status'] = 'publish';
						break;
					case 'pending':
						$_REQUEST['status'] = 'pending';
						break;
					case 'trash':
						$_REQUEST['status'] = 'trash';
						break;
					case 'spam':
						$_REQUEST['status'] = 'fmwp_spam';
						break;
					case 'locked':
						$_REQUEST['status'] = 'fmwp_locked';
						break;
					default:
						$_REQUEST['status'] = 'publish';
						break;
				}

				$post_status = array( $_REQUEST['status'] );
			} else {

				$post_status = apply_filters( 'fmwp_topics_statuses_query', array( 'publish', 'fmwp_locked' ) );
				if ( is_user_logged_in() ) {
					$post_status[] = 'pending';
					if ( current_user_can( 'manage_fmwp_topics_all' ) ) {
						//$post_status[] = 'pending';
						$post_status[] = 'fmwp_spam';
//						$post_status[] = 'trash';
					} elseif ( current_user_can( 'manage_fmwp_topics_own' ) ) {
						//$post_status[] = 'pending';
					}
				}
			}

			$args = array_merge( $args, array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
				'post_status'       => $post_status,
				'paged'             => $_REQUEST['page'],
			) );


			if ( ! empty( $_POST['search'] ) ) {
				$args['s'] = $_POST['search'];
			}

			global $wpdb;
			$exclude_ids = array();
			if ( ! empty( $_REQUEST['forum_id'] ) ) {
				$forum = get_post( $_REQUEST['forum_id'] );

				if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
					$args['meta_query'][] = array(
						'relation' => 'OR',
						array(
							'key'       => 'fmwp_forum',
							'value'     => $_REQUEST['forum_id'],
						),
						array(
							'key'       => 'fmwp_type',
							'value'     => 'global',
						)
					);
				} else {
					if ( is_user_logged_in() ) {
						$exclude_ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key='fmwp_visibility' AND p.post_type='fmwp_forum' AND pm.meta_value = 'hidden'" );
					} else {
						$exclude_ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key='fmwp_visibility' AND p.post_type='fmwp_forum' AND pm.meta_value != 'public'" );
					}
				}
			} else {
				if ( is_user_logged_in() ) {
					$exclude_ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key='fmwp_visibility' AND p.post_type='fmwp_forum' AND pm.meta_value = 'hidden'" );
				} else {
					$exclude_ids = $wpdb->get_col( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key='fmwp_visibility' AND p.post_type='fmwp_forum' AND pm.meta_value != 'public'" );
				}
			}

			if ( ! empty( $exclude_ids ) ) {
				$args['meta_query']['relation'] = 'AND';
				$args['meta_query'][] = array(
					'key'       => 'fmwp_forum',
					'value'     => $exclude_ids,
					'compare'   => 'NOT IN',
				);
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
			$args['suppress_filters'] = false;
			$topics = get_posts( $args );

			if ( ! empty( $topics ) ) {
				foreach ( $topics as $topic ) {
					$skip = apply_filters( 'fmwp_skip_topic_response', false, $topic );
					if ( $skip ) {
						continue;
					}

					$response[] = $this->response_data( $topic, $post_status );
				}
			}

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Topic Form
		 *
		 */
		function ajax_create() {
			FMWP()->check_ajax_nonce( 'fmwp-create-topic' );

			if ( empty( $_POST['fmwp-topic'] ) ) {
				wp_send_json_error( __( 'Invalid Data', 'forumwp' ) );
			}

			$request = $_POST['fmwp-topic'];

			if ( empty( $request['forum_id'] ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_create_topic( $request['forum_id'] ) ) {
				$text = apply_filters( 'fmwp_create_topic_disabled_text', __( 'You do not have the capability to perform this action', 'forumwp' ), $request['forum_id'] );
				wp_send_json_error( $text );
			}

			if ( FMWP()->forum()->is_locked( $request['forum_id'] ) ) {
				wp_send_json_error( __( 'Sorry, but this forum is locked', 'forumwp' ) );
			}

			$errors = array();
			if ( empty( $request['title'] ) ) {
				$errors[] = array( 'field' => 'fmwp-topic-title', 'message' => __( 'Title is required', 'forumwp' ) );
			}

			if ( empty( $request['content'] ) ) {
				$errors[] = array( 'field' => 'wp-fmwptopiccontent-wrap', 'message' => __( 'Content is required', 'forumwp' ) );
			}

			if ( count( $errors ) ) {
				wp_send_json_error( array( 'errors' => $errors ) );
			}

			$last_topic_time = get_user_meta( get_current_user_id(), 'fmwp_latest_topic_date', true );
			$topic_delay = FMWP()->options()->get( 'topic_throttle' );
			if ( ! empty( $last_topic_time ) && $last_topic_time + $topic_delay > time() ) {
				wp_send_json_error( sprintf( __( 'You cannot create topics faster than %s seconds', 'forumwp' ), $topic_delay ) );
			}

			$post_status = array( 'publish' );

			$args = array(
				'forum_id'  => $request['forum_id'],
				'title'     => $request['title'],
				'content'   => $request['content'],
				'type'      => 'normal',
				'status'    => 'open',
			);

			if ( FMWP()->options()->get( 'topic_tags' ) ) {
				$args['tags'] = ! empty( $request['tags'] ) ? $request['tags'] : array();
			}

			$topic_id = $this->create( $args );

			if ( ! empty( $request['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $request['forum_id'] );
				FMWP()->user()->subscribe_topic( get_current_user_id(), $topic_id );
			}

			$topic = get_post( $topic_id );

			$response = $this->response_data( $topic, $post_status );

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Topic Form
		 *
		 */
		function ajax_edit() {
			FMWP()->check_ajax_nonce( 'fmwp-create-topic' );

			if ( empty( $_POST['fmwp-topic'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic_data = $_POST['fmwp-topic'];

			if ( empty( $topic_data['topic_id'] ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			$topic = get_post( $topic_data['topic_id'] );
			if ( ! FMWP()->user()->can_edit_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You do not have the ability to edit this topic', 'forumwp' ) );
			}

			$errors = array();
			if ( empty( $topic_data['title'] ) ) {
				$errors[] = array( 'field' => 'fmwp-topic-title', 'message' => __( 'Title is required', 'forumwp' ) );
			}

			if ( empty( $topic_data['content'] ) ) {
				$errors[] = array( 'field' => 'wp-fmwptopiccontent-wrap', 'message' => __( 'Content is required', 'forumwp' ) );
			}

			if ( count( $errors ) ) {
				wp_send_json_error( array( 'errors' => $errors ) );
			}

			$args = array(
				'topic_id'  => $topic_data['topic_id'],
				'title'     => $topic_data['title'],
				'content'   => $topic_data['content'],
			);

			if ( FMWP()->options()->get( 'topic_tags' ) ) {
				$args['tags'] = ! empty( $topic_data['tags'] ) ? $topic_data['tags'] : array();
			}

			if ( ! $this->edit( $args ) ) {
				wp_send_json_error( __( 'Something is wrong with the data', 'forumwp' ) );
			} else {
				do_action( 'fmwp_topic_edited', $topic_data['topic_id'], $topic_data );
			}

			if ( ! empty( $topic_data['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $topic_data['forum_id'] );
				FMWP()->user()->subscribe_topic( get_current_user_id(), $topic->ID );
			} else {
				FMWP()->user()->unsubscribe_topic( get_current_user_id(), $topic->ID );
			}

			$post_status = array( 'publish' );

			$topic = get_post( $topic_data['topic_id'] );

			$response = $this->response_data( $topic, $post_status );

			wp_send_json_success( $response );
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

			if ( $this->is_trashed( $_POST['topic_id'] ) || $this->is_spam( $_POST['topic_id'] ) || $this->is_pending( $_POST['topic_id'] ) ) {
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
				'likes' => $this->get_statistics( $_POST['topic_id'], 'likes' )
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

			if ( $this->is_trashed( $_POST['topic_id'] ) || $this->is_spam( $_POST['topic_id'] ) || $this->is_pending( $_POST['topic_id'] ) ) {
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
		function ajax_report() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			$user_id = get_current_user_id();
			$report_id = FMWP()->reports()->add( $_POST['topic_id'], $user_id );
			if ( ! empty( $report_id ) ) {
				$topic = get_post( $_POST['topic_id'] );
				wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() ) ) );
			} else {
				wp_send_json_error( __( 'Something wrong with reports', 'forumwp' ) );
			}
		}


		/**
		 *
		 */
		function ajax_unreport() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			$user_id = get_current_user_id();

			$removed = FMWP()->reports()->remove( $_POST['topic_id'], $user_id );

			if ( $removed ) {
				$topic = get_post( $_POST['topic_id'] );
				wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() ) ) );
			} else {
				wp_send_json_error( __( 'Security Issue', 'forumwp' ) );
			}
		}



		/**
		 *
		 */
		function ajax_spam() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_spam_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You do not have the ability to mark this topic as spam', 'forumwp' ) );
			}

			$this->spam( $_POST['topic_id'] );

			$topic = get_post( $_POST['topic_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() ) ) );
		}


		/**
		 *
		 */
		function ajax_restore_spam() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			if ( ! FMWP()->user()->can_restore_spam_topic( get_current_user_id(), $topic ) ) {
				wp_send_json_error( __( 'You do not have the ability to restore this topic from spam', 'forumwp' ) );
			}

			$this->restore_spam( $_POST['topic_id'] );

			$topic = get_post( $_POST['topic_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() ) ) );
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

			if ( $this->is_trashed( $_POST['topic_id'] ) || $this->is_spam( $_POST['topic_id'] ) || $this->is_pending( $_POST['topic_id'] ) ) {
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
				wp_send_json_error( __( 'You do not have the ability to move this topic to trash', 'forumwp' ) );
			}

			$this->move_to_trash( $_POST['topic_id'] );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() )
			) );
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
				wp_send_json_error( __( 'You do not have the ability to restore this topic', 'forumwp' ) );
			}

			$this->restore( $_POST['topic_id'] );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'status'            => $topic->post_status,
				'dropdown_actions'  => $this->actions_list( $topic, get_current_user_id() )
			) );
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
				wp_send_json_error( __( 'You do not have the ability to delete this topic', 'forumwp' ) );
			}

			$forum_id = $this->get_forum_id( $_POST['topic_id'] );
			$forum_link = get_permalink( $forum_id );

			$this->delete( $_POST['topic_id'] );

			wp_send_json_success( array(
				'message'   => __( 'Topic was deleted successfully. You will be redirected to the Forum page', 'forumwp' ),
				'statistic'   => array( 'topics' => FMWP()->forum()->get_statistics( $forum_id, 'topics' ) ),
				'redirect'  => $forum_link,
			) );
		}


		/**
		 *
		 */
		function ajax_lock() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			wp_update_post( array(
				'ID'            => $_POST['topic_id'],
				'post_status'   => 'fmwp_locked'
			) );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() )
			) );
		}


		/**
		 *
		 */
		function ajax_unlock() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			wp_update_post( array(
				'ID'            => $_POST['topic_id'],
				'post_status'   => 'publish'
			) );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() )
			) );
		}


		/**
		 *
		 */
		function ajax_pin() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			update_post_meta( $topic->ID, 'fmwp_type', 'pinned' );
			update_post_meta( $topic->ID, 'fmwp_type_order', $this->types['pinned']['order'] );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() )
			) );
		}


		/**
		 *
		 */
		function ajax_unpin() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['topic_id'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$topic = get_post( $_POST['topic_id'] );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				wp_send_json_error( __( 'Topic ID is invalid', 'forumwp' ) );
			}

			update_post_meta( $topic->ID, 'fmwp_type', 'normal' );
			update_post_meta( $topic->ID, 'fmwp_type_order', $this->types['normal']['order'] );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() )
			) );
		}


		/**
		 *
		 */
		function views_increment() {
			if ( is_admin() ) {
				return;
			}

			if ( FMWP()->options()->get( 'ajax_increment_views' ) ) {
				return;
			}

			global $post;
			if ( is_int( $post ) ) {
				$post = get_post( $post );
			}
			if ( ! wp_is_post_revision( $post ) && ! is_preview() ) {
				if ( is_singular( 'fmwp_topic' ) ) {
					$id = (int) $post->ID;
					if ( ! $post_views = get_post_meta( $post->ID, 'fmwp_views', true ) ) {
						$post_views = 0;
					}

					$should_count = true;
					$bots = array(
						'Google Bot' => 'google'
					, 'MSN' => 'msnbot'
					, 'Alex' => 'ia_archiver'
					, 'Lycos' => 'lycos'
					, 'Ask Jeeves' => 'jeeves'
					, 'Altavista' => 'scooter'
					, 'AllTheWeb' => 'fast-webcrawler'
					, 'Inktomi' => 'slurp@inktomi'
					, 'Turnitin.com' => 'turnitinbot'
					, 'Technorati' => 'technorati'
					, 'Yahoo' => 'yahoo'
					, 'Findexa' => 'findexa'
					, 'NextLinks' => 'findlinks'
					, 'Gais' => 'gaisbo'
					, 'WiseNut' => 'zyborg'
					, 'WhoisSource' => 'surveybot'
					, 'Bloglines' => 'bloglines'
					, 'BlogSearch' => 'blogsearch'
					, 'PubSub' => 'pubsub'
					, 'Syndic8' => 'syndic8'
					, 'RadioUserland' => 'userland'
					, 'Gigabot' => 'gigabot'
					, 'Become.com' => 'become.com'
					, 'Baidu' => 'baiduspider'
					, 'so.com' => '360spider'
					, 'Sogou' => 'spider'
					, 'soso.com' => 'sosospider'
					, 'Yandex' => 'yandex'
					);
					$useragent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? $_SERVER['HTTP_USER_AGENT'] : '';
					foreach ( $bots as $name => $lookfor ) {
						if ( ! empty( $useragent ) && ( false !== stripos( $useragent, $lookfor ) ) ) {
							$should_count = false;
							break;
						}
					}

					if ( ! empty( $_COOKIE['fmwp_topic_views'] ) ) {
						$views = maybe_unserialize( $_COOKIE['fmwp_topic_views'] );

						if ( is_array( $views ) && in_array( $id, $views ) ) {
							$should_count = false;
						}
					}

					if ( $should_count ) {
						update_post_meta( $id, 'fmwp_views', $post_views + 1 );
					}
				}
			}
		}


		/**
		 *
		 */
		function cookies_for_views() {
			if ( FMWP()->options()->get( 'ajax_increment_views' ) ) {
				return;
			}

			global $post;
			if ( is_int( $post ) ) {
				$post = get_post( $post );
			}
			if ( ! wp_is_post_revision( $post ) && ! is_preview() ) {
				if ( is_singular( 'fmwp_topic' ) ) {
					$id = (int) $post->ID;

					$views = array();
					if ( ! empty( $_COOKIE['fmwp_topic_views'] ) ) {
						$views = maybe_unserialize( $_COOKIE['fmwp_topic_views'] );
					}
					$views[] = $id;
					$views = array_unique( $views );

					setcookie( 'fmwp_topic_views', serialize( $views ), time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
				}
			}
		}


		/**
		 * @param int $post_ID
		 * @param \WP_Post $post
		 * @param bool $update
		 */
		function save_post( $post_ID, $post, $update ) {
			$upgrade_last_update = apply_filters( 'fmwp_topic_upgrade_last_update', true, $post_ID );

			if ( $upgrade_last_update ) {
				update_post_meta( $post_ID, 'fmwp_last_update', time() );
				$forum_id = $this->get_forum_id( $post_ID );
				if ( ! empty( $forum_id ) ) {
					update_post_meta( $forum_id, 'fmwp_last_update', time() );
				}
			}

			if ( $update ) {
				return;
			}

			update_user_meta( $post->post_author, 'fmwp_latest_topic_date', time() );

			update_post_meta( $post_ID, 'fmwp_likes', array() );
			update_post_meta( $post_ID, 'fmwp_likes_count', 0 );
			update_post_meta( $post_ID, 'fmwp_views', 0 );
			update_post_meta( $post_ID, 'fmwp_count_replies', 0 );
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
		function is_pinned( $topic ) {
			if ( is_numeric( $topic ) ) {
				$topic = get_post( $topic );

				if ( empty( $topic ) || is_wp_error( $topic ) ) {
					return null;
				}
			}

			$type = get_post_meta( $topic->ID, 'fmwp_type', true );
			$type = ! empty( $type ) ? $type : 'normal';

			return $type === 'pinned';
		}


		/**
		 * @param int|\WP_Post $topic
		 *
		 * @return bool|null
		 */
		function is_announcement( $topic ) {
			if ( is_numeric( $topic ) ) {
				$topic = get_post( $topic );

				if ( empty( $topic ) || is_wp_error( $topic ) ) {
					return null;
				}
			}

			$type = get_post_meta( $topic->ID, 'fmwp_type', true );
			$type = ! empty( $type ) ? $type : 'normal';

			return $type === 'announcement';
		}


		/**
		 * @param int|\WP_Post $topic
		 *
		 * @return bool|null
		 */
		function is_global( $topic ) {
			if ( is_numeric( $topic ) ) {
				$topic = get_post( $topic );

				if ( empty( $topic ) || is_wp_error( $topic ) ) {
					return null;
				}
			}

			$type = get_post_meta( $topic->ID, 'fmwp_type', true );
			$type = ! empty( $type ) ? $type : 'normal';

			return $type === 'global';
		}


		function status_tags() {
			$tags = array();
			if ( is_user_logged_in() ) {
				if ( current_user_can( 'manage_fmwp_topics_all' ) ) {
					//$tags['pending'] = __( 'Pending', 'forumwp' );
					$tags['trashed'] = __( 'Trashed', 'forumwp' );
					$tags['spam'] = __( 'Spam', 'forumwp' );
				} elseif ( current_user_can( 'manage_fmwp_topics_own' ) ) {
					//$tags['pending'] = __( 'Pending', 'forumwp' );
				}
				$tags['reported'] = __( 'Reported', 'forumwp' );
				$tags['pending'] = __( 'Pending', 'forumwp' );
			}

			$statuses = apply_filters( 'fmwp_topic_status_tags', $tags );

			return $statuses;
		}


		/**
		 *
		 * @param \WP_Post $topic
		 * @param int|bool $user_id
		 *
		 * @return array
		 */
		function actions_list( $topic, $user_id = false ) {
			//Topic dropdown actions
			$items = array();

			if ( ! $user_id ) {
				if ( is_user_logged_in() ) {
					$user_id = get_current_user_id();
				} else {
					return $items;
				}
			}

			if ( $topic->post_status != 'trash' ) {
				if ( FMWP()->user()->can_edit_topic( $user_id, $topic ) ) {
					if ( $topic->post_author == $user_id ) {
						if ( $topic->post_status != 'fmwp_locked' ) {
							$items = array_merge( $items, array(
								'fmwp-edit-topic' => __( 'Edit topic', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
							'fmwp-edit-topic'   => __( 'Edit topic', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {

					if ( $this->is_pinned( $topic ) ) {
						$items = array_merge( $items, array(
							'fmwp-unpin-topic'  => __( 'Unpin topic', 'forumwp' ),
						) );
					} else {
						$items = array_merge( $items, array(
							'fmwp-pin-topic'    => __( 'Pin topic', 'forumwp' ),
						) );
					}

					if ( $this->is_locked( $topic ) ) {
						$items = array_merge( $items, array(
							'fmwp-unlock-topic' => __( 'Unlock topic', 'forumwp' ),
						) );
					} else {
						$items = array_merge( $items, array(
							'fmwp-lock-topic'   => __( 'Lock topic', 'forumwp' ),
						) );
					}

					$items = array_merge( $items, array(
						'fmwp-trash-topic'  => __( 'Move to trash', 'forumwp' ),
					) );

					if ( $user_id != $topic->post_author && $topic->post_status != 'fmwp_spam' ) {
						$items['fmwp-mark-spam-topic'] = __( 'Mark as spam', 'forumwp' );
					}

					if ( $user_id != $topic->post_author && $topic->post_status == 'fmwp_spam' ) {
						$items['fmwp-restore-spam-topic'] = __( 'Isn\'t spam', 'forumwp' );
					}
				}

				if ( $user_id != $topic->post_author ) {
					if ( ! FMWP()->reports()->is_reported_by_user( $topic->ID, $user_id ) ) {
						$items = array_merge( $items, array(
							'fmwp-report-topic' => __( 'Report topic', 'forumwp' ),
						) );
					}

					if ( FMWP()->reports()->is_reported( $topic->ID ) && FMWP()->user()->can_unreport( $user_id, $topic->ID ) ) {
						$items = array_merge( $items, array(
							'fmwp-unreport-topic' => __( 'Un-report topic', 'forumwp' ),
						) );
					}
				}
			} else {
				if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {
					$items = array_merge( $items, array(
						'fmwp-restore-topic'    => __( 'Restore topic', 'forumwp' ),
						'fmwp-remove-topic'     => __( 'Remove topic', 'forumwp' ),
					) );
				}
			}

			$items = apply_filters( 'fmwp_topic_dropdown_actions', $items, $user_id, $topic );

			$items = array_unique( $items );

			return $items;
		}


		/**
		 * @param array $data
		 *
		 * @return int
		 */
		function edit( $data ) {
			$args = array(
				'ID'            => $data['topic_id'],
				'post_title'    => $data['title'],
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

			$args = apply_filters( 'fmwp_edit_topic_args', $args );
			$topic_id = wp_update_post( $args );

			if ( ! is_wp_error( $topic_id ) ) {

				if ( FMWP()->options()->get( 'topic_tags' ) ) {
					if ( ! empty( $data['tags'] ) ) {

						$terms = $this->get_tags( $topic_id );

						$terms_ids = array();
						foreach ( $terms as $term ) {
							$terms_ids[] = $term->term_id;
						}

						wp_remove_object_terms( $topic_id, $terms_ids, 'fmwp_topic_tag' );

						if ( ! is_array( $data['tags'] ) ) {
							$list = explode( ',', trim( $data['tags'], ', ' ) );
							$list = array_map( 'trim', $list );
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
							} else {
								$term = wp_insert_term( $name, 'fmwp_topic_tag' );
								if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
									$ids[] = $term['term_id'];
								}
							}
						}

						wp_set_post_terms( $topic_id, $ids, 'fmwp_topic_tag' );
					} else {
						$terms = $this->get_tags( $topic_id );
						$terms_ids = array();
						foreach ( $terms as $term ) {
							$terms_ids[] = $term->term_id;
						}
						wp_remove_object_terms( $topic_id, $terms_ids, 'fmwp_topic_tag' );
					}
				}

				$this->update_mentions( $topic_id, $args['orig_content'] );

				if ( isset( $safe_content ) ) {
					update_post_meta( $topic_id, 'fmwp_original_content', $args['orig_content'] );
				}

				update_post_meta( $topic_id, 'fmwp_last_update', time() );
				$forum_id = $this->get_forum_id( $topic_id );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

				do_action( 'fmwp_topic_edit_completed', $topic_id );
			}

			return $topic_id;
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

			$args = array(
				'post_type'     => 'fmwp_topic',
				'post_status'   => 'publish',
				'post_title'    => $data['title'],
				'post_content'  => $data['content'],
				'post_author'   => $author,
			);

			if ( $orig_content = trim( $data['content'] ) ) {
				$safe_content = $this->sanitize_content( $orig_content );

				$safe_content = $this->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );

				$args['post_content'] = $safe_content;
				$args['orig_content'] = $orig_content;
			}

			$args = apply_filters( 'fmwp_create_topic_args', $args );

			$topic_id = wp_insert_post( $args );

			update_post_meta( $topic_id, 'fmwp_forum', $data['forum_id'] );
			update_post_meta( $data['forum_id'], 'fmwp_last_update', time() );

			update_post_meta( $topic_id, 'fmwp_type', $data['type'] );
			update_post_meta( $topic_id, 'fmwp_type_order', $this->types[ $data['type'] ]['order'] );

			update_post_meta( $topic_id, 'fmwp_status', $data['status'] );

			if ( ! empty( $data['tags'] ) ) {
				if ( ! is_array( $data['tags'] ) ) {
					$list = explode( ',', trim( $data['tags'], ', ' ) );
					$list = array_map( 'trim', $list );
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
					} else {
						$term = wp_insert_term( $name, 'fmwp_topic_tag' );
						if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
							$ids[] = $term['term_id'];
						}
					}
				}

				wp_set_post_terms( $topic_id, $ids, 'fmwp_topic_tag' );
			}

			$this->update_mentions( $topic_id, $args['orig_content'] );

			if ( isset( $safe_content ) ) {
				update_post_meta( $topic_id, 'fmwp_original_content', $args['orig_content'] );
			}

			do_action( 'fmwp_topic_create_completed', $topic_id );

			return $topic_id;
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
				default:
					$stats = apply_filters( 'fmwp_calculate_topic_stats', 0, $topic_id, $key );
					break;
				case 'replies':
					$args = array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => FMWP()->reply()->post_status,
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic_id,
						'fields'            => 'ids',
					);
					$args = apply_filters( 'fmwp_ajax_get_replies_args', $args, $topic_id );

					$replies = get_posts( $args );

					$stats = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;
					break;
				case 'likes':
					$stats = 0;
					$likes = get_post_meta( $topic_id, 'fmwp_likes', true );
					if ( empty( $likes ) ) {
						$likes = array();
					}
					$stats += count( $likes );

					/*$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => FMWP()->reply()->post_status,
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
					}*/

					break;
				case 'views':
					$views = get_post_meta( $topic_id, 'fmwp_views', true );
					if ( empty( $views ) ) {
						$views = 0;
					}

					$stats = $views;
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
		 * Spam Topic handler
		 *
		 * @param $topic_id
		 */
		function spam( $topic_id ) {
			$post = get_post( $topic_id );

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

			do_action( 'fmwp_after_spam_topic', $topic_id );
		}


		/**
		 * Restore from Trash Topic handler
		 *
		 * @param $topic_id
		 */
		function restore_spam( $topic_id ) {
			$post = get_post( $topic_id );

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

			do_action( 'fmwp_after_restore_spam_topic', $topic_id );
		}


		/**
		 * Delete Topic handler
		 *
		 * @param $topic_id
		 */
		function move_to_trash( $topic_id ) {
			$post = get_post( $topic_id );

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

			do_action( 'fmwp_after_trash_topic', $topic_id );
		}


		/**
		 * Restore from Trash Topic handler
		 *
		 * @param $topic_id
		 */
		function restore( $topic_id ) {
			$post = get_post( $topic_id );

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
					FMWP()->reply()->delete( $reply_id );
				}

				$forum_id = FMWP()->topic()->get_forum_id( $topic_id );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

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
			update_post_meta( $topic_id, 'fmwp_likes_count', count( $likes ) );
		}


		/**
		 * @param int $topic_id
		 * @param int $user_id
		 *
		 * @return bool
		 */
		function is_liked( $topic_id, $user_id ) {
			$likes = get_post_meta( $topic_id, 'fmwp_likes', true );
			if ( empty( $likes ) ) {
				$likes = array();
			}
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
			$post_status = apply_filters( 'fmwp_topics_statuses_query', array( 'publish', 'fmwp_locked' ) );

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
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

			$post_status = apply_filters( 'fmwp_topics_statuses_query', array( 'publish', 'fmwp_locked' ) );

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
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
			$post_status = apply_filters( 'fmwp_topics_statuses_query', array( 'publish', 'fmwp_locked' ) );

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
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

			$post_status = apply_filters( 'fmwp_topics_statuses_query', array( 'publish', 'fmwp_locked' ) );

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'include'           => $subscribed_topics,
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


		/**
		 * @param $id
		 * @param bool $data
		 *
		 * @return array|\WP_Error
		 */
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

			if ( empty( $data ) ) {
				if ( count( $terms ) ) {
					foreach ( $terms as $k => $tag ) {
						$terms[ $k ]->permalink = get_term_link( $tag->term_id, 'fmwp_topic_tag' );
					}
				}
			}

			return $terms;
		}


		/**
		 * @param $topic
		 * @return bool
		 */
		function is_reply_hidden( $topic ) {
			$hidden = false;

			$unlogged_class = FMWP()->shortcodes()->unlogged_class();

			if ( $topic->post_status == 'publish' ) {

				if ( is_user_logged_in() ) {
					if ( FMWP()->user()->can_reply( $topic->ID ) ) { ?>
						<input type="button" class="fmwp-write-reply" title="<?php esc_attr_e( 'Reply', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Reply', 'forumwp' ) ?>" />
					<?php } else {
						echo apply_filters( 'fmwp_reply_disabled_reply_text', '', $topic->ID );
					}
				} else { ?>
					<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Reply', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Reply', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to reply to this topic', 'forumwp' ) ?>" />
				<?php }

			} else {

				_e( 'This topic is closed to new replies', 'forumwp' );

			}

			return $hidden;
		}
	}
}