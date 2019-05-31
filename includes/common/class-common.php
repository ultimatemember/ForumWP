<?php
namespace fmwp\common;


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Common' ) ) {


	/**
	 * Class Common
	 * @package fmwp\common
	 */
	class Common {


		/**
		 * Common constructor.
		 */
		function __construct() {
			//run hook for extensions init
			add_action( 'plugins_loaded', array( &$this, 'core_loaded' ), -19 );


			add_action( 'init',  array( &$this, 'create_post_types' ), 1 );
			add_action( 'init',  array( &$this, 'register_post_statuses' ), 2 );

			add_action( 'template_redirect', array( &$this, 'remove_wpautop' ), 9999 );

			add_action( 'admin_bar_menu', array( &$this, 'toolbar_links' ), 999, 1 );
			add_action( 'admin_bar_menu', array( &$this, 'new_cpt_links' ), 999, 1 );


			//use other hook for create topic/reply via AJAX
			//add_action( 'wp_insert_post', array( &$this, 'auto_notifications' ), 10, 3 );


			add_action( 'fmwp_reply_create_completed', array( &$this, 'topic_subscribers' ), 10, 3 );
//			add_action( 'fmwp_reply_edit_completed', array( &$this, 'topic_subscribers' ), 10, 3 );

			add_action( 'fmwp_topic_create_completed', array( &$this, 'forum_subscribers' ), 10, 3 );
//			add_action( 'fmwp_topic_edit_completed', array( &$this, 'forum_subscribers' ), 10, 3 );

			add_action( 'fmwp_reply_create_completed', array( &$this, 'mention_notification' ), 10, 1 );
			add_action( 'fmwp_reply_edit_completed', array( &$this, 'mention_notification' ), 10, 1 );
			add_action( 'fmwp_topic_create_completed', array( &$this, 'mention_notification' ), 10, 1 );
			add_action( 'fmwp_topic_edit_completed', array( &$this, 'mention_notification' ), 10, 1 );
			add_action( 'fmwp_forum_create_completed', array( &$this, 'mention_notification' ), 10, 1 );
			add_action( 'fmwp_forum_edit_completed', array( &$this, 'mention_notification' ), 10, 1 );
		}


		/**
		 * @param array $mce_buttons
		 * @param int $editor_id
		 *
		 * @return array
		 */
		function filter_mce_buttons( $mce_buttons, $editor_id ) {
			$mce_buttons = array_diff( $mce_buttons, array( 'alignright', 'alignleft', 'aligncenter', 'wp_adv', 'wp_more', 'fullscreen' ) );

			$mce_buttons = apply_filters( 'gform_rich_text_editor_buttons', $mce_buttons, $editor_id, $this );
			return $mce_buttons;
		}


		/**
		 * @param string $post_type
		 */
		function render_editor( $post_type ) {
			add_filter( 'mce_buttons', array( $this, 'filter_mce_buttons' ), 10, 2 );

			add_action( 'after_wp_tiny_mce', function( $settings ) use ( $post_type ) {
				if ( isset( $settings['fmwp' . $post_type . 'content']['plugins'] ) && false !== strpos( $settings['fmwp' . $post_type . 'content']['plugins'], 'wplink' ) ) {
					echo '<style>
						#link-selector > .howto, #link-selector > #search-panel { display:none; }
					</style>';
				}
			} );

			$editor_settings = apply_filters( 'fmwp_content_editor_options', array(
				'textarea_name' => 'fmwp-' . $post_type . '[content]',
				'wpautop'       => true,
				'editor_height' => 145,
				'media_buttons' => false,
				'quicktags'     => false,
				'tinymce'       => array(
					'init_instance_callback' => "function (editor) {
													editor.on( 'keyup paste mouseover', function (e) {
													var content = editor.getContent( { format: 'text' } ).trim();
													var textarea = jQuery( '#' + editor.id ); 
													textarea.val( content ).trigger( 'keyup' ).trigger( 'paste' ).trigger( 'mouseover' );
												});}"
				),
			) );

			wp_editor( '', 'fmwp' . $post_type . 'content', $editor_settings );

			remove_filter( 'mce_buttons', array( $this, 'filter_mce_buttons' ), 10 );
		}


		/**
		 * @param $post_id
		 */
		function topic_subscribers( $post_id ) {
			$post = get_post( $post_id );

			$send = apply_filters( 'fmwp_send_new_reply_email', true, $post_id, $post );
			if ( $send ) {
				$author = get_userdata( $post->post_author );

				$topic_id = FMWP()->reply()->get_topic_id( $post_id );
				$topic = get_post( $topic_id );

				$forum_id = FMWP()->topic()->get_forum_id( $topic_id );
				$forum = get_post( $forum_id );

				$topic_subscribers = FMWP()->topic()->get_subscribers( $topic_id );
				$forum_subscribers = FMWP()->forum()->get_subscribers( $forum_id );

				$subscribers = array_merge( $topic_subscribers, $forum_subscribers );
				$subscribers = array_unique( $subscribers );

				if ( ! empty( $subscribers ) ) {
					foreach ( $subscribers as $user_id ) {
						$userdata = get_userdata( $user_id );

						$args = array(
							'reply_author_name' => FMWP()->user()->display_name( $author ),
							'reply_author_url'  => FMWP()->user()->get_profile_link( $author->ID ),
							'reply_content'     => $post->post_content,
							'reply_url'         => get_permalink( $post_id ),
							'topic_title'       => $topic->post_title,
							'forum_name'        => $forum->post_title,
							'forum_url'         => get_permalink( $forum_id ),
							'topic_url'         => get_permalink( $topic_id ),
							'login_url'         => $this->get_preset_page_link( 'login' ),
						);
						FMWP()->mail()->send( $userdata->user_email, 'new_reply', $args );
					}
				}
			}
		}


		/**
		 * @param $post_id
		 */
		function forum_subscribers( $post_id ) {
			$post = get_post( $post_id );

			$send = apply_filters( 'fmwp_send_new_reply_email', true, $post_id, $post );
			if ( $send ) {
				$author = get_userdata( $post->post_author );

				$forum_id = FMWP()->topic()->get_forum_id( $post_id );
				$forum = get_post( $forum_id );

				$subscribers = FMWP()->forum()->get_subscribers( $forum_id );
				if ( ! empty( $subscribers ) ) {
					foreach ( $subscribers as $user_id ) {
						$userdata = get_userdata( $user_id );

						$args = array(
							'topic_author_name' => FMWP()->user()->display_name( $author ),
							'topic_author_url'  => FMWP()->user()->get_profile_link( $author->ID ),
							'topic_content'     => $post->post_content,
							'topic_url'         => get_permalink( $post_id ),
							'topic_title'       => $post->post_title,
							'forum_name'        => $forum->post_title,
							'forum_url'         => get_permalink( $forum_id ),
							'login_url'         => $this->get_preset_page_link( 'login' ),
						);
						FMWP()->mail()->send( $userdata->user_email, 'new_topic', $args );
					}
				}
			}
		}


		/**
		 * @param int $post_id
		 */
		function mention_notification( $post_id ) {
			$post = get_post( $post_id );

			$topic_id = FMWP()->reply()->get_topic_id( $post_id );
			$topic = get_post( $topic_id );

			$users = get_post_meta( $post_id, 'fmwp_mentions', true );

			if ( ! empty( $users ) ) {
				foreach ( $users as $user_id ) {
					$userdata = get_userdata( $user_id );

					$send = apply_filters( 'fmwp_send_mention_email', true, $post_id, $post );
					if ( $send ) {
						FMWP()->mail()->send( $userdata->user_email, 'mention', array(
							'topic_url'     => get_permalink( $topic_id ),
							'topic_title'   => $topic->post_title,
							'reply_content' => $post->post_content,
							'login_url'     => $this->get_preset_page_link( 'login' ),
						) );
					}
				}
			}
		}


		/**
		 * @param int $post_ID
		 * @param \WP_Post $post
		 * @param $update
		 */
		function auto_notifications( $post_ID, $post, $update ) {
			if ( ! $update ) {
				if ( $post->post_type == 'fmwp_topic' ) {

					$send = apply_filters( 'fmwp_send_new_topic_email', true, $post_ID, $post );
					if ( $send ) {
						$author = get_userdata( $post->post_author );

						$forum_id = FMWP()->topic()->get_forum_id( $post_ID );
						$forum = get_post( $forum_id );

						$args = array(
							'topic_author_name' => FMWP()->user()->display_name( $author ),
							'topic_author_url'  => FMWP()->user()->get_profile_link( $author->ID ),
							'topic_content'     => $post->post_content,
							'topic_url'         => get_permalink( $post_ID ),
							'topic_title'       => $post->post_title,
							'forum_name'        => $forum->post_title,
							'forum_url'         => get_permalink( $forum_id ),
							'login_url'         => $this->get_preset_page_link( 'login' ),
						);
						FMWP()->mail()->send( 'nsinelnikov.work@gmail.com', 'new_topic', $args );
					}

				} elseif ( $post->post_type == 'fmwp_reply' ) {

					$send = apply_filters( 'fmwp_send_new_reply_email', true, $post_ID, $post );
					if ( $send ) {
						$author = get_userdata( $post->post_author );

						$topic_id = FMWP()->reply()->get_topic_id( $post_ID );
						$topic = get_post( $topic_id );

						$forum_id = FMWP()->topic()->get_forum_id( $topic_id );
						$forum = get_post( $forum_id );

						$args = array(
							'reply_author_name' => FMWP()->user()->display_name( $author ),
							'reply_author_url'  => FMWP()->user()->get_profile_link( $author->ID ),
							'reply_content'     => $post->post_content,
							'reply_url'         => get_permalink( $post_ID ),
							'topic_title'       => $topic->post_title,
							'forum_name'        => $forum->post_title,
							'forum_url'         => get_permalink( $forum_id ),
							'topic_url'         => get_permalink( $topic_id ),
							'login_url'         => $this->get_preset_page_link( 'login' ),
						);
						FMWP()->mail()->send( 'nsinelnikov.work@gmail.com', 'new_reply', $args );
					}

				}
			}


			if ( in_array( $post->post_type, array( 'fmwp_forum', 'fmwp_topic', 'fmwp_reply' ) ) ) {

				$send = apply_filters( 'fmwp_send_mention_email', true, $post_ID, $post );
				if ( $send ) {
					FMWP()->mail()->send( 'nsinelnikov.work@gmail.com', 'mention' );
				}

			}
		}


		/**
		 * @param \WP_Admin_Bar $wp_admin_bar
		 */
		function new_cpt_links( $wp_admin_bar ) {
			if ( ! is_user_logged_in() ) {
				return;
			}

			if ( ! current_user_can( 'manage_fmwp_forums' ) ) {
				return;
			}

			$wp_admin_bar->add_menu(
				array(
					'parent'    => 'new-content',
					'id'        => 'new-fmwp_forum',
					'title'     => __( 'Forum', 'forumwp' ),
					'href'      => add_query_arg( array( 'post_type' => 'fmwp_forum' ), admin_url( 'post-new.php' ) ),
				)
			);

			$wp_admin_bar->add_menu(
				array(
					'parent'    => 'new-content',
					'id'        => 'new-fmwp_topic',
					'title'     => __( 'Topic', 'forumwp' ),
					'href'      => add_query_arg( array( 'post_type' => 'fmwp_topic' ), admin_url( 'post-new.php' ) ),
				)
			);
		}


		/**
		 * @param \WP_Admin_Bar $wp_admin_bar
		 */
		function toolbar_links( $wp_admin_bar ) {
			if ( ! is_user_logged_in() ) {
				return;
			}

			if ( ! is_singular( array( 'fmwp_forum', 'fmwp_topic' ) ) ) {
				return;
			}


			if ( ! current_user_can( 'manage_fmwp_forums' ) ) {
				return;
			}

			$args = array();

			if ( is_singular( 'fmwp_forum' ) ) {

				$args = array(
					'id'        => 'fmwp_edit_forum',
					'title'     => '<span class="ab-icon"></span>' . __( 'Edit Forum', 'forumwp' ),
					'href'      => get_edit_post_link(),
					'meta'      => array(
						'class' => 'fmwp-child-toolbar'
					)
				);

			} elseif ( is_singular( 'fmwp_topic' ) ) {

				$args = array(
					'id'        => 'fmwp_edit_topic',
					'title'     => '<span class="ab-icon"></span>' . __( 'Edit Topic', 'forumwp' ),
					'href'      => get_edit_post_link(),
					'meta'      => array(
						'class' => 'fmwp-child-toolbar'
					)
				);

			}

			$wp_admin_bar->add_node( $args );
		}


		/**
		 * Remove wpautop filter for post content if it's UM core page
		 */
		function remove_wpautop() {
			if ( FMWP()->rewrite()->is_core_page( 'profile' ) ) {
				remove_filter( 'the_content', 'wpautop' );
			}
		}


		/**
		 * Loaded core hook for external integrations
		 */
		function core_loaded() {
			do_action( 'fmwp_core_loaded' );

			FMWP()->addons();
		}


		/**
		 * Create CPT & Taxonomies
		 */
		function create_post_types() {
			$cpt = FMWP()->get_cpt();
			foreach ( $cpt as $post_type => $args ) {
				register_post_type( $post_type, $args );
			}

			$taxonomies = FMWP()->get_taxonomies();
			foreach ( $taxonomies as $key => $taxonomy ) {
				register_taxonomy( $key, $taxonomy['post_types'], $taxonomy['tax_args'] );
			}
		}


		function register_post_statuses() {
			$order_statuses = FMWP()->get_post_statuses();

			foreach ( $order_statuses as $order_status => $values ) {
				register_post_status( $order_status, $values );
			}
		}


		/**
		 * @param string $slug
		 *
		 * @return int
		 */
		function get_preset_page_id( $slug ) {
			$page_id = FMWP()->options()->get( $slug . '_page' );

			return (int) $page_id;
		}


		/**
		 * @param $slug
		 *
		 * @return false|string
		 */
		function get_preset_page_link( $slug ) {
			$page_id = $this->get_preset_page_id( $slug );
			return get_permalink( $page_id );
		}


		/**
		 * @param $type
		 *
		 * @return int
		 */
		function get_type_order( $type ) {
			if ( ! in_array( $type, array_keys( FMWP()->topic()->types ) ) ) {
				return 0;
			}

			return FMWP()->topic()->types[ $type ]['order'];
		}
	}
}