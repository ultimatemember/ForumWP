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
		}


		/**
		 *
		 */
		function add_metabox() {
			global $current_screen;

			if ( $current_screen->id == 'fmwp_forum' ) {

				add_action( 'add_meta_boxes', array( &$this, 'add_metabox_forum' ) );
				add_action( 'save_post', array( &$this, 'save_metabox_forum' ), 10, 2 );

			} elseif ( $current_screen->id == 'fmwp_topic' ) {

				add_action( 'add_meta_boxes', array( &$this, 'add_metabox_topic' ) );
				add_action( 'save_post', array( &$this, 'save_metabox_topic' ), 10, 2 );

			} elseif ( $current_screen->id == 'fmwp_reply' ) {

				add_action( 'add_meta_boxes', array( &$this, 'add_metabox_reply' ) );
				add_action( 'save_post', array( &$this, 'save_metabox_reply' ), 10, 2 );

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
			add_meta_box( 'fmwp-topic-creator', __( 'Topic Creator', 'forumwp' ), array( &$this, 'load_metabox_topic' ), 'fmwp_topic', 'side', 'core' );
		}


		/**
		 * Add form metabox
		 */
		function add_metabox_reply() {
			add_meta_box( 'fmwp-reply-creator', __( 'Reply Creator', 'forumwp' ), array( &$this, 'load_metabox_reply' ), 'fmwp_reply', 'side', 'core' );
		}


		/**
		 * Save directory metabox
		 *
		 * @param $post_id
		 * @param $post
		 */
		function save_metabox_forum( $post_id, $post ) {
			global $wpdb;

			// validate nonce
			if ( ! isset( $_POST['um_admin_save_metabox_directory_nonce'] ) || ! wp_verify_nonce( $_POST['um_admin_save_metabox_directory_nonce'], basename( __FILE__ ) ) ) {
				return;
			}

			// validate post type
			if ( $post->post_type != 'um_directory' ) {
				return;
			}

			// validate user
			$post_type = get_post_type_object( $post->post_type );
			if ( !current_user_can( $post_type->cap->edit_post, $post_id ) ) {
				return;
			}

			$where = array( 'ID' => $post_id );

			if ( empty( $_POST['post_title'] ) ) {
				$_POST['post_title'] = 'Directory #'.$post_id;
			}

			$wpdb->update( $wpdb->posts, array( 'post_title' => $_POST['post_title'] ), $where );

			// save
			delete_post_meta( $post_id, '_um_roles' );
			delete_post_meta( $post_id, '_um_tagline_fields' );
			delete_post_meta( $post_id, '_um_reveal_fields' );
			delete_post_meta( $post_id, '_um_search_fields' );
			delete_post_meta( $post_id, '_um_roles_can_search' );
			delete_post_meta( $post_id, '_um_show_these_users' );

			//save metadata
			foreach ( $_POST['um_metadata'] as $k => $v ) {
				if ( $k == '_um_show_these_users' && trim( $_POST['um_metadata'][ $k ] ) ) {
					$v = preg_split( '/[\r\n]+/', $v, -1, PREG_SPLIT_NO_EMPTY );
				}
				if ( strstr( $k, '_um_' ) ) {
					if ( $k === '_um_is_default' ) {
						$mode = UM()->query()->get_attr( 'mode', $post_id );
						if ( ! empty( $mode ) ) {
							$posts = $wpdb->get_col(
								"SELECT post_id 
								FROM {$wpdb->postmeta} 
								WHERE meta_key = '_um_mode' AND 
									  meta_value = 'directory'"
							);
							foreach ( $posts as $p_id ) {
								delete_post_meta( $p_id, '_um_is_default' );
							}
						}
					}

					update_post_meta( $post_id, $k, $v );
				}
			}
		}
	}
}