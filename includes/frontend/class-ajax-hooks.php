<?php
namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Ajax_Hooks' ) ) {


	/**
	 * Class Ajax_Hooks
	 *
	 * @package fmwp\frontend
	 */
	class Ajax_Hooks {


		/**
		 * Ajax_Hooks constructor.
		 */
		function __construct() {
			add_action( 'wp_ajax_fmwp_get_forums', array( FMWP()->forum(), 'ajax_get_forums' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_forums', array( FMWP()->forum(), 'ajax_get_forums' ) );

			add_action( 'wp_ajax_fmwp_get_topics', array( FMWP()->topic(), 'ajax_get_topics' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_topics', array( FMWP()->topic(), 'ajax_get_topics' ) );

			add_action( 'wp_ajax_fmwp_get_replies', array( FMWP()->reply(), 'ajax_get_replies' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_replies', array( FMWP()->reply(), 'ajax_get_replies' ) );

			add_action( 'wp_ajax_fmwp_create_topic', array( FMWP()->topic(), 'ajax_create' ) );
			add_action( 'wp_ajax_fmwp_create_reply', array( FMWP()->reply(), 'ajax_create' ) );

			add_action( 'wp_ajax_fmwp_like_reply', array( FMWP()->reply(), 'ajax_like' ) );
		}
	}
}