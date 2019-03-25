<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Install' ) ) {


	/**
	 * Class Install
	 *
	 * @package fmwp\common
	 */
	class Install {


		/**
		 * Install constructor.
		 */
		function __construct() {
		}


		/**
		 * Plugin Activation
		 *
		 * @since 1.0
		 */
		function activation() {
			if ( is_multisite() ) {
				//get all blogs
				$blogs = get_sites();
				if ( ! empty( $blogs ) ) {
					foreach ( $blogs as $blog ) {
						switch_to_blog( $blog->blog_id );
						//make activation script for each sites blog
						$this->single_site_activation();
						restore_current_blog();
					}
				}
			} else {
				$this->single_site_activation();
			}
		}


		/**
		 * Single site plugin activation handler
		 */
		function single_site_activation() {
			//first install
			$version = get_option( 'fmwp_version' );
			if ( ! $version ) {
				update_option( 'fmwp_last_version_upgrade', fmwp_version );
				add_option( 'fmwp_first_activation_date', time() );
			}

			if ( $version != fmwp_version ) {
				update_option( 'fmwp_version', fmwp_version );
			}

			//create custom roles + upgrade capabilities
			FMWP()->admin()->settings()->set_defaults();
			FMWP()->roles()->create_roles();

			$this->db_create();
		}


		/**
		 * Install Core Pages
		 */
		function core_pages() {
			foreach ( FMWP()->admin()->settings()->core_pages as $slug => $array ) {

				$page_id = FMWP()->options()->get( $slug . '_page' );
				if ( ! empty( $page_id ) ) {
					$page = get_post( $page_id );

					if ( isset( $page->ID ) ) {
						continue;
					}
				}

				//If page does not exist - create it
				if ( $slug == 'login' ) {
					$content = '[fmwp_login_form /]';
				} elseif ( $slug == 'registration' ) {
					$content = '[fmwp_registration_form /]';
				} elseif ( $slug == 'user_profile' ) {
					$content = '[fmwp_user_profile /]';
				} elseif ( $slug == 'forums' ) {
					$content = '[fmwp_forums /]';
				} elseif ( $slug == 'topics' ) {
					$content = '[fmwp_topics /]';
				}

				$user_page = array(
					'post_title'        => $array['title'],
					'post_content'      => $content,
					'post_name'         => $slug,
					'post_type'         => 'page',
					'post_status'       => 'publish',
					'post_author'       => get_current_user_id(),
					'comment_status'    => 'closed'
				);

				$post_id = wp_insert_post( $user_page );
				if ( empty( $post_id ) || is_wp_error( $post_id ) ) {
					continue;
				}

				FMWP()->options()->update( $slug . '_page', $post_id );
			}
		}


		/**
		 * Are FMWP pages installed
		 *
		 * @return bool
		 */
		function are_pages_installed() {
			$installed = true;

			$pages = FMWP()->options()->pages;
			if ( empty( $pages ) ) {
				$installed = false;
			} else {
				foreach ( $pages as $page_id ) {
					$page = get_post( $page_id );

					if ( ! isset( $page->ID ) ) {
						$installed = false;
						break;
					}
				}
			}

			return $installed;
		}


		/**
		 *
		 */
		function db_create() {
			global $wpdb;

			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

			$charset_collate = '';
			if ( ! empty( $wpdb->charset ) ) {
				$charset_collate = "DEFAULT CHARACTER SET $wpdb->charset";
			}

			if ( ! empty( $wpdb->collate ) ) {
				$charset_collate .= " COLLATE $wpdb->collate";
			}

			// specific tables.
			$tables = "CREATE TABLE {$wpdb->prefix}fmwp_reports (
id int(11) NOT NULL auto_increment,
post_id int(11) NOT NULL,
user_id int(11) NOT NULL,
creation_date varchar(25) NULL,
PRIMARY KEY  (id)
) $charset_collate;";

			dbDelta( $tables );
		}
	}
}