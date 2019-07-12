<?php
namespace fmwpm\bookmarks;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\bookmarks\Init' ) ) {


	/**
	 * Class Init
	 *
	 * @package fmwpm\bookmarks
	 */
	final class Init {


		/**
		 * @var string
		 */
		private $slug = 'bookmarks';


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
			add_filter( 'fmwp_profile_tabs', array( &$this, 'profile_tab' ), 11, 1 );
			add_action( 'fmwp_topic_footer', array( &$this, 'single_topic_bookmark_button' ), 11, 2 );

			add_action( 'fmwp_reply_row_actions', array( &$this, 'reply_row_actions' ), 11, 2 );

			add_action( 'fmwp_reply_footer', array( &$this, 'reply_footer' ), 11, 2 );
			add_action( 'fmwp_topic_row_actions', array( &$this, 'topic_row_actions' ), 11, 2 );

			add_action( 'wp_ajax_fmwp_bookmark_reply', array( FMWP()->reply(), 'ajax_bookmark' ) );
			add_action( 'wp_ajax_fmwp_bookmark_topic', array( FMWP()->topic(), 'ajax_bookmark' ) );

			add_action( 'wp_ajax_fmwp_profile_bookmarked_topics', array( FMWP()->profile(), 'ajax_get_profile_bookmarked_topics' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_bookmarked_topics', array( FMWP()->profile(), 'ajax_get_profile_bookmarked_topics' ) );
			add_action( 'wp_ajax_fmwp_profile_bookmarked_replies', array( FMWP()->profile(), 'ajax_get_profile_bookmarked_replies' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_bookmarked_replies', array( FMWP()->profile(), 'ajax_get_profile_bookmarked_replies' ) );

			add_shortcode( 'fmwp_user_bookmarks', array( &$this, 'user_bookmarks' ) );
		}


		/**
		 * @param $args
		 *
		 * @return string
		 */
		function user_bookmarks( $args ) {
			global $wp_query;

			wp_enqueue_script( 'fmwp-user-bookmarks' );
			wp_enqueue_style( 'fmwp-user-bookmarks' );

			$default_args = apply_filters( 'fmwp_user_bookmarks_default_args', array(
				'user_id'   => get_current_user_id(),
				'tab'       => false,
			) );

			$args = shortcode_atts( $default_args, $args );

			$wp_query->query_vars['fmwp_user_bookmarks_args'] = $args;

			ob_start();

			FMWP()->get_template_part( 'user/bookmarks' );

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


		function profile_tab( $tabs ) {
			$tabs = FMWP()->array_insert_before( $tabs, 'edit', array( 'bookmarks' => array(
				'title' => __( 'Bookmarks', 'forumwp' ),
				'ajax'  => false,
			) ) );

			return $tabs;
		}


		function single_topic_bookmark_button( $topic, $args ) {
			ob_start(); ?>

			<span class="fmwp-topic-action fmwp-topic-bookmark <?php if ( FMWP()->topic()->in_bookmarks( $args['id'], get_current_user_id() ) ) { ?>fmwp-topic-bookmarked<?php } ?> fmwp-tip-n <?php echo FMWP()->shortcodes()->unlogged_class() ?>"
				  title="<?php if ( FMWP()->topic()->in_bookmarks( $args['id'], get_current_user_id() ) ) { esc_attr_e( 'Remove Bookmark', 'forumwp' ); } else { esc_attr_e( 'Bookmark', 'forumwp' ); } ?>"
				  data-on_title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
				  data-off_title="<?php esc_attr_e( 'Remove Bookmark', 'forumwp' ) ?>"
				  data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this topic', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bookmark"></i>
				<i class="fas fmwp-fa-bookmark"></i>
			</span>

			<?php ob_get_flush();
		}


		function reply_row_actions( $item, $actions ) {
			if ( $actions !== 'bookmark' ) {
				return;
			}

			ob_start(); ?>

			<span class="fmwp-reply-bookmark fmwp-reply-action-link <# if ( <?php echo $item; ?>.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n"
                  title="<# if ( <?php echo $item; ?>.in_bookmark ) { #><?php esc_attr_e( 'Remove Bookmark', 'forumwp' ); ?><# } else { #><?php esc_attr_e( 'Bookmark', 'forumwp' ); ?><# } #>"
                  data-on_title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
                  data-off_title="<?php esc_attr_e( 'Remove Bookmark', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bookmark"></i>
				<i class="fas fmwp-fa-bookmark"></i>
			</span>

			<?php ob_get_flush();
		}


		function reply_footer( $item ) {
			ob_start(); ?>

			<span class="fmwp-reply-bookmark fmwp-reply-action-link <# if ( <?php echo $item; ?>.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n <?php echo FMWP()->shortcodes()->unlogged_class() ?>"
                  title="<# if ( <?php echo $item; ?>.in_bookmark ) { #><?php esc_attr_e( 'Remove Bookmark', 'forumwp' ); ?><# } else { #><?php esc_attr_e( 'Bookmark', 'forumwp' ); ?><# } #>"
                  data-on_title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
                  data-off_title="<?php esc_attr_e( 'Remove Bookmark', 'forumwp' ) ?>"
				  data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this reply', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bookmark"></i>
				<i class="fas fmwp-fa-bookmark"></i>
			</span>

			<?php ob_get_flush();
		}


		function topic_row_actions( $item, $actions ) {
			if ( $actions !== 'bookmark' ) {
				return;
			}

			ob_start(); ?>

			<span class="fmwp-topic-bookmark fmwp-topic-action-link<# if ( <?php echo $item; ?>.in_bookmark ) { #> fmwp-topic-bookmarked<# } #> fmwp-tip-n"
                  title="<# if ( <?php echo $item; ?>.in_bookmark ) { #><?php esc_attr_e( 'Remove Bookmark', 'forumwp' ); ?><# } else { #><?php esc_attr_e( 'Bookmark', 'forumwp' ); ?><# } #>"
                  data-on_title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
                  data-off_title="<?php esc_attr_e( 'Remove Bookmark', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bookmark"></i>
				<i class="fas fmwp-fa-bookmark"></i>
			</span>

			<?php ob_get_flush();
		}


		function get_user_bookmarks_count( $user_id ) {
			$bookmarks = get_user_meta( $user_id, 'fmwp_bookmarks', true );
			return ! empty( $bookmarks ) ? count( $bookmarks ) : 0;
		}
	}
}