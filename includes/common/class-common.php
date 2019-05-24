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

			add_action( 'admin_bar_menu', array( &$this, 'toolbar_links' ), 999, 1 );
			add_action( 'admin_bar_menu', array( &$this, 'new_cpt_links' ), 999, 1 );
		}


		/**
		 * @param \WP_Admin_Bar $wp_admin_bar
		 */
		function new_cpt_links( $wp_admin_bar ) {
			if ( ! is_user_logged_in() ) {
				return;
			}

			if ( ! current_user_can( 'manage_fmwp_forums' ) ) {
				return;
			}

			$wp_admin_bar->add_menu(
				array(
					'parent'    => 'new-content',
					'id'        => 'new-fmwp_forum',
					'title'     => __( 'Forum', 'forumwp' ),
					'href'      => add_query_arg( array( 'post_type' => 'fmwp_forum' ), admin_url( 'post-new.php' ) ),
				)
			);

			$wp_admin_bar->add_menu(
				array(
					'parent'    => 'new-content',
					'id'        => 'new-fmwp_topic',
					'title'     => __( 'Topic', 'forumwp' ),
					'href'      => add_query_arg( array( 'post_type' => 'fmwp_topic' ), admin_url( 'post-new.php' ) ),
				)
			);
		}


		/**
		 * @param \WP_Admin_Bar $wp_admin_bar
		 */
		function toolbar_links( $wp_admin_bar ) {
			if ( ! is_user_logged_in() ) {
				return;
			}

			if ( ! is_singular( array( 'fmwp_forum', 'fmwp_topic' ) ) ) {
				return;
			}


			if ( ! current_user_can( 'manage_fmwp_forums' ) ) {
				return;
			}

			$args = array();

			if ( is_singular( 'fmwp_forum' ) ) {

				$args = array(
					'id'        => 'fmwp_edit_forum',
					'title'     => '<span class="ab-icon"></span>' . __( 'Edit Forum', 'forumwp' ),
					'href'      => get_edit_post_link(),
					'meta'      => array(
						'class' => 'fmwp-child-toolbar'
					)
				);

			} elseif ( is_singular( 'fmwp_topic' ) ) {

				$args = array(
					'id'        => 'fmwp_edit_topic',
					'title'     => '<span class="ab-icon"></span>' . __( 'Edit Topic', 'forumwp' ),
					'href'      => get_edit_post_link(),
					'meta'      => array(
						'class' => 'fmwp-child-toolbar'
					)
				);

			}

			$wp_admin_bar->add_node( $args );
		}


		/**
		 * Remove wpautop filter for post content if it's UM core page
		 */
		function remove_wpautop() {
			if ( FMWP()->rewrite()->is_core_page( 'profile' ) ) {
				remove_filter( 'the_content', 'wpautop' );
			}
		}


		/**
		 * Loaded core hook for external integrations
		 */
		function core_loaded() {
			do_action( 'fmwp_core_loaded' );

			FMWP()->addons();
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


		/**
		 * @param $type
		 *
		 * @return int
		 */
		function get_type_order( $type ) {
			if ( ! in_array( $type, array_keys( FMWP()->topic()->types ) ) ) {
				return 0;
			}

			return FMWP()->topic()->types[ $type ]['order'];
		}
	}
}