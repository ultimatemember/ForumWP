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
		 * Rewrite constructor.
		 */
		function __construct() {

		}


		function ajax_get_forums() {
			FMWP()->check_ajax_nonce();

			$response = array();

			$forums = get_posts( array(
				'post_type'         => 'fmwp_forum',
				'posts_per_page'    => FMWP()->options()->get( 'forums_per_page' ),
				'post_status'       => 'publish',
				'paged'             => $_REQUEST['page']
			) );

			if ( ! empty( $forums ) ) {
				foreach ( $forums as $forum ) {
					$author = get_userdata( $forum->post_author );

					$response[] = array(
						'forum_id'      => $forum->ID,
						'title'         => $forum->post_title,
						'author'        => $author->display_name,
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( 'Y-m-d H:i:s', strtotime( $forum->post_date ) ),
						'topics'        => 0,
						'subscribers'   => array()
					);
				}
			}

			wp_send_json_success( $response );
		}
	}
}