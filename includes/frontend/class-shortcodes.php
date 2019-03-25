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
		 * @var string
		 */
		var $templates_path;


		/**
		 * @var string
		 */
		var $theme_templates;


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
			add_action( 'init', array( $this, 'init_template_path' ), 1 );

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

			add_filter( 'single_template', array( &$this, 'cpt_template' ) );
			add_filter( 'taxonomy_template', array( &$this, 'cpt_tax_template' ) );
		}


		/**
		 * @param string $single_template
		 *
		 * @return string
		 */
		function cpt_template( $single_template ) {
			global $post;

			if ( $post->post_type == 'fmwp_forum' ) {
				$single_template = $this->templates_path . 'single-forum.php';
			} elseif ( $post->post_type == 'fmwp_topic' ) {
				$single_template = $this->templates_path . 'single-topic.php';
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
				$tax_template = $this->templates_path . 'taxonomy-fmwp_forum_category.php';
			} elseif ( is_tax( 'fmwp_topic_tag' ) ) {
				$tax_template = $this->templates_path . 'taxonomy-fmwp_topic_tag.php';
			}

			return $tax_template;
		}


		/**
		 * Init variables for getting templates
		 */
		function init_template_path() {
			$this->templates_path = fmwp_path . 'templates' . DIRECTORY_SEPARATOR;
			$this->theme_templates = get_stylesheet_directory() . DIRECTORY_SEPARATOR . 'forumwp' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR;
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
		function forums_list( $args ) {
			global $wp_query;

			$default_args = apply_filters( 'fmwp_forums_list_shortcode_default_args', array(
				'search'    => 'yes',
				'new_forum' => 'yes',
				'category'  => '',
				'order'     => 'date_desc',
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_forums_list_args'] = $args;

			add_action( 'wp_footer', array( &$this, 'forum_popup' ), -1 );

			if ( ! is_user_logged_in() ) {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

			wp_enqueue_script( 'fmwp-forums-list' );
			wp_enqueue_style( 'fmwp-forums-list' );

			ob_start();

			$this->get_template_part( 'archive-forum' );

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

			$this->get_template_part( 'forum' );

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

			$default_args = apply_filters( 'fmwp_topics_list_shortcode_default_args', array(
				'search'    => 'yes',
				'new_topic' => 'yes',
				'tag'       => '',
				'status'    => '',
				'type'      => '',
				'order'     => 'date_desc',
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_topics_list_args'] = $args;

			wp_enqueue_script( 'fmwp-topics-list' );
			wp_enqueue_style( 'fmwp-topics-list' );

			ob_start();

			$this->get_template_part( 'archive-topic' );

			return ob_get_clean();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function topic( $args ) {
			global $wp_query;

			$default_args = apply_filters( 'fmwp_topic_shortcode_default_args', array(
				'id'    => '',
				'order' => 'date_desc',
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


			$wp_query->query_vars['fmwp_topic_args'] = $args;

			$topic = get_post( $args['id'] );
			if ( $topic->post_status != 'fmwp_locked' ) {
				add_action( 'wp_footer', array( &$this, 'reply_popup' ), -1 );
			}

			if ( ! is_user_logged_in() ) {
				add_action( 'wp_footer', array( &$this, 'login_popup' ), -1 );
			}

			ob_start();

			$this->get_template_part( 'topic' );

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

			$this->get_template_part( 'reply-popup' );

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

			$this->get_template_part( 'topic-popup' );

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

			$this->get_template_part( 'forum-popup' );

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

			$this->get_template_part( 'login-popup' );

			ob_get_flush();
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function login( $args ) {
			if ( is_user_logged_in() ) {
				return __( 'You are already logged in', 'forumwp' );
			}

			$self_redirect = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
			$redirect = ! empty( $_GET['redirect_to'] ) ? urldecode( $_GET['redirect_to'] ) : $self_redirect;

			$args = array(
				'echo'           => false,
				'remember'       => true,
				'redirect'       => $redirect,
				'form_id'        => 'loginform',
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

			$content = wp_login_form( $args );

			$content .= '<span><a href="' . wp_lostpassword_url( get_permalink() ) . '" title="' . esc_attr( 'Forgot Password?', 'forumwp' ) . '">' . __( 'Forgot Password?', 'forumwp' ) . '</a></span><div class="clear"></div>';

			return $content;
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function registration( $args ) {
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

			if ( ! empty( $_POST['fmwp-action'] ) && 'registration' === $_POST['fmwp-action'] ) {
				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-registration' ) ) {
					wp_die( __( 'Security Issue', 'forumwp' ) );
				}

				if ( empty( $_POST['user_login'] ) ) {
					wp_die( __( 'Empty Login', 'forumwp' ) );
				}
				$user_login = trim( $_POST['user_login'] );
				if ( username_exists( $user_login ) ) {
					wp_die( __( 'User already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_email'] ) ) {
					wp_die( __( 'Empty Email', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					wp_die( __( 'Invalid email', 'forumwp' ) );
				}
				if ( email_exists( $user_email ) ) {
					wp_die( __( 'Email already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_pass'] ) || empty( $_POST['user_pass2'] ) ) {
					wp_die( __( 'Empty Password', 'forumwp' ) );
				}
				$user_pass = trim( $_POST['user_pass'] );
				$user_pass2 = trim( $_POST['user_pass2'] );
				if ( $user_pass != $user_pass2 ) {
					wp_die( __( 'Sorry, Passwords are not matched!', 'forumwp' ) );
				}

				$userdata = array(
					'user_login'    => $user_login,
					'user_pass'     => $user_pass,
					'user_email'    => $user_email,
					'first_name'    => ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '',
					'last_name'     => ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '',
					'role'          => FMWP()->options()->get( 'default_role' ),
				);
				$user_id = wp_insert_user( $userdata );

				/**
				 * FMPW hook
				 *
				 * @hooktype action
				 * @title fmwp_user_register
				 * @description After complete FMWP user registration.
				 * @input_vars
				 * [{"var":"$user_id","type":"int","desc":"User ID"}]
				 * @change_log
				 * ["Since: 2.0"]
				 * @usage add_action( 'fmwp_user_register', 'function_name', 10, 2 );
				 * @example
				 * <?php
				 * add_action( 'fmwp_user_register', 'my_user_register', 10, 2 );
				 * function my_user_register( $user_id, $args ) {
				 *     // your code here
				 * }
				 * ?>
				 */
				do_action( 'fmwp_user_register', $user_id, $args );
			}

			ob_start();

			$this->get_template_part( 'registration' );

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
		function user_profile( $args ) {
			/*if ( ! is_user_logged_in() ) {
				return __( 'Please login first to see your profile', 'forumwp' );
			}*/

			if ( ! empty( $_POST['fmwp-action'] ) && 'edit-profile' === $_POST['fmwp-action'] ) {
				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-edit-profile' ) ) {
					wp_die( __( 'Security Issue', 'forumwp' ) );
				}

				if ( empty( $_POST['user_id'] ) ) {
					wp_die( __( 'Empty User', 'forumwp' ) );
				}

				$user_id = $_POST['user_id'];

				$previous_data = get_userdata( $user_id );

				if ( empty( $_POST['user_email'] ) ) {
					wp_die( __( 'Empty Email', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					wp_die( __( 'Invalid email', 'forumwp' ) );
				}
				if ( $previous_data->user_email != $user_email && email_exists( $user_email ) ) {
					wp_die( __( 'Email already exists', 'forumwp' ) );
				}

				if ( filter_var( $_POST['user_url'], FILTER_VALIDATE_URL ) === false ) {
					wp_die( __( 'Invalid user URL', 'forumwp' ) );
				}

				$userdata = array(
					'ID'            => $user_id,
					'user_email'    => $user_email,
					'first_name'    => ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '',
					'last_name'     => ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '',
					'user_url'      => ! empty( $_POST['user_url'] ) ? trim( $_POST['user_url'] ) : '',
				);
				wp_update_user( $userdata );

				update_user_meta( $user_id, 'description', trim( $_POST['description'] ) );

				do_action( 'fmwp_user_update_profile', $user_id, $args );
			}

			wp_enqueue_script( 'fmwp-profile' );
			wp_enqueue_style( 'fmwp-profile' );

			ob_start();

			$this->get_template_part( 'profile/main' );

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

			$this->get_template_part( 'profile/edit' );

			return ob_get_clean();
		}



		/**
		 * Get template path
		 *
		 * @param $slug
		 * @return string
		 */
		function get_template( $slug ) {
			$file_list = $this->templates_path . "{$slug}.php";
			$theme_file = $this->theme_templates . "{$slug}.php";

			if ( file_exists( $theme_file ) ) {
				$file_list = $theme_file;
			}

			return $file_list;
		}


		/**
		 * Load template
		 *
		 * @param $slug
		 * @param $args
		 */
		function get_template_part( $slug ) {
			$template = $this->get_template( $slug );

			load_template( $template, false );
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
	}
}