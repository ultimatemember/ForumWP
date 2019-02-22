<?php
namespace fmwp\common;


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Common' ) ) {


	/**
	 * Class Common
	 * @package fmwp\common
	 */
	class Common {


		/**
		 * Common constructor.
		 */
		function __construct() {
			//run hook for extensions init
			add_action( 'plugins_loaded', array( &$this, 'core_loaded' ), -19 );


			add_action( 'init',  array( &$this, 'create_post_types' ), 1 );
			add_action( 'init',  array( &$this, 'register_post_statuses' ), 2 );

			add_action( 'template_redirect', array( &$this, 'remove_wpautop' ), 9999 );
		}


		/**
		 * Remove wpautop filter for post content if it's UM core page
		 */
		function remove_wpautop() {
			if ( FMWP()->rewrite()->is_core_page( 'user' ) ) {
				remove_filter( 'the_content', 'wpautop' );
			}
		}


		/**
		 * Loaded core hook for external integrations
		 */
		function core_loaded() {
			do_action( 'fmwp_core_loaded' );
		}


		/**
		 * Create CPT & Taxonomies
		 */
		function create_post_types() {
			$cpt = FMWP()->get_cpt();
			foreach ( $cpt as $post_type => $args ) {
				register_post_type( $post_type, $args );
			}

			$taxonomies = FMWP()->get_taxonomies();
			foreach ( $taxonomies as $key => $taxonomy ) {
				register_taxonomy( $key, $taxonomy['post_types'], $taxonomy['tax_args'] );
			}
		}


		function register_post_statuses() {
			$order_statuses = FMWP()->get_post_statuses();

			foreach ( $order_statuses as $order_status => $values ) {
				register_post_status( $order_status, $values );
			}
		}


		/**
		 * @param string $slug
		 *
		 * @return int
		 */
		function get_preset_page_id( $slug ) {
			$page_id = FMWP()->options()->get( $slug . '_page' );

			return (int) $page_id;
		}


		/**
		 * @param $slug
		 *
		 * @return false|string
		 */
		function get_preset_page_link( $slug ) {
			$page_id = $this->get_preset_page_id( $slug );
			return get_permalink( $page_id );
		}
	}
}