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


		/**
		 * AJAX get topics
		 */
		function ajax_get_topics() {
			FMWP()->check_ajax_nonce();

			$args = array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
				'post_status'       => 'publish',
				'paged'             => $_REQUEST['page'],
			);

			if ( ! empty( $_REQUEST['forum_id'] ) ) {
				$forum = get_post( $_REQUEST['forum_id'] );

				if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
					$args = array_merge( $args, array(
						'meta_key'      => 'fmwp_forum',
						'meta_value'    => $_REQUEST['forum_id'],
					) );
				}
			}

			$response = array();
			$topics = get_posts( $args );

			if ( ! empty( $topics ) ) {
				foreach ( $topics as $topic ) {
					$author = get_userdata( $topic->post_author );

					if ( empty( $_REQUEST['forum_id'] ) ) {
						$forum_id = get_post_meta( $topic->ID, 'fmwp_forum', true );
						$forum = get_post( $forum_id );
					}
					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic->ID,
					) );

					$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

					$topic_args = array(
						'topic_id'      => $topic->ID,
						'title'         => $topic->post_title,
						'permalink'     => get_permalink( $topic->ID ),
						'author'        => FMWP()->me_or_display_name( $author ),
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $topic->post_date ) ),
						'replies'       => $replies_count,
						'respondents'   => array()
					);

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

			return $topic_id;
		}
	}
}