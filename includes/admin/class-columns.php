<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Columns' ) ) {


	/**
	 * Class Columns
	 *
	 * @package fmwp\admin
	 */
	class Columns {


		/**
		 * Columns constructor.
		 */
		function __construct() {
			add_filter( 'display_post_states', array( &$this, 'add_display_post_states' ), 10, 2 );

			add_filter( 'manage_edit-fmwp_forum_columns', array( &$this, 'forum_columns' ) );
			add_action( 'manage_fmwp_forum_posts_custom_column', array( &$this, 'forum_columns_content' ), 10, 3 );

			add_filter( 'manage_edit-fmwp_topic_columns', array( &$this, 'topic_columns' ) );
			add_action( 'manage_fmwp_topic_posts_custom_column', array( &$this, 'topic_columns_content' ), 10, 3 );


			//add_filter( 'views_edit-fmwp_topic', array( &$this, 'add_reported_status_topic' ), 10, 1 );
			//add_filter( 'views_edit-fmwp_reply', array( &$this, 'add_reported_status_reply' ), 10, 1 );
			add_action( 'pre_get_posts', array( &$this, 'remove_post_status_all_edit_flow' ), 10, 1 );

		}


		function remove_post_status_all_edit_flow( $query ) {
			global $pagenow;

			if ( ! $query->is_admin ) {
				return;
			}

			if ( $pagenow !== 'edit.php' ) {
				return;
			}

			if ( $query->query['post_type'] !== 'fmwp_reply' && $query->query['post_type'] !== 'fmwp_topic' ) {
				return;
			}

			if ( $query->query['post_status'] == 'all' || $query->query['post_status'] == '' ) {
				$query->query_vars['post_status'] = 'any';
				$query->query['post_status'] = 'any';
			}
		}


		function add_reported_status_topic( $views ) {
			$posts_count = 0;
			$link = add_query_arg( array( 'post_status' => 'fmwp_reported' ) );

			$current = '';
			if ( isset( $_GET['post_status'] ) && $_GET['post_status'] === 'fmwp_reported' ) {
				$current = 'class="current"';
			}

			$views['reported'] = sprintf( __( '<a href="%s" %s> Reported <span class="count">(%s)</span></a>', 'forumwp' ), $link, $current, $posts_count );
			return $views;
		}


		function add_reported_status_reply( $views ) {
			$posts_count = 0;
			$link = add_query_arg( array( 'post_status' => 'fmwp_reported' ) );

			$current = '';
			if ( isset( $_GET['post_status'] ) && $_GET['post_status'] === 'fmwp_reported' ) {
				$current = 'class="current"';
			}

			$views['reported'] = sprintf( __( '<a href="%s" %s> Reported <span class="count">(%s)</span></a>', 'forumwp' ), $link, $current, $posts_count );
			return $views;
		}


		/**
		 * Add a post display state for special ForumWP pages in the page list table.
		 *
		 * @param array $post_states An array of post display states.
		 * @param \WP_Post $post The current post object.
		 *
		 * @return mixed
		 */
		public function add_display_post_states( $post_states, $post ) {
			if ( $post->post_type == 'page' ) {
				foreach ( FMWP()->admin()->settings()->core_pages as $page_key => $page_value ) {
					if ( FMWP()->options()->get( $page_key . '_page' ) == $post->ID ) {
						$post_states[ 'fmwp_page_' . $page_key ] = sprintf( 'ForumWP %s', $page_value['title'] );
					}
				}
			} elseif ( $post->post_type == 'fmwp_topic' || $post->post_type == 'fmwp_reply' ) {
				if ( ! isset( $_GET['post_status'] ) || 'fmwp_reported' != $_GET['post_status'] ) {
					if ( $post->post_status == 'fmwp_reported' ) {
						$post_states[ 'fmwp_status' ] = __( 'Reported', 'forumwp' );
					}
				}
			}

			return $post_states;
		}


		/**
		 * Custom columns for Forum
		 *
		 * @param array $columns
		 *
		 * @return array
		 */
		function forum_columns( $columns ) {
			$additional_columns = array(
				'topics'        => __( 'Topics', 'forumwp' ),
				'replies'       => __( 'Replies', 'forumwp' ),
				'category'      => __( 'Category', 'forumwp' ),
				'status'        => __( 'Status', 'forumwp' ),
				'visibility'    => __( 'Visibility', 'forumwp' ),
			);

			if ( ! FMWP()->options()->get( 'forum_categories' ) ) {
				unset( $additional_columns['category'] );
			}

			return FMWP()->array_insert_before( $columns, 'author', $additional_columns );
		}


		/**
		 * Display custom columns for Forum
		 *
		 * @param string $column_name
		 * @param int $id
		 */
		function forum_columns_content( $column_name, $id ) {
			switch ( $column_name ) {
				case 'topics':
					echo FMWP()->forum()->get_statistics( $id, 'topics' );
					break;
				case 'replies':
					echo FMWP()->forum()->get_statistics( $id, 'posts' );
					break;
				case 'category':
					$terms = wp_get_post_terms(
						$id,
						'fmwp_forum_category',
						array(
							'orderby'   => 'name',
							'order'     => 'ASC',
							'fields'    => 'names'
						)
					);

					if ( ! empty( $terms ) ) {
						echo implode( ',', $terms );
					}
					break;
				case 'status':
					$status = get_post_meta( $id, 'fmwp_status', true );
					$status = ! empty( FMWP()->forum()->statuses[ $status ] ) ? FMWP()->forum()->statuses[ $status ] : $status;
					echo $status;
					break;
				case 'visibility':
					$visibility = get_post_meta( $id, 'fmwp_visibility', true );
					$visibility = ! empty( FMWP()->forum()->visibilities[ $visibility ] ) ? FMWP()->forum()->visibilities[ $visibility ] : $visibility;
					echo $visibility;
					break;
			}
		}


		/**
		 * Custom columns for Forum
		 *
		 * @param array $columns
		 *
		 * @return array
		 */
		function topic_columns( $columns ) {
			$additional_columns = array(
				'forum'         => __( 'Forum', 'forumwp' ),
				'type'          => __( 'Type', 'forumwp' ),
				'topic_tags'    => __( 'Tags', 'forumwp' ),
				'status'        => __( 'Status', 'forumwp' ),
			);

			if ( ! FMWP()->options()->get( 'topic_tags' ) ) {
				unset( $additional_columns['topic_tags'] );
			}

			return FMWP()->array_insert_before( $columns, 'author', $additional_columns );
		}


		/**
		 * Display custom columns for Forum
		 *
		 * @param string $column_name
		 * @param int $id
		 */
		function topic_columns_content( $column_name, $id ) {
			switch ( $column_name ) {
				case 'forum':
					$forum_id = get_post_meta( $id, 'fmwp_forum', true );
					$forum = get_post( $forum_id );

					if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
						echo $forum->post_title;
					}
					break;
				case 'type':
					$type = get_post_meta( $id, 'fmwp_type', true );
					$type = ! empty( FMWP()->topic()->types[ $type ] ) ? FMWP()->topic()->types[ $type ] : $type;
					echo $type;
					break;
				case 'status':
					$status = get_post_meta( $id, 'fmwp_status', true );
					$status = ! empty( FMWP()->topic()->statuses[ $status ] ) ? FMWP()->topic()->statuses[ $status ] : $status;
					echo $status;
					break;
				case 'topic_tags':
					$terms = wp_get_post_terms(
						$id,
						'fmwp_topic_tag',
						array(
							'orderby'   => 'name',
							'order'     => 'ASC',
							'fields'    => 'names'
						)
					);

					if ( ! empty( $terms ) ) {
						echo implode( ',', $terms );
					}
					break;
			}
		}
	}
}