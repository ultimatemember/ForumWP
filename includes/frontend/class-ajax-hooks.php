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

			add_action( 'wp_ajax_fmwp_get_forum_categories', array( FMWP()->forum_category(), 'ajax_get_categories' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_forum_categories', array( FMWP()->forum_category(), 'ajax_get_categories' ) );

			add_action( 'wp_ajax_fmwp_get_forum', array( FMWP()->forum(), 'ajax_get_forum' ) );
			add_action( 'wp_ajax_fmwp_get_topic', array( FMWP()->topic(), 'ajax_get_topic' ) );

			add_action( 'wp_ajax_fmwp_get_topics', array( FMWP()->topic(), 'ajax_get_topics' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_topics', array( FMWP()->topic(), 'ajax_get_topics' ) );

			add_action( 'wp_ajax_fmwp_get_replies', array( FMWP()->reply(), 'ajax_get_replies' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_replies', array( FMWP()->reply(), 'ajax_get_replies' ) );

			add_action( 'wp_ajax_fmwp_get_child_replies', array( FMWP()->reply(), 'ajax_get_child_replies' ) );
			add_action( 'wp_ajax_nopriv_fmwp_get_child_replies', array( FMWP()->reply(), 'ajax_get_child_replies' ) );

			add_action( 'wp_ajax_fmwp_create_topic', array( FMWP()->topic(), 'ajax_create' ) );
			add_action( 'wp_ajax_fmwp_edit_topic', array( FMWP()->topic(), 'ajax_edit' ) );

			add_action( 'wp_ajax_fmwp_create_forum', array( FMWP()->forum(), 'ajax_create' ) );
			add_action( 'wp_ajax_fmwp_edit_forum', array( FMWP()->forum(), 'ajax_edit' ) );

			add_action( 'wp_ajax_fmwp_reply_build_preview', array( FMWP()->reply(), 'ajax_build_preview' ) );
			add_action( 'wp_ajax_fmwp_create_reply', array( FMWP()->reply(), 'ajax_create' ) );
			add_action( 'wp_ajax_fmwp_get_reply', array( FMWP()->reply(), 'ajax_get_reply' ) );
			add_action( 'wp_ajax_fmwp_edit_reply', array( FMWP()->reply(), 'ajax_edit' ) );
			add_action( 'wp_ajax_fmwp_report_reply', array( FMWP()->reply(), 'ajax_report' ) );
			add_action( 'wp_ajax_fmwp_unreport_reply', array( FMWP()->reply(), 'ajax_unreport' ) );
			add_action( 'wp_ajax_fmwp_mark_spam_reply', array( FMWP()->reply(), 'ajax_spam' ) );
			add_action( 'wp_ajax_fmwp_restore_spam_reply', array( FMWP()->reply(), 'ajax_restore_spam' ) );
			add_action( 'wp_ajax_fmwp_trash_reply', array( FMWP()->reply(), 'ajax_trash' ) );
			add_action( 'wp_ajax_fmwp_restore_reply', array( FMWP()->reply(), 'ajax_restore' ) );
			add_action( 'wp_ajax_fmwp_delete_reply', array( FMWP()->reply(), 'ajax_delete' ) );


			add_action( 'wp_ajax_fmwp_report_topic', array( FMWP()->topic(), 'ajax_report' ) );
			add_action( 'wp_ajax_fmwp_unreport_topic', array( FMWP()->topic(), 'ajax_unreport' ) );

			add_action( 'wp_ajax_fmwp_lock_topic', array( FMWP()->topic(), 'ajax_lock' ) );
			add_action( 'wp_ajax_fmwp_unlock_topic', array( FMWP()->topic(), 'ajax_unlock' ) );

			add_action( 'wp_ajax_fmwp_lock_forum', array( FMWP()->forum(), 'ajax_lock' ) );
			add_action( 'wp_ajax_fmwp_unlock_forum', array( FMWP()->forum(), 'ajax_unlock' ) );

			add_action( 'wp_ajax_fmwp_pin_topic', array( FMWP()->topic(), 'ajax_pin' ) );
			add_action( 'wp_ajax_fmwp_unpin_topic', array( FMWP()->topic(), 'ajax_unpin' ) );

			add_action( 'wp_ajax_fmwp_mark_spam_topic', array( FMWP()->topic(), 'ajax_spam' ) );
			add_action( 'wp_ajax_fmwp_restore_spam_topic', array( FMWP()->topic(), 'ajax_restore_spam' ) );

			add_action( 'wp_ajax_fmwp_trash_topic', array( FMWP()->topic(), 'ajax_trash' ) );
			add_action( 'wp_ajax_fmwp_restore_topic', array( FMWP()->topic(), 'ajax_restore' ) );
			add_action( 'wp_ajax_fmwp_delete_topic', array( FMWP()->topic(), 'ajax_delete' ) );

			add_action( 'wp_ajax_fmwp_trash_forum', array( FMWP()->forum(), 'ajax_trash' ) );
			add_action( 'wp_ajax_fmwp_restore_forum', array( FMWP()->forum(), 'ajax_restore' ) );
			add_action( 'wp_ajax_fmwp_delete_forum', array( FMWP()->forum(), 'ajax_delete' ) );

			add_action( 'wp_ajax_fmwp_profile_get_content', array( FMWP()->profile(), 'ajax_get_tab_content' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_get_content', array( FMWP()->profile(), 'ajax_get_tab_content' ) );

			add_action( 'wp_ajax_fmwp_profile_topics', array( FMWP()->profile(), 'ajax_get_profile_topics' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_topics', array( FMWP()->profile(), 'ajax_get_profile_topics' ) );
			add_action( 'wp_ajax_fmwp_profile_replies', array( FMWP()->profile(), 'ajax_get_profile_replies' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_replies', array( FMWP()->profile(), 'ajax_get_profile_replies' ) );

			add_action( 'wp_ajax_fmwp_topic_build_preview', array( FMWP()->topic(), 'ajax_build_preview' ) );

			add_action( 'wp_ajax_fmwp_forum_build_preview', array( FMWP()->forum(), 'ajax_build_preview' ) );


			### Function: Increment Topic Views
			add_action( 'wp_ajax_fmwp_topic_views', array( FMWP()->topic(), 'ajax_increment_views' ) );
			add_action( 'wp_ajax_nopriv_fmwp_topic_views', array( FMWP()->topic(), 'ajax_increment_views' ) );

			add_action( 'wp_ajax_fmwp_get_user_suggestions', array( FMWP()->user(), 'ajax_get_suggestions' ) );
		}
	}
}