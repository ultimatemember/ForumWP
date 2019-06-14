<?php
namespace fmwpm\likes;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\likes\Init' ) ) {


	/**
	 * Class Init
	 *
	 * @package fmwpm\likes
	 */
	final class Init {


		/**
		 * @var string
		 */
		private $slug = 'likes';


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
			add_filter( 'fmwp_profile_tabs', array( &$this, 'profile_tab' ), 10, 1 );

			add_filter( 'fmwp_topic_stats', array( &$this, 'topic_stats' ), 10, 1 );
			add_action( 'fmwp_topic_footer', array( &$this, 'single_topic_like_button' ), 10, 2 );

			add_action( 'fmwp_reply_row_actions', array( &$this, 'reply_row_actions' ), 10, 2 );
			add_action( 'fmwp_reply_footer', array( &$this, 'reply_footer' ), 10, 1 );

			add_action( 'fmwp_topic_row_actions', array( &$this, 'topic_row_actions' ), 10, 2 );

			add_action( 'fmwp_topic_row_stats', array( &$this, 'topic_row_stats' ), 10, 1 );
			add_filter( 'fmwp_topics_header_columns', array( &$this, 'topics_header_columns' ), 10, 1 );
			add_filter( 'fmwp_topics_header_classes', array( &$this, 'topics_header_classes' ), 10, 1 );
			add_filter( 'fmwp_topics_wrapper_classes', array( &$this, 'topics_wrapper_classes' ), 10, 1 );

			add_action( 'wp_ajax_fmwp_like_reply', array( FMWP()->reply(), 'ajax_like' ) );
			add_action( 'wp_ajax_fmwp_like_topic', array( FMWP()->topic(), 'ajax_like' ) );

			add_action( 'wp_ajax_fmwp_profile_liked_topics', array( FMWP()->profile(), 'ajax_get_profile_liked_topics' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_liked_topics', array( FMWP()->profile(), 'ajax_get_profile_liked_topics' ) );
			add_action( 'wp_ajax_fmwp_profile_liked_replies', array( FMWP()->profile(), 'ajax_get_profile_liked_replies' ) );
			add_action( 'wp_ajax_nopriv_fmwp_profile_liked_replies', array( FMWP()->profile(), 'ajax_get_profile_liked_replies' ) );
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
			$tabs = FMWP()->array_insert_before( $tabs, 'edit', array( 'likes' => array(
				'title' => __( 'Likes', 'forumwp' ),
				'ajax'  => false,
			) ) );

			return $tabs;
		}


		function topic_stats( $args ) {
			ob_start(); ?>

			<span class="fmwp-topic-stats">
				<?php $likes = FMWP()->topic()->get_statistics( $args['id'], 'likes' );
				printf( _n( '<span id="fmwp-likes-total">%s</span> like', '<span id="fmwp-likes-total">%s</span> likes', $likes, 'forumwp' ), $likes ); ?>
			</span>

			<?php ob_get_flush();
		}


		function single_topic_like_button( $topic, $args ) {
			$unlogged_class = '';
			if ( ! is_user_logged_in() ) {
				$unlogged_class = 'fmwp-login-to-action';
			}

			$likes = FMWP()->topic()->get_likes( $args['id'] );
			$likes_count = count( $likes );

			ob_start(); ?>

			<span class="fmwp-topic-likes-wrapper">
				<span class="fmwp-topic-likes-counter"><?php echo $likes_count ?></span>
				<span class="fmwp-topic-like fmwp-topic-action <?php if ( FMWP()->topic()->is_liked( $args['id'], get_current_user_id() ) ) { ?>fmwp-topic-liked<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>"
					  title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
					  data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this topic', 'forumwp' ) ?>">
					<i class="fas fmwp-fa-heart"></i>
					<i class="far fmwp-fa-heart"></i>
				</span>
			</span>

			<?php ob_get_flush();
		}


		function reply_row_actions( $item, $actions ) {
			if ( $actions !== 'like' ) {
				return;
			}

			ob_start(); ?>

			<span class="fmwp-reply-like fmwp-reply-action-link <# if ( <?php echo $item; ?>.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n"
				  title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
				<i class="fas fmwp-fa-heart"></i>
				<i class="far fmwp-fa-heart"></i>
			</span>

			<?php ob_get_flush();
		}


		function reply_footer( $item ) {
			$unlogged_class = '';
			if ( ! is_user_logged_in() ) {
				$unlogged_class = 'fmwp-login-to-action';
			}

			ob_start(); ?>

			<span class="fmwp-reply-likes-wrapper">
				<span class="fmwp-reply-likes-counter">{{{<?php echo $item; ?>.likes}}}</span>
				<span class="fmwp-reply-like fmwp-reply-action-link <# if ( <?php echo $item; ?>.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
					  title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
					  data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this reply', 'forumwp' ) ?>">
					<i class="fas fmwp-fa-heart"></i>
					<i class="far fmwp-fa-heart"></i>
				</span>
			</span>

			<?php ob_get_flush();
		}


		function topic_row_actions( $item, $actions ) {
			if ( $actions !== 'like' ) {
				return;
			}

			ob_start(); ?>

			<span class="fmwp-topic-like fmwp-topic-action-link<# if ( <?php echo $item; ?>.liked ) { #> fmwp-topic-liked<# } #> fmwp-tip-n"
				  title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
				<i class="fas fmwp-fa-heart"></i>
				<i class="far fmwp-fa-heart"></i>
			</span>

			<?php ob_get_flush();
		}


		function topic_row_stats( $item ) {
			ob_start(); ?>

			<div class="fmwp-topic-likes" title="{{{<?php echo $item; ?>.likes}}} <?php esc_attr_e( 'people like this', 'forumwp' ) ?>">
                <span class="fmwp-responsive fmwp-ui-xs">{{{<?php echo $item; ?>.likes}}} <?php esc_attr_e( 'likes', 'forumwp' ) ?></span>
                <span class="fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl">{{{<?php echo $item; ?>.likes}}}</span>
			</div>

			<?php ob_get_flush();
		}


		function topics_header_columns( $columns ) {
			$columns = FMWP()->array_insert_before( $columns, 'views', array( 'likes' => __( 'Likes', 'forumwp' ) ) );
			return $columns;
		}


		function topics_header_classes( $classes ) {
			$classes .= ' fmwp-likes-enabled';
			return $classes;
		}


		function topics_wrapper_classes( $classes ) {
			$classes .= ' fmwp-likes-enabled';
			return $classes;
		}
	}
}