<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Reply' ) ) {


	/**
	 * Class Reply
	 *
	 * @package fmwp\common
	 */
	final class Reply extends Post {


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

			add_action( 'forumwp_init', [ &$this, 'init_variables' ], 9 );

			add_action( 'save_post_fmwp_reply', [ &$this, 'save_post' ], 10, 3 );
			add_action( 'init', [ &$this, 'init_statuses' ], 10 );

			add_filter( 'posts_where' , [ &$this, 'filter_pending_for_author' ], 10, 2 );

		}


		/**
		 * @param $where
		 * @param $wp_query
		 *
		 * @return mixed
		 */
		function filter_pending_for_author( $where, $wp_query ) {
			if ( isset( $wp_query->query['post_type'] ) && $wp_query->query['post_type'] == 'fmwp_reply' ) {
				if ( isset( $wp_query->query['post_status'] ) && ( 'pending' == $wp_query->query['post_status'] || ( is_array( $wp_query->query['post_status'] ) && in_array( 'pending', $wp_query->query['post_status'] ) ) ) ) {
					global $wpdb;
					if ( ! current_user_can( 'manage_fmwp_replies_all' ) ) {
						$where = str_replace( "{$wpdb->posts}.post_status = 'pending'", "( {$wpdb->posts}.post_status = 'pending' AND {$wpdb->posts}.post_author = '" . get_current_user_id() . "' )", $where );
					}
				}
			}
			return $where;
		}


		function init_variables() {
			$this->sort_by = apply_filters( 'fmwp_replies_sorting', [
				'date_asc'  => __( 'Oldest to Newest', 'forumwp' ),
				'date_desc' => __( 'Newest to Oldest', 'forumwp' ),
			] );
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

			$args = [
				'post_parent'       => $reply_id,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
				'fields'            => 'ids',
			];

			$args['suppress_filters'] = false;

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
		function is_sub( $reply ) {
			$parent_post = get_post( $reply->post_parent );
			if ( empty( $parent_post ) || is_wp_error( $parent_post ) ) {
				return false;
			}

			if ( ! empty( $parent_post->post_parent ) ) {
				return false;
			}

			return true;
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
		 * Set statuses
		 */
		function init_statuses() {
			$this->post_status = [ 'publish' ];
			if ( is_user_logged_in() ) {
				$this->post_status[] = 'pending';
				if ( current_user_can( 'manage_fmwp_replies_all' ) ) {
					$this->post_status[] = 'trash';
					$this->post_status[] = 'fmwp_spam';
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
		}


		/**
		 * @param \WP_Post $reply
		 *
		 * @return array
		 */
		function build_replies_avatars( $reply ) {
			$child = [];

			$args = [
				'post_parent'       => $reply->ID,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
				'order_by'          => 'post_date',
				'order'             => 'desc',
				'fields'            => [ 'post_author' ],
			];

			$args['suppress_filters'] = false;

			$args = apply_filters( 'fmwp_ajax_get_sub_replies_args', $args, $reply->ID );
			$child_replies = get_posts( $args );

			if ( ! empty( $child_replies ) && ! is_wp_error( $child_replies ) ) {
				foreach ( $child_replies as $child_reply ) {

					$author = get_userdata( $child_reply->post_author );
					$child[ $author->ID ] = [
						'avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 24 ),
					];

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
			$args = [
				'post_parent'       => $reply_id,
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => $this->post_status,
				'fields'            => 'ids',
			];

			$args['suppress_filters'] = false;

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

			$args = [
				'post_type'     => 'fmwp_reply',
				'post_status'   => 'publish',
				'post_title'    => sprintf( __( 'Reply To: %s', 'forumwp' ), $topic->post_title ),
				'post_content'  => $data['content'],
				'post_author'   => $author,
				'post_parent'   => isset( $data['post_parent'] ) ? $data['post_parent'] : 0,
			];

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
			$args = [
				'ID'            => $data['reply_id'],
				'post_content'  => $data['content'],
			];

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

				$forum_id = FMWP()->common()->topic()->get_forum_id( $topic_id );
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

			wp_update_post( [
				'ID'            => $post->ID,
				'post_status'   => 'fmwp_spam',
			] );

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

			wp_update_post( [
				'ID'            => $post->ID,
				'post_status'   => $prev_status,
			] );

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

			wp_update_post( [
				'ID'            => $post->ID,
				'post_status'   => 'trash',
			] );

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

			wp_update_post( [
				'ID'            => $post->ID,
				'post_status'   => $prev_status,
			] );

			delete_post_meta( $post->ID, 'fmwp_prev_status' );

			do_action( 'fmwp_after_restore_reply', $post->ID );
		}


		/**
		 * Delete Reply handler
		 *
		 * @param int $reply_id
		 * @param array $args
		 *
		 * @return array
		 */
		function delete( $reply_id, $args = [] ) {
			$reply = get_post( $reply_id );

			if ( ! empty( $reply ) && ! is_wp_error( $reply ) ) {
				$topic_id = get_post_meta( $reply_id, 'fmwp_topic', true );

				update_post_meta( $topic_id, 'fmwp_last_update', time() );
				$forum_id = FMWP()->common()->topic()->get_forum_id( $topic_id );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

				wp_delete_post( $reply_id );

				do_action( 'fmwp_after_delete_reply', $reply_id );

				$sub_delete = FMWP()->options()->get( 'reply_delete' );
				if ( $sub_delete === 'sub_delete' ) {
					$child_replies = get_posts( [
						'post_parent'       => $reply_id,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => [ 'any', 'trash' ],
						'fields'            => 'ids',
					] );

					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $sub_id ) {
							wp_delete_post( $sub_id );

							do_action( 'fmwp_after_delete_reply', $sub_id );

							if ( empty( $reply->post_parent ) ) {
								$subsub_replies = get_posts( [
									'post_parent'       => $sub_id,
									'post_type'         => 'fmwp_reply',
									'posts_per_page'    => -1,
									'post_status'       => [ 'any', 'trash' ],
									'fields'            => 'ids',
								] );

								if ( ! empty( $subsub_replies ) ) {
									foreach ( $subsub_replies as $subsub_id ) {
										wp_delete_post( $subsub_id );

										do_action( 'fmwp_after_delete_reply', $subsub_id );
									}
								}
							}
						}
					}

					return [];
				} elseif ( $sub_delete === 'change_level' ) {

					$request = [
						'post_parent'       => $reply_id,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => [ 'any', 'trash' ],
						'fields'            => 'ids',
					];
					if ( ! empty( $args['order'] ) ) {
						list( $orderby, $order ) = explode( '_', $args['order'] );
						$request['orderby'] = $orderby;
						$request['order'] = $order;
					}
					$child_replies = get_posts( $request );

					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $sub_id ) {
							wp_update_post( [
								'ID'            => $sub_id,
								'post_parent'   => $reply->post_parent,
							] );
						}
					}

					return $child_replies;
				}
			}

			return [];
		}


		/**
		 * @param int $user_id
		 * @param array $args
		 *
		 * @return array
		 */
		function get_replies_by_author( $user_id, $args = [] ) {
			$query_args = [
				'post_type'         => 'fmwp_forum',
				'post_status'       => FMWP()->common()->forum()->post_status,
				'posts_per_page'    => -1,
				'fields'            => 'ids',
				'suppress_filters'  => false,
			];

			if ( ! is_user_logged_in() || ! current_user_can( 'manage_fmwp_forums_all' ) ) {
				$query_args['meta_query'][] = [
					'key'       => 'fmwp_visibility',
					'value'     => 'public',
					'compare'   => '=',
				];
			}

			$query_args = apply_filters( 'fmwp_get_forums_arguments', $query_args );

			$forum_ids = get_posts( $query_args );

			if ( empty( $forum_ids ) ) {
				return [];
			} else {
				foreach ( $forum_ids as $k => $forum_id ) {
					if ( post_password_required( $forum_id ) ) {
						unset( $forum_ids[ $k ] );
					}
				}

				$forum_ids = array_values( $forum_ids );

				if ( empty( $forum_ids ) ) {
					return [];
				}
			}

			$topic_args = [
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => -1,
				'post_status'       => FMWP()->common()->topic()->post_status,
				'fields'            => 'ids',
				'meta_query' => [
					[
						'key'       => 'fmwp_forum',
						'value'     => $forum_ids,
						'compare'   => 'IN',
					],
				],
				'suppress_filters'  => false,
			];

			$topic_args = apply_filters( 'fmwp_get_topics_arguments', $topic_args );

			$topics = get_posts( $topic_args );

			if ( empty( $topics ) || is_wp_error( $topics ) ) {
				return [];
			} else {
				foreach ( $topics as $k => $topic_id ) {
					if ( post_password_required( $topic_id ) ) {
						unset( $topics[ $k ] );
					}
				}

				$topics = array_values( $topics );

				if ( empty( $topics ) ) {
					return [];
				}
			}

			$args = array_merge( [
				'post_type'         => 'fmwp_reply',
				'posts_per_page'    => -1,
				'post_status'       => FMWP()->common()->reply()->post_status,
				'author'            => $user_id,
				'order'             => 'desc',
				'suppress_filters'  => false,
				'meta_query'        => [
					[
						'key'       => 'fmwp_topic',
						'value'     => $topics,
						'compare'   => 'IN',
					]
				],
			], $args );

			$args = apply_filters( 'fmwp_ajax_get_replies_by_author_args', $args );

			$replies = get_posts( $args );

			if ( empty( $replies ) || is_wp_error( $replies ) ) {
				$replies = [];
			}

			return $replies;
		}


		/**
		 * @param \WP_Post $reply
		 *
		 * @return array
		 */
		function get_author_tags( $reply ) {
			$tags = [];

			if ( FMWP()->options()->get( 'reply_user_role' ) ) {
				global $wp_roles;
				$user = get_userdata( $reply->post_author );
				$user_roles = FMWP()->user()->get_roles( $user );

				if ( ! empty( $user_roles ) ) {
					foreach ( $user_roles as $role ) {
						$name = translate_user_role( $wp_roles->roles[ $role ]['name'] );
						$tags[] = [
							'title' => $name,
						];
					}
				}
			}

			return $tags;
		}


		function status_tags() {
			$tags = [];
			if ( is_user_logged_in() ) {
				$tags['pending'] = [
					'title' => __( 'Pending', 'forumwp' ),
				];
				if ( current_user_can( 'manage_fmwp_replies_all' ) ) {
					$tags['trashed'] = [
						'title' => __( 'Trashed', 'forumwp' ),
					];
					$tags['spam'] = [
						'title' => __( 'Spam', 'forumwp' ),
					];
				}
				$tags['reported'] = [
					'title' => __( 'Reported', 'forumwp' ),
				];
			}

			$statuses = apply_filters( 'fmwp_reply_status_tags', $tags );

			return $statuses;
		}


		/**
		 * @param int|\WP_Post $post
		 *
		 * @return bool
		 */
		function is_locked( $post ) {
			$locked = false;
			if ( is_numeric( $post ) ) {
				$post = get_post( $post );

				if ( empty( $post ) || is_wp_error( $post ) ) {
					return $locked;
				}
			}

			if ( $post->post_type == 'fmwp_reply' ) {
				$topic_id = $this->get_topic_id( $post->ID );

				if ( FMWP()->common()->topic()->is_locked( $topic_id ) ) {
					$locked = true;
				} else {
					$forum_id = FMWP()->common()->topic()->get_forum_id( $topic_id );
					if ( FMWP()->common()->forum()->is_locked( $forum_id ) ) {
						$locked = true;
					}
				}
			}

			return $locked;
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
			$items = [];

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
						if ( ! $this->is_locked( $reply ) ) {
							$items = array_merge( $items, [
								'fmwp-edit-reply' => __( 'Edit reply', 'forumwp' ),
							] );
						}
					} else {
						$items = array_merge( $items, [
							'fmwp-edit-reply'   => __( 'Edit reply', 'forumwp' ),
						] );
					}
				}

				if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
					$items = array_merge( $items, [
						'fmwp-trash-reply'  => __( 'Move to trash', 'forumwp' ),
					] );

					if ( $user_id != $reply->post_author && $reply->post_status != 'fmwp_spam' ) {
						$items['fmwp-mark-spam-reply'] = __( 'Mark as spam', 'forumwp' );
					}

					if ( $user_id != $reply->post_author && $reply->post_status == 'fmwp_spam' ) {
						$items['fmwp-restore-spam-reply'] = __( 'Isn\'t spam', 'forumwp' );
					}
				}

				if ( $user_id != $reply->post_author ) {
					if ( ! FMWP()->reports()->is_reported_by_user( $reply->ID, $user_id ) ) {
						$items = array_merge( $items, [
							'fmwp-report-reply' => __( 'Report reply', 'forumwp' ),
						] );
					}

					if ( FMWP()->reports()->is_reported( $reply->ID ) && FMWP()->user()->can_unreport( $user_id, $reply->ID ) ) {
						$items = array_merge( $items, [
							'fmwp-unreport-reply' => __( 'Un-report reply', 'forumwp' ),
						] );
					}
				}
			} else {
				if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
					$items = array_merge( $items, [
						'fmwp-restore-reply'    => __( 'Restore reply', 'forumwp' ),
						'fmwp-remove-reply'     => __( 'Remove reply', 'forumwp' ),
					] );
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