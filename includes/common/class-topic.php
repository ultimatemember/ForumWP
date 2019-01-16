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
		 * Rewrite constructor.
		 */
		function __construct() {
			add_action( 'save_post_fmwp_topic', array( &$this, 'save_post' ), 10, 3 );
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

			$ip = ! empty( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
			update_post_meta( $post_ID, 'fmwp-author-ip', $ip );
		}


		function ajax_get_topics() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_REQUEST['forum_id'] ) ) {
				wp_send_json_error( __( 'Invalid Forum ID', 'forumwp' ) );
			}

			$forum = get_post( $_REQUEST['forum_id'] );

			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				wp_send_json_error( __( 'Invalid Forum ID', 'forumwp' ) );
			}

			$response = array();

			$topics = get_posts( array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
				'post_status'       => 'publish',
				'paged'             => $_REQUEST['page'],
				'meta_key'          => 'fmwp_forum',
				'meta_value'        => $_REQUEST['forum_id'],
			) );

			if ( ! empty( $topics ) ) {
				foreach ( $topics as $topic ) {
					$author = get_userdata( $topic->post_author );

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic->ID,
					) );
					$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

					$response[] = array(
						'topic_id'      => $topic->ID,
						'title'         => $topic->post_title,
						'permalink'     => get_permalink( $topic->ID ),
						'author'        => $author->display_name,
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $topic->post_date ) ),
						'replies'       => $replies_count,
						'subscribers'   => array()
					);
				}
			}

			wp_send_json_success( $response );
		}
	}
}