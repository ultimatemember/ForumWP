<?php
namespace fmwp;

// Exit if executed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\Addons' ) ) {


	/**
	 * Class Addon
	 *
	 * @package fmwp
	 *
	 * @method void bbpress_activation()
	 */
	class Addons {


		/**
		 * addons list
		 *
		 * @var array
		 */
		var $list = array();


		/**
		 * Addons data
		 *
		 * @var array
		 */
		var $plugin_data = array();


		/**
		 * Addons constructor.
		 */
		function __construct() {
			add_action( 'fmwp_core_loaded', array( $this, 'check_dependencies' ) );
		}


		function undash( $slug ) {
			$slug = str_replace( '-', '_', $slug );
			return $slug;
		}


		/**
		 *
		 */
		function check_dependencies() {
			$addons = $this->get_list();

			foreach ( $addons as $slug ) {
				$addon = $this->get_info( $slug );

				list( $run, $slug, $message ) = apply_filters_ref_array( 'fmwp_addon_custom_dependencies', array( true, $slug, '' ) );

				$undash_slug = $this->undash( $slug );

				if ( $run ) {
					$compare_version_result = FMWP()->dependencies()->compare_versions( $addon['min_core_version'], $addon['version'], $slug, $addon['title'] );

					if ( true !== $compare_version_result ) {
						FMWP()->admin()->notices()->add_notice( "{$undash_slug}_dependencies", array(
							'class'     => 'error',
							'message'   => '<p>' . $compare_version_result . '</p>',
						), 1 );
					}
				} elseif ( ! $run && ! empty( $message ) ) {
					FMWP()->admin()->notices()->add_notice( "{$undash_slug}_dependencies", array(
						'class'     => 'error',
						'message'   => $message,
					), 1 );
				}

				if ( $run ) {
					FMWP()->call_class( 'fmwpa\fmwp_' . $undash_slug . '\Init' );
				}
			}
		}


		/**
		 * @param $settings
		 *
		 * @return mixed
		 */
		function license_options( $settings ) {
			$addons = $this->get_list();

			if ( empty( $addons ) ) {
				return $settings;
			}

			foreach ( $addons as $slug ) {
				$addon = $this->get_info( $slug );

				if ( isset( $addon['plan'] ) && $addon['plan'] == 'free' ) {
					continue;
				}

				$undash_slug = $this->undash( $slug );

				$settings['licenses']['fields'][] = array(
					'id'        => "fmwp_{$undash_slug}_license_key",
					'label'     => sprintf( __( '%s License Key', 'forumwp' ), $addon['title'] ),
					'item_name' => $addon['item_name'],
					'author'    => 'ForumWP',
					'version'   => $addon['version'],
				);
			}

			return $settings;
		}


		/**
		 * Loading Extensions localizations
		 */
		function localization() {
			$addons = $this->get_list();

			foreach ( $addons as $slug ) {
				$addon = $this->get_info( $slug );

				$locale = ( get_locale() != '' ) ? get_locale() : 'en_US';
				load_textdomain( $addon['textdomain'], WP_LANG_DIR . '/plugins/' . $addon['textdomain'] . '-' . $locale . '.mo');
				load_plugin_textdomain( $addon['textdomain'], false, dirname( $addon['plugin'] ) . '/languages/' );
			}
		}


		/**
		 * @param $slug
		 *
		 * @return string
		 */
		function get_version( $slug ) {

			$version = '';

			return $version;
		}


		/**
		 * @param $slug
		 * @param bool $field
		 *
		 * @return array|bool
		 */
		function get_info( $slug, $field = false ) {
			if ( ! $field ) {
				return ! empty( $this->plugin_data[ $slug ] ) ? $this->plugin_data[ $slug ] : array();
			} else {
				return ! empty( $this->plugin_data[ $slug ][ $field ] ) ? $this->plugin_data[ $slug ][ $field ] : false;
			}
		}


		/**
		 * @param string $slug
		 * @param array $plugin_data
		 */
		function add( $slug, $plugin_data ) {
			$this->list[] = $slug;
			$this->plugin_data[ $slug ] = $plugin_data;
		}


		/**
		 * Activate Addon Process
		 * Common functions in activation
		 *
		 * @param $slug
		 */
		function activate( $slug ) {
			$undash_slug = $this->undash( $slug );
			$plugin_data = $this->get_info( $slug );

			//if extension wasn't inited, init it firstly via "fmwp_{$slug}_add" function
			//"fmwp_{$slug}_add" must be in the preset structure of FMWP extension
			if ( empty( $plugin_data ) && function_exists( "fmwp_{$undash_slug}_add" ) ) {
				call_user_func( "fmwp_{$undash_slug}_add" );
				$plugin_data = $this->get_info( $slug );
			}

			if ( empty( $plugin_data ) ) {
				$var = "fmwp_{$undash_slug}_data";
				global $$var;
				$plugin_data = $$var;
			}

			//first install
			$version = get_option( "fmwp_{$undash_slug}_version" );
			if ( ! $version ) {
				update_option( "fmwp_{$undash_slug}_last_version_upgrade", $plugin_data['version'] );
			}

			if ( $version != $plugin_data['version'] ) {
				update_option( "fmwp_{$undash_slug}_version", $plugin_data['version'] );
			}

			//start setup
			FMWP()->addon( $undash_slug )->install()->start();
		}


		/**
		 * @return array
		 */
		function get_list() {
			return $this->list;
		}
	}
}