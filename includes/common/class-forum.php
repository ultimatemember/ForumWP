<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Forum' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\common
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
		 * Rewrite constructor.
		 */
		function __construct() {
			parent::__construct();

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
		 * @return array
		 */
		function status_tags() {
			$tags = array();
			if ( is_user_logged_in() && current_user_can( 'manage_fmwp_forums_all' ) ) {
				$tags['trashed'] = __( 'Trashed', 'forumwp' );
			}

			$statuses = apply_filters( 'fmwp_forum_status_tags', $tags );

			return $statuses;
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
//								'fmwp-edit-forum' => __( 'Edit forum', 'forumwp' )
							) );
						}
					} else {
						$items = array_merge( $items, array(
//							'fmwp-edit-forum'   => __( 'Edit forum', 'forumwp' ),
						) );
					}
				}

				if ( user_can( $user_id, 'manage_fmwp_forums_all' ) ) {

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
				if ( user_can( $user_id, 'manage_fmwp_forums_all' ) ) {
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
		 * @param int $forum_id
		 * @param string $key
		 *
		 * @return int|array
		 */
		function get_statistics( $forum_id, $key = 'all' ) {
			$stats = array();

			switch ( $key ) {
				case 'topics':

					$post_status = apply_filters( 'fmwp_forums_topics_statuses', array( 'publish', 'fmwp_locked' ), $forum_id );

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
					$post_status = array( 'publish' );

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
					FMWP()->common()->topic()->delete( $topic_id );
				}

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

			if ( $orig_content = trim( $data['content'] ) ) {
				$safe_content = $this->sanitize_content( $orig_content );

				$safe_content = $this->mention_links( $safe_content );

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

				$this->update_mentions( $forum_id, $orig_content );

				if ( isset( $safe_content ) ) {
					update_post_meta( $forum_id, 'fmwp_original_content', $orig_content );
				}

				do_action( 'fmwp_forum_edit_completed', $forum_id );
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

			if ( ! in_array( $data['visibility'], array_keys( FMWP()->common()->forum()->visibilities ) ) ) {
				$data['visibility'] = 'public';
			}

			$args = array(
				'post_type'     => 'fmwp_forum',
				'post_status'   => 'publish',
				'post_title'    => $data['title'],
				'post_content'  => $data['content'],
				'post_author'   => $author,
				'meta_input'    => [
					'fmwp_visibility'   => $data['visibility'],
				],
			);

			if ( $orig_content = trim( $data['content'] ) ) {
				$safe_content = $this->sanitize_content( $orig_content );

				$safe_content = $this->mention_links( $safe_content );

				// shared a link
				$safe_content = FMWP()->parse_embed( $safe_content );

				$args['post_content'] = $safe_content;
			}

			if ( isset( $safe_content ) ) {
				$args['meta_input']['fmwp_original_content'] = $orig_content;
			}

			$forum_id = wp_insert_post( $args );

			if ( FMWP()->options()->get( 'forum_categories' ) ) {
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
			}

			$this->update_mentions( $forum_id, $orig_content );

			do_action( 'fmwp_forum_create_completed', $forum_id );

			return $forum_id;
		}
	}
}