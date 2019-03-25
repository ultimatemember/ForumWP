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

			update_user_meta( $post->post_author, 'fmwp_latest_reply_date', time() );

			update_post_meta( $post_ID, 'fmwp_likes', array() );
			update_post_meta( $post_ID, 'fmwp_likes_count', 0 );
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
		 * AJAX get topics
		 */
		function ajax_get_replies() {
			FMWP()->check_ajax_nonce();

			$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'trash';
				$post_status[] = 'fmwp_spam';
				$post_status[] = 'pending';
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

				if ( $orderby === 'likes' ) {
					$args['meta_query'] = array(
						'likes' => array(
							'key'     => 'fmwp_likes_count',
							'compare' => 'EXISTS',
						),
					);
				}
			}

			$args = array_merge( $args, array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
				'post_status'       => $post_status,
				'post_parent'       => 0,
				'paged'             => ! empty( $_POST['page'] ) ? $_POST['page'] : 1,
				'orderby'           => $orderby,
				'order'             => $order,
			) );

			if ( ! empty( $_REQUEST['topic_id'] ) ) {
				$topic = get_post( $_REQUEST['topic_id'] );

				if ( ! empty( $topic ) && ! is_wp_error( $topic ) ) {
					$args['meta_query'] = array_merge( $args['meta_query'], array( 'topic' => array(
						'key'      => 'fmwp_topic',
						'value'    => $_REQUEST['topic_id'],
					) ) );
				}
			}

			$response = array();
			$replies = get_posts( $args );
			if ( ! empty( $replies ) ) {
				foreach ( $replies as $reply ) {

					$total_child = 0;

					$child_replies = get_posts( array(
						'post_parent'       => $reply->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'order_by'          => 'post_date',
						'order'             => 'desc',
						'fields'            => array( 'post_author' )
					) );

					$subreplies = get_posts( array(
						'post_parent'       => $reply->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'fields'            => 'ids'
					) );

					if ( ! empty( $subreplies ) && ! is_wp_error( $subreplies ) ) {
						$total_child += count( $subreplies );

						foreach ( $subreplies as $subpost_id ) {
							$subsubreplies = get_posts( array(
								'post_parent'       => $subpost_id,
								'post_type'         => 'fmwp_reply',
								'posts_per_page'    => -1,
								'post_status'       => $post_status,
								'fields'            => 'ids'
							) );

							if ( ! empty( $subsubreplies ) && ! is_wp_error( $subsubreplies ) ) {
								$total_child += count( $subsubreplies );
							}
						}
					}

					$child = array();
					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $child_reply ) {

							$author = get_userdata( $child_reply->post_author );
							$child[ $author->ID ] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ) );

							if ( count( $child ) === 2 ) {
								break;
							}
						}
					}
					$child = array_values( $child );

					$author = get_userdata( $reply->post_author );

					$can_edit = false;
					if ( is_user_logged_in() ) {
						$can_edit = FMWP()->user()->can_edit_reply( get_current_user_id(), $reply );
					}

					$can_unreport = false;
					if ( is_user_logged_in() ) {
						$can_unreport = FMWP()->user()->can_unreport( get_current_user_id(), $reply->ID );
					}

					$author_tags = $this->get_author_tags( $reply );

					$dropdown_actions = $this->actions_list( $reply, get_current_user_id() );

					$reply_args = array(
						'reply_id'          => $reply->ID,
						'content'           => nl2br( $reply->post_content ),
						'permalink'         => get_permalink( $reply->ID ),
						'author'            => FMWP()->user()->display_name( $author ),
						'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
						'beauty_date'       => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
						'has_children'      => ! empty( $child_replies ),
						'likes'             => $this->get_likes_count( $reply->ID ),
						'liked'             => $this->is_liked( $reply->ID, get_current_user_id() ),
						'in_bookmark'       => $this->in_bookmarks( $reply->ID, get_current_user_id() ),
						'is_reported'        => false,
						'is_reported_ms'        => false,
						'answers'           => $child,
						'more_answers'      => count( $child ) > 2 ? true : false,
						'last_reply_date'   => ! empty( $child_replies ) ? date_i18n( FMWP()->datetime_format(), strtotime( $child_replies[0]->post_date ) ) : '',
						'total_replies'     => $total_child,
						'mention'           => '@' . $author->user_login,
						'is_trashed'        => $this->is_trashed( $reply->ID ),
						'can_edit'          => $can_edit,
						'author_tags'       => $author_tags,
						'author_card'       => FMWP()->user()->generate_card( $author->ID ),
						'can_unreport'      => $can_unreport,
						'is_locked'         => $topic->post_status == 'fmwp_locked',
						'is_author'         => ( is_user_logged_in() && $author->ID === get_current_user_id() ),
						'dropdown_actions'  => $dropdown_actions,
						'can_actions'       => count( $dropdown_actions ),
					);


					//Reports data
					if ( is_user_logged_in() ) {
						if ( FMWP()->reports()->is_reported_by_user( $reply->ID, get_current_user_id() ) ) {
							$reply_args['is_reported'] = true;
							$reply_args['is_reported_ms'] = true;
						} elseif ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
							if ( FMWP()->reports()->is_reported( $reply->ID ) ) {
								$reply_args['is_reported'] = true;
							}
						}
					}

					$response[ $reply->ID ] = $reply_args;
				}
			}

			wp_send_json_success( array_values( $response ) );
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

			$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
				$post_status[] = 'trash';
				$post_status[] = 'fmwp_spam';
				$post_status[] = 'pending';
			}

			$args = array(
				'meta_query' => array(
					'relation' => 'AND'
				),
			);

			$topic_id = get_post_meta( $_REQUEST['reply_id'], 'fmwp_topic', true );
			$topic = get_post( $topic_id );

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
				}
			}

			$args = array_merge( $args, array(
				'post_parent'       => $_REQUEST['reply_id'],
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'orderby'           => $orderby,
				'order'             => $order,
			) );
			$replies = get_posts( $args );

			$response = array();
			if ( ! empty( $replies ) ) {
				foreach ( $replies as $reply ) {

					$child_replies = get_posts( array(
						'post_parent'       => $reply->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'order_by'          => 'post_date',
						'order'             => 'desc',
						'fields'            => array( 'post_author' )
					) );

					$child = array();
					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $child_reply ) {

							$author = get_userdata( $child_reply->post_author );
							$child[ $author->ID ] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ) );

							if ( count( $child ) === 2 ) {
								break;
							}
						}
					}
					$child = array_values( $child );


					$author = get_userdata( $reply->post_author );

					$can_edit = false;
					if ( is_user_logged_in() ) {
						$can_edit = FMWP()->user()->can_edit_reply( get_current_user_id(), $reply );
					}

					$can_unreport = false;
					if ( is_user_logged_in() ) {
						$can_unreport = FMWP()->user()->can_unreport( get_current_user_id(), $reply->ID );
					}

					$author_tags = $this->get_author_tags( $reply );

					$dropdown_actions = $this->actions_list( $reply, get_current_user_id() );

					$reply_args = array(
						'reply_id'          => $reply->ID,
						'content'           => nl2br( $reply->post_content ),
						'permalink'         => get_permalink( $reply->ID ),
						'author'            => FMWP()->user()->display_name( $author ),
						'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
						'beauty_date'       => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
						'likes'             => $this->get_likes_count( $reply->ID ),
						'liked'             => $this->is_liked( $reply->ID, get_current_user_id() ),
						'in_bookmark'       => $this->in_bookmarks( $reply->ID, get_current_user_id() ),
						'is_reported'        => false,
						'has_children'      => ! empty( $child_replies ),
						'answers'           => $child,
						'more_answers'      => count( $child ) > 2 ? true : false,
						'last_reply_date'   => ! empty( $child_replies ) ? date_i18n( FMWP()->datetime_format(), strtotime( $child_replies[0]->post_date ) ) : '',
						'total_replies'     => ! empty( $child_replies ) ? count( $child_replies ) : 0,
						'mention'           => '@' . $author->user_login,
						'can_edit'          => $can_edit,
						'author_tags'       => $author_tags,
						'author_card'       => FMWP()->user()->generate_card( $author->ID ),
						'can_unreport'      => $can_unreport,
						'is_locked'         => $topic->post_status == 'fmwp_locked',
						'is_author'         => ( is_user_logged_in() && $author->ID === get_current_user_id() ),
						'dropdown_actions'  => $dropdown_actions,
						'can_actions'       => count( $dropdown_actions ),
					);

					//Reports data
					if ( is_user_logged_in() ) {
						if ( FMWP()->reports()->is_reported_by_user( $reply->ID, get_current_user_id() ) ) {
							$reply_args['is_reported'] = true;
							$reply_args['is_reported_ms'] = true;
						} elseif ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
							if ( FMWP()->reports()->is_reported( $reply->ID ) ) {
								$reply_args['is_reported'] = true;
							}
						}
					}

					$response[ $reply->ID ] = $reply_args;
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

			if ( empty( $_POST['fmwp-reply'] ) ) {
				wp_send_json_error( __( 'Invalid data', 'forumwp' ) );
			}

			$reply_data = $_POST['fmwp-reply'];

			if ( empty( $reply_data['topic_id'] ) ) {
				wp_send_json_error( __( 'Empty Topic ID', 'forumwp' ) );
			}

			$forum_id = FMWP()->topic()->get_forum_id( $reply_data['topic_id'] );

			if ( empty( $forum_id ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( empty( $reply_data['content'] ) ) {
				wp_send_json_error( __( 'Content is required', 'forumwp' ) );
			}

			$last_reply_time = get_user_meta( get_current_user_id(), 'fmwp_latest_reply_date', true );
			$reply_delay = FMWP()->options()->get( 'reply_throttle' );
			if ( ! empty( $last_reply_time ) && $last_reply_time + $reply_delay > time() ) {
				wp_send_json_error( sprintf( __( 'You cannot leave replies faster than %s seconds', 'forumwp' ), $reply_delay ) );
			}

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			$args = array(
				'forum_id'  => $forum_id,
				'topic_id'  => $reply_data['topic_id'],
				'content'   => $reply_data['content']
			);

			if ( ! empty( $reply_data['parent_id'] ) ) {
				$parent_reply = FMWP()->reply()->get_data( $reply_data['parent_id'] );

				if ( ! empty( $parent_reply ) ) {
					$args['post_parent'] = $reply_data['parent_id'];
				}
			}

			$reply_id = $this->create( $args );

			$reply = get_post( $reply_id );
			$author = get_userdata( $reply->post_author );

			$parent_post = get_post( $reply->post_parent );
			$subsub = ! empty( $parent_post->post_parent );

			$author_tags = $this->get_author_tags( $reply );

			$can_unreport = false;
			if ( is_user_logged_in() ) {
				$can_unreport = FMWP()->user()->can_unreport( get_current_user_id(), $reply->ID );
			}

			$dropdown_actions = $this->actions_list( $reply, get_current_user_id() );

			$response = array(
				'reply_id'          => $reply_id,
				'post_parent'       => $reply->post_parent,
				'content'           => nl2br( $reply->post_content ),
				'permalink'         => get_permalink( $reply_id ),
				'author'            => FMWP()->user()->display_name( $author ),
				'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
				'beauty_date'       => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
				'mention'           => '@' . $author->user_login,
				'subsub'            => $subsub,
				'has_children'      => false,
				'likes'             => 0,
				'liked'             => false,
				'in_bookmark'       => false,
				'is_reported'        => false,
				'answers'           => array(),
				'more_answers'      => false,
				'last_reply_date'   => '',
				'total_replies'     => 0,
				'is_trashed'        => false,
				'can_edit'          => true,
				'author_tags'       => $author_tags,
				'author_card'       => FMWP()->user()->generate_card( $author->ID ),
				'can_unreport'      => $can_unreport,
				'is_locked'         => false,
				'is_author'         => true,
				'dropdown_actions'  => $dropdown_actions,
				'can_actions'       => count( $dropdown_actions ),
			);

			if ( ! empty( $reply->post_parent ) ) {
				$total_child = 0;

				$child_replies = get_posts( array(
					'post_parent'       => $reply->post_parent,
					'post_type'         => 'fmwp_reply',
					'posts_per_page'    => -1,
					'post_status'       => $post_status,
					'order_by'          => 'post_date',
					'order'             => 'desc',
					'fields'            => array( 'post_author' )
				) );

				$subreplies = get_posts( array(
					'post_parent'       => $reply->post_parent,
					'post_type'         => 'fmwp_reply',
					'posts_per_page'    => -1,
					'post_status'       => $post_status,
					'fields'            => 'ids'
				) );

				if ( ! empty( $subreplies ) && ! is_wp_error( $subreplies ) ) {
					$total_child += count( $subreplies );

					foreach ( $subreplies as $subpost_id ) {
						$subsubreplies = get_posts( array(
							'post_parent'       => $subpost_id,
							'post_type'         => 'fmwp_reply',
							'posts_per_page'    => -1,
							'post_status'       => $post_status,
							'fields'            => 'ids'
						) );

						if ( ! empty( $subsubreplies ) && ! is_wp_error( $subsubreplies ) ) {
							$total_child += count( $subsubreplies );
						}
					}
				}

				$child = array();
				if ( ! empty( $child_replies ) ) {
					foreach ( $child_replies as $child_reply ) {

						$author = get_userdata( $child_reply->post_author );
						$child[ $author->ID ] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ) );

						if ( count( $child ) === 2 ) {
							break;
						}
					}
				}
				$child = array_values( $child );

				$response['parent_data'] = array(
					'has_children'  => true,
					'answers'       => $child,
					'total_replies' => $total_child,
					'more_answers'  => count( $child_replies ) > 2 ? true : false,
				);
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

			$args = array(
				'post_type'     => 'fmwp_reply',
				'post_status'   => 'publish',
				'post_title'    => sprintf( __( 'Reply To: %s', 'forumwp' ), $topic->post_title ),
				'post_content'  => $data['content'],
				'post_author'   => $author,
				'post_parent'   => isset( $data['post_parent'] ) ? $data['post_parent'] : 0,
			);

			$output['link'] = '';
			if ( trim( $data['content'] ) ) {
				$orig_content = trim( $data['content'] );
				$safe_content = wp_kses( $data['content'], array(
					'br' => array(),
					'iframe'            => array(
						'width'         => true,
						'height'        => true,
						'src'           => true,
						'frameborder'   => true,
						'scrolling'     => true,
					)
				) );

				$safe_content = FMWP()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
				/*$arr_urls = wp_extract_urls( $safe_content );
				if ( ! empty( $arr_urls ) ) {
					foreach ( $arr_urls as $key => $url ) {
						$shared_link = FMWP()->get_content_link( $url );
						if ( isset( $shared_link ) && $shared_link ) {
							$has_oEmbed = FMWP()->is_oEmbed( $url );
							if ( ! $has_oEmbed ) {
								$safe_content = str_replace( $shared_link, '', $safe_content );
							} else {
								$safe_content = str_replace( $shared_link, $has_oEmbed, $safe_content );
							}
						}
					}
				}*/
				/*$shared_link = FMWP()->get_content_link( $safe_content );
				$has_oEmbed = FMWP()->is_oEmbed( $shared_link );

				if ( isset( $shared_link ) && $shared_link ) {
					if ( ! $has_oEmbed ) {
						$safe_content = str_replace( $shared_link, '', $safe_content );
						$output['_shared_link'] = $shared_link;
					} else {
						$safe_content = str_replace( $shared_link, $has_oEmbed, $safe_content );
						$output['_shared_link'] = $shared_link;
					}
				}*/

				$args['post_content'] = $safe_content;
			}

			$args = apply_filters( 'fmwp_create_reply_args', $args );
			$reply_id = wp_insert_post( $args );

			update_post_meta( $reply_id, 'fmwp_forum', $data['forum_id'] );
			update_post_meta( $reply_id, 'fmwp_topic', $data['topic_id'] );


			update_post_meta( $data['topic_id'], 'fmwp_last_update', time() );

			$replies_count = get_post_meta( $data['topic_id'], 'fmwp_count_replies', true );
			$replies_count = empty( $replies_count ) ? 0 : $replies_count;
			update_post_meta( $data['topic_id'], 'fmwp_count_replies', $replies_count + 1 );

			// Save item meta
			//update_post_meta( $reply_id, 'fmwp_oembed', $has_oEmbed );

			// shared a link
			/*if ( isset( $shared_link ) && $shared_link && ! $has_oEmbed ) {
				$output['link'] = FMWP()->set_url_meta( $shared_link, $reply_id );
			} else {
				delete_post_meta( $reply_id, 'fmwp_shared_link' );
			}*/

			if ( isset( $safe_content ) ) {
				update_post_meta( $reply_id, 'fmwp_original_content', $orig_content );
				$output['orig_content'] = stripslashes_deep( $orig_content );
			}

			return $reply_id;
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
				wp_send_json_error( __( 'You haven\'t an ability to edit this reply', 'forumwp' ) );
			}

			if ( empty( $reply_data['content'] ) ) {
				wp_send_json_error( __( 'Content is required', 'forumwp' ) );
			}

			$args = array(
				'reply_id'  => $reply_data['reply_id'],
				'content'   => $reply_data['content']
			);

			if ( ! $this->edit( $args ) ) {
				wp_send_json_error( __( 'Something wrong with data', 'forumwp' ) );
			}

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			$reply = get_post( $reply_data['reply_id'] );


			$parent_post = get_post( $reply->post_parent );
			$subsub = ! empty( $parent_post->post_parent );

			$child_replies = get_posts( array(
				'post_parent'       => $reply->ID,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'order_by'          => 'post_date',
				'order'             => 'desc',
				'fields'            => array( 'post_author' )
			) );

			$child = array();
			if ( ! empty( $child_replies ) ) {
				foreach ( $child_replies as $child_reply ) {

					$author = get_userdata( $child_reply->post_author );
					$child[ $author->ID ] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ) );

					if ( count( $child ) === 2 ) {
						break;
					}
				}
			}
			$child = array_values( $child );

			$can_unreport = false;
			if ( is_user_logged_in() ) {
				$can_unreport = FMWP()->user()->can_unreport( get_current_user_id(), $reply->ID );
			}

			$author = get_userdata( $reply->post_author );

			$dropdown_actions = $this->actions_list( $reply, get_current_user_id() );

			$author_tags = $this->get_author_tags( $reply );
			$response = array(
				'reply_id'          => $reply_data['reply_id'],
				'post_parent'       => $reply->post_parent,
				'content'           => nl2br( $reply->post_content ),
				'permalink'         => get_permalink( $reply_data['reply_id'] ),
				'author'            => FMWP()->user()->display_name( $author ),
				'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
				'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
				'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
				'beauty_date'       => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
				'mention'           => '@' . $author->user_login,
				'subsub'            => $subsub,
				'has_children'      => ! empty( $child_replies ),
				'likes'             => $this->get_likes_count( $reply->ID ),
				'liked'             => $this->is_liked( $reply_data['reply_id'], get_current_user_id() ),
				'in_bookmark'       => $this->in_bookmarks( $reply_data['reply_id'], get_current_user_id() ),
				'is_reported'        => false,
				'is_reported_ms'        => false,
				'answers'           => $child,
				'more_answers'      => count( $child ) > 2 ? true : false,
				'last_reply_date'   => ! empty( $child_replies ) ? date_i18n( FMWP()->datetime_format(), strtotime( $child_replies[0]->post_date ) ) : '',
				'total_replies'     => count( $child_replies ),
				'is_trashed'        => $this->is_trashed( $reply_data['reply_id'] ),
				'can_edit'          => true,
				'author_tags'       => $author_tags,
				'author_card'       => FMWP()->user()->generate_card( $author->ID ),
				'can_unreport'      => $can_unreport,
				'is_locked'         => false,
				'is_author'         => true,
				'dropdown_actions'  => $dropdown_actions,
				'can_actions'       => count( $dropdown_actions ),
			);

			//Reports data
			if ( is_user_logged_in() ) {
				if ( FMWP()->reports()->is_reported_by_user( $reply_data['reply_id'], get_current_user_id() ) ) {
					$response['is_reported'] = true;
					$response['is_reported_ms'] = true;
				} elseif ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
					if ( FMWP()->reports()->is_reported( $reply_data['reply_id'] ) ) {
						$response['is_reported'] = true;
					}
				}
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
				'ID'            => $data['reply_id'],
				'post_content'  => $data['content'],
			);

			if ( trim( $data['content'] ) ) {
				$orig_content = trim( $data['content'] );
				$safe_content = wp_kses( $data['content'], array(
					'br' => array(),
					'iframe'            => array(
						'width'         => true,
						'height'        => true,
						'src'           => true,
						'frameborder'   => true,
						'scrolling'     => true,
					),
				) );

				$safe_content = FMWP()->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );
				/*$arr_urls = wp_extract_urls( $safe_content );
				if ( ! empty( $arr_urls ) ) {
					foreach ( $arr_urls as $key => $url ) {
						$shared_link = FMWP()->get_content_link( $url );
						if ( isset( $shared_link ) && $shared_link ) {
							$has_oEmbed = FMWP()->is_oEmbed( $url );
							if ( ! $has_oEmbed ) {
								$safe_content = str_replace( $shared_link, '', $safe_content );
							} else {
								$safe_content = str_replace( $shared_link, $has_oEmbed, $safe_content );
							}
						}
					}
				}*/
				/*$shared_link = FMWP()->get_content_link( $safe_content );
				$has_oEmbed = FMWP()->is_oEmbed( $shared_link );

				if ( isset( $shared_link ) && $shared_link ) {
					if ( ! $has_oEmbed ) {
						$safe_content = str_replace( $shared_link, '', $safe_content );
						$output['_shared_link'] = $shared_link;
					} else {
						$safe_content = str_replace( $shared_link, $has_oEmbed, $safe_content );
						$output['_shared_link'] = $shared_link;
					}
				}*/

				$args['post_content'] = $safe_content;
			}

			$args = apply_filters( 'fmwp_edit_reply_args', $args );
			$reply_id = wp_update_post( $args );

			if ( ! is_wp_error( $reply_id ) ) {
				// Save item meta
				//update_post_meta( $reply_id, 'fmwp_oembed', $has_oEmbed );

				// shared a link
				/*if ( isset( $shared_link ) && $shared_link && ! $has_oEmbed ) {
					FMWP()->set_url_meta( $shared_link, $reply_id );
				} else {
					delete_post_meta( $reply_id, 'fmwp_shared_link' );
				}*/

				if ( isset( $safe_content ) ) {
					update_post_meta( $reply_id, 'fmwp_original_content', $orig_content );
				}

				$topic_id = get_post_meta( $reply_id, 'fmwp_topic', true );
				update_post_meta( $topic_id, 'fmwp_last_update', time() );
			}

			return $reply_id;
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
				wp_send_json_error( __( 'You haven\'t an ability to move to trash this reply', 'forumwp' ) );
			}

			$this->move_to_trash( $_POST['reply_id'] );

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
				wp_send_json_error( __( 'You haven\'t an ability to restore this reply', 'forumwp' ) );
			}

			$this->restore( $_POST['reply_id'] );

			wp_send_json_success( array( 'dropdown_actions' => $this->actions_list( $reply, get_current_user_id() ) ) );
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
				wp_send_json_error( __( 'You haven\'t an ability to delete this reply', 'forumwp' ) );
			}

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			$topic_id = $this->get_topic_id( $_POST['reply_id'] );

			$sub_replies = $this->delete( $_POST['reply_id'] );

			$sub_delete = FMWP()->options()->get( 'reply_delete' );

			$child_replies = array();
			if ( ! empty( $sub_replies ) ) {
				foreach ( $sub_replies as $reply_id ) {
					$reply = get_post( $reply_id );

					$subsub_replies = get_posts( array(
						'post_parent'       => $reply->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => $post_status,
						'order_by'          => 'post_date',
						'order'             => 'desc',
						'fields'            => array( 'post_author' )
					) );

					$child = array();
					if ( ! empty( $subsub_replies ) ) {
						foreach ( $subsub_replies as $child_reply ) {

							$author = get_userdata( $child_reply->post_author );
							$child[ $author->ID ] = array( 'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ) );

							if ( count( $child ) === 2 ) {
								break;
							}
						}
					}
					$child = array_values( $child );

					$author = get_userdata( $reply->post_author );

					$can_edit = false;
					if ( is_user_logged_in() ) {
						$can_edit = FMWP()->user()->can_edit_reply( get_current_user_id(), $reply );
					}

					$can_unreport = false;
					if ( is_user_logged_in() ) {
						$can_unreport = FMWP()->user()->can_unreport( get_current_user_id(), $reply->ID );
					}

					$author_tags = $this->get_author_tags( $reply );

					$dropdown_actions = $this->actions_list( $reply, get_current_user_id() );

					$child_data = array(
						'reply_id'          => $reply_id,
						'post_parent'       => $reply->post_parent,
						'content'           => nl2br( $reply->post_content ),
						'permalink'         => get_permalink( $reply_id ),
						'author'            => FMWP()->user()->display_name( $author ),
						'author_url'        => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar'     => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
						'date'              => date_i18n( FMWP()->datetime_format(), strtotime( $reply->post_date ) ),
						'beauty_date'       => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $reply->post_date ) ) ),
						'mention'           => '@' . $author->user_login,
						'subsub'            => false,
						'has_children'      => ! empty( $subsub_replies ),
						'likes'             => $this->get_likes_count( $reply->ID ),
						'liked'             => $this->is_liked( $reply_id, get_current_user_id() ),
						'in_bookmark'       => $this->in_bookmarks( $reply_id, get_current_user_id() ),
						'is_reported'        => false,
						'is_reported_ms'        => false,
						'answers'           => $child,
						'more_answers'      => count( $child ) > 2 ? true : false,
						'last_reply_date'   => ! empty( $subsub_replies ) ? date_i18n( FMWP()->datetime_format(), strtotime( $subsub_replies[0]->post_date ) ) : '',
						'total_replies'     => count( $subsub_replies ),
						'is_trashed'        => $this->is_trashed( $reply_id ),
						'can_edit'          => $can_edit,
						'author_tags'       => $author_tags,
						'author_card'       => FMWP()->user()->generate_card( $author->ID ),
						'can_unreport'      => $can_unreport,
						'is_locked'         => false,
						'is_author'         => ( is_user_logged_in() && $author->ID === get_current_user_id() ),
						'dropdown_actions'  => $dropdown_actions,
						'can_actions'       => count( $dropdown_actions ),
					);

					//Reports data
					if ( is_user_logged_in() ) {
						if ( FMWP()->reports()->is_reported_by_user( $reply_id, get_current_user_id() ) ) {
							$child_data['is_reported'] = true;
							$child_data['is_reported_ms'] = true;
						} elseif ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
							if ( FMWP()->reports()->is_reported( $reply_id ) ) {
								$child_data['is_reported'] = true;
							}
						}
					}

					$child_replies[] = $child_data;
				}
			}

			wp_send_json_success( array(
				'sub_delete'    => $sub_delete,
				'child_replies' => $child_replies,
				'statistic'     => array(
					'replies'   => FMWP()->topic()->get_statistics( $topic_id, 'replies' ),
					'likes'     => FMWP()->topic()->get_statistics( $topic_id, 'likes' ),
				)
			) );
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

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			$replies_delta = 0;

			if ( ! empty( $reply ) && ! is_wp_error( $reply ) ) {
				$topic_id = get_post_meta( $reply_id, 'fmwp_topic', true );

				update_post_meta( $topic_id, 'fmwp_last_update', time() );

				$replies_count = get_post_meta( $topic_id, 'fmwp_count_replies', true );
				$replies_count = empty( $replies_count ) ? 0 : $replies_count;

				$replies_delta--;
				wp_delete_post( $reply_id );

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
				/*$arr_urls = wp_extract_urls( $safe_content );
				if ( ! empty( $arr_urls ) ) {
					foreach ( $arr_urls as $key => $url ) {
						$shared_link = FMWP()->get_content_link( $url );
						if ( isset( $shared_link ) && $shared_link ) {
							$has_oEmbed = FMWP()->is_oEmbed( $url );
							if ( ! $has_oEmbed ) {
								$safe_content = str_replace( $shared_link, '', $safe_content );
							} else {
								$safe_content = str_replace( $shared_link, $has_oEmbed, $safe_content );
							}
						}
					}
				}*/

				/*$has_oEmbed = FMWP()->is_oEmbed( $shared_link );

				var_dump( $shared_link );
				var_dump( $has_oEmbed );

				if ( isset( $shared_link ) && $shared_link ) {
					if ( ! $has_oEmbed ) {
						$safe_content = str_replace( $shared_link, '', $safe_content );
						$output['_shared_link'] = $shared_link;
					} else {
						$safe_content = str_replace( $shared_link, $has_oEmbed, $safe_content );
						$output['_shared_link'] = $shared_link;
					}
				}*/
			}

			wp_send_json_success( nl2br( $safe_content ) );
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
				wp_send_json_error( __( 'You haven\'t an ability to edit this reply', 'forumwp' ) );
			}

			$response = array(
				'id'            => $reply->ID,
				'parent_id'     => $reply->post_parent,
				'orig_content'  => get_post_meta( $reply->ID, 'fmwp_original_content', true ),
				'content'       => nl2br( $reply->post_content ),
			);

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

			$topic_id = $this->get_topic_id( $_POST['reply_id'] );

			wp_send_json_success( array(
				'count'         => $this->get_likes_count( $_POST['reply_id'] ),
				'topic_likes'   => FMWP()->topic()->get_statistics( $topic_id, 'likes' )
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
		 * @param $reply_id
		 *
		 * @return bool
		 */
		/*function is_reported( $reply_id ) {
			$count = FMWP()->reports()->get_count( $reply_id );
			return $count > 0;
		}*/


		/**
		 * @param $reply_id
		 *
		 * @return bool
		 */
		function is_trashed( $reply_id ) {
			$post = get_post( $reply_id );
			if ( empty( $post ) || is_wp_error( $post ) ) {
				return true;
			}

			if ( $post->post_status === 'trash' ) {
				return true;
			}

			return false;
		}


		/**
		 * @param $reply_id
		 *
		 * @return bool
		 */
		function is_spam( $reply_id ) {
			$post = get_post( $reply_id );

			if ( isset( $post->post_status ) && 'fmwp_spam' === $post->post_status ) {
				return true;
			}
			return false;
		}


		/**
		 * @param $reply_id
		 *
		 * @return bool
		 */
		function is_pending( $reply_id ) {
			$post = get_post( $reply_id );

			if ( isset( $post->post_status ) && 'pending' === $post->post_status ) {
				return true;
			}
			return false;
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_replies_by_author( $user_id, $args = array() ) {
			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			$args = array_merge( array(
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $post_status,
				'author'            => $user_id,
				'order'             => 'desc'
			), $args );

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

			/*$post_status = array( 'publish' );
			if ( is_user_logged_in() && ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) ) {
			}*/
			$post_status = array( 'publish' );

			$args = array_merge( array(
				'post_type'         => 'fmwp_reply',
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
			}*/
			$post_status = array( 'publish' );

			$args = array_merge( array(
				'post_type'         => 'fmwp_reply',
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
				if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
					$tags['trashed'] = __( 'Trashed', 'forumwp' );
				}
				$tags['reported'] = __( 'Reported', 'forumwp' );
			}

			$statuses = apply_filters( 'fmwp_reply_status_tags', $tags );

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

			//Reply dropdown actions
			$actions = array(
				'fmwp-edit-reply'       => __( 'Edit Reply', 'forumwp' ),
				'fmwp-report-reply'     => __( 'Report Reply', 'forumwp' ),
				'fmwp-unreport-reply'   => __( 'Un-report Reply', 'forumwp' ),
			);

			if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
				$actions = array_merge( $actions, array(
					'fmwp-trash-reply'      => __( 'Move to Trash', 'forumwp' ),
					'fmwp-restore-reply'    => __( 'Restore Reply', 'forumwp' ),
					'fmwp-remove-reply'     => __( 'Remove Reply', 'forumwp' ),
					'fmwp-mark-spam-reply'  => __( 'Mark as spam', 'forumwp' ),
				) );
			}

			return $actions;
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
								'fmwp-edit-reply' => __( 'Edit Reply', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
							'fmwp-edit-reply'   => __( 'Edit Reply', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
					$items = array_merge( $items, array(
						'fmwp-trash-reply'  => __( 'Move to Trash', 'forumwp' ),
					) );

					if ( $user_id != $reply->post_author ) {
						$items['fmwp-mark-spam-reply'] = __( 'Mark as spam', 'forumwp' );
					}
				}

				if ( $user_id != $reply->post_author ) {
					if ( ! FMWP()->reports()->is_reported( $reply->ID ) ) {
						$items = array_merge( $items, array(
							'fmwp-report-reply' => __( 'Report Reply', 'forumwp' ),
						) );
					} elseif ( FMWP()->user()->can_unreport( $user_id, $reply->ID ) ) {
						$items = array_merge( $items, array(
							'fmwp-unreport-reply' => __( 'Un-report Reply', 'forumwp' ),
						) );
					}
				}
			} else {
				if ( user_can( $user_id, 'administrator' ) || user_can( $user_id, 'fmwp_moderator' ) ) {
					$items = array_merge( $items, array(
						'fmwp-restore-reply'    => __( 'Restore Reply', 'forumwp' ),
						'fmwp-remove-reply'     => __( 'Remove Reply', 'forumwp' ),
					) );
				}
			}

			$items = array_unique( $items );

			return $items;
		}
	}
}