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
			$core_pages = array_keys( FMWP()->admin()->settings()->core_pages );
			if ( ! empty( $core_pages ) ) {
				foreach ( $core_pages as $page_key ) {
					$this->pages[ $page_key ] = $this->get( $page_key . '_page' );
				}
			}
		}


		/**
		 * Set variables
		 */
		function init_static_variables() {
			$this->variables = apply_filters( 'fmwp_static_variables', array(
				'forums_per_page'               => 20,
				'forum_categories_per_page'     => 20,
				'topics_per_page'               => 20,
				'replies_per_page'              => 20,
			) );
		}


		/**
		 * Get FMWP option value
		 *
		 * @param string $option_id
		 * @return mixed
		 */
		function get( $option_id ) {
			if ( isset( $this->options[ $option_id ] ) ) {
				/**
				 * FMWP hook
				 *
				 * @hooktype filter
				 * @title fmwp_get_option_filter__{$option_id}
				 * @description Change FMWP option on get by $option_id
				 * @input_vars
				 * [{"var":"$option","type":"array","desc":"Option Value"}]
				 * @change_log
				 * ["Since: 1.0"]
				 * @usage
				 * <?php add_filter( 'fmwp_get_option_filter__{$option_id}', 'function_name', 10, 1 ); ?>
				 * @example
				 * <?php
				 * add_filter( 'fmwp_get_option_filter__{$option_id}', 'my_get_option_filter', 10, 1 );
				 * function my_get_option_filter( $option ) {
				 *     // your code here
				 *     return $option;
				 * }
				 * ?>
				 */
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
			$settings_defaults = FMWP()->admin()->settings()->defaults;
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
			$value = isset( $this->variables[ $key ] ) ? $this->variables[ $key ] : null;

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

			foreach ( $defaults as $key => $value ) {
				//set new options to default
				if ( ! isset( $options[ $key ] ) ) {
					$options[ $key ] = $value;
					$need_update = true;
				}
			}

			if ( $need_update ) {
				update_option( 'fmwp_options', $options );
			}
		}

	}
}