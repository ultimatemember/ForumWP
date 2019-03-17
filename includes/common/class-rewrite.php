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

			//add_action( 'pre_get_posts', array( &$this, 'pre_get_posts' ), 10, 1 );
		}

//		function pre_get_posts( &$query ) {
//			if ( is_main_query() && ! is_admin() && ! is_post_type_archive( 'fmwp_topic' ) ) {
//
//				if ( $query->query['post_type'] === 'fmwp_topic' ) {
//var_dump('12313123');
//					$query->query['post_status'] = 'any';
//
//					/*if ( empty( $query->query['post_status'] ) ) {
//						$query->query['post_status'] = array( 'publish' );
//					}
//					$post_status = is_array( $query->query['post_status'] ) ? $query->query['post_status'] : array( $query->query['post_status'] );
//					$query->query['post_status'] = array_merge( $post_status, array( 'fmwp_locked' ) );
//
//					var_dump($query);*/
//				}
//			}
//
//			/*var_dump( is_singular( 'fmwp_topic' ) );
//			if ( is_singular( 'fmwp_topic' ) ) {
//				var_dump('312312312312');
//				exit;
//			}*/
//		}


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
				'fmwp_profiletab',
				'fmwp_profilesubtab',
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

			$profile_page_id = FMWP()->common()->get_preset_page_id( 'profile' );
			if ( ! empty( $profile_page_id ) ) {
				$profile_page = get_post( $profile_page_id );
				if ( isset( $profile_page->post_name ) ) {
					$user_slug = $profile_page->post_name;

					$newrules[ $user_slug . '/([^/]+)/?$' ] = 'index.php?page_id=' . $profile_page_id . '&fmwp_user=$matches[1]';
					$newrules[ $user_slug . '/([^/]+)/([^/]+)/?$' ] = 'index.php?page_id=' . $profile_page_id . '&fmwp_user=$matches[1]&fmwp_profiletab=$matches[2]';
					$newrules[ $user_slug . '/([^/]+)/([^/]+)/([^/]+)/?$' ] = 'index.php?page_id=' . $profile_page_id . '&fmwp_user=$matches[1]&fmwp_profiletab=$matches[2]&fmwp_profilesubtab=$matches[3]';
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
			if ( ! $this->is_core_page( 'profile' ) ) {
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
				$active_tab = empty( $active_tab ) ? 'topics' : $active_tab;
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
				$login_link = FMWP()->common()->get_preset_page_link( 'login' );
				$login_link = add_query_arg( array( 'redirect_to' => urldecode( $this->get_current_url() ) ), $login_link );

				wp_redirect( $login_link );
				exit;
			}

			$profile_link = FMWP()->user()->get_profile_link( get_current_user_id() );

			wp_redirect( $profile_link );
			exit;
		}


		/**
		 * Get current URL anywhere
		 *
		 * @param bool $no_query_params
		 *
		 * @return mixed|void
		 */
		function get_current_url( $no_query_params = false ) {
			//use WP native function for fill $_SERVER variables by correct values
			wp_fix_server_vars();

			$page_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

			if ( $no_query_params == true ) {
				$page_url = strtok( $page_url, '?' );
			}

			/**
			 * UM hook
			 *
			 * @type filter
			 * @title um_get_current_page_url
			 * @description Change current page URL
			 * @input_vars
			 * [{"var":"$page_url","type":"string","desc":"Page URL"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage
			 * <?php add_filter( 'um_get_current_page_url', 'function_name', 10, 1 ); ?>
			 * @example
			 * <?php
			 * add_filter( 'um_get_current_page_url', 'my_get_current_page_url', 10, 1 );
			 * function my_get_current_page_url( $page_url ) {
			 *     // your code here
			 *     return $page_url;
			 * }
			 * ?>
			 */
			return apply_filters( 'fmwp_get_current_page_url', $page_url );
		}


		/**
		 * Check if we are on a FMWP Core Page or not
		 *
		 *'login', 'register', 'profile', 'forums', 'topics'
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