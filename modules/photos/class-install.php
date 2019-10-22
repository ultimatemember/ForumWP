<?php
namespace fmwpm\photos;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\photos\Install' ) ) {


	/**
	 * Class Install
	 *
	 * @package fmwpm\photos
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
				'max_image_size'   => 10485760,
				'image_quality'    => 90,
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