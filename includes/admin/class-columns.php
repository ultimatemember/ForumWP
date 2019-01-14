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
	}
}