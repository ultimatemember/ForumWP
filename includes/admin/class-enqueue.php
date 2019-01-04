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
		 * Enqueue constructor.
		 */
		function __construct() {
			add_action( 'admin_enqueue_scripts', array( &$this, 'admin_scripts' ) );
		}


		/**
		 *
		 */
		function admin_scripts() {
			wp_register_script( 'fmwp-common', fmwp_url . 'assets/admin/js/common' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-color-picker' ), fmwp_version, true );
			wp_enqueue_script( 'fmwp-common' );

			wp_register_style( 'fmwp-common', fmwp_url . 'assets/admin/css/common' . FMWP()->scrips_prefix . '.css', array( 'wp-color-picker' ), fmwp_version );
			wp_enqueue_style( 'fmwp-common' );
		}
	}
}