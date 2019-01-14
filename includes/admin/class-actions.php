<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Actions' ) ) {


	/**
	 * Class Actions
	 *
	 * @package fmwp\admin
	 */
	class Actions {


		/**
		 * Settings constructor.
		 */
		function __construct() {
			add_action( 'admin_init', array( FMWP()->admin()->settings(), 'save_settings' ), 10 );

			add_action( 'admin_init', array( $this, 'core_pages' ), 10 );
		}


		/**
		 *
		 */
		function core_pages() {
			if ( ! empty( $_REQUEST['fmwp_adm_action'] ) && current_user_can( 'manage_options' ) ) {
				switch ( $_REQUEST['fmwp_adm_action'] ) {
					case 'install_core_pages': {
						FMWP()->install()->core_pages();

						if ( FMWP()->install()->are_pages_installed() ) {
							FMWP()->admin()->notices()->dismiss_notice( 'wrong_pages' );
						}

						$url = add_query_arg( array( 'page' => 'forumwp-settings' ), admin_url( 'admin.php' ) );
						exit( wp_redirect( $url ) );

						break;
					}
				}
			}
		}
	}
}