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
			//global $wp_taxonomies;

			$cpt = FMWP()->get_cpt();
			foreach ( $cpt as $post_type => $args ) {
				register_post_type( $post_type, $args );
			}

			$taxonomies = FMWP()->get_taxonomies();
			foreach ( $taxonomies as $key => $taxonomy ) {
				register_taxonomy( $key, $taxonomy['post_types'], $taxonomy['tax_args'] );
			}
		}
	}
}