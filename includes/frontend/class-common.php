<?php namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Common' ) ) {


	/**
	 * Class Common
	 *
	 * @package fmwp\frontend
	 */
	class Common {


		/**
		 * Common constructor.
		 */
		function __construct() {

		}


		/**
		 * Create classes' instances where __construct isn't empty for hooks init
		 *
		 * @used-by \FMWP::includes()
		 */
		function includes() {
			$this->actions_listener();
			$this->enqueue();
			$this->shortcodes();
		}


		/**
		 * @since 1.0
		 *
		 * @return Shortcodes
		 */
		function shortcodes() {
			if ( empty( FMWP()->classes['fmwp\frontend\shortcodes'] ) ) {
				FMWP()->classes['fmwp\frontend\shortcodes'] = new Shortcodes();
			}

			return FMWP()->classes['fmwp\frontend\shortcodes'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Enqueue
		 */
		function enqueue() {
			if ( empty( FMWP()->classes['fmwp\frontend\enqueue'] ) ) {
				FMWP()->classes['fmwp\frontend\enqueue'] = new Enqueue();
			}

			return FMWP()->classes['fmwp\frontend\enqueue'];
		}


		/**
		 * @since 1.0
		 *
		 * @param array $data
		 *
		 * @return bool|Forms
		 */
		function forms( $data ) {
			if ( ! array_key_exists( 'id', $data ) ) {
				return false;
			}

			if ( empty( FMWP()->classes[ 'fmwp\frontend\forms' . $data['id'] ] ) ) {
				FMWP()->classes[ 'fmwp\frontend\forms' . $data['id'] ] = new Forms( $data );
			}

			return FMWP()->classes[ 'fmwp\frontend\forms' . $data['id'] ];
		}


		/**
		 * @since 1.0
		 *
		 * @return Profile
		 */
		function profile() {
			if ( empty( FMWP()->classes['fmwp\frontend\profile'] ) ) {
				FMWP()->classes['fmwp\frontend\profile'] = new Profile();
			}

			return FMWP()->classes['fmwp\frontend\profile'];
		}


		/**
		 * @since 2.0
		 *
		 * @return Actions_Listener
		 */
		function actions_listener() {
			if ( empty( FMWP()->classes['fmwp\frontend\actions_listener'] ) ) {
				FMWP()->classes['fmwp\frontend\actions_listener'] = new Actions_Listener();
			}
			return FMWP()->classes['fmwp\frontend\actions_listener'];
		}

	}
}