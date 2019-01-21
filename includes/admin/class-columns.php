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
			foreach ( FMWP()->admin()->settings()->core_pages as $page_key => $page_value ) {
				if ( FMWP()->options()->get( $page_key . '_page' ) == $post->ID ) {
					$post_states[ 'fmwp_page_' . $page_key ] = sprintf( 'ForumWP %s', $page_value['title'] );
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
				'category'      => __( 'Category', 'forumwp' ),
				'status'        => __( 'Status', 'forumwp' ),
				'visibility'    => __( 'Visibility', 'forumwp' ),
			);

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
				'forum'     => __( 'Forum', 'forumwp' ),
				'type'      => __( 'Type', 'forumwp' ),
				'status'    => __( 'Status', 'forumwp' ),
			);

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
			}
		}
	}
}