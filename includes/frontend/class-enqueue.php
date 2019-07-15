<?php
namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Enqueue' ) ) {


	/**
	 * Class Enqueue
	 *
	 * @package fmwp\frontend
	 */
	class Enqueue {


		/**
		 * @var
		 */
		var $js_url;


		/**
		 * @var
		 */
		var $css_url;


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			$this->js_url = fmwp_url . 'assets/front/js/';
			$this->css_url = fmwp_url . 'assets/front/css/';

			add_action( 'wp_enqueue_scripts', array( &$this, 'register_scripts' ) );
		}


		function register_scripts() {
			wp_register_script( 'fmwp-tipsy', fmwp_url . 'assets/common/libs/tipsy/js/tipsy' . FMWP()->scrips_prefix . '.js', array( 'jquery' ), fmwp_version, true );

			wp_register_script( 'fmwp-helptip', fmwp_url . 'assets/common/js/helptip' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'jquery-ui-tooltip' ), fmwp_version, true );

			wp_register_script( 'fmwp-tooltip', $this->js_url . 'tooltip' . FMWP()->scrips_prefix . '.js', array( 'jquery' ), fmwp_version, true );

			wp_register_script( 'fmwp-dropdown', $this->js_url . 'dropdown' . FMWP()->scrips_prefix . '.js', array( 'jquery' ), fmwp_version, true );

			wp_register_script( 'fmwp-notice', $this->js_url . 'notice' . FMWP()->scrips_prefix . '.js', array( 'jquery' ), fmwp_version, true );

			wp_register_script( 'fmwp-front-global', $this->js_url . 'global' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-util', 'fmwp-tipsy', 'fmwp-notice', 'fmwp-tooltip', 'wp-i18n', 'fmwp-helptip' ), fmwp_version, true );

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_admin_enqueue_localize
			 * @description Extend localize data at wp-admin side
			 * @input_vars
			 * [{"var":"$localize_data","type":"array","desc":"Localize Data"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_filter( 'fmwp_admin_enqueue_localize', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_admin_enqueue_localize', 'my_admin_enqueue_localize_data', 10, 1 );
			 * function my_admin_enqueue_localize_data( $localize_data ) {
			 *     // your code here
			 *     return $localize_data;
			 * }
			 * ?>
			 */
			$localize_data = apply_filters( 'fmwp_enqueue_localize', array(
				'nonce' => wp_create_nonce( 'fmwp-frontend-nonce' )
			) );
			wp_localize_script( 'fmwp-front-global', 'fmwp_front_data', $localize_data );

			wp_register_script( 'fmwp-popup-general', $this->js_url . 'popup' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );

			if ( defined( 'WP_CACHE' ) && WP_CACHE ) {
				global $post;

				if ( FMWP()->options()->get( 'ajax_increment_views' ) ) {
					if ( ! wp_is_post_revision( $post ) && is_singular( 'fmwp_topic' ) && ! is_preview() ) {
						wp_enqueue_script( 'fmwp-topic-views-cache', $this->js_url . 'topic-views-cache' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );
						wp_localize_script( 'fmwp-topic-views-cache', 'fmwp_topic_views', array( 'post_id' => (int) $post->ID ) );
					}
				}
			}



			wp_register_script( 'fmwp-forums-list', $this->js_url . 'forums-list' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-dropdown' ), fmwp_version, true );
			if ( is_user_logged_in() ) {
				wp_register_script( 'fmwp-forums-logged', $this->js_url . 'logged-in-forums' . FMWP()->scrips_prefix . '.js', array( 'fmwp-forums-list' ), fmwp_version, true );
			} else {
				wp_register_script( 'fmwp-forums-unlogged', $this->js_url . 'not-logged-in-forums' . FMWP()->scrips_prefix . '.js', array( 'fmwp-forums-list' ), fmwp_version, true );
			}

			wp_register_script( 'fmwp-forum-categories-list', $this->js_url . 'forum-categories-list' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-dropdown' ), fmwp_version, true );

			wp_register_script( 'fmwp-topics-list', $this->js_url . 'topics-list' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-dropdown' ), fmwp_version, true );

			if ( is_user_logged_in() ) {
				wp_register_script( 'fmwp-topics-logged', $this->js_url . 'logged-in-topics' . FMWP()->scrips_prefix . '.js', array( 'fmwp-topics-list' ), fmwp_version, true );
			} else {
				wp_register_script( 'fmwp-topics-unlogged', $this->js_url . 'not-logged-in-topics' . FMWP()->scrips_prefix . '.js', array( 'fmwp-topics-list' ), fmwp_version, true );
			}

			wp_register_script( 'fmwp-topic', $this->js_url . 'topic' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-dropdown', 'fmwp-popup-general' ), fmwp_version, true );

			if ( is_user_logged_in() ) {
				wp_register_script( 'fmwp-topic-logged', $this->js_url . 'logged-in-topic' . FMWP()->scrips_prefix . '.js', array( 'fmwp-topic' ), fmwp_version, true );
			} else {
				wp_register_script( 'fmwp-topic-unlogged', $this->js_url . 'not-logged-in-topic' . FMWP()->scrips_prefix . '.js', array( 'fmwp-topic' ), fmwp_version, true );
			}

			wp_register_script( 'fmwp-new-forum', $this->js_url . 'new-forum' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'suggest' ), fmwp_version, true );

			wp_register_script( 'fmwp-forum', $this->js_url . 'forum' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'suggest', 'fmwp-dropdown' ), fmwp_version, true );

			if ( is_user_logged_in() ) {
				wp_register_script( 'fmwp-forum-logged', $this->js_url . 'logged-in-forum' . FMWP()->scrips_prefix . '.js', array( 'fmwp-forum' ), fmwp_version, true );
			} else {
				wp_register_script( 'fmwp-forum-unlogged', $this->js_url . 'not-logged-in-forum' . FMWP()->scrips_prefix . '.js', array( 'fmwp-forum' ), fmwp_version, true );
			}


			wp_register_script( 'fmwp-reply-popup', $this->js_url . 'reply-popup' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-popup-general', 'jquery-ui-autocomplete' ), fmwp_version, true );
			wp_register_script( 'fmwp-topic-popup', $this->js_url . 'topic-popup' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-popup-general', 'suggest', 'jquery-ui-autocomplete' ), fmwp_version, true );
			wp_register_script( 'fmwp-forum-popup', $this->js_url . 'forum-popup' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global', 'fmwp-popup-general', 'suggest', 'jquery-ui-autocomplete' ), fmwp_version, true );

			wp_register_script( 'fmwp-profile', $this->js_url . 'profile' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );

			wp_register_script( 'fmwp-user-topics', $this->js_url . 'user-topics' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );
			wp_register_script( 'fmwp-user-replies', $this->js_url . 'user-replies' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );
			wp_register_script( 'fmwp-user-subscriptions', $this->js_url . 'user-subscriptions' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );
			wp_register_script( 'fmwp-user-bookmarks', $this->js_url . 'user-bookmarks' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );
			wp_register_script( 'fmwp-user-likes', $this->js_url . 'user-likes' . FMWP()->scrips_prefix . '.js', array( 'fmwp-front-global' ), fmwp_version, true );


			wp_register_style( 'fmwp-tipsy', fmwp_url . 'assets/common/libs/tipsy/css/tipsy' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );

			wp_register_style( 'fmwp-helptip', fmwp_url . 'assets/common/css/helptip' . FMWP()->scrips_prefix . '.css', array( 'dashicons' ), fmwp_version );

			wp_register_style( 'fmwp-far', fmwp_url . 'assets/common/libs/fontawesome/css/regular' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
			wp_register_style( 'fmwp-fas', fmwp_url . 'assets/common/libs/fontawesome/css/solid' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
			wp_register_style( 'fmwp-fab', fmwp_url . 'assets/common/libs/fontawesome/css/brands' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
			wp_register_style( 'font-awesome', fmwp_url . 'assets/common/libs/fontawesome/css/fontawesome' . FMWP()->scrips_prefix . '.css', array( 'fmwp-far', 'fmwp-fas', 'fmwp-fab' ), fmwp_version );

			wp_register_style( 'fmwp-common', $this->css_url . 'common' . FMWP()->scrips_prefix . '.css', array( 'fmwp-tipsy', 'font-awesome', 'fmwp-helptip' ), fmwp_version );

			wp_register_style( 'fmwp-forums-list', $this->css_url . 'forums-list' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-forum-categories-list', $this->css_url . 'forum-categories-list' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-topics-list', $this->css_url . 'topics-list' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );

			wp_register_style( 'fmwp-topic', $this->css_url . 'topic' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );

			wp_register_style( 'fmwp-popup-general', $this->css_url . 'popup' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-reply-popup', $this->css_url . 'reply-popup' . FMWP()->scrips_prefix . '.css', array( 'fmwp-popup-general' ), fmwp_version );
			wp_register_style( 'fmwp-topic-popup', $this->css_url . 'topic-popup' . FMWP()->scrips_prefix . '.css', array( 'fmwp-popup-general' ), fmwp_version );
			wp_register_style( 'fmwp-forum-popup', $this->css_url . 'forum-popup' . FMWP()->scrips_prefix . '.css', array( 'fmwp-popup-general' ), fmwp_version );

			wp_register_style( 'fmwp-forum', $this->css_url . 'forum' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );

			wp_register_style( 'fmwp-profile', $this->css_url . 'profile' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );

			wp_register_style( 'fmwp-user-topics', $this->css_url . 'user-topics' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-user-replies', $this->css_url . 'user-replies' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-user-subscriptions', $this->css_url . 'user-subscriptions' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-user-bookmarks', $this->css_url . 'user-bookmarks' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-user-likes', $this->css_url . 'user-likes' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );

			if ( ! is_user_logged_in() ) {
				wp_register_style( 'fmwp-login-popup', $this->css_url . 'login-popup' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			}

			wp_register_style( 'fmwp-forms', $this->css_url . 'forms' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common' ), fmwp_version );
			wp_register_style( 'fmwp-login', $this->css_url . 'login' . FMWP()->scrips_prefix . '.css', array( 'fmwp-forms' ), fmwp_version );
			wp_register_style( 'fmwp-register', $this->css_url . 'register' . FMWP()->scrips_prefix . '.css', array( 'fmwp-forms' ), fmwp_version );

			wp_register_style( 'fmwp-new-forum', $this->css_url . 'new-forum' . FMWP()->scrips_prefix . '.css', array( 'fmwp-common', 'fmwp-forms' ), fmwp_version );
		}
	}
}