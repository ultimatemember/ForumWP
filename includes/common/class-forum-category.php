<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Forum_Category' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\common
	 */
	class Forum_Category {


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
		}


		/**
		 * @param $category_id
		 *
		 * @return int
		 */
		function get_replies_count( $category_id ) {
			$forums = $this->get_forums( $category_id );

			$count = 0;

			foreach ( $forums as $forum_id ) {
				$count += FMWP()->common()->forum()->get_statistics( $forum_id, 'posts' );
			}

			return $count;
		}


		/**
		 * @param $category_id
		 *
		 * @return int
		 */
		function get_topics_count( $category_id ) {
			$forums = $this->get_forums( $category_id );

			$count = 0;

			foreach ( $forums as $forum_id ) {
				$count += FMWP()->common()->forum()->get_statistics( $forum_id, 'topics' );
			}

			return $count;
		}


		/**
		 * @param $category_id
		 * @param string $fields
		 *
		 * @return int[]|\WP_Post[]
		 */
		function get_forums( $category_id, $fields = 'ids' ) {
			$forums = get_posts( array(
				'numberposts'   => -1,
				'post_type'     => 'fmwp_forum',
				'tax_query'     => array(
					array(
						'taxonomy'          => 'fmwp_forum_category',
						'field'             => 'term_id ',
						'terms'             => array( $category_id ),
						'include_children ' => false
					)
				),
				'fields'        => $fields
			) );

			return $forums;
		}
	}
}