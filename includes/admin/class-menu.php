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

			add_action( 'admin_body_class', array( &$this, 'selected_menu' ) );
			add_filter( 'submenu_file', array( &$this, 'wp_admin_submenu_filter' ) );
		}


		/**
		 * Loaded core hook for external integrations
		 */
		function menu() {
			add_menu_page( __( 'ForumWP', 'forumwp' ), __( 'ForumWP', 'forumwp' ), 'fmwp_see_admin_menu', 'forumwp', '', 'dashicons-format-chat', 40 );

			$capability = current_user_can( 'fmwp_see_admin_menu' ) ? 'fmwp_see_admin_menu' : 'manaage_options';
			$category_capability = current_user_can( 'manage_fmwp_forum_categories' ) ? 'manage_fmwp_forum_categories' : 'manaage_options';
			$tags_capability = current_user_can( 'manage_fmwp_topic_tags' ) ? 'manage_fmwp_topic_tags' : 'manaage_options';

			add_submenu_page( 'forumwp', __( 'Dashboard', 'forumwp' ), __( 'Dashboard', 'forumwp' ), 'manage_options', 'forumwp', '' );


			add_submenu_page( 'forumwp', __( 'Forums', 'forumwp' ), __( 'Forums', 'forumwp' ), $capability, 'edit.php?post_type=fmwp_forum' );
			if ( FMWP()->options()->get( 'forum_categories' ) ) {
				add_submenu_page( 'forumwp', __( 'Forum Categories', 'forumwp' ), __( 'Forum Categories', 'forumwp' ), $category_capability, 'edit-tags.php?taxonomy=fmwp_forum_category&post_type=fmwp_forum' );
			}


			add_submenu_page( 'forumwp', __( 'Topics', 'forumwp' ), __( 'Topics', 'forumwp' ), $capability, 'edit.php?post_type=fmwp_topic' );
			if ( FMWP()->options()->get( 'topic_tags' ) ) {
				add_submenu_page( 'forumwp', __( 'Topic Tags', 'forumwp' ), __( 'Topic Tags', 'forumwp' ), $tags_capability, 'edit-tags.php?taxonomy=fmwp_topic_tag&post_type=fmwp_topic' );
			}

			add_submenu_page( 'forumwp', __( 'Replies', 'forumwp' ), __( 'Replies', 'forumwp' ), $capability, 'edit.php?post_type=fmwp_reply' );

			add_submenu_page( 'forumwp', __( 'Settings', 'forumwp' ), __( 'Settings', 'forumwp' ), 'manage_options', 'forumwp-settings', array( &$this, 'settings' ) );

//			add_submenu_page( 'forumwp', __( 'Add-ons', 'forumwp' ), __( 'Add-ons', 'forumwp' ), 'manage_options', 'forumwp-addons', array( &$this, 'addons' ) );
		}


		/**
		 * Hide first submenu and replace to Forums
		 * @param $submenu_file
		 *
		 * @return string
		 */
		function wp_admin_submenu_filter( $submenu_file ) {
			global $plugin_page;

			$hidden_submenus = array(
				'forumwp',
			);

			// Select another submenu item to highlight (optional).
			if ( $plugin_page && isset( $hidden_submenus[ $plugin_page ] ) ) {
				$submenu_file = 'edit.php?post_type=fmwp_forum';
			}

			// Hide the submenu.
			foreach ( $hidden_submenus as $submenu ) {
				remove_submenu_page( 'forumwp', $submenu );
			}

			return $submenu_file;
		}



		/**
		 * Made selected ForumWP menu on Add/Edit CPT and Term Taxonomies
		 */
		function selected_menu() {
			global $submenu, $pagenow;

			if ( isset( $submenu['forumwp'] ) ) {
				if ( isset( $_GET['post_type'] ) && ( 'fmwp_forum' == $_GET['post_type'] || 'fmwp_topic' == $_GET['post_type'] || 'fmwp_reply' == $_GET['post_type'] ) ) {
					add_filter( 'parent_file', array( &$this, 'change_parent_file' ), 200, 1 );
				}

				if ( 'post.php' == $pagenow && ( isset( $_GET['post'] ) && ( 'fmwp_forum' == get_post_type( $_GET['post'] ) || 'fmwp_topic' == get_post_type( $_GET['post'] ) || 'fmwp_reply' == get_post_type( $_GET['post'] ) ) ) ) {
					add_filter( 'parent_file', array( &$this, 'change_parent_file' ), 200, 1 );
				}

				add_filter( 'submenu_file', array( &$this, 'change_submenu_file' ), 200, 2 );
			}
		}


		/**
		 * Return admin submenu variable for display pages
		 *
		 * @param $parent_file
		 *
		 * @return string
		 */
		function change_parent_file( $parent_file ) {
			global $pagenow;

			if ( 'edit-tags.php' !== $pagenow && 'term.php' !== $pagenow && 'post-new.php' !== $pagenow ) {
				$pagenow = 'admin.php';
			}

			$parent_file = 'forumwp';

			return $parent_file;
		}


		/**
		 * Return admin submenu variable for display pages
		 *
		 * @param $submenu_file
		 * @param $parent_file
		 *
		 * @return string
		 */
		function change_submenu_file( $submenu_file, $parent_file ) {
			global $pagenow;

			if ( 'edit-tags.php' == $pagenow || 'term.php' == $pagenow || 'post-new.php' == $pagenow ) {
				if ( $parent_file == 'forumwp' ) {
					if ( isset( $_GET['post_type'] ) && ( 'fmwp_forum' == $_GET['post_type'] || 'fmwp_topic' == $_GET['post_type'] ) &&
					     isset( $_GET['taxonomy'] ) && ( 'fmwp_forum_category' == $_GET['taxonomy'] || 'fmwp_topic_tag' == $_GET['taxonomy'] ) ) {
						$submenu_file  = 'edit-tags.php?taxonomy=' . $_GET['taxonomy'] . '&post_type=' . $_GET['post_type'];
					} elseif ( 'post-new.php' == $pagenow && isset( $_GET['post_type'] ) && ( 'fmwp_forum' == $_GET['post_type'] || 'fmwp_topic' == $_GET['post_type'] || 'fmwp_reply' == $_GET['post_type'] ) ) {
						$submenu_file  = 'edit.php?post_type=' . $_GET['post_type'];
					}

					$pagenow = 'admin.php';
				}
			}

			return $submenu_file;
		}


		/**
		 * Settings page callback
		 */
		function settings() {
			$current_tab = empty( $_GET['tab'] ) ? '' : urldecode( $_GET['tab'] );
			$current_subtab = empty( $_GET['section'] ) ? '' : urldecode( $_GET['section'] );

			$settings_struct = FMWP()->admin()->settings()->get_settings( $current_tab, $current_subtab );

			if ( empty( $settings_struct ) ) {
				FMWP()->admin()->js_redirect( add_query_arg( array( 'page' => 'forumwp-settings' ), admin_url( 'admin.php' ) ) );
			}

			include_once FMWP()->admin()->templates_path . 'settings' . DIRECTORY_SEPARATOR . 'settings.php';
		}


		function addons() {

		}
	}
}