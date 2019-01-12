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
		}
	}
}