<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Options' ) ) {


	/**
	 * Class Options
	 *
	 * @package fmwp\common
	 */
	class Options {


		/**
		 * @var array
		 */
		var $options = array();


		/**
		 * @var array
		 */
		var $pages = array();


		/**
		 * @var array
		 */
		var $variables = array();


		/**
		 * Options constructor.
		 */
		function __construct() {
			$this->init();
			$this->init_pages();
		}


		/**
		 * Set variables
		 */
		function init() {
			$this->options = get_option( 'fmwp_options', array() );
		}


		/**
		 * Set variables
		 */
		function init_pages() {
			$core_pages = array_keys( FMWP()->config()->get( 'core_pages' ) );
			if ( ! empty( $core_pages ) ) {
				foreach ( $core_pages as $page_key ) {
					$this->pages[ $page_key ] = $this->get( $page_key . '_page' );
				}
			}
		}


		/**
		 * Get FMWP option value
		 *
		 * @param string $option_id
		 * @return mixed
		 */
		function get( $option_id ) {
			if ( isset( $this->options[ $option_id ] ) ) {
				return apply_filters( "fmwp_get_option_filter__{$option_id}", $this->options[ $option_id ] );
			}

			switch ( $option_id ) {
				case 'site_name':
					return get_bloginfo( 'name' );
					break;
				default:
					return '';
					break;
			}
		}


		/**
		 * Returns options key
		 *
		 * @param string $option
		 *
		 * @return string
		 *
		 * @since 1.0
		 */
		function get_key( $option ) {
			return apply_filters( 'fmwp_options_key', "fmwp_{$option}", $option );
		}


		/**
		 * Update FMWP option value
		 *
		 * @param string $option_id
		 * @param mixed $value
		 */
		function update( $option_id, $value ) {
			$this->options[ $option_id ] = $value;
			update_option( 'fmwp_options', $this->options );
		}


		/**
		 * Delete FMWP option
		 *
		 * @param $option_id
		 */
		function remove( $option_id ) {
			if ( ! empty( $this->options[ $option_id ] ) ) {
				unset( $this->options[ $option_id ] );
			}

			update_option( 'fmwp_options', $this->options );
		}


		/**
		 * Get FMWP option default value
		 *
		 * @param $option_id
		 * @return bool
		 */
		function get_default( $option_id ) {
			$settings_defaults = FMWP()->config()->get( 'defaults' );
			if ( ! isset( $settings_defaults[ $option_id ] ) ) {
				return false;
			}

			return $settings_defaults[ $option_id ];
		}


		/**
		 * @param string $key
		 *
		 * @return mixed
		 */
		function get_variable( $key ) {
			$variables = FMWP()->config()->get( 'variables' );
			$value = isset( $variables[ $key ] ) ? $variables[ $key ] : null;

			return apply_filters( 'fmwp_get_variable', $value, $key );
		}


		/**
		 * Set default FMWP settings
		 *
		 * @param array $defaults
		 */
		function set_defaults( $defaults ) {
			$need_update = false;
			$options = get_option( 'fmwp_options', array() );

			if ( ! empty( $defaults ) ) {
				foreach ( $defaults as $key => $value ) {
					//set new options to default
					if ( ! isset( $options[ $key ] ) ) {
						$options[ $key ] = $value;
						$need_update = true;
					}
				}
			}

			if ( $need_update ) {
				update_option( 'fmwp_options', $options );
			}
		}



		/**
		 * Are FMWP pages installed
		 *
		 * @since 2.0
		 *
		 * @return bool
		 */
		function are_pages_installed() {
			$installed = true;

			if ( empty( $this->pages ) ) {
				$installed = false;
			} else {
				foreach ( $this->pages as $page_id ) {
					$page = get_post( $page_id );

					if ( ! isset( $page->ID ) ) {
						$installed = false;
						break;
					}
				}
			}

			return $installed;
		}

	}
}