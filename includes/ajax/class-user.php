<?php namespace fmwp\ajax;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\ajax\User' ) ) {


	/**
	 * Class User
	 *
	 * @package fmwp\ajax
	 */
	class User {


		/**
		 * User constructor.
		 */
		function __construct() {
		}


		function get_suggestions() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			$data = [];

			if ( empty( $_GET['term'] ) ) {
				wp_send_json( $data );
			}

			$term = str_replace( '@', '', $_GET['term'] );
			$term = sanitize_text_field( urldecode( $term ) );

			if ( empty( $term ) ) {
				wp_send_json( $data );
			}

			global $wpdb;
			$users = $wpdb->get_results( $wpdb->prepare(
				"SELECT u.*, um.meta_value AS permalink
				FROM {$wpdb->users} u LEFT JOIN {$wpdb->usermeta} um ON ( um.user_id = u.ID AND um.meta_key = 'fmwp_permalink' )
				WHERE ( u.display_name LIKE %s OR 
				      um.meta_value LIKE %s ) AND ( u.display_name NOT LIKE %s AND 
				      um.meta_value NOT LIKE %s )",
				$term . '%',
				$term . '%',
				$term,
				$term
			), ARRAY_A );

			if ( ! empty( $users ) ) {
				foreach ( $users as $k => $user ) {
					if ( ! stristr( $user['display_name'], $term ) && ! stristr( $user['permalink'], $term ) ) {
						continue;
					}


					$data[ $user['ID'] ]['list_item'] = FMWP()->user()->get_avatar( $user['ID'], 'inline', '24' ) . '<strong>' . $user['display_name'] . '</strong> (@' . $user['permalink'] . ')';
					$data[ $user['ID'] ]['replace_item'] = '@' . $user['permalink'];
				}
			}

			$data = array_unique( $data, SORT_REGULAR );

			wp_send_json( $data );
		}

	}
}