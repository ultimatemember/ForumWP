<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Forum' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\common
	 */
	class Forum {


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
			$this->statuses = array(
				'unlocked'  => __( 'Unlocked', 'forumwp' ),
				'locked'    => __( 'Locked', 'forumwp' ),
			);

			$this->visibilities = array(
				'public'    => __( 'Public', 'forumwp' ),
				'private'   => __( 'Private', 'forumwp' ),
				'hidden'    => __( 'Hidden', 'forumwp' ),
			);
		}


		function ajax_get_forums() {
			FMWP()->check_ajax_nonce();

			$response = array();

			/*FMWP()->reply()->create(array(
				'forum_id'  => 148,
				'topic_id'  => 168,
				'author_id' => 2,
				'content'   => 'bjbnbmbmnbbmbmbmb',
			));*/


			$forums = get_posts( array(
				'post_type'         => 'fmwp_forum',
				'posts_per_page'    => FMWP()->options()->get( 'forums_per_page' ),
				'post_status'       => 'publish',
				'paged'             => $_REQUEST['page']
			) );

			if ( ! empty( $forums ) ) {
				foreach ( $forums as $forum ) {
					$author = get_userdata( $forum->post_author );

					$topics = get_posts( array(
						'post_type'         => 'fmwp_topic',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_forum',
						'meta_value'        => $forum->ID,
						'fields'            => 'ids'
					) );
					$topics_count = ( ! empty( $topics ) && ! is_wp_error( $topics ) ) ? count( $topics ) : 0;

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_forum',
						'meta_value'        => $forum->ID,
						'fields'            => array('ID', 'post_author'),
					) );
					$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

					$respondents = array();
					foreach ( $replies as $reply ) {
						if ( isset( $respondents[ $reply->post_author ] ) ) {
							continue;
						}

						$respondents[ $reply->post_author ] = array(
							'avatar' => get_avatar( $reply->post_author ),
						);

						if ( count( $respondents ) > 3 ) {
							break;
						}
					}

					$response[] = array(
						'forum_id'      => $forum->ID,
						'title'         => $forum->post_title,
						'permalink'     => get_permalink( $forum->ID ),
						'author'        => FMWP()->me_or_display_name( $author ),
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $forum->post_date ) ),
						'beauty_date'   => sprintf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $forum->post_date ) ) ),
						'topics'        => $topics_count,
						'replies'       => $replies_count,
						'respondents'   => array_values( $respondents )
					);
				}
			}

			wp_send_json_success( $response );
		}
	}
}