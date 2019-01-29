<?php
namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Enqueue' ) ) {


	/**
	 * Class Enqueue
	 *
	 * @package fmwp\frontend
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
		 * Rewrite constructor.
		 */
		function __construct() {
			$this->js_url = fmwp_url . 'assets/front/js/';
			$this->css_url = fmwp_url . 'assets/front/css/';

			add_action( 'wp_enqueue_scripts', array( &$this, 'register_scripts' ) );
		}


		function register_scripts() {
			wp_register_script( 'fmwp-front-global', $this->js_url . 'global' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-util' ), fmwp_version, true );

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
			$localize_data = apply_filters( 'fmwp_enqueue_localize', array(
				'nonce' => wp_create_nonce( 'fmwp-frontend-nonce' )
			) );
			wp_localize_script( 'fmwp-front-global', 'fmwp_front_data', $localize_data );

			wp_register_script( 'fmwp-forums-list', $this->js_url . 'forums-list' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );

			wp_register_script( 'fmwp-topics-list', $this->js_url . 'topics-list' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'suggest' ), fmwp_version, true );

			wp_register_script( 'fmwp-topic', $this->js_url . 'topic' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'suggest' ), fmwp_version, true );




			wp_register_style( 'fmwp-common', $this->css_url . 'common' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );

			wp_register_style( 'fmwp-forums-list', $this->css_url . 'forums-list' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-topics-list', $this->css_url . 'topics-list' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );

			wp_register_style( 'fmwp-topic', $this->css_url . 'topic' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common', 'dashicons' ), fmwp_version );
		}
	}
}