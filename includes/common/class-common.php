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
			add_action( 'plugins_loaded', [ &$this, 'on_plugins_loaded' ], -19 );

			// loading modules when forumwp is loaded
			add_action( 'forumwp_loaded', [ FMWP()->modules(), 'load_modules' ], 1 );

			add_action( 'init', [ $this, 'init' ], 0 );

			add_action( 'admin_bar_menu', [ &$this, 'toolbar_links' ], 999, 1 );
			add_action( 'admin_bar_menu', [ &$this, 'new_cpt_links' ], 999, 1 );

			add_action( 'fmwp_reply_create_completed', [ &$this, 'mention_notification' ], 10, 1 );
			add_action( 'fmwp_reply_edit_completed', [ &$this, 'mention_notification' ], 10, 1 );
			add_action( 'fmwp_topic_create_completed', [ &$this, 'mention_notification' ], 10, 1 );
			add_action( 'fmwp_topic_edit_completed', [ &$this, 'mention_notification' ], 10, 1 );

			add_action( 'fmwp_forum_create_completed', [ &$this, 'mention_notification' ], 10, 1 );

			add_filter( 'insert_user_meta', [ &$this, 'update_user_permalink' ], 10, 3 );

			add_action( 'delete_post', [ &$this, 'delete_sub_posts' ], 10, 2 );
		}


		function delete_sub_posts( $post_id, $post ) {
			if ( $post->post_type == 'fmwp_forum' ) {

				$topic_ids = get_posts( [
					'post_type'         => 'fmwp_topic',
					'posts_per_page'    => -1,
					'post_status'       => [ 'any', 'trash' ],
					'meta_query'        => [
						[
							'key'   => 'fmwp_forum',
							'value' => $post_id,
						],
					],
					'fields'            => 'ids',
				] );

				if ( ! empty( $topic_ids ) ) {
					foreach ( $topic_ids as $topic_id ) {
						wp_delete_post( $topic_id, true );
					}
				}
			} elseif ( $post->post_type == 'fmwp_topic' ) {
				$forum_id = FMWP()->common()->topic()->get_forum_id( $post->ID );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

				$replies_ids = get_posts( [
					'post_type'         => 'fmwp_reply',
					'posts_per_page'    => -1,
					'post_status'       => [ 'any', 'trash' ],
					'meta_query'        => [
						'topic' => [
							'key'      => 'fmwp_topic',
							'value'    => $post->ID,
						],
					],
					'fields'            => 'ids',
				] );


				if ( ! empty( $replies_ids ) ) {
					foreach ( $replies_ids as $reply_id ) {
						wp_delete_post( $reply_id, true );
					}
				}
			} elseif ( $post->post_type == 'fmwp_reply' ) {
				$topic_id = get_post_meta( $post->ID, 'fmwp_topic', true );

				update_post_meta( $topic_id, 'fmwp_last_update', time() );
				$forum_id = FMWP()->common()->topic()->get_forum_id( $topic_id );
				update_post_meta( $forum_id, 'fmwp_last_update', time() );

				$sub_delete = FMWP()->options()->get( 'reply_delete' );
				if ( $sub_delete === 'sub_delete' ) {
					$child_replies = get_posts( [
						'post_parent'       => $post->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => [ 'any', 'trash' ],
						'fields'            => 'ids',
					] );

					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $sub_id ) {
							wp_delete_post( $sub_id, true );
						}
					}
				} elseif ( $sub_delete === 'change_level' ) {
					$request = [
						'post_parent'       => $post->ID,
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => [ 'any', 'trash' ],
						'fields'            => 'ids',
					];
					$child_replies = get_posts( $request );

					if ( ! empty( $child_replies ) ) {
						foreach ( $child_replies as $sub_id ) {
							wp_update_post( [
								'ID'            => $sub_id,
								'post_parent'   => $post->post_parent,
							] );
						}
					}
				}
			}

			return;
		}


		/**
		 * Create classes' instances where __construct isn't empty for hooks init
		 *
		 * @used-by \FMWP::includes()
		 */
		function includes() {
			$this->login();
			$this->rewrite();
			$this->forum();
			$this->topic();
			$this->reply();
		}


		/**
		 * Loaded core hook for external integrations
		 */
		function on_plugins_loaded() {
			do_action( 'forumwp_loaded' );
		}


		/**
		 *
		 * @uses Common::set_variables()
		 * @uses Common::localize()
		 */
		function init() {
			do_action( 'before_forumwp_init' );

			$this->set_variables();
			$this->localize();

			$this->create_post_types();
			$this->register_post_statuses();

			do_action( 'forumwp_init' );
		}


		/**
		 * @used-by Common::init()
		 */
		function set_variables() {
			if ( get_option( 'permalink_structure' ) ) {
				FMWP()->is_permalinks = true;
			}

			$this->mail()->paths = apply_filters( 'fmwp_email_templates_extends', [] );

			FMWP()->templates_path = fmwp_path . 'templates' . DIRECTORY_SEPARATOR;
			FMWP()->theme_templates = get_stylesheet_directory() . DIRECTORY_SEPARATOR . 'forumwp' . DIRECTORY_SEPARATOR;
		}


		/**
		 * Loading FMWP textdomain, 'forumwp' by default
		 *
		 * @used-by Common::init()
		 */
		function localize() {
			$language_locale = ( get_locale() != '' ) ? get_locale() : 'en_US';

			$language_locale = apply_filters( 'fmwp_language_locale', $language_locale );

			$language_domain = apply_filters( 'fmwp_language_textdomain', 'forumwp' );

			$language_file = WP_LANG_DIR . DIRECTORY_SEPARATOR . 'plugins' . DIRECTORY_SEPARATOR . $language_domain . '-' . $language_locale . '.mo';

			$language_file = apply_filters( 'fmwp_language_file', $language_file );

			load_textdomain( $language_domain, $language_file );
		}


		/**
		 * @since 2.0
		 *
		 * @return Login
		 */
		function login() {
			if ( empty( FMWP()->classes['fmwp\common\login'] ) ) {
				FMWP()->classes['fmwp\common\login'] = new Login();
			}

			return FMWP()->classes['fmwp\common\login'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Rewrite
		 */
		function rewrite() {
			if ( empty( FMWP()->classes['fmwp\common\rewrite'] ) ) {
				FMWP()->classes['fmwp\common\rewrite'] = new Rewrite();
			}

			return FMWP()->classes['fmwp\common\rewrite'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Mail
		 */
		function mail() {
			if ( empty( FMWP()->classes['fmwp\common\mail'] ) ) {
				FMWP()->classes['fmwp\common\mail'] = new Mail();
			}

			return FMWP()->classes['fmwp\common\mail'];
		}


		/**
		 * @since 1.1
		 *
		 * @return Filesystem
		 */
		function filesystem() {
			if ( empty( FMWP()->classes['fmwp\common\filesystem'] ) ) {
				FMWP()->classes['fmwp\common\filesystem'] = new Filesystem();
			}
			return FMWP()->classes['fmwp\common\filesystem'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Options
		 */
		function options() {
			if ( empty( FMWP()->classes['fmwp\common\options'] ) ) {
				FMWP()->classes['fmwp\common\options'] = new Options();
			}
			return FMWP()->classes['fmwp\common\options'];
		}


		/**
		 * @param array $meta
		 * @param \WP_User $user
		 * @param bool $update
		 *
		 * @return mixed
		 */
		function update_user_permalink( $meta, $user, $update ) {
			$meta['fmwp_permalink'] = FMWP()->user()->get_unique_permalink( $user );
			return $meta;
		}


		/**
		 * @param array $mce_buttons
		 * @param int $editor_id
		 *
		 * @return array
		 */
		function filter_mce_buttons( $mce_buttons, $editor_id ) {
			$mce_buttons = array_diff( $mce_buttons, [ 'alignright', 'alignleft', 'aligncenter', 'wp_adv', 'wp_more', 'fullscreen', 'formatselect', 'spellchecker' ] );
			$mce_buttons = apply_filters( 'fmwp_rich_text_editor_buttons', $mce_buttons, $editor_id, $this );

			return $mce_buttons;
		}


		/**
		 * @param string $post_type
		 * @param string $content
		 */
		function render_editor( $post_type, $content = '' ) {
			add_filter( 'mce_buttons', [ $this, 'filter_mce_buttons' ], 10, 2 );

			add_action( 'after_wp_tiny_mce', function( $settings ) use ( $post_type ) {
				if ( isset( $settings['fmwp' . $post_type . 'content']['plugins'] ) && false !== strpos( $settings['fmwp' . $post_type . 'content']['plugins'], 'wplink' ) ) {
					echo '<style>
						#link-selector > .howto, #link-selector > #search-panel { display:none; }
					</style>';
				}
			} );

			$editor_settings = apply_filters( 'fmwp_content_editor_options', [
				'textarea_name' => 'fmwp-' . $post_type . '[content]',
				'wpautop'       => true,
				'editor_height' => 145,
				'media_buttons' => false,
				'quicktags'     => false,
				'tinymce'       => [
					'init_instance_callback' => "function (editor) {
													editor.on( 'keyup paste mouseover', function (e) {
													var content = editor.getContent( { format: 'html' } ).trim();
													var textarea = jQuery( '#' + editor.id ); 
													textarea.val( content ).trigger( 'keyup' ).trigger( 'keypress' ).trigger( 'keydown' ).trigger( 'change' ).trigger( 'paste' ).trigger( 'mouseover' );
												});}"
				],
			] );

			wp_editor( $content, 'fmwp' . $post_type . 'content', $editor_settings );

			remove_filter( 'mce_buttons', [ $this, 'filter_mce_buttons' ], 10 );
		}


		/**
		 * @param int $post_id
		 */
		function mention_notification( $post_id ) {
			$post = get_post( $post_id );

			if ( $post->post_type == 'fmwp_reply' ) {
				$topic_id = FMWP()->common()->reply()->get_topic_id( $post_id );
				$topic = get_post( $topic_id );
			} elseif ( $post->post_type == 'fmwp_topic' ) {
				$topic_id = $post_id;
				$topic = $post;
			}

			$author = get_userdata( $post->post_author );
			$users = get_post_meta( $post_id, 'fmwp_mentions', true );

			$users = apply_filters( 'fmwp_notify_mentioned_users_list', $users, $post );

			if ( ! empty( $users ) ) {
				foreach ( $users as $user_id ) {
					$userdata = get_userdata( $user_id );

					$send = true;

					if ( $post->post_type == 'fmwp_reply' ) {
						$topic_id = FMWP()->common()->reply()->get_topic_id( $post_id );
						$topic = get_post( $topic_id );

						$send = FMWP()->user()->can_view_reply( $user_id, $post_id );

					} elseif ( $post->post_type == 'fmwp_topic' ) {
						$topic_id = $post_id;
						$topic = $post;

						$forum_id = FMWP()->common()->topic()->get_forum_id( $topic_id );
						$forum = get_post( $forum_id );

						if ( $forum->post_status !== 'publish' ) {
							$send = false;
							if ( user_can( $user_id, 'manage_fmwp_forums_all' ) ) {
								if ( $forum->post_status == 'pending' || $forum->post_status == 'private' ) {
									$send = true;
								}
							}
						}

						if ( $send ) {
							if ( $post->post_status !== 'publish' ) {
								$send = false;
								if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {
									if ( $post->post_status == 'pending' || $post->post_status == 'private' ) {
										$send = true;
									}
								}
							}
						}

					} elseif ( $post->post_type == 'fmwp_forum' ) {
						if ( $post->post_status !== 'publish' ) {
							$send = false;
							if ( user_can( $user_id, 'manage_fmwp_forums_all' ) ) {
								if ( $post->post_status == 'pending' || $post->post_status == 'private' ) {
									$send = true;
								}
							}
						}
					}

					$send = apply_filters( 'fmwp_send_mention_email', $send, $post_id, $post );
					if ( $send ) {
						FMWP()->common()->mail()->send( $userdata->user_email, 'mention', [
							'topic_url'     => get_permalink( $topic_id ),
							'topic_title'   => $topic->post_title,
							'post_content'  => $post->post_content,
							'login_url'     => $this->get_preset_page_link( 'login' ),
							'site_name'     => get_bloginfo( 'name' ),
							'site_url'      => get_bloginfo( 'url' ),
							'author_name'   => FMWP()->user()->display_name( $author ),
							'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
						] );
					}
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

			if ( current_user_can( 'create_fmwp_forums' ) ) {
				$wp_admin_bar->add_menu( [
					'parent'    => 'new-content',
					'id'        => 'new-fmwp_forum',
					'title'     => __( 'Forum', 'forumwp' ),
					'href'      => add_query_arg( [ 'post_type' => 'fmwp_forum' ], admin_url( 'post-new.php' ) ),
				] );
			}

			if ( current_user_can( 'create_fmwp_topics' ) ) {
				$wp_admin_bar->add_menu( [
					'parent'    => 'new-content',
					'id'        => 'new-fmwp_topic',
					'title'     => __( 'Topic', 'forumwp' ),
					'href'      => add_query_arg( [ 'post_type' => 'fmwp_topic' ], admin_url( 'post-new.php' ) ),
				] );
			}
		}


		/**
		 * @param \WP_Admin_Bar $wp_admin_bar
		 */
		function toolbar_links( $wp_admin_bar ) {
			global $post;

			if ( ! is_user_logged_in() ) {
				return;
			}

			if ( ! is_singular( [ 'fmwp_forum', 'fmwp_topic' ] ) ) {
				return;
			}

			$args = [];

			if ( is_singular( 'fmwp_forum' ) ) {

				if ( current_user_can( 'edit_post', $post->ID ) ) {

					$args = [
						'id'    => 'fmwp_edit_forum',
						'title' => '<span class="ab-icon"></span>' . __( 'Edit Forum', 'forumwp' ),
						'href'  => get_edit_post_link(),
						'meta'  => [
							'class' => 'fmwp-child-toolbar',
						],
					];
				}

			} elseif ( is_singular( 'fmwp_topic' ) ) {

				if ( current_user_can( 'edit_post', $post->ID ) ) {
					$args = [
						'id'    => 'fmwp_edit_topic',
						'title' => '<span class="ab-icon"></span>' . __( 'Edit Topic', 'forumwp' ),
						'href'  => get_edit_post_link(),
						'meta'  => [
							'class' => 'fmwp-child-toolbar',
						],
					];
				}

			}

			$wp_admin_bar->add_node( $args );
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
			if ( ! in_array( $type, array_keys( FMWP()->common()->topic()->types ) ) ) {
				return 0;
			}

			return FMWP()->common()->topic()->types[ $type ]['order'];
		}



		/**
		 * @since 1.0
		 *
		 * @return Forum_Category
		 */
		function forum_category() {
			if ( empty( FMWP()->classes['fmwp\common\forum_category'] ) ) {
				FMWP()->classes['fmwp\common\forum_category'] = new Forum_Category();
			}

			return FMWP()->classes['fmwp\common\forum_category'];
		}


		/**
		 * @since 2.0
		 *
		 * @return Post
		 */
		function post() {
			if ( empty( FMWP()->classes['fmwp\common\post'] ) ) {
				FMWP()->classes['fmwp\common\post'] = new Post();
			}

			return FMWP()->classes['fmwp\common\post'];
		}


		/**
		 * @since 2.0
		 *
		 * @return Forum
		 */
		function forum() {
			if ( empty( FMWP()->classes['fmwp\common\forum'] ) ) {
				FMWP()->classes['fmwp\common\forum'] = new Forum();
			}

			return FMWP()->classes['fmwp\common\forum'];
		}


		/**
		 * @since 2.0
		 *
		 * @return Topic
		 */
		function topic() {
			if ( empty( FMWP()->classes['fmwp\common\topic'] ) ) {
				FMWP()->classes['fmwp\common\topic'] = new Topic();
			}

			return FMWP()->classes['fmwp\common\topic'];
		}


		/**
		 * @since 2.0
		 *
		 * @return Reply
		 */
		function reply() {
			if ( empty( FMWP()->classes['fmwp\common\reply'] ) ) {
				FMWP()->classes['fmwp\common\reply'] = new Reply();
			}

			return FMWP()->classes['fmwp\common\reply'];
		}
	}
}