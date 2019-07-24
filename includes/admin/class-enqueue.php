<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Enqueue' ) ) {


	/**
	 * Class Enqueue
	 *
	 * @package fmwp\admin
	 */
	class Enqueue {


		/**
		 * @var
		 */
		var $js_url;


		/**
		 * @var
		 */
		var $css_url;


		/**
		 * @var bool
		 */
		var $admin_dashboard = false;


		/**
		 * Enqueue constructor.
		 */
		function __construct() {

			$this->js_url = fmwp_url . 'assets/admin/js/';
			$this->css_url = fmwp_url . 'assets/admin/css/';

			add_action( 'admin_enqueue_scripts', array( &$this, 'admin_scripts' ) );
		}


		/**
		 *
		 */
		function admin_scripts() {
			wp_register_script( 'select2', fmwp_url . 'assets/common/libs/select2/js/select2.full' . FMWP()->scrips_prefix . '.js', array(), fmwp_version, true );
			wp_register_script( 'fmwp-global', $this->js_url . 'global' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-util' ), fmwp_version, true );
			wp_register_script( 'fmwp-common', $this->js_url . 'common' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-color-picker' ), fmwp_version, true );

			wp_register_script( 'fmwp-helptip', fmwp_url . 'assets/common/js/helptip' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'jquery-ui-tooltip' ), fmwp_version, true );

			wp_register_script( 'fmwp-forms', $this->js_url . 'forms' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-util', 'fmwp-helptip', 'select2' ), fmwp_version, true );

			wp_register_style( 'select2', fmwp_url . 'assets/common/libs/select2/css/select2' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );

			wp_register_style( 'fmwp-far', fmwp_url . 'assets/common/libs/fontawesome/css/regular' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
			wp_register_style( 'fmwp-fas', fmwp_url . 'assets/common/libs/fontawesome/css/solid' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
			wp_register_style( 'fmwp-fab', fmwp_url . 'assets/common/libs/fontawesome/css/brands' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
			wp_register_style( 'fmwp-font-awesome', fmwp_url . 'assets/common/libs/fontawesome/css/fontawesome' . FMWP()->scrips_prefix . '.css', array( 'fmwp-far', 'fmwp-fas', 'fmwp-fab' ), fmwp_version );


			wp_register_style( 'fmwp-helptip', fmwp_url . 'assets/common/css/helptip' . FMWP()->scrips_prefix . '.css', array( 'dashicons' ), fmwp_version );

			wp_register_style( 'fmwp-common', $this->css_url .'common' . FMWP()->scrips_prefix . '.css', array( 'wp-color-picker' ), fmwp_version );
			wp_register_style( 'fmwp-forms', $this->css_url . 'forms' . FMWP()->scrips_prefix . '.css', array( 'fmwp-helptip', 'select2', 'fmwp-font-awesome' ), fmwp_version );

			wp_register_style( 'fmwp-dashboard-general', $this->css_url . 'dashboard.general' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );

			if ( $this->admin_dashboard ) {
				wp_enqueue_style( 'fmwp-dashboard-general' );
			}

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_admin_enqueue_localize
			 * @description Extend localize data at wp-admin side
			 * @input_vars
			 * [{"var":"$localize_data","type":"array","desc":"Localize Data"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_filter( 'fmwp_admin_enqueue_localize', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_admin_enqueue_localize', 'my_admin_enqueue_localize_data', 10, 1 );
			 * function my_admin_enqueue_localize_data( $localize_data ) {
			 *     // your code here
			 *     return $localize_data;
			 * }
			 * ?>
			 */
			$localize_data = apply_filters( 'fmwp_admin_enqueue_localize', array(
				'nonce' => wp_create_nonce( 'fmwp-backend-nonce' )
			) );

			wp_localize_script( 'fmwp-global', 'fmwp_admin_data', $localize_data );
			wp_enqueue_script( 'fmwp-global' );

			if ( FMWP()->admin()->is_own_screen() ) {
				//wp_enqueue_media();
				wp_enqueue_script( 'fmwp-common' );
				wp_enqueue_script( 'fmwp-forms' );

				wp_enqueue_style( 'fmwp-common' );
				wp_enqueue_style( 'fmwp-forms' );
			}
		}


		function add_fonawesome() {
			wp_enqueue_style( 'fmwp-font-awesome' );
		}
	}
}