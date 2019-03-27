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
				'publish'       => __( 'Open', 'forumwp' ),
				'fmwp_locked'   => __( 'Locked', 'forumwp' ),
				'pending'       => __( 'Pending', 'forumwp' ),
				'fmwp_spam'     => __( 'Spam', 'forumwp' ),
				'trash'         => __( 'Trash', 'forumwp' )
			);

			$this->types = array(
				'normal'        => array(
					'title' => __( 'Normal', 'forumwp' ),
					'order' => 4
				),
				'pinned'        => array(
					'title' => __( 'Pinned', 'forumwp' ),
					'order' => 2
				),
				'announcement'  => array(
					'title' => __( 'Announcement', 'forumwp' ),
					'order' => 3
				),
				'global'        => array(
					'title' => __( 'Global', 'forumwp' ),
					'order' => 1
				),
			);

			/*$posts = get_posts( array( 'post_type' => 'fmwp_topic', 'numberposts' => -1, 'fields' => 'ids' ) );
			foreach ( $posts as $id ) {
				$type = get_post_meta( $id, 'fmwp_type', true );
				update_post_meta( $id, 'fmwp_type_order', $this->types[ $type ]['order'] );
			}*/
			add_action( 'save_post_fmwp_topic', array( &$this, 'save_post' ), 10, 3 );

			add_action( 'wp_head', array( &$this, 'views_increment' ) );
			add_action( 'template_redirect', array( &$this, 'cookies_for_views' ) );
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
			$post = get_post( $post_id );
			if ( $post_id > 0 && $post->post_type == 'fmwp_topic' ) {
				if ( ! $post_views = get_post_meta( $post_id, 'fmwp_views', true ) ) {
					$post_views = 0;
				}

				update_post_meta( $post_id, 'fmwp_views', ( $post_views + 1 ) );
				wp_send_json_success( $post_views + 1 );
			}

			wp_send_json_error();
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
					if ( ! empty( (int) FMWP()->options()->get( 'exclude_bot_views' ) ) ) {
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
					}

					if ( ! is_user_logged_in() ) {
						if ( ! empty( $_COOKIE['fmwp_topic_views'] ) ) {
							$views = maybe_unserialize( $_COOKIE['fmwp_topic_views'] );

							if ( is_array( $views ) && in_array( $id, $views ) ) {
								$should_count = false;
							}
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
			if ( is_user_logged_in() ) {
				setcookie( 'fmwp_topic_views', ' ', time() - YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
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
			update_post_meta( $post_ID, 'fmwp_last_update', time() );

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


		function ajax_build_preview() {
			FMWP()->check_ajax_nonce();

			$safe_content = '';
			if ( $orig_content = trim( $_POST['content'] ) ) {
				if ( FMWP()->options()->get( 'raw_html_enabled' ) ) {
					$safe_content = stripslashes( $orig_content );
				} else {
					$safe_content = wp_kses( $orig_content, 'post' );
				}

				//var_dump( $safe_content );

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

			$args = array();

			$orderby = 'date';
			$order = 'desc';
			if ( ! empty( $_POST['order'] ) ) {
				list( $orderby, $order ) = explode( '_', $_POST['order'] );

				if ( $orderby === 'likes' ) {
					$args['meta_query'] = array(
						'likes' => array(
							'key'     => 'fmwp_likes_count',
							'compare' => 'EXISTS',
						),
					);
				} elseif ( $orderby === 'views' ) {
					$args['meta_query'] = array(
						'views' => array(
							'key'     => 'fmwp_views',
							'compare' => 'EXISTS',
						),
					);
				} elseif ( $orderby === 'update' ) {
					$args['meta_query'] = array(
						'update' => array(
							'key'     => 'fmwp_last_update',
							'compare' => 'EXISTS',
						),
					);
				} elseif ( $orderby === 'replies' ) {
					$args['meta_query'] = array(
						'replies' => array(
							'key'     => 'fmwp_count_replies',
							'compare' => 'EXISTS',
						),
					);
				}
			}

			if ( ! empty( $_REQUEST['type'] ) ) {
				$args['meta_query']['relation'] = 'AND';
				$args['meta_query']['type'] = array(
					'key'       => 'fmwp_type',
					'value'     => $_REQUEST['type'],
				);
			} else {
				$args['meta_query']['relation'] = 'AND';
				$args['meta_query']['type_order'] = array(
					'key'       => 'fmwp_type_order',
					'compare'   => 'EXISTS',
				);
			}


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
				$post_status = array( 'publish', 'fmwp_locked' );
				if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
					$post_status[] = 'pending';
					$post_status[] = 'fmwp_spam';
					$post_status[] = 'trash';
				}
			}

			$args = array_merge( $args, array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
				'post_status'       => $post_status,
				'paged'             => $_REQUEST['page'],
				'orderby'           => $orderby,
				'order'             => $order,
			) );


			if ( ! empty( $_POST['search'] ) ) {
				$args['s'] = $_POST['search'];
			}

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

					$new_orderby = array( 'type_order' => 'ASC', $orderby => $order );
					$args['orderby'] = $new_orderby;

					unset( $args['order'] );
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
						'post_status'       => $post_status,
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic->ID,
					) );

					$respondents = array();
					foreach ( $replies as $reply ) {
						if ( isset( $respondents[ $reply->post_author ] ) ) {
							continue;
						}

						if ( count( $respondents ) < 2 ) {
							$respondents[ $reply->post_author ] = array(
								'avatar' => FMWP()->user()->get_avatar( $reply->post_author, 'inline', 60 ),
							);
						} else {
							$respondents[ $reply->post_author ] = true;
						}
					}

					$respondents_count = count( $respondents );
					$respondents = array_slice( $respondents, 0, 3 );

					$dropdown_actions = $this->actions_list( $topic, get_current_user_id() );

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
						'is_locked'         => $this->is_locked( $topic ),
						'is_reported'       => false,
						'is_reported_ms'    => false,
						'is_trashed'        => $this->is_trashed( $topic->ID ),
						'is_pending'        => $this->is_pending( $topic->ID ),
						'avatar_tooltip'    => FMWP()->user()->generate_card( $topic->post_author ),
						'more_answers'      => $respondents_count > 2 ? true : false,
						'is_pinned'         => $this->is_pinned( $topic->ID ),
						'is_announcement'   => $this->is_announcement( $topic->ID ),
						'can_edit'          => FMWP()->user()->can_edit_topic( get_current_user_id(), $topic ),
						'is_author'         => ( is_user_logged_in() && $author->ID === get_current_user_id() ),
						'dropdown_actions'  => $dropdown_actions,
						'can_actions'       => count( $dropdown_actions ),
					);

					//Reports data
					if ( is_user_logged_in() ) {
						if ( FMWP()->reports()->is_reported_by_user( $topic->ID, get_current_user_id() ) ) {
							$topic_args['is_reported'] = true;
							$topic_args['is_reported_ms'] = true;
						} elseif ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
							if ( FMWP()->reports()->is_reported( $topic->ID ) ) {
								$topic_args['is_reported'] = true;
							}
						}
					}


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
			$tags = array();
			if ( is_user_logged_in() ) {
				if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
					$tags['pending'] = __( 'Pending', 'forumwp' );
					$tags['trashed'] = __( 'Trashed', 'forumwp' );
				}
				$tags['reported'] = __( 'Reported', 'forumwp' );
			}

			$statuses = apply_filters( 'fmwp_topic_status_tags', $tags );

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
				'fmwp-edit-topic'       => __( 'Edit Topic', 'forumwp' ),
				'fmwp-report-topic'     => __( 'Report Topic', 'forumwp' ),
				'fmwp-unreport-topic'   => __( 'Un-report Topic', 'forumwp' ),
			);

			if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
				$actions = array_merge( $actions, array(
					'fmwp-pin-topic'        => __( 'Pin Topic', 'forumwp' ),
					'fmwp-unpin-topic'      => __( 'Unpin Topic', 'forumwp' ),
					'fmwp-lock-topic'       => __( 'Lock Topic', 'forumwp' ),
					'fmwp-unlock-topic'     => __( 'Unlock Topic', 'forumwp' ),
					'fmwp-trash-topic'      => __( 'Move to Trash', 'forumwp' ),
					'fmwp-restore-topic'    => __( 'Restore Topic', 'forumwp' ),
					'fmwp-remove-topic'     => __( 'Remove Topic', 'forumwp' ),
					'fmwp-mark-spam-topic'  => __( 'Mark as spam', 'forumwp' ),
				) );
			}

			return $actions;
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
								'fmwp-edit-topic' => __( 'Edit Topic', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
							'fmwp-edit-topic'   => __( 'Edit Topic', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {

					if ( $this->is_pinned( $topic ) ) {
						$items = array_merge( $items, array(
							'fmwp-unpin-topic'  => __( 'Unpin Topic', 'forumwp' ),
						) );
					} else {
						$items = array_merge( $items, array(
							'fmwp-pin-topic'    => __( 'Pin Topic', 'forumwp' ),
						) );
					}

					if ( $this->is_locked( $topic ) ) {
						$items = array_merge( $items, array(
							'fmwp-unlock-topic' => __( 'Unlock Topic', 'forumwp' ),
						) );
					} else {
						$items = array_merge( $items, array(
							'fmwp-lock-topic'   => __( 'Lock Topic', 'forumwp' ),
						) );
					}

					$items = array_merge( $items, array(
						'fmwp-trash-topic'  => __( 'Move to Trash', 'forumwp' ),
					) );

					if ( $user_id != $topic->post_author ) {
						$items['fmwp-mark-spam-topic'] = __( 'Mark as spam', 'forumwp' );
					}
				}

				if ( $user_id != $topic->post_author ) {
					if ( ! FMWP()->reports()->is_reported( $topic->ID ) ) {
						$items = array_merge( $items, array(
							'fmwp-report-topic' => __( 'Report Topic', 'forumwp' ),
						) );
					} elseif ( FMWP()->user()->can_unreport( $user_id, $topic->ID ) ) {
						$items = array_merge( $items, array(
							'fmwp-unreport-topic' => __( 'Un-report Topic', 'forumwp' ),
						) );
					}
				}
			} else {
				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
					$items = array_merge( $items, array(
						'fmwp-restore-topic'    => __( 'Restore Topic', 'forumwp' ),
						'fmwp-remove-topic'     => __( 'Remove Topic', 'forumwp' ),
					) );
				}
			}

			$items = array_unique( $items );

			return $items;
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

			$last_topic_time = get_user_meta( get_current_user_id(), 'fmwp_latest_topic_date', true );
			$topic_delay = FMWP()->options()->get( 'topic_throttle' );
			if ( ! empty( $last_topic_time ) && $last_topic_time + $topic_delay > time() ) {
				wp_send_json_error( sprintf( __( 'You cannot create topics faster than %s seconds', 'forumwp' ), $topic_delay ) );
			}

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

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
				'post_status'       => $post_status,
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

			$dropdown_actions = $this->actions_list( $topic, get_current_user_id() );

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
				'is_locked'         => $this->is_locked( $topic ),
				'is_reported'       => false,
				'is_reported_ms'    => false,
				'is_trashed'        => $this->is_trashed( $topic->ID ),
				'avatar_tooltip'    => FMWP()->user()->generate_card( $topic->post_author ),
				'can_edit'          => true,
				'is_author'         => true,
				'dropdown_actions'  => $dropdown_actions,
				'can_actions'       => count( $dropdown_actions ),
				'is_pending'        => $this->is_pending( $topic->ID ),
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
				'type'      => 'normal',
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
			update_post_meta( $topic_id, 'fmwp_type_order', FMWP()->topic()->types[ $data['type'] ]['order'] );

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

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			switch ( $key ) {
				case 'replies':
					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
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
						'post_status'       => $post_status,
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
				wp_send_json_error( __( 'You haven\'t an ability to restore this topic', 'forumwp' ) );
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
				wp_send_json_error( __( 'You haven\'t an ability to delete this topic', 'forumwp' ) );
			}

			$forum_id = $this->get_forum_id( $_POST['topic_id'] );
			$forum_link = get_permalink( $forum_id );

			$this->delete( $_POST['topic_id'] );

			wp_send_json_success( array(
				'message'   => __( 'Topic was deleted sucessfully. You will be redirected to the Forum page', 'forumwp' ),
				'statistic'   => array( 'topics' => FMWP()->forum()->get_statistics( $forum_id, 'topics' ) ),
				'redirect'  => $forum_link,
			) );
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
		function is_trashed( $topic_id ) {
			$post = get_post( $topic_id );
			if ( empty( $post ) || is_wp_error( $post ) ) {
				return true;
			}

			if ( $post->post_status === 'trash' ) {
				return true;
			}

			return false;
		}


		/**
		 * @param $topic_id
		 *
		 * @return bool
		 */
		function is_pending( $topic_id ) {
			$post = get_post( $topic_id );
			if ( empty( $post ) || is_wp_error( $post ) ) {
				return true;
			}

			if ( $post->post_status === 'pending' ) {
				return true;
			}

			return false;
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

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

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

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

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
			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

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

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'fmwp_locked';
			}*/
			$post_status = array( 'publish', 'fmwp_locked' );

			$args = array_merge( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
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

			return $terms;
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
			update_post_meta( $topic->ID, 'fmwp_type_order', FMWP()->topic()->types['pinned']['order'] );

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
			update_post_meta( $topic->ID, 'fmwp_type_order', FMWP()->topic()->types['normal']['order'] );

			$topic = get_post( $_POST['topic_id'] );
			wp_send_json_success( array(
				'dropdown_actions' => $this->actions_list( $topic, get_current_user_id() )
			) );
		}
	}
}