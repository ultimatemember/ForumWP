<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Rewrite' ) ) {


	/**
	 * Class Rewrite
	 *
	 * @package fmwp\common
	 */
	class Rewrite {


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			if ( ! defined( 'DOING_AJAX' ) ) {
				add_filter( 'wp_loaded', array( $this, 'maybe_flush_rewrite_rules' ) );
			}

			add_filter( 'query_vars', array(&$this, 'query_vars'), 10, 1 );
			add_filter( 'rewrite_rules_array', array( &$this, 'rewrite_rules' ), 10, 1 );

			//empty profile redirect to current user
			add_action( 'template_redirect', array( &$this, 'locate_user_profile' ), 9999 );
		}


		/**
		 * Update "flush" option for reset rules on wp_loaded hook
		 */
		function reset_rules() {
			update_option( 'fmwp_flush_rewrite_rules', 1 );
		}


		/**
		 * Reset Rewrite rules if need it.
		 *
		 * @return void
		 */
		function maybe_flush_rewrite_rules() {
			if ( get_option( 'fmwp_flush_rewrite_rules' ) ) {
				flush_rewrite_rules( false );
				delete_option( 'fmwp_flush_rewrite_rules' );
			}
		}


		/**
		 * Modify global query vars
		 *
		 * @param array $query_vars
		 *
		 * @return array
		 */
		function query_vars( $query_vars ) {
			$query_vars = array_merge( $query_vars, array(
				'fmwp_user',
				'fmwp_profiletab'
			) );

			return $query_vars;
		}


		/**
		 * Add custom rewrite rules
		 *
		 * @param $rules
		 *
		 * @return array
		 */
		function rewrite_rules( $rules ) {
			$newrules = array();

			$profile_page_id = FMWP()->common()->get_preset_page_id( 'user' );
			if ( ! empty( $profile_page_id ) ) {
				$profile_page = get_post( $profile_page_id );
				if ( isset( $profile_page->post_name ) ) {
					$user_slug = $profile_page->post_name;

					$newrules[ $user_slug . '/([^/]+)/?$' ] = 'index.php?page_id=' . $profile_page_id . '&fmwp_user=$matches[1]';
					$newrules[ $user_slug . '/([^/]+)/([^/]+)/?$' ] = 'index.php?page_id=' . $profile_page_id . '&fmwp_user=$matches[1]&fmwp_profiletab=$matches[2]';
				}
			}

			//$newrules['um-download/([^/]+)/([^/]+)/([^/]+)/([^/]+)/?$'] = 'index.php?um_action=download&um_form=$matches[1]&um_field=$matches[2]&um_user=$matches[3]&um_verify=$matches[4]';

			/*if ( isset( UM()->config()->permalinks['user'] ) ) {

				$user_page_id = UM()->config()->permalinks['user'];
				$user = get_post( $user_page_id );

				if ( isset( $user->post_name ) ) {

					$user_slug = $user->post_name;

					$add_lang_code = '';
					$language_code = '';

					if ( function_exists('icl_object_id') || function_exists('icl_get_current_language') ) {

						if ( function_exists('icl_get_current_language') ) {
							$language_code = icl_get_current_language();
						} elseif( function_exists('icl_object_id') && defined('ICL_LANGUAGE_CODE') ) {
							$language_code = ICL_LANGUAGE_CODE;
						}

						// User page translated slug
						$lang_post_id = icl_object_id( $user->ID, 'post', FALSE, $language_code );
						$lang_post_obj = get_post( $lang_post_id );
						if( isset( $lang_post_obj->post_name ) ){
							$user_slug = $lang_post_obj->post_name;
						}

						if(  $language_code != icl_get_default_language() ){
							$add_lang_code = $language_code;
						}

					}

					$newrules[ $user_slug.'/([^/]+)/?$' ] = 'index.php?page_id='.$user_page_id.'&um_user=$matches[1]&lang='.$add_lang_code;
				}
			}*/

			return $newrules + $rules;
		}


		/**
		 * Redirect to current user if empty query args
		 */
		function locate_user_profile() {
			if ( ! $this->is_core_page( 'user' ) ) {
				return;
			}

			if ( ! empty( $user_login = get_query_var( 'fmwp_user' ) ) ) {

				$user = get_user_by( 'login', $user_login );
				if ( empty( $user ) || is_wp_error( $user ) ) {
					//set 404 is user isn't logged in and user query var is empty
					global $wp_query;
					$wp_query->set_404();
					status_header( 404 );
					return;
				}

				$active_tab = get_query_var( 'fmwp_profiletab' );
				$active_tab = empty( $active_tab ) ? 'profile' : $active_tab;
				$menu_items = FMWP()->profile()->get_profile_tabs( $user );
				if ( ! in_array( $active_tab, array_keys( $menu_items ) ) ) {
					//set 404 is user isn't logged in and user query var is empty
					global $wp_query;
					$wp_query->set_404();
					status_header( 404 );
					return;
				}

				return;
			}

			if ( ! is_user_logged_in() ) {
				//set 404 is user isn't logged in and user query var is empty
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				return;
			}

			$profile_link = FMWP()->user()->get_profile_link( get_current_user_id() );

			wp_redirect( $profile_link );
			exit;
		}


		/**
		 * Check if we are on a FMWP Core Page or not
		 *
		 *'login', 'register', 'user', 'forums', 'topics'
		 *
		 * @param string $slug Page slug
		 *
		 * @return bool
		 */
		function is_core_page( $slug ) {
			global $post;

			if ( empty( $post ) ) {
				return false;
			}

			$preset_page_id = FMWP()->common()->get_preset_page_id( $slug );

			if ( isset( $post->ID ) && ! empty( $preset_page_id ) && $post->ID == $preset_page_id ) {
				return true;
			}

			return false;
		}
	}
}