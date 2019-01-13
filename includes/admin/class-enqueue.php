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
			wp_register_script( 'fmwp-common', $this->js_url . 'common' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-color-picker' ), fmwp_version, true );
			wp_register_script( 'fmwp-forms', $this->js_url . 'forms' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'jquery-ui-tooltip' ), fmwp_version, true );

			wp_register_style( 'fmwp-common', $this->css_url .'common' . FMWP()->scrips_prefix . '.css', array( 'wp-color-picker' ), fmwp_version );
			wp_register_style( 'fmwp-forms', $this->css_url . 'forms' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );


			if ( FMWP()->admin()->is_own_screen() ) {
				//wp_enqueue_media();
				wp_enqueue_script( 'fmwp-common' );
				wp_enqueue_script( 'fmwp-forms' );

				wp_enqueue_style( 'fmwp-common' );
				wp_enqueue_style( 'fmwp-forms' );
			}
		}
	}
}