<?php
namespace fmwp\admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'fmwp\admin\Enqueue' ) ) {

	/**
	 * Class Enqueue
	 *
	 * @package fmwp\admin
	 */
	final class Enqueue extends \fmwp\common\Enqueue {

		/**
		 * Enqueue constructor.
		 */
		public function __construct() {
			parent::__construct();

			add_action( 'forumwp_init', array( $this, 'extends_variables' ) );
			add_action( 'admin_enqueue_scripts', array( &$this, 'admin_scripts' ) );
		}

		/**
		 *
		 */
		public function extends_variables() {
			$this->url['admin']     = FMWP_URL . 'assets/admin/';
			$this->js_url['admin']  = FMWP_URL . 'assets/admin/js/';
			$this->css_url['admin'] = FMWP_URL . 'assets/admin/css/';
		}

		/**
		 * ForumWP wp-admin assets registration
		 */
		public function admin_scripts() {
			wp_register_script( 'select2', $this->url['common'] . 'libs/select2/js/select2.full' . $this->scripts_prefix . '.js', array(), '4.0.13', true );
			// Load a localized version for Select2.
			$locale      = get_locale();
			$base_locale = get_locale();
			if ( $locale ) {
				if ( ! file_exists( FMWP_PATH . 'assets/common/libs/select2/js/i18n/' . $locale . '.js' ) ) {
					$locale = explode( '_', $base_locale );
					$locale = $locale[0];

					if ( ! file_exists( FMWP_PATH . 'assets/common/libs/select2/js/i18n/' . $locale . '.js' ) ) {
						$locale = explode( '_', $base_locale );
						$locale = implode( '-', $locale );
					}
				}

				if ( file_exists( FMWP_PATH . 'assets/common/libs/select2/js/i18n/' . $locale . '.js' ) ) {
					wp_register_script( 'fmwp_select2_locale', $this->url['common'] . 'libs/select2/js/i18n/' . $locale . '.js', array( 'jquery', 'select2' ), '4.0.13', true );
					self::$select2_handle = 'fmwp_select2_locale';
				}
			}

			wp_register_script( 'fmwp-global-admin', $this->js_url['admin'] . 'global' . $this->scripts_prefix . '.js', array( 'jquery', 'wp-util' ), FMWP_VERSION, true );

			wp_register_script( 'fmwp-common-admin', $this->js_url['admin'] . 'common' . $this->scripts_prefix . '.js', array( 'jquery', 'wp-color-picker' ), FMWP_VERSION, true );
			wp_register_script( 'fmwp-forms-admin', $this->js_url['admin'] . 'forms' . $this->scripts_prefix . '.js', array( 'jquery', 'wp-util', 'fmwp-helptip', 'select2' ), FMWP_VERSION, true );

			$localize_data = apply_filters(
				'fmwp_admin_enqueue_localize',
				array(
					'nonce' => wp_create_nonce( 'fmwp-backend-nonce' ),
				)
			);

			wp_localize_script( 'fmwp-global-admin', 'fmwp_admin_data', $localize_data );
			wp_enqueue_script( 'fmwp-global-admin' );

			wp_register_style( 'select2', $this->url['common'] . 'libs/select2/css/select2' . $this->scripts_prefix . '.css', array(), '4.0.13' );

			$common_admin_deps = apply_filters( 'fmwp_admin_common_styles_deps', array( 'wp-color-picker', 'fmwp-helptip', 'select2' ) );

			wp_register_style( 'fmwp-common-admin', $this->css_url['admin'] . 'common' . $this->scripts_prefix . '.css', $common_admin_deps, FMWP_VERSION );
			wp_register_style( 'fmwp-forms-admin', $this->css_url['admin'] . 'forms' . $this->scripts_prefix . '.css', array( 'fmwp-common-admin' ), FMWP_VERSION );

			if ( FMWP()->admin()->is_own_screen() ) {
				wp_enqueue_script( 'fmwp-common-admin' );
				wp_enqueue_script( 'fmwp-forms-admin' );

				wp_enqueue_style( 'fmwp-forms-admin' );
			}
		}
	}
}
