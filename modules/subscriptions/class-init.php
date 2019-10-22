<?php
namespace fmwpm\subscriptions;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\subscriptions\Init' ) ) {


	/**
	 * Class Init
	 *
	 * @package fmwpm\subscriptions
	 */
	final class Init {


		/**
		 * @var string
		 */
		private $slug = 'subscriptions';


		/**
		 * @var
		 */
		private static $instance;


		/**
		 * @return Init
		 */
		static public function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}


		/**
		 * Init constructor.
		 */
		function __construct() {
			add_filter( 'fmwp_settings_defaults', array( &$this, 'default_settings' ), 10, 1 );
			add_filter( 'fmwp_email_notifications', array( &$this, 'email_notifications' ), 10, 1 );
			add_filter( 'fmwp_profile_tabs', array( &$this, 'profile_tab' ), 12, 1 );

			add_action( 'fmwp_single_forum_after_first_nav_line', array( &$this, 'single_forum_subscribe_button' ), 10, 2 );
			add_action( 'fmwp_new_forum_before_submit_button', array( &$this, 'new_forum_notify_checkbox' ), 10, 1 );
			add_action( 'fmwp_topic_footer', array( &$this, 'single_topic_subscribe_button' ), 12, 2 );

			add_action( 'fmwp_forum_row_actions', array( &$this, 'forum_row_actions' ), 10, 2 );
			add_action( 'fmwp_topic_row_actions', array( &$this, 'topic_row_actions' ), 12, 2 );



			add_action( 'wp_ajax_fmwp_subscribe_forum', array( FMWP()->forum(), 'ajax_subscribe' ) );

			add_action( 'wp_ajax_fmwp_profile_subscribed_forums', array( FMWP()->profile(), 'ajax_get_profile_subscribed_forums' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_subscribed_forums', array( FMWP()->profile(), 'ajax_get_profile_subscribed_forums' ) );
			add_action( 'wp_ajax_fmwp_profile_subscribed_topics', array( FMWP()->profile(), 'ajax_get_profile_subscribed_topics' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_subscribed_topics', array( FMWP()->profile(), 'ajax_get_profile_subscribed_topics' ) );
			add_action( 'wp_ajax_fmwp_subscribe_topic', array( FMWP()->topic(), 'ajax_subscribe' ) );

			add_action( 'fmwp_reply_create_completed', array( &$this, 'topic_subscribers' ), 10, 1 );
			add_action( 'fmwp_topic_create_completed', array( &$this, 'forum_subscribers' ), 10, 1 );

			//integration with Post Moderation module
			add_action( 'fmwp_post_approved', array( &$this, 'after_post_approved' ), 10, 1 );

			add_shortcode( 'fmwp_user_subscriptions', array( &$this, 'user_subscriptions' ) );
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_subscriptions( $args ) {
			global $wp_query;

			wp_enqueue_script( 'fmwp-user-subscriptions' );
			wp_enqueue_style( 'fmwp-user-subscriptions' );

			$default_args = apply_filters( 'fmwp_user_subscriptions_default_args', array(
				'user_id'   => get_current_user_id(),
				'tab'       => false,
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_user_subscriptions_args'] = $args;

			ob_start();

			FMWP()->get_template_part( 'user/subscriptions' );

			return ob_get_clean();
		}


		/**
		 * @param $defaults
		 *
		 * @return array
		 */
		function default_settings( $defaults ) {
			$defaults = array_merge( $defaults, FMWP()->modules()->install( $this->slug )->settings_defaults );
			return $defaults;
		}


		/**
		 * @param $defaults
		 *
		 * @return array
		 */
		function email_notifications( $emails ) {
			$emails = array_merge( $emails, array(
				'new_topic' => array(
					'key'               => 'new_topic',
					'title'             => __( 'New Topic', 'forumwp' ),
					'description'       => __( 'Whether to send the user an email when new topic was created', 'forumwp' ),
					'recipient'         => 'user',
					'default_active'    => true,
				),
				'new_reply' => array(
					'key'               => 'new_reply',
					'title'             => __( 'New Reply', 'forumwp' ),
					'description'       => __( 'Whether to send the user an email when new reply was posted', 'forumwp' ),
					'recipient'         => 'user',
					'default_active'    => true
				),
			) );

			return $emails;
		}


		function profile_tab( $tabs ) {
			$tabs = FMWP()->array_insert_before( $tabs, 'edit', array( 'subscriptions' => array(
				'title' => __( 'Subscriptions', 'forumwp' ),
				'ajax'  => false,
			) ) );

			return $tabs;
		}


		function single_forum_subscribe_button( $forum, $args ) {
			ob_start(); ?>

			<span class="fmwp-forum-subscribe <?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { ?>fmwp-forum-subscribed<?php } ?> fmwp-tip-n <?php echo FMWP()->shortcodes()->unlogged_class() ?>" title="<?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fa-bell"></i>
				<i class="fas fa-bell"></i>
			</span>

			<?php ob_get_flush();
		}


		function new_forum_notify_checkbox( $request ) {
			$subscribe = ! empty( $request['subscribe'] ) ? true : false;

			ob_start(); ?>

			<label for="fmwp-forum-subscribe">
				<?php _e( 'Notify me', 'forumwp' ) ?>&nbsp;<input type="checkbox" id="fmwp-forum-subscribe" name="fmwp-forum[subscribe]" value="1" <?php checked( $subscribe ) ?> />
			</label>

			<?php ob_get_flush();
		}


		function single_topic_subscribe_button( $topic, $args ) {
			ob_start(); ?>

			<span class="fmwp-topic-action fmwp-topic-subscribe <?php if ( FMWP()->topic()->is_subscribed( $args['id'], get_current_user_id() ) ) { ?>fmwp-topic-subscribed<?php } ?> fmwp-tip-n <?php echo FMWP()->shortcodes()->unlogged_class() ?>"
				  title="<?php if ( FMWP()->topic()->is_subscribed( $args['id'], get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>"
				  data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>"
				  data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>"
				  data-fmwp_popup_title="<?php esc_attr_e( 'Login to subscribe to this topic', 'forumwp' ) ?>">
				<i class="far fa-bell"></i>
				<i class="fas fa-bell"></i>
			</span>

			<?php ob_get_flush();
		}


		function forum_row_actions( $item, $actions ) {
			if ( $actions !== 'subscription' ) {
				return;
			}

			ob_start(); ?>

			<span class="fmwp-forum-action-link fmwp-forum-subscribe<# if ( <?php echo $item; ?>.is_subscribed ) { #> fmwp-forum-subscribed<# } #> fmwp-tip-n"
				  title="<# if ( <?php echo $item; ?>.is_subscribed ) { #><?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?><# } else { #><?php esc_attr_e( 'Turn on notifications', 'forumwp' ); ?><# } #>"
				  data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>"
				  data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fa-bell"></i>
				<i class="fas fa-bell"></i>
			</span>

			<?php ob_get_flush();
		}


		function topic_row_actions( $item, $actions ) {
			if ( $actions !== 'subscription' ) {
				return;
			}

			ob_start(); ?>

			<span class="fmwp-topic-action-link fmwp-topic-subscribe<# if ( <?php echo $item; ?>.is_subscribed ) { #> fmwp-topic-subscribed<# } #> fmwp-tip-n"
				  title="<# if ( <?php echo $item; ?>.is_subscribed ) { #><?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?><# } else { #><?php esc_attr_e( 'Turn on notifications', 'forumwp' ); ?><# } #>"
				  data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>"
				  data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fa-bell"></i>
				<i class="fas fa-bell"></i>
			</span>

			<?php ob_get_flush();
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
				$subscribers = array_diff( $subscribers, array( $post->post_author ) );

				if ( ! empty( $subscribers ) ) {
					foreach ( $subscribers as $user_id ) {
						$userdata = get_userdata( $user_id );

						$args = array(
							'author_name' => FMWP()->user()->display_name( $author ),
							'author_url'  => FMWP()->user()->get_profile_link( $author->ID ),
							'reply_content'     => $post->post_content,
							'reply_url'         => FMWP()->reply()->get_link( $post_id ),
							'topic_title'       => $topic->post_title,
							'forum_name'        => $forum->post_title,
							'forum_url'         => get_permalink( $forum_id ),
							'topic_url'         => get_permalink( $topic_id ),
							'login_url'         => FMWP()->common()->get_preset_page_link( 'login' ),
							'site_name'         => get_bloginfo( 'name' ),
							'site_url'          => get_bloginfo( 'url' ),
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

			$send = apply_filters( 'fmwp_send_new_topic_email', true, $post_id, $post );
			if ( $send ) {
				$author = get_userdata( $post->post_author );

				$forum_id = FMWP()->topic()->get_forum_id( $post_id );
				$forum = get_post( $forum_id );

				$subscribers = FMWP()->forum()->get_subscribers( $forum_id );
				$subscribers = array_diff( $subscribers, array( $post->post_author ) );

				if ( ! empty( $subscribers ) ) {
					foreach ( $subscribers as $user_id ) {
						$userdata = get_userdata( $user_id );

						$args = array(
							'author_name'   => FMWP()->user()->display_name( $author ),
							'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
							'topic_content' => $post->post_content,
							'topic_url'     => get_permalink( $post_id ),
							'topic_title'   => $post->post_title,
							'forum_name'    => $forum->post_title,
							'forum_url'     => get_permalink( $forum_id ),
							'login_url'     => FMWP()->common()->get_preset_page_link( 'login' ),
							'site_name'     => get_bloginfo( 'name' ),
							'site_url'      => get_bloginfo( 'url' ),
						);
						FMWP()->mail()->send( $userdata->user_email, 'new_topic', $args );
					}
				}
			}
		}


		/**
         * Send after post was approved
         * 
		 * @param $post
		 */
		function after_post_approved( $post ) {
			if ( $post->post_type == 'fmwp_topic' ) {
				$this->forum_subscribers( $post->ID );
			} elseif ( $post->post_type == 'fmwp_reply' ) {
				$this->topic_subscribers( $post->ID );
			}
        }


		/**
		 * @param $user_id
		 *
		 * @return int
		 */
		function get_user_subscriptions_count( $user_id ) {
			$subscribed_topics = FMWP()->user()->subscription_topics( $user_id );
			$subscribed_forums = FMWP()->user()->subscription_forums( $user_id );

			return count( $subscribed_topics ) + count( $subscribed_forums );
        }
	}
}