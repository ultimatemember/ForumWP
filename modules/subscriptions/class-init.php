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


		function profile_tab( $tabs ) {
			$tabs = FMWP()->array_insert_before( $tabs, 'edit', array( 'subscriptions' => array(
				'title' => __( 'Subscriptions', 'forumwp' ),
				'ajax'  => false,
			) ) );

			return $tabs;
		}


		function single_forum_subscribe_button( $forum, $args ) {
			$unlogged_class = '';
			if ( ! is_user_logged_in() ) {
				$unlogged_class = 'fmwp-login-to-action';
			}

			ob_start(); ?>

			<span class="fmwp-forum-subscribe <?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { ?>fmwp-forum-subscribed<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>" title="<?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bell"></i>
				<i class="fas fmwp-fa-bell"></i>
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
			$unlogged_class = '';
			if ( ! is_user_logged_in() ) {
				$unlogged_class = 'fmwp-login-to-action';
			}

			ob_start(); ?>

			<span class="fmwp-topic-action fmwp-topic-subscribe <?php if ( FMWP()->topic()->is_subscribed( $args['id'], get_current_user_id() ) ) { ?>fmwp-topic-subscribed<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>"
				  title="<?php if ( FMWP()->topic()->is_subscribed( $args['id'], get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>"
				  data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>"
				  data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>"
				  data-fmwp_popup_title="<?php esc_attr_e( 'Login to subscribe to this topic', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bell"></i>
				<i class="fas fmwp-fa-bell"></i>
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
				<i class="far fmwp-fa-bell"></i>
				<i class="fas fmwp-fa-bell"></i>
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
				<i class="far fmwp-fa-bell"></i>
				<i class="fas fmwp-fa-bell"></i>
			</span>

			<?php ob_get_flush();
		}
	}
}