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

			/*$categories = get_terms( array(
				'taxonomy'      => 'fmwp_forum_category',
				'hide_empty'    => false,
			) );


			foreach ( $categories as $term ) {
				get

			'tax_query' => array(
        array(
            'taxonomy' => 'producer',
            'field'    => 'slug',
            'terms'    => 'WarnerBros',
        ),
    )

			}

			var_dump( $categories );*/

			if ( ! empty( $forums ) ) {
				foreach ( $forums as $forum ) {
					$author = get_userdata( $forum->post_author );

					$topics = get_posts( array(
						'post_type'         => 'fmwp_topic',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_forum',
						'meta_value'        => $forum->ID,
					) );
					$topics_count = ( ! empty( $topics ) && ! is_wp_error( $topics ) ) ? count( $topics ) : 0;

					$response[] = array(
						'forum_id'      => $forum->ID,
						'title'         => $forum->post_title,
						'permalink'     => get_permalink( $forum->ID ),
						'author'        => $author->display_name,
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $forum->post_date ) ),
						'topics'        => $topics_count,
						'subscribers'   => array()
					);
				}
			}

			wp_send_json_success( $response );
		}
	}
}