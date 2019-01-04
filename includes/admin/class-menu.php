<?php
namespace fmwp\admin;


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Menu' ) ) {


	/**
	 * Class Common
	 * @package fmwp\common
	 */
	class Menu {


		/**
		 * Common constructor.
		 */
		function __construct() {
			add_action( 'admin_menu',  array( &$this, 'menu' ) );
		}


		/**
		 * Loaded core hook for external integrations
		 */
		function menu() {
			add_menu_page( __( 'ForumWP', 'forumwp' ), __( 'ForumWP', 'forumwp' ), 'manage_options', 'forumwp', array( &$this, 'dashboard' ), 'dashicons-format-chat', 40 );
			add_submenu_page( 'forumwp', __( 'Dashboard', 'forumwp' ), __( 'Dashboard', 'forumwp' ), 'manage_options', 'forumwp', array( &$this, 'dashboard' ) );

			add_submenu_page( 'forumwp', __( 'Forums', 'forumwp' ), __( 'Forums', 'forumwp' ), 'manage_options', 'edit.php?post_type=fmwp_forum' );
			add_submenu_page( 'forumwp', __( 'Topics', 'forumwp' ), __( 'Topics', 'forumwp' ), 'manage_options', 'edit.php?post_type=fmwp_topic' );
			add_submenu_page( 'forumwp', __( 'Replies', 'forumwp' ), __( 'Replies', 'forumwp' ), 'manage_options', 'edit.php?post_type=fmwp_reply' );
			add_submenu_page( 'forumwp', __( 'Settings', 'forumwp' ), __( 'Settings', 'forumwp' ), 'manage_options', 'forumwp-settings', array( &$this, 'settings' ) );
			add_submenu_page( 'forumwp', __( 'Add-ons', 'forumwp' ), __( 'Add-ons', 'forumwp' ), 'manage_options', 'forumwp-addons', array( &$this, 'addons' ) );
		}


		function dashboard() {

		}


		function settings() {

		}


		function addons() {

		}
	}
}