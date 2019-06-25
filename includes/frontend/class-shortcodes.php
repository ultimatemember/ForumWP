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
		 * Shortcodes constructor.
		 */
		function __construct() {
			add_filter( 'body_class', array( &$this, 'body_class' ), 0, 1 );

			add_shortcode( 'fmwp_forum_categories', array( &$this, 'forum_categories_list' ) );

			add_shortcode( 'fmwp_forums', array( &$this, 'forums_list' ) );
			add_shortcode( 'fmwp_forum', array( &$this, 'forum' ) );
			add_shortcode( 'fmwp_topics', array( &$this, 'topics_list' ) );
			add_shortcode( 'fmwp_topic', array( &$this, 'topic' ) );

			add_shortcode( 'fmwp_login_form', array( &$this, 'login' ) );
			add_shortcode( 'fmwp_registration_form', array( &$this, 'registration' ) );

			add_shortcode( 'fmwp_topic_form', array( &$this, 'topic_form' ) );
			add_shortcode( 'fmwp_new_forum', array( &$this, 'forum_form' ) );

			add_shortcode( 'fmwp_user_profile', array( &$this, 'user_profile' ) );
			add_shortcode( 'fmwp_user_topics', array( &$this, 'user_topics' ) );
			add_shortcode( 'fmwp_user_bookmarks', array( &$this, 'user_bookmarks' ) );
			add_shortcode( 'fmwp_user_likes', array( &$this, 'user_likes' ) );
			add_shortcode( 'fmwp_user_replies', array( &$this, 'user_replies' ) );
			add_shortcode( 'fmwp_user_info', array( &$this, 'user_info' ) );
			add_shortcode( 'fmwp_user_edit', array( &$this, 'user_edit' ) );

			add_filter( 'single_template', array( &$this, 'cpt_template' ) );
			add_filter( 'taxonomy_template', array( &$this, 'cpt_tax_template' ) );


			//filter edit/show profile handler
			add_action( 'init', array( &$this, 'submit_form_handler' ) );


			//filter login/logout URLs
			add_action( 'wp_logout', array( &$this, 'logout' ) );
			add_filter( 'logout_url', array( &$this, 'logout_url' ), 10, 2 );
			add_action( 'wp_login_failed', array( &$this, 'login_failed' ) );

			add_filter( 'authenticate', array( &$this, 'verify_username_password' ), 1, 3 );
			add_filter( 'login_redirect', array( &$this, 'after_login_redirect' ), 10, 3 );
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
		 * @param string $single_template
		 *
		 * @return string
		 */
		function cpt_template( $single_template ) {
			global $post;

			if ( $post->post_type == 'fmwp_forum' ) {
				$single_template = FMWP()->get_template( 'single-forum' );
			} elseif ( $post->post_type == 'fmwp_topic' ) {
				$single_template = FMWP()->get_template( 'single-topic' );
			}

			return $single_template;
		}


		/**
		 * @param string $tax_template
		 *
		 * @return string
		 */
		function cpt_tax_template( $tax_template ) {
			if ( is_tax( 'fmwp_forum_category' ) ) {
				$tax_template = FMWP()->templates_path . 'taxonomy-fmwp_forum_category.php';
			} elseif ( is_tax( 'fmwp_topic_tag' ) ) {
				$tax_template = FMWP()->templates_path . 'taxonomy-fmwp_topic_tag.php';
			}

			return $tax_template;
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

			add_action( 'wp_footer', array( &$this, 'forum_popup' ), -1 );

			if ( ! is_user_logged_in() ) {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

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
				'order'     => 'date_desc',
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_forums_list_args'] = $args;

			add_action( 'wp_footer', array( &$this, 'forum_popup' ), -1 );

			if ( ! is_user_logged_in() ) {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-forums-logged' );
			} else {
				wp_enqueue_script( 'fmwp-forums-unlogged' );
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
				'id'    => '',
				'order' => 'date_desc',
			) );

			$args = shortcode_atts( $default_args, $args );
			if ( empty( $args['id'] ) ) {
				return '';
			}

			$wp_query->query_vars['fmwp_forum_args'] = $args;

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-forum-logged' );
			} else {
				wp_enqueue_script( 'fmwp-forum-unlogged' );
			}
			wp_enqueue_style( 'fmwp-forum' );

			add_action( 'wp_footer', array( &$this, 'topic_popup' ), -1 );

			if ( ! is_user_logged_in() ) {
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

			$show_forum = ( FMWP()->options()->get( 'show_forum' ) ) ? 'yes' : 'no';

			$default_args = apply_filters( 'fmwp_topics_list_shortcode_default_args', array(
				'search'        => 'yes',
				'new_topic'     => 'yes',
				'show_forum'    => $show_forum,
				'tag'           => '',
				'status'        => '',
				'type'          => '',
				'order'         => 'date_desc',
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_topics_list_args'] = $args;

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-topics-logged' );
			} else {
				wp_enqueue_script( 'fmwp-topics-unlogged' );
			}
			wp_enqueue_style( 'fmwp-topics-list' );

			add_action( 'wp_footer', array( &$this, 'topic_popup' ), -1 );

			if ( ! is_user_logged_in() ) {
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
				'show_forum'    => $show_forum
			) );

			$args = shortcode_atts( $default_args, $args );
			if ( empty( $args['id'] ) ) {
				return '';
			}

			/*function generateRandomString($length = 10) {
				$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
				$charactersLength = strlen($characters);
				$randomString = '';
				for ($i = 0; $i < $length; $i++) {
					$randomString .= $characters[rand(0, $charactersLength - 1)];
				}
				return $randomString;
			}

			$replies = array();
			$parent = array();
			for ( $i = 0; $i < 100; $i++ ) {
				$par = $parent[ rand( 0, count( $parent ) ) ];
				$id = FMWP()->reply()->create( array(
					'forum_id'      => 148,
					'topic_id'      => 168,
					'content'       => generateRandomString( rand( 10, 100 ) ),
					'post_parent'   => $par,
					'author_id'     => rand( 1, 4 ),
				) );
				$replies[] = $id;

				if ( $par == 0 ) {
					$parent[] = $id;
				}
			}*/

			if ( is_user_logged_in() ) {
				wp_enqueue_script( 'fmwp-topic-logged' );
			} else {
				wp_enqueue_script( 'fmwp-topic-unlogged' );
			}
			wp_enqueue_style( 'fmwp-topic' );

			do_action( 'fmwp_on_topic_shortcode_init' );

			$wp_query->query_vars['fmwp_topic_args'] = $args;

			$topic = get_post( $args['id'] );
			if ( $topic->post_status != 'fmwp_locked' ) {
				add_action( 'wp_footer', array( &$this, 'reply_popup' ), -1 );
			}

			add_action( 'wp_footer', array( &$this, 'topic_popup' ), -1 );

			if ( ! is_user_logged_in() ) {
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

			$this->reply_popup_loaded = true;

			wp_enqueue_script( 'fmwp-reply-popup' );
			wp_enqueue_style( 'fmwp-reply-popup' );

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
			$redirect = ! empty( $_GET['redirect_to'] ) ? urldecode( $_GET['redirect_to'] ) : $self_redirect;

			$content = '<div id="fmwp-login-form-wrapper">';

			if ( isset( $_GET['login'] ) && 'failed' === $_GET['login'] ) {
				$content .= '<span id="fmwp-login-form-notice">' . __( 'Invalid username, email address or incorrect password.', 'forumwp' ) . '</span>';
			}

			$args = array(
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

			$content .= wp_login_form( $args );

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

			$default_args = apply_filters( 'fmwp_registration_shortcode_default_args', array(
				'first_name'    => 'show',
				'last_name'     => 'show',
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
		function topic_form( $args ) {
			return '';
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
			ob_start();

			FMWP()->get_template_part( 'profile/edit' );

			return ob_get_clean();
		}


		/**
		 * New menu
		 *
		 * @param string $position
		 * @param string $element
		 * @param string $trigger
		 * @param array $items
		 */
		function dropdown_menu( $element, $trigger, $items ) {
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
					FMWP()->forms()->add_error( 'user_login', __( 'The user with such username is already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_email'] ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Email is empty', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'Email is invalid', 'forumwp' ) );
				}
				if ( email_exists( $user_email ) ) {
					FMWP()->forms()->add_error( 'user_email', __( 'The user with such email is already exists', 'forumwp' ) );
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
					FMWP()->forms()->add_error( 'user_pass2', __( 'Sorry, Passwords are not matched!', 'forumwp' ) );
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
					$profile_link = FMWP()->user()->get_profile_link( get_current_user_id() );
					wp_redirect( $profile_link );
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

				if ( filter_var( $_POST['user_url'], FILTER_VALIDATE_URL ) === false ) {
					FMWP()->forms()->add_error( 'user_url', __( 'Invalid user URL', 'forumwp' ) );
				}

				if ( ! FMWP()->forms()->has_errors() ) {
					$userdata = array(
						'ID'            => $user_id,
						'user_email'    => $user_email,
						'first_name'    => ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '',
						'last_name'     => ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '',
						'user_url'      => ! empty( $_POST['user_url'] ) ? trim( $_POST['user_url'] ) : '',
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
					FMWP()->forms()->add_error( 'global', __( 'You haven\'t capabilities to create forums', 'forumwp' ) );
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
		 * @param $redirect_to
		 * @param $requested_redirect_to
		 * @param $user
		 *
		 * @return string
		 */
		function after_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
			if ( is_wp_error( $user ) ) {
				return $redirect_to;
			} else {
				if ( user_can( $user, 'administrator' ) || user_can( $user, 'fmwp_moderator' ) ) {
					return get_admin_url();
				} else {
					return FMWP()->user()->get_profile_link( $user->ID );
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