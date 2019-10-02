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
		 * @var bool
		 */
		var $need_change_permalinks;


		/**
		 * Settings constructor.
		 */
		function __construct() {
			add_action( 'admin_init', array( $this, 'save_settings' ), 10 );

			//save handlers
			add_filter( 'fmwp_change_settings_before_save', array( $this, 'save_email_templates' ) );
			add_filter( 'fmwp_change_settings_before_save', array( $this, 'multi_checkbox_formatting' ) );

			//save pages options
			add_action( 'fmwp_settings_before_save', array( $this, 'check_permalinks_changes' ) );

			//reset rules
			add_action( 'fmwp_settings_save', array( $this, 'reset_rules' ), 10 );

			add_action( 'fmwp_settings_save', array( FMWP()->modules(), 'install_modules' ), 10 );


			add_action( 'admin_init', array( $this, 'core_pages' ), 10 );
		}


		/**
		 * Handler for settings forms
		 * when "Save Settings" button click
		 *
		 */
		function save_settings() {
			if ( ! isset( $_POST['fmwp-settings-action'] ) || 'save' !== $_POST['fmwp-settings-action'] ) {
				return;
			}

			if ( empty( $_POST['fmwp_options'] ) ) {
				return;
			}

			$nonce = ! empty( $_POST['__fmwpnonce'] ) ? $_POST['__fmwpnonce'] : '';
			if ( ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'fmwp-settings-nonce' ) ) ||
			     ! current_user_can( 'manage_options' ) ) {

				// This nonce is not valid.
				wp_die( 'Security Check', 'forumwp' );
			}



			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_settings_before_save
			 * @description Before settings save action
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_action( 'fmwp_settings_before_save', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_settings_before_save', 'my_settings_before_save', 10 );
			 * function my_settings_before_save() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( 'fmwp_settings_before_save' );

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_change_settings_before_save
			 * @description Change settings before save
			 * @input_vars
			 * [{"var":"$settings","type":"array","desc":"FMWP Settings on save"}]
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_filter( 'fmwp_change_settings_before_save', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_change_settings_before_save', 'my_change_settings_before_save', 10, 1 );
			 * function my_change_settings_before_save( $settings ) {
			 *     // your code here
			 *     return $settings;
			 * }
			 * ?>
			 */
			$settings = apply_filters( 'fmwp_change_settings_before_save', $_POST['fmwp_options'] );

			foreach ( $settings as $key => $value ) {
				FMWP()->options()->update( $key, $value );
			}

			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_settings_save
			 * @description After settings save action
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_action( 'fmwp_settings_save', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_settings_save', 'my_settings_save', 10 );
			 * function my_settings_save() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( 'fmwp_settings_save' );


			//redirect after save settings
			$arg = array(
				'page' => 'forumwp-settings',
			);
			if ( ! empty( $_GET['tab'] ) ) {
				$arg['tab'] = $_GET['tab'];
			}
			if ( ! empty( $_GET['section'] ) ) {
				$arg['section'] = $_GET['section'];
			}
			FMWP()->admin()->js_redirect( add_query_arg( $arg, admin_url( 'admin.php' ) ) );
		}


		/**
		 * Check if is it necessary to upgrade permalinks
		 */
		function check_permalinks_changes() {
			foreach ( FMWP()->config()->get( 'permalink_options' ) as $option ) {
				if ( ! empty( $_POST['fmwp_options'][ $option ] ) ) {
					if ( FMWP()->options()->get( $option ) != $_POST['fmwp_options'][ $option ] ) {
						$this->need_change_permalinks = true;
						break;
					}
				}
			}
		}


		/**
		 * Reset permalinks
		 */
		function reset_rules() {
			if ( $this->need_change_permalinks ) {
				FMWP()->rewrite()->reset_rules();
			}
		}


		/**
		 * @param $settings
		 *
		 * @return mixed
		 */
		function save_email_templates( $settings ) {
			if ( empty( $settings['fmwp_email_template'] ) ) {
				return $settings;
			}

			$template = $settings['fmwp_email_template'];
			$content = stripslashes( $settings[ $template ] );

			$theme_template_path = FMWP()->mail()->get_template_file( 'theme', $template );

			FMWP()->mail()->copy_template( $template );

			$fp = fopen( $theme_template_path, "w" );
			$result = fputs( $fp, $content );
			fclose( $fp );

			if ( $result !== false ) {
				unset( $settings['fmwp_email_template'] );
				unset( $settings[ $template ] );
			}

			return $settings;
		}


		function multi_checkbox_formatting( $settings ) {
			$current_tab = empty( $_GET['tab'] ) ? '' : urldecode( $_GET['tab'] );
			$current_subtab = empty( $_GET['section'] ) ? '' : urldecode( $_GET['section'] );

			$fields = FMWP()->admin()->settings()->get_settings( $current_tab, $current_subtab, true );

			if ( ! $fields ) {
				return $settings;
			}

			foreach ( $settings as $key => &$value ) {

				if ( ! isset( $fields[ $key ]['type'] ) || $fields[ $key ]['type'] !== 'multi_checkbox' ) {
					continue;
				}

				if ( empty( $value ) ) {
					continue;
				}

				$value = array_keys( $value );
			}

			return $settings;
		}


		/**
		 *
		 */
		function core_pages() {
			if ( ! empty( $_REQUEST['fmwp_adm_action'] ) && current_user_can( 'manage_options' ) ) {
				switch ( $_REQUEST['fmwp_adm_action'] ) {
					case 'install_core_pages': {
						FMWP()->install()->core_pages();

						if ( FMWP()->install()->are_pages_installed() ) {
							FMWP()->admin()->notices()->dismiss_notice( 'wrong_pages' );
						}

						$url = add_query_arg( array( 'page' => 'forumwp-settings' ), admin_url( 'admin.php' ) );
						exit( wp_redirect( $url ) );

						break;
					}
				}
			}

			if ( ! empty( $_REQUEST['fmwp_adm_action'] ) ) {
				switch ( $_REQUEST['fmwp_adm_action'] ) {
					case 'clear_reports': {
						if ( ! empty( $_GET['post_id'] ) ) {
							if ( wp_verify_nonce( $_GET['_wpnonce'], 'fmwp_clear_reports' . $_GET['post_id'] ) ) {
								FMWP()->reports()->remove( $_GET['post_id'] );
								wp_redirect( remove_query_arg( array( '_wpnonce', 'post_id', 'fmwp_adm_action' ) ) );
								exit;
							}
						}

						break;
					}
				}
			}
		}
	}
}