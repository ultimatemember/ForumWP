<?php
namespace fmwp\ajax;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\ajax\Forum' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\ajax
	 */
	class Forum extends \fmwp\common\Forum {


		/**
		 * Forum constructor.
		 */
		function __construct() {
			parent::__construct();
		}


		/**
		 *
		 */
		function ajax_get_forums() {
			FMWP()->check_ajax_nonce();

			$response = array();

			//get all forums not hidden
			$forums = get_posts( array(
				'post_type'         => 'fmwp_forum',
				'post_status'       => array( 'publish', 'fmwp_reported' ),
				'meta_query'        => array(
					array(
						'key'       => 'fmwp_visibility',
						'value'     => 'hidden',
						'compare'   => '!=',
					)
				),
				'posts_per_page'    => FMWP()->options()->get_variable( 'forums_per_page' ),
				'paged'             => $_REQUEST['page'],
			) );

			if ( ! empty( $forums ) ) {
				foreach ( $forums as $forum ) {
					$author = get_userdata( $forum->post_author );

					$topics = get_posts( array(
						'post_type'         => 'fmwp_topic',
						'posts_per_page'    => -1,
						'post_status'       => array( 'publish', 'fmwp_reported' ),
						'meta_key'          => 'fmwp_forum',
						'meta_value'        => $forum->ID,
						'fields'            => 'ids'
					) );
					$topics_count = ( ! empty( $topics ) && ! is_wp_error( $topics ) ) ? count( $topics ) : 0;

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => array( 'publish', 'fmwp_reported' ),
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
							'avatar' => FMWP()->user()->get_avatar( $reply->post_author, 'inline', 60 ),
						);

						if ( count( $respondents ) > 3 ) {
							break;
						}
					}

					$response[] = array(
						'forum_id'      => $forum->ID,
						'title'         => $forum->post_title,
						'permalink'     => get_permalink( $forum->ID ),
						'author'        => FMWP()->user()->display_name( $author ),
						'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar' => FMWP()->user()->get_avatar( $author->ID, 'inline', 60 ),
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