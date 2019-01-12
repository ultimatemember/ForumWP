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
		}
	}
}