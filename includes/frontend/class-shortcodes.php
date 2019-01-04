<?php
namespace fmwp\frontend;


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Shortcodes' ) ) {


	/**
	 * Class Shortcodes
	 *
	 * @package fmwp\frontend
	 */
	class Shortcodes {


		/**
		 * Roles_Capabilities constructor.
		 */
		function __construct() {
			add_shortcode( 'fmwp_forums', array( &$this, 'forums_list' ) );
			add_shortcode( 'fmwp_forum', array( &$this, 'forum' ) );
			add_shortcode( 'fmwp_topics', array( &$this, 'topics_list' ) );
			add_shortcode( 'fmwp_topic', array( &$this, 'topic' ) );

			add_shortcode( 'fmwp_login_form', array( &$this, 'login' ) );
			add_shortcode( 'fmwp_registration_form', array( &$this, 'registration' ) );

			add_shortcode( 'fmwp_topic_form', array( &$this, 'topic_form' ) );

			add_shortcode( 'fmwp_user_profile', array( &$this, 'user_profile' ) );
			add_shortcode( 'fmwp_user_topics', array( &$this, 'user_topics' ) );
			add_shortcode( 'fmwp_user_bookmarks', array( &$this, 'user_bookmarks' ) );
			add_shortcode( 'fmwp_user_likes', array( &$this, 'user_likes' ) );
			add_shortcode( 'fmwp_user_replies', array( &$this, 'user_replies' ) );
			add_shortcode( 'fmwp_user_info', array( &$this, 'user_info' ) );
			add_shortcode( 'fmwp_user_edit', array( &$this, 'user_edit' ) );
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function forums_list( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function forum( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function topics_list( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function topic( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function login( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function registration( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function topic_form( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_profile( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_topics( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_bookmarks( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_likes( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_replies( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_info( $args ) {
			return '';
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_edit( $args ) {
			return '';
		}
	}
}