<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Ajax_Hooks' ) ) {


	/**
	 * Class Ajax_Hooks
	 *
	 * @package fmwp\admin
	 */
	class Ajax_Hooks {


		/**
		 * Ajax_Hooks constructor.
		 */
		function __construct() {
			add_action( 'wp_ajax_fmwp_dismiss_notice', array( FMWP()->admin()->notices(), 'ajax_dismiss_notice' ) );
			add_action( 'wp_ajax_fmwp_get_icons', array( FMWP()->admin()->forms(), 'ajax_icons' ) );
		}
	}
}