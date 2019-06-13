<?php
namespace fmwpm\subscriptions;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\subscriptions\Install' ) ) {


	/**
	 * Class Install
	 *
	 * @package fmwpm\subscriptions
	 */
	class Install {


		/**
		 * @var array
		 */
		var $settings_defaults;


		/**
		 * Setup constructor.
		 */
		function __construct() {
			//settings defaults
			$this->settings_defaults = array(
			);
		}


		/**
		 *
		 */
		function start() {
			FMWP()->options()->set_defaults( $this->settings_defaults );
		}
	}
}