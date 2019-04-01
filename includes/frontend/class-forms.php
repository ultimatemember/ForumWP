<?php
namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Forms' ) ) {


	/**
	 * Class Ajax_Hooks
	 *
	 * @package fmwp\frontend
	 */
	class Forms {


		/**
		 * @var array
		 */
		var $errors = array();


		/**
		 * Ajax_Hooks constructor.
		 */
		function __construct() {

		}


		/**
		 * @param string $field
		 * @param string $text
		 */
		function add_error( $field, $text ) {
			if ( $field === 'global' ) {
				if ( ! isset( $this->errors['global'] ) ) {
					$this->errors['global'] = array();
				}
				$this->errors['global'][] = apply_filters( 'fmwp_form_global_error', $text );
			} else {
				if ( ! isset( $this->errors[ $field ] ) ) {
					$this->errors[ $field ] = apply_filters( 'fmwp_form_error', $text, $field );
				}
			}
		}


		/**
		 * If a form has error
		 *
		 * @param  string  $field
		 * @return boolean
		 */
		function has_error( $field ) {
			return ! empty( $this->errors[ $field ] ) || ! empty( $this->errors[ $field ] );
		}


		/**
		 * If a form has errors
		 *
		 * @return boolean
		 */
		function has_errors() {
			return ! empty( $this->errors );
		}


		/**
		 * Flush errors
		 */
		function flush_errors() {
			$this->errors = array();
		}


		/**
		 * @param string $field
		 *
		 * @return array
		 */
		function get_errors( $field ) {
			return ! empty( $this->errors[ $field ] ) ? $this->errors[ $field ] : array();
		}
	}
}