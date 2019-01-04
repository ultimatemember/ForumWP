<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Common' ) ) {


	/**
	 * Class Common
	 *
	 * @package fmwp\admin
	 */
	class Common {


		/**
		 * @var string
		 */
		var $templates_path = '';


		/**
		 * Common constructor.
		 */
		function __construct() {
			$this->templates_path = fmwp_path . 'includes' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR;
		}
	}
}