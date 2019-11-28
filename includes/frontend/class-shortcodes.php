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
		 * @var bool
		 */
		var $reply_popup_loaded = false;


		/**
		 * @var bool
		 */
		var $topic_popup_loaded = false;


		/**
		 * @var bool
		 */
		var $forum_popup_loaded = false;


		/**
		 * @var bool
		 */
		var $login_popup_loaded = false;


		/**
		 * @var array
		 */
		var $preloader_styles = array();


		/**
		 * @var null
		 */
		var $forum_category_request = null;


		/**
		 * @var null
		 */
		var $topic_tag_request = null;


		/**
		 * Shortcodes constructor.
		 */
		function __construct() {
			add_filter( 'body_class', array( &$this, 'body_class' ), 0, 1 );

			//page shortcodes
			add_shortcode( 'fmwp_login_form', array( &$this, 'login' ) );
			add_shortcode( 'fmwp_registration_form', array( &$this, 'registration' ) );
			add_shortcode( 'fmwp_user_profile', array( &$this, 'user_profile' ) );
			add_shortcode( 'fmwp_forums', array( &$this, 'forums_list' ) );
			add_shortcode( 'fmwp_topics', array( &$this, 'topics_list' ) );

			add_shortcode( 'fmwp_forum_categories', array( &$this, 'forum_categories_list' ) );

			add_shortcode( 'fmwp_forum', array( &$this, 'forum' ) );
			add_shortcode( 'fmwp_topic', array( &$this, 'topic' ) );

			add_shortcode( 'fmwp_new_forum', array( &$this, 'forum_form' ) );


			/**
			 * Separate User Profile tabs shortcodes
			 */
			add_shortcode( 'fmwp_user_topics', array( &$this, 'user_topics' ) );
			add_shortcode( 'fmwp_user_replies', array( &$this, 'user_replies' ) );
			add_shortcode( 'fmwp_user_edit', array( &$this, 'user_edit' ) );

			//filter edit/show profile handler
			add_action( 'init', array( &$this, 'submit_form_handler' ) );

			/**
			 * Handlers for single topic/forum templates
			 */
			add_filter( 'single_template', array( &$this, 'cpt_template' ) );
			add_filter( 'request', array( &$this, 'taxonomy_template' ), 10, 1 );


			//filter login/logout URLs
			add_action( 'wp_logout', array( &$this, 'logout' ) );
			add_filter( 'logout_url', array( &$this, 'logout_url' ), 10, 2 );
			add_action( 'wp_login_failed', array( &$this, 'login_failed' ) );

			add_filter( 'authenticate', array( &$this, 'verify_username_password' ), 1, 3 );
			add_action( 'template_redirect', array( &$this, 'custom_logout_handler' ), 1 );
		}


		/**
		 * @return string
		 */
		function unlogged_class() {
			$unlogged_class = '';
			if ( ! is_user_logged_in() ) {
				$unlogged_class = 'fmwp-login-to-action';
			}

			return $unlogged_class;
		}


		/**
		 * Extend body classes
		 *
		 * @param $classes
		 *
		 * @return array
		 */
		function body_class( $classes ) {

			$preset_pages = FMWP()->config()->get( 'core_pages' );

			if ( ! count( $preset_pages ) ) {
				return $classes;
			}

			$preset_pages = array_keys( $preset_pages );
			foreach ( $preset_pages as $slug ) {
				if ( ! FMWP()->is_core_page( $slug ) ) {
					continue;
				}

				$classes[] = 'fmwp-page-' . $slug;

				if ( is_user_logged_in() ) {
					$classes[] = 'fmwp-page-loggedin';
				} else {
					$classes[] = 'fmwp-page-loggedout';
				}
			}

			return $classes;
		}


		/**
		 * Check if the Forum or Topic has custom template, or load by default page template
		 *
		 * @param string $single_template
		 *
		 * @return string
		 */
		function cpt_template( $single_template ) {
			global $post;

			if ( $post->post_type == 'fmwp_forum' || $post->post_type == 'fmwp_topic' ) {
				if ( $post->post_type == 'fmwp_forum' ) {
					$global_template = FMWP()->options()->get( 'default_forums_template' );
				} else {
					$global_template = FMWP()->options()->get( 'default_topic_template' );
				}

				$individual_template = get_post_meta( $post->ID, 'fmwp_template', true );

				if ( empty( $individual_template ) ) {
					$template = $global_template;
				} elseif ( 'fmwp_individual_default' == $individual_template ) {
					$template = '';
				} else {
					$template = $individual_template;
				}

				if ( ! empty( $template ) ) {
					$custom_template = FMWP()->get_template( $template );
					if ( file_exists( $custom_template ) ) {
						$single_template = $custom_template;
					}
				} else {
					add_filter( 'template_include', array( &$this, 'cpt_template_include' ), 10, 1 );
				}
			}

			return $single_template;
		}


		/**
		 * If it's forum or topic individual page loading by default Page template from theme
		 *
		 * @param string $template
		 *
		 * @return string
		 */
		function cpt_template_include( $template ) {
			if ( FMWP()->is_forum_page() || FMWP()->is_topic_page() ) {
				$template = get_template_directory() . DIRECTORY_SEPARATOR . 'page.php';
				$child_template = get_stylesheet_directory() . DIRECTORY_SEPARATOR . 'page.php';
				if ( file_exists( $child_template ) ) {
					$template = $child_template;
				}

				// load index.php if page isn't found
				if ( ! file_exists( $template ) ) {
					$template = get_template_directory() . DIRECTORY_SEPARATOR . 'index.php';
					$child_template = get_stylesheet_directory() . DIRECTORY_SEPARATOR . 'index.php';
					if ( file_exists( $child_template ) ) {
						$template = $child_template;
					}
				}

				if ( ! file_exists( $template ) ) {
					return $template;
				}

				add_action( 'wp_head', array( &$this, 'on_wp_head_finish' ), 99999999 );
				add_filter( 'the_content', array( &$this, 'cpt_content' ), 10, 1 );
				add_filter( 'post_class', array( &$this, 'hidden_title_class' ), 10, 3 );
			}

			return apply_filters( 'fmwp_template_include', $template );
		}


		/**
		 * Add hidden class if users need to add some custom CSS on page template to hide a header when title is hidden
		 *
		 * @param array $classes
		 * @param $class
		 * @param int $post_id
		 *
		 * @return array
		 */
		function hidden_title_class( $classes, $class, $post_id ) {
			$classes[] = 'fmwp-hidden-title';
			return $classes;
		}


		/**
		 * Clear the post title
		 */
		function on_wp_head_finish() {
			add_filter( 'the_title', array( $this, 'clear_title' ), 10, 2 );
		}


		/**
		 * Return empty title
		 * @param $title
		 * @param $post_id
		 *
		 * @return string
		 */
		function clear_title( $title, $post_id ) {
			$post = get_post( $post_id );

			if ( $post->post_type == 'fmwp_forum' || $post->post_type == 'fmwp_topic' ) {
				$title = '';
			}

			return $title;
		}


		/**
		 * Set default content of the forum and topic page
		 *
		 * @param $content
		 *
		 * @return string
		 */
		function cpt_content( $content ) {
			global $post;

			remove_filter( 'the_title', array( $this, 'clear_title' ) );

			if ( FMWP()->is_forum_page() ) {
				$content = $this->forum( array( 'id' => $post->ID, 'show_header' => 'yes' ) );
			} elseif ( FMWP()->is_topic_page() ) {
				$content = $this->topic( array( 'id' => $post->ID, 'show_header' => 'yes' ) );
			}

			return $content;
		}


		/**
		 * Replace query if load permalink of Topic Tag or Forum Category
		 *
		 * @param $query_request
		 *
		 * @return array
		 */
		function taxonomy_template( $query_request ) {
			if ( ! empty( $query_request['fmwp_forum_category'] ) ) {
				$forums_page_id = FMWP()->common()->get_preset_page_id( 'forums' );
				$forums_slug = '';
				if ( $forums_page_id ) {
					$forums_page = get_post( $forums_page_id );
					if ( ! empty( $forums_page ) && ! is_wp_error( $forums_page ) ) {
						$forums_slug = $forums_page->post_name;
					}
				}

				$this->forum_category_request = $query_request['fmwp_forum_category'];

				$query_request = array(
					'page' => '',
					'pagename' => $forums_slug,
				);

				add_filter( 'the_title', array( &$this, 'tax_title' ), 10, 2 );
				add_filter( 'the_content', array( &$this, 'tax_content' ), 10, 1 );
				add_filter( 'post_class', array( &$this, 'tax_class' ), 10, 3 );
			}


			if ( ! empty( $query_request['fmwp_topic_tag'] ) ) {
				$topics_page_id = FMWP()->common()->get_preset_page_id( 'topics' );
				$topics_slug = '';
				if ( $topics_page_id ) {
					$topics_page = get_post( $topics_page_id );
					if ( ! empty( $topics_page ) && ! is_wp_error( $topics_page ) ) {
						$topics_slug = $topics_page->post_name;
					}
				}

				$this->topic_tag_request = $query_request['fmwp_topic_tag'];

				$query_request = array(
					'page' => '',
					'pagename' => $topics_slug,
				);

				add_filter( 'the_title', array( &$this, 'tax_title' ), 10, 2 );
				add_filter( 'the_content', array( &$this, 'tax_content' ), 10, 1 );
				add_filter( 'post_class', array( &$this, 'tax_class' ), 10, 3 );
			}

			return $query_request;
		}


		/**
		 * Replace page title if load CPT terms
		 *
		 * @param $title
		 * @param $post_id
		 *
		 * @return string
		 */
		function tax_title( $title, $post_id ) {

			if ( $post_id == FMWP()->common()->get_preset_page_id( 'forums' ) || $post_id == FMWP()->common()->get_preset_page_id( 'topics' ) ) {
				if ( ! empty( $this->forum_category_request ) ) {
					$term = get_term_by( 'slug', $this->forum_category_request, 'fmwp_forum_category' );
					$title = sprintf( __( 'Forum Category: %s', 'forumwp' ), $term->name );
				} elseif ( ! empty( $this->topic_tag_request ) ) {
					$term = get_term_by( 'slug', $this->topic_tag_request, 'fmwp_topic_tag' );
					$title = sprintf( __( 'Topic Tag: %s', 'forumwp' ), $term->name );
				}
			}

			return $title;
		}


		/**
		 * Replace page content if load CPT terms
		 * @param $content
		 *
		 * @return string
		 */
		function tax_content( $content ) {
			if ( ! empty( $this->forum_category_request ) ) {
				$term = get_term_by( 'slug', $this->forum_category_request, 'fmwp_forum_category' );
				$content = '[fmwp_forums category="' . $term->term_id . '" new_forum="no" /]';
			} elseif ( ! empty( $this->topic_tag_request ) ) {
				$term = get_term_by( 'slug', $this->topic_tag_request, 'fmwp_topic_tag' );
				$content = '[fmwp_topics tag="' . $term->term_id . '" new_topic="no" /]';
			}
			return $content;
		}


		/**
		 * Replace page classes if load CPT terms
		 *
		 * @param $classes
		 * @param $class
		 * @param $post_id
		 *
		 * @return array
		 */
		function tax_class( $classes, $class, $post_id ) {
			if ( ! empty( $this->forum_category_request ) ) {
				$classes[] = 'fmwp-tax-forum-category';
			} elseif ( ! empty( $this->topic_tag_request ) ) {
				$classes[] = 'fmwp-tax-topic-tag';
			}
			return $classes;
		}


		/**
		 * Check if preloader styles already loaded
		 *
		 * @param $size
		 * @param $display
		 *
		 * @return bool
		 */
		function check_preloader_css( $size, $display ) {
			if ( ! empty( $this->preloader_styles[ $size ][ $display ] ) ) {
				return true;
			} else {
				$this->preloader_styles[ $size ][ $display ] = true;
				return false;
			}
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function forum_categories_list( $args ) {
			global $wp_query;

			$default_args = apply_filters( 'fmwp_forum_categories_list_shortcode_default_args', array(
				'search'    => 'yes',
				'order'     => 'date_desc',
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_forum_categories_list_args'] = $args;

			wp_enqueue_script( 'fmwp-forum-categories-list' );
			wp_enqueue_style( 'fmwp-forum-categories-list' );

			ob_start();

			FMWP()->get_template_part( 'archive-forum-category' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function forums_list( $args ) {
			global $wp_query;

			$default_args = apply_filters( 'fmwp_forums_list_shortcode_default_args', array(
				'search'    => 'yes',
				'new_forum' => 'no',
				'category'  => '',
				'with_sub'  => 1,
				'order'     => FMWP()->options()->get( 'default_forums_order' ),
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_forums_list_args'] = $args;

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-forums-logged' );
			} else {
				wp_enqueue_script( 'fmwp-forums-list' );
				wp_enqueue_script( 'fmwp-unlogged-user' );
			}
			wp_enqueue_style( 'fmwp-forums-list' );

			ob_start();

			FMWP()->get_template_part( 'archive-forum' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function forum( $args ) {
			global $wp_query;

			$default_args = apply_filters( 'fmwp_forum_shortcode_default_args', array(
				'id'            => '',
				'order'         => 'date_desc',
				'show_header'   => 'no'
			) );

			$args = shortcode_atts( $default_args, $args );
			if ( empty( $args['id'] ) ) {
				return '';
			}

			$wp_query->query_vars['fmwp_forum_args'] = $args;

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-forum-logged' );
			} else {
				wp_enqueue_script( 'fmwp-forum' );
				wp_enqueue_script( 'fmwp-unlogged-user' );
			}
			wp_enqueue_style( 'fmwp-forum' );

			do_action( 'fmwp_on_forum_shortcode_init' );

			if ( is_user_logged_in() && FMWP()->user()->can_create_topic( $args['id'] ) ) {
				// pre-init ajax loader styles
				FMWP()->ajax_loader_styles( 25 );

				add_action( 'wp_footer', array( &$this, 'topic_popup' ), -1 );
			} elseif ( ! is_user_logged_in() ) {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

			ob_start();

			FMWP()->get_template_part( 'forum' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 *
		 * search yes|no
		 * new_topic yes|no
		 *
		 * tag Topic Tag ID
		 *
		 * status open|pending|locked|spam|trash <- these values need to be operated via WP native Post Status
		 * type normal|pinned|announcement|global <- these values from meta
		 *
		 * order any value from sort dropdown
		 *
		 * @return string
		 */
		function topics_list( $args ) {
			global $wp_query;

			$default_forum_id = FMWP()->options()->get( 'default_forum' );
			$show_forum = ( FMWP()->options()->get( 'show_forum' ) ) ? 'yes' : 'no';

			$default_args = apply_filters( 'fmwp_topics_list_shortcode_default_args', array(
				'search'        => 'yes',
				'new_topic'     => 'yes',
				'show_forum'    => $show_forum,
				'tag'           => '',
				'status'        => '',
				'type'          => '',
				'order'         => FMWP()->options()->get( 'default_topics_order' ),
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_topics_list_args'] = $args;
			$wp_query->query_vars['fmwp_topics_list_args']['default_forum'] = $default_forum_id;

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-topics-logged' );
			} else {
				wp_enqueue_script( 'fmwp-topics-list' );
				wp_enqueue_script( 'fmwp-unlogged-user' );
			}
			wp_enqueue_style( 'fmwp-topics-list' );

			do_action( 'fmwp_on_topics_shortcode_init' );

			if ( is_user_logged_in() && $args['new_topic'] == 'yes' && ! empty( $default_forum_id ) && FMWP()->user()->can_create_topic( $default_forum_id ) ) {
				// pre-init ajax loader styles
				FMWP()->ajax_loader_styles( 25 );

				add_action( 'wp_footer', array( &$this, 'topic_popup' ), -1 );
			} elseif ( ! is_user_logged_in() ) {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

			ob_start();

			FMWP()->get_template_part( 'archive-topic' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function topic( $args ) {
			global $wp_query;

			$show_forum = ( FMWP()->options()->get( 'show_forum' ) ) ? 'yes' : 'no';
			$default_args = apply_filters( 'fmwp_topic_shortcode_default_args', array(
				'id'            => '',
				'order'         => 'date_asc',
				'show_forum'    => $show_forum,
				'show_header'   => 'no',
			) );

			$args = shortcode_atts( $default_args, $args );
			if ( empty( $args['id'] ) ) {
				return '';
			}

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-topic-logged' );
			} else {
				wp_enqueue_script( 'fmwp-topic' );
				wp_enqueue_script( 'fmwp-unlogged-user' );
			}
			wp_enqueue_style( 'fmwp-topic' );

			do_action( 'fmwp_on_topic_shortcode_init' );

			$wp_query->query_vars['fmwp_topic_args'] = $args;

			$topic = get_post( $args['id'] );
			if ( is_user_logged_in() ) {
				if ( $topic->post_status != 'fmwp_locked' && FMWP()->user()->can_reply( $topic->ID ) ) {
					// pre-init ajax loader styles
					FMWP()->ajax_loader_styles( 25 );
					add_action( 'wp_footer', array( &$this, 'reply_popup' ), -1 );
				}

				if ( FMWP()->user()->can_edit_topic( get_current_user_id(), $topic ) ) {
					// pre-init ajax loader styles
					FMWP()->ajax_loader_styles( 25 );
					add_action( 'wp_footer', array( &$this, 'topic_popup' ), -1 );
				}
			} else {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

			ob_start();

			FMWP()->get_template_part( 'topic' );

			return ob_get_clean();
		}


		/**
		 *
		 */
		function reply_popup() {
			if ( $this->reply_popup_loaded ) {
				return;
			}

			do_action( 'fmwp_on_reply_popup_loading' );

			$this->reply_popup_loaded = true;

			global $wp_query;

			wp_enqueue_script( 'fmwp-reply-popup' );
			wp_enqueue_style( 'fmwp-reply-popup' );

			$wp_query->query_vars['fmwp_reply_popup_args'] = array( 'topic_id' => get_the_ID() );

			ob_start();

			FMWP()->get_template_part( 'reply-popup' );

			ob_get_flush();
		}


		/**
		 *
		 */
		function topic_popup() {
			if ( $this->topic_popup_loaded ) {
				return;
			}

			do_action( 'fmwp_on_topic_popup_loading' );

			$this->topic_popup_loaded = true;

			wp_enqueue_script( 'fmwp-topic-popup' );
			wp_enqueue_style( 'fmwp-topic-popup' );

			ob_start();

			FMWP()->get_template_part( 'topic-popup' );

			ob_get_flush();
		}


		/**
		 *
		 */
		function forum_popup() {
			if ( $this->forum_popup_loaded ) {
				return;
			}

			$this->forum_popup_loaded = true;

			wp_enqueue_script( 'fmwp-forum-popup' );
			wp_enqueue_style( 'fmwp-forum-popup' );

			ob_start();

			FMWP()->get_template_part( 'forum-popup' );

			ob_get_flush();
		}


		/**
		 *
		 */
		function login_popup() {
			if ( $this->login_popup_loaded ) {
				return;
			}

			$this->login_popup_loaded = true;

//			wp_enqueue_script( 'fmwp-login-popup' );
			wp_enqueue_style( 'fmwp-login-popup' );

			ob_start();

			FMWP()->get_template_part( 'login-popup' );

			ob_get_flush();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function login( $args ) {
			wp_enqueue_style( 'fmwp-login' );

			if ( is_user_logged_in() ) {
				return __( 'You are already logged in', 'forumwp' );
			}

			$self_redirect = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
			$default_redirect = $self_redirect;
			$login_redirect = FMWP()->options()->get( 'login_redirect' );
			if ( ! empty( $login_redirect ) ) {
				$default_redirect = $login_redirect;
			}

			$default_args = apply_filters( 'fmwp_login_shortcode_default_args', array(
				'redirect'  => $default_redirect,
				'is_popup'  => false,
			) );

			$args = shortcode_atts( $default_args, $args );

			if ( ! empty( $args['is_popup'] ) ) {
				$redirect = $self_redirect;
			} else {
				$redirect = ! empty( $_GET['redirect_to'] ) ? urldecode( $_GET['redirect_to'] ) : $args['redirect'];
			}

			$content = '<div id="fmwp-login-form-wrapper">';

			if ( isset( $_GET['login'] ) && 'failed' === $_GET['login'] ) {
				$content .= '<span id="fmwp-login-form-notice">' . __( 'Invalid username, email address or incorrect password.', 'forumwp' ) . '</span>';
			}

			$login_args = array(
				'echo'           => false,
				'remember'       => true,
				'redirect'       => $redirect,
				'form_id'        => 'fmwp-loginform',
				'id_username'    => 'user_login',
				'id_password'    => 'user_pass',
				'id_remember'    => 'rememberme',
				'id_submit'      => 'wp-submit',
				'label_username' => __( 'Username or Email Address', 'forumwp' ),
				'label_password' => __( 'Password', 'forumwp' ),
				'label_remember' => __( 'Remember Me', 'forumwp' ),
				'label_log_in'   => __( 'Log In', 'forumwp' ),
				'value_username' => '',
				'value_remember' => false
			);

			$content .= wp_login_form( $login_args );

			$content .= '<span id="fmwp-rp-link"><a href="' . wp_lostpassword_url( get_permalink() ) . '" title="' . esc_attr( 'Forgot Password?', 'forumwp' ) . '">' . __( 'Forgot Password?', 'forumwp' ) . '</a></span><div class="clear"></div>';

			$content .= '</div>';

			return $content;
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function registration( $args ) {
			wp_enqueue_style( 'fmwp-register' );

			if ( is_user_logged_in() ) {
				return __( 'You are already logged in', 'forumwp' );
			}

			global $wp_query;

			$default_redirect = '';
			$register_redirect = FMWP()->options()->get( 'register_redirect' );
			if ( ! empty( $register_redirect ) ) {
				$default_redirect = $register_redirect;
			}

			$default_args = apply_filters( 'fmwp_registration_shortcode_default_args', array(
				'first_name'    => 'show',
				'last_name'     => 'show',
				'redirect'      => $default_redirect,
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_registration_args'] = $args;

			ob_start();

			FMWP()->get_template_part( 'registration' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function forum_form( $args ) {
			if ( ! is_user_logged_in() ) {
				return '';
			}

			/*if ( isset( $_POST['fmwp-action'] ) && 'create-forum' == $_POST['fmwp-action'] && ! empty( $_POST['fmwp-forum'] ) && wp_verify_nonce( $_POST['nonce'], 'fmwp-create-forum' ) ) {

				if ( FMWP()->user()->can_create_forum() ) {
					$request = $_POST['fmwp-forum'];

					if ( ! empty( $request['title'] ) && ! empty( $request['content'] ) ) {
						$forum_id = FMWP()->forum()->create( array(
							'title'         => $request['title'],
							'content'       => $request['content'],
							'categories'    => $request['categories'],
							'visibility'    => $request['fmwp_visibility']
						) );

						if ( ! empty( $request['subscribe'] ) ) {
							FMWP()->user()->subscribe_forum( get_current_user_id(), $forum_id );
						}
					}
				}

			}*/


			wp_enqueue_script( 'fmwp-new-forum' );
			wp_enqueue_style( 'fmwp-new-forum' );

			global $wp_query;

			$default_args = apply_filters( 'fmwp_new_forum_shortcode_default_args', array(
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_new_forum_args'] = $args;

			ob_start();

			FMWP()->get_template_part( 'new-forum' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_profile( $args ) {
			wp_enqueue_script( 'fmwp-profile' );
			wp_enqueue_style( 'fmwp-profile' );

			ob_start();

			FMWP()->get_template_part( 'profile/main' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_topics( $args ) {
			global $wp_query;

			wp_enqueue_script( 'fmwp-user-topics' );
			wp_enqueue_style( 'fmwp-user-topics' );

			$default_args = apply_filters( 'fmwp_user_topics_default_args', array(
				'user_id'   => get_current_user_id(),
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_user_topics_args'] = $args;

			ob_start();

			FMWP()->get_template_part( 'user/topics' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_replies( $args ) {
			global $wp_query;

			wp_enqueue_script( 'fmwp-user-replies' );
			wp_enqueue_style( 'fmwp-user-replies' );

			$default_args = apply_filters( 'fmwp_user_replies_default_args', array(
				'user_id'   => get_current_user_id(),
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_user_replies_args'] = $args;

			ob_start();

			FMWP()->get_template_part( 'user/replies' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_edit( $args ) {
			ob_start();

			FMWP()->get_template_part( 'profile/edit' );

			return ob_get_clean();
		}


		/**
		 * New menu
		 *
		 * @param string $element
		 * @param string $trigger
		 * @param array $items
		 */
		function dropdown_menu( $element, $trigger, $items = array() ) {
			?>

			<div class="fmwp-dropdown" data-element="<?php echo $element; ?>" data-trigger="<?php echo $trigger; ?>">
				<ul>
					<?php foreach ( $items as $k => $v ) { ?>
						<li><?php echo $v; ?></li>
					<?php } ?>
				</ul>
			</div>

			<?php
		}


		/**
		 * Handler $_POST forms to avoid headers already sent after wp_redirect function
		 */
		function submit_form_handler() {
			if ( ! empty( $_POST['fmwp-action'] ) && 'registration' === $_POST['fmwp-action'] ) {
				FMWP()->forms()->flush_errors();

				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-registration' ) ) {
					FMWP()->forms()->add_error( 'global', __( 'Security issue, Please try again', 'forumwp' ) );
				}

				if ( empty( $_POST['user_login'] ) ) {
					FMWP()->forms()->add_error( 'user_login', __( 'Login is empty', 'forumwp' ) );
				}
				$user_login = trim( $_POST['user_login'] );
				if ( username_exists( $user_login ) ) {
					FMWP()->forms()->add_error( 'user_login', __( 'A user with this username already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_email'] ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Email is empty', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Email is invalid', 'forumwp' ) );
				}
				if ( email_exists( $user_email ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'A user with this email already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_pass'] ) ) {
					FMWP()->forms()->add_error( 'user_pass', __( 'Password cannot be an empty', 'forumwp' ) );
				}
				if ( empty( $_POST['user_pass2'] ) ) {
					FMWP()->forms()->add_error( 'user_pass2', __( 'Please confirm the password', 'forumwp' ) );
				}
				$user_pass = trim( $_POST['user_pass'] );
				$user_pass2 = trim( $_POST['user_pass2'] );
				if ( $user_pass != $user_pass2 ) {
					FMWP()->forms()->add_error( 'user_pass2', __( 'Sorry, passwords do not match!', 'forumwp' ) );
				}

				if ( ! FMWP()->forms()->has_errors() ) {
					$userdata = array(
						'user_login'    => $user_login,
						'user_pass'     => $user_pass,
						'user_email'    => $user_email,
						'first_name'    => ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '',
						'last_name'     => ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '',
						'role'          => FMWP()->options()->get( 'default_role' ),
					);
					$user_id = wp_insert_user( $userdata );

					do_action( 'fmwp_user_register', $user_id );

					//login after registration
					wp_signon( array( 'user_login' => $user_login, 'user_password' => $user_pass ) );

					//redirect to profile page
					$redirect = FMWP()->user()->get_profile_link( get_current_user_id() );
					if ( ! empty( $_POST['redirect_to'] ) ) {
						$redirect = $_POST['redirect_to'];
					}

					wp_safe_redirect( $redirect );
					exit;
				}
			}


			if ( ! empty( $_POST['fmwp-action'] ) && 'edit-profile' === $_POST['fmwp-action'] ) {
				FMWP()->forms()->flush_errors();

				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-edit-profile' ) ) {
					FMWP()->forms()->add_error( 'global', __( 'Security issue, Please try again', 'forumwp' ) );
				}

				if ( empty( $_POST['user_id'] ) ) {
					FMWP()->forms()->add_error( 'global', __( 'Empty User', 'forumwp' ) );
				}

				$user_id = $_POST['user_id'];

				$previous_data = get_userdata( $user_id );

				if ( empty( $_POST['user_email'] ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Empty Email', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Invalid email', 'forumwp' ) );
				}
				if ( $previous_data->user_email != $user_email && email_exists( $user_email ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Email already exists', 'forumwp' ) );
				}

				if ( ! empty( $_POST['user_url'] ) && filter_var( $_POST['user_url'], FILTER_VALIDATE_URL ) === false ) {
					FMWP()->forms()->add_error( 'user_url', __( 'Invalid user URL', 'forumwp' ) );
				}

				if ( ! FMWP()->forms()->has_errors() ) {
					$first_name = ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '';
					$last_name = ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '';
					$display_name = $first_name . ' ' . $last_name;
					$display_name = trim( $display_name );
					$display_name = empty( $display_name ) ? $previous_data->user_login : $display_name;

					$userdata = array(
						'ID'            => $user_id,
						'user_email'    => $user_email,
						'first_name'    => $first_name,
						'last_name'     => $last_name,
						'user_url'      => ! empty( $_POST['user_url'] ) ? trim( $_POST['user_url'] ) : '',
						'display_name'  => $display_name,
					);
					wp_update_user( $userdata );

					update_user_meta( $user_id, 'description', trim( $_POST['description'] ) );

					do_action( 'fmwp_user_update_profile', $user_id );

					//redirect to profile page
					$profile_link = FMWP()->user()->get_profile_link( get_current_user_id(), 'edit' );
					wp_redirect( $profile_link );
					exit;
				}
			}


			if ( ! empty( $_POST['fmwp-action'] ) && 'create-forum' === $_POST['fmwp-action'] ) {
				FMWP()->forms()->flush_errors();

				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-create-forum' ) ) {
					FMWP()->forms()->add_error( 'global', __( 'Security issue, Please try again', 'forumwp' ) );
				}

				if ( ! FMWP()->user()->can_create_forum() ) {
					FMWP()->forms()->add_error( 'global', __( 'You do not have capability to create forums', 'forumwp' ) );
				}

				if ( empty( $_POST['fmwp-forum'] ) ) {
					FMWP()->forms()->add_error( 'global', __( 'Invalid data', 'forumwp' ) );
				}

				$request = $_POST['fmwp-forum'];

				if ( empty( $request['title'] ) ) {
					FMWP()->forms()->add_error( 'fmwp-forum[title]', __( 'Name is required', 'forumwp' ) );
				}

				if ( empty( $request['content'] ) ) {
					FMWP()->forms()->add_error( 'fmwp-forum[content]', __( 'Description is required', 'forumwp' ) );
				}

				if ( ! FMWP()->forms()->has_errors() ) {
					$forum_id = FMWP()->forum()->create( array(
						'title'         => $request['title'],
						'content'       => $request['content'],
						'categories'    => $request['categories'],
						'visibility'    => $request['fmwp_visibility']
					) );

					if ( ! empty( $request['subscribe'] ) ) {
						FMWP()->user()->subscribe_forum( get_current_user_id(), $forum_id );
					}

					wp_redirect( add_query_arg( array( 'fmwp-forum-created' => true ), FMWP()->rewrite()->get_current_url() ) );
					exit;
				}
			}
		}


		/**
		 * Change logout URL
		 */
		public function logout() {
			$logout_link = add_query_arg( array( 'logout' => 'success' ), FMWP()->common()->get_preset_page_link( 'login' ) );
			wp_redirect( $logout_link );
			exit();
		}


		/**
		 * Change logout URL
		 *
		 * @param $logout_url
		 * @param $redirect
		 *
		 * @return string
		 */
		public function logout_url( $logout_url, $redirect ) {

			$args = array( 'action' => 'logout' );
			if ( ! empty( $redirect ) ) {
				$args['redirect_to'] = urlencode( $redirect );
			}

			$logout_url = add_query_arg( $args, FMWP()->common()->get_preset_page_link( 'login' ) );
			$logout_url = wp_nonce_url( $logout_url, 'log-out' );

			return $logout_url;
		}


		/**
		 * Verifies username and password. Redirects visitor
		 * to the login page with login empty status if
		 * eather username or password is empty.
		 *
		 * @param mixed $user
		 * @param string $username
		 * @param string $password
		 *
		 * @return \WP_Error
		 */
		public function verify_username_password( $user, $username, $password ) {
			if ( isset( $_SERVER['HTTP_REFERER'] ) ) {
				$postid = url_to_postid( $_SERVER['HTTP_REFERER'] );

				if ( ! empty( $postid ) && $postid == FMWP()->common()->get_preset_page_id( 'login' ) ) {
					if ( $user === null && ( $username == "" || $password == "" ) ) {
						return new \WP_Error( 'authentication_failed', __( '<strong>ERROR</strong>: Invalid username, email address or incorrect password.' ) );
					}
				}
			}

			return $user;
		}


		/**
		 * Redirects visitor to the login page with login
		 * failed status.
		 *
		 * @return void
		 */
		public function login_failed() {
			if ( isset( $_SERVER['HTTP_REFERER'] ) ) {
				$postid = url_to_postid( $_SERVER['HTTP_REFERER'] );

				if ( ! empty( $postid ) && $postid == FMWP()->common()->get_preset_page_id( 'login' ) ) {
					$logout_link = add_query_arg( array( 'login' => 'failed' ), FMWP()->common()->get_preset_page_link( 'login' ) );
					exit( wp_redirect( $logout_link ) );
				}
			}
		}


		/**
		 *
		 */
		function custom_logout_handler() {
			if ( FMWP()->is_core_page( 'login' ) ) {
				if ( is_user_logged_in() && isset( $_GET['action'] ) && 'logout' == $_GET['action'] ) {
					check_admin_referer( 'log-out' );

					$user = wp_get_current_user();

					wp_logout();

					if ( ! empty( $_REQUEST['redirect_to'] ) ) {
						$redirect_to = $requested_redirect_to = $_REQUEST['redirect_to'];
					} else {
						$redirect_to           = 'wp-login.php?loggedout=true';
						$requested_redirect_to = '';
					}

					/**
					 * Filters the log out redirect URL.
					 *
					 * @since 4.2.0
					 *
					 * @param string  $redirect_to           The redirect destination URL.
					 * @param string  $requested_redirect_to The requested redirect destination URL passed as a parameter.
					 * @param WP_User $user                  The WP_User object for the user that's logging out.
					 */
					$redirect_to = apply_filters( 'logout_redirect', $redirect_to, $requested_redirect_to, $user );
					wp_safe_redirect( $redirect_to );
					exit();
				}
			}
		}
	}
}