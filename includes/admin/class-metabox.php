<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Metabox' ) ) {


	/**
	 * Class Metabox
	 *
	 * @package fmwp\admin
	 */
	class Metabox {


		/**
		 * @var array
		 */
		var $nonce = array();


		/**
		 * Metabox constructor.
		 */
		function __construct() {
			add_action( 'load-post.php', array( &$this, 'add_metabox' ), 9 );
			add_action( 'load-post-new.php', array( &$this, 'add_metabox' ), 9 );

			//todo WP Dashboar widget
			//add_action( 'wp_dashboard_setup', array( &$this, 'add_dashboard_widgets' ) );
		}


		function add_dashboard_widgets() {
			FMWP()->admin()->enqueue()->admin_dashboard = true;
			wp_add_dashboard_widget( 'fmwp_stats', __( 'ForumWP', 'forumwp' ), array( &$this, 'fmwp_stats_cb' ) );
		}

		/**
		 * Create the function to output the contents of our Dashboard Widget.
		 */
		function fmwp_stats_cb() {
			// Display whatever it is you want to show.
			require_once FMWP()->admin()->templates_path . 'dashboard' . DIRECTORY_SEPARATOR . 'general.php';
		}


		/**
		 *
		 */
		function add_metabox() {
			global $current_screen;

			if ( $current_screen->id == 'fmwp_forum' && current_user_can( 'manage_fmwp_forums' ) ) {

				add_action( 'add_meta_boxes', array( &$this, 'add_metabox_forum' ) );
				add_action( 'save_post', array( &$this, 'save_metabox_forum' ), 10, 2 );

				add_action( 'admin_enqueue_scripts', array( FMWP()->admin()->enqueue(), 'add_fonawesome' ) );

			} elseif ( $current_screen->id == 'fmwp_topic' && current_user_can( 'manage_fmwp_topics' ) ) {

				add_action( 'add_meta_boxes', array( &$this, 'add_metabox_topic' ) );
				add_action( 'save_post', array( &$this, 'save_metabox_topic' ), 10, 2 );

			} elseif ( $current_screen->id == 'fmwp_reply' && current_user_can( 'manage_fmwp_replies' ) ) {

				add_action( 'add_meta_boxes', array( &$this, 'add_metabox_reply' ) );
				//add_action( 'save_post', array( &$this, 'save_metabox_reply' ), 10, 2 );

			}
		}


		/**
		 * Load a form metabox
		 *
		 * @param $object
		 * @param $box
		 */
		function load_metabox_forum( $object, $box ) {
			$metabox = str_replace( 'fmwp-forum-','', $box['id'] );

			include_once FMWP()->admin()->templates_path . 'forum' . DIRECTORY_SEPARATOR . $metabox . '.php';

			if ( empty( $this->nonce['forum'] ) ) {
				$this->nonce['forum'] = true;
				wp_nonce_field( basename( __FILE__ ), 'fmwp_forum_save_metabox_nonce' );
			}
		}


		/**
		 * Load a form metabox
		 *
		 * @param $object
		 * @param $box
		 */
		function load_metabox_topic( $object, $box ) {
			$metabox = str_replace( 'fmwp-topic-','', $box['id'] );

			include_once FMWP()->admin()->templates_path . 'topic' . DIRECTORY_SEPARATOR . $metabox . '.php';

			if ( empty( $this->nonce['topic'] ) ) {
				$this->nonce['topic'] = true;
				wp_nonce_field( basename( __FILE__ ), 'fmwp_topic_save_metabox_nonce' );
			}
		}


		/**
		 * Load a form metabox
		 *
		 * @param $object
		 * @param $box
		 */
		function load_metabox_reply( $object, $box ) {
			$metabox = str_replace( 'fmwp-reply-','', $box['id'] );

			include_once FMWP()->admin()->templates_path . 'reply' . DIRECTORY_SEPARATOR . $metabox . '.php';

			if ( empty( $this->nonce['reply'] ) ) {
				$this->nonce['reply'] = true;
				wp_nonce_field( basename( __FILE__ ), 'fmwp_reply_save_metabox_nonce' );
			}
		}



		/**
		 * Add form metabox
		 */
		function add_metabox_forum() {
			add_meta_box( 'fmwp-forum-attributes', __( 'Forum Settings', 'forumwp' ), array( &$this, 'load_metabox_forum' ), 'fmwp_forum', 'side', 'core' );
			add_meta_box( 'fmwp-forum-styling', __( 'Forum Styling', 'forumwp' ), array( &$this, 'load_metabox_forum' ), 'fmwp_forum', 'side', 'core' );
		}


		/**
		 * Add form metabox
		 */
		function add_metabox_topic() {
			add_meta_box( 'fmwp-topic-attributes', __( 'Topic Settings', 'forumwp' ), array( &$this, 'load_metabox_topic' ), 'fmwp_topic', 'side', 'core' );
			add_meta_box( 'fmwp-topic-styling', __( 'Topic Styling', 'forumwp' ), array( &$this, 'load_metabox_topic' ), 'fmwp_topic', 'side', 'core' );
			add_meta_box( 'fmwp-topic-creator', __( 'Topic Creator', 'forumwp' ), array( &$this, 'load_metabox_topic' ), 'fmwp_topic', 'side', 'core' );
		}


		/**
		 * Add form metabox
		 */
		function add_metabox_reply() {
			add_meta_box( 'fmwp-reply-creator', __( 'Reply Creator', 'forumwp' ), array( &$this, 'load_metabox_reply' ), 'fmwp_reply', 'side', 'core' );
		}


		/**
		 * Save forum metabox
		 *
		 * @param $post_id
		 * @param $post
		 */
		function save_metabox_forum( $post_id, $post ) {
			// validate nonce
			if ( ! isset( $_POST['fmwp_forum_save_metabox_nonce'] ) || ! wp_verify_nonce( $_POST['fmwp_forum_save_metabox_nonce'], basename( __FILE__ ) ) ) {
				return;
			}

			// validate post type
			if ( $post->post_type != 'fmwp_forum' ) {
				return;
			}

			// validate user
			$post_type = get_post_type_object( $post->post_type );
			if ( ! current_user_can( $post_type->cap->edit_post, $post_id ) ) {
				return;
			}

			//save metadata
			foreach ( $_POST['fmwp_metadata'] as $k => $v ) {
				if ( strstr( $k, 'fmwp_' ) ) {
					update_post_meta( $post_id, $k, $v );
				}

				if ( $k === 'fmwp_status' ) {
					global $wpdb;
					//direct post status upgrade because wp_update_post makes a loop
					$wpdb->update("{$wpdb->posts}", array( 'post_status' => $v ), array( 'ID' => $post_id ) );
				}
			}
		}


		/**
		 * Save topic metabox
		 *
		 * @param $post_id
		 * @param $post
		 */
		function save_metabox_topic( $post_id, $post ) {
			// validate nonce
			if ( ! isset( $_POST['fmwp_topic_save_metabox_nonce'] ) || ! wp_verify_nonce( $_POST['fmwp_topic_save_metabox_nonce'], basename( __FILE__ ) ) ) {
				return;
			}

			// validate post type
			if ( $post->post_type != 'fmwp_topic' ) {
				return;
			}

			// validate user
			$post_type = get_post_type_object( $post->post_type );
			if ( ! current_user_can( $post_type->cap->edit_post, $post_id ) ) {
				return;
			}

			//save metadata
			foreach ( $_POST['fmwp_metadata'] as $k => $v ) {
				if ( strstr( $k, 'fmwp_' ) ) {
					update_post_meta( $post_id, $k, $v );
					if ( $k == 'fmwp_type' ) {
						update_post_meta( $post_id, 'fmwp_type_order', FMWP()->topic()->types[ $v ]['order'] );
					}
				} elseif ( $k === 'post_status' ) {
					global $wpdb;
					//direct post status upgrade because wp_update_post makes a loop
					$wpdb->update("{$wpdb->posts}", array( 'post_status' => $v ), array( 'ID' => $post_id ) );
				}
			}
		}
	}
}