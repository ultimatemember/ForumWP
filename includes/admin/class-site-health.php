<?php
namespace fmwp\admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'fmwp\admin\Site_Health' ) ) {

	/**
	 * Class Site_Health
	 *
	 * @package fmwp\admin
	 */
	class Site_Health {

		/**
		 * Site_Health constructor.
		 */
		public function __construct() {
			add_filter( 'debug_information', array( $this, 'debug_information' ), 20, 1 );
		}

		/**
		 * Debug information handler for returning information about ForumWP plugin settings.
		 *
		 * This function retrieves various settings related to the ForumWP plugin and formats them into an array structure.
		 *
		 * @param array $info The existing debug information array.
		 *
		 * @return array Updated debug information array with ForumWP settings added.
		 * @since 2.1.5
		 */
		public function debug_information( $info ) {
			$labels = array(
				'yes'     => __( 'Yes', 'forumwp' ),
				'no'      => __( 'No', 'forumwp' ),
				'nolimit' => __( 'No limit', 'forumwp' ),
				'none'    => __( 'None', 'forumwp' ),
				'nopages' => __( 'No predefined page', 'forumwp' ),
			);

			$pages_array = array();
			foreach ( FMWP()->config()->get( 'core_pages' ) as $slug => $data ) {
				$page_id                       = FMWP()->options()->get( $slug . '_page' );
				$pages_array[ $data['title'] ] = null !== $page_id ? get_the_title( $page_id ) . ' (ID#' . $page_id . ') | ' . get_permalink( $page_id ) : $labels['nopages'];
			}

			/**
			 * Filters Page settings array on Site Health screen.
			 *
			 * @since 2.1.5
			 * @hook fmwp_debug_information_pages
			 *
			 * @param {array} $pages ForumWP Pages list in the format: {Predefined page title} => "{Assigned WordPress Page title} (ID# {Page ID}) | {Page permalink}"
			 *
			 * @return {array} ForumWP Pages list.
			 */
			$pages = apply_filters( 'fmwp_debug_information_pages', $pages_array );

			$roles = FMWP()->config()->get( 'custom_roles' );

			$order_options = array(
				'date_desc'  => __( 'Newest to Oldest', 'forumwp' ),
				'date_asc'   => __( 'Oldest to Newest', 'forumwp' ),
				'order_desc' => __( 'Most Priority', 'forumwp' ),
				'order_asc'  => __( 'Lower Priority', 'forumwp' ),
			);

			$delete_options = array(
				'sub_delete'   => __( 'Delete all sub replies', 'forumwp' ),
				'change_level' => __( 'Change sub replies\' level', 'forumwp' ),
			);

			$info['forumwp'] = array(
				'label'       => FMWP_PLUGIN_NAME,
				// translators: %s is the plugin name.
				'description' => sprintf( __( 'This debug information for your "%s" plugin installation can assist you in getting support.', 'forumwp' ), FMWP_PLUGIN_NAME ),
				'fields'      => array(
					'predefined_pages'     => array(
						'label' => __( 'Pages', 'forumwp' ),
						'value' => $pages,
					),
					'default_role'         => array(
						'label' => __( 'Default Role', 'forumwp' ),
						'value' => ! empty( FMWP()->options()->get( 'default_role' ) ) ? $roles[ FMWP()->options()->get( 'default_role' ) ] : '',
					),
					'raw_html_enabled'     => array(
						'label' => __( 'Enable raw HTML in topic/reply content', 'forumwp' ),
						'value' => FMWP()->options()->get( 'raw_html_enabled' ) ? $labels['yes'] : $labels['no'],
					),
					'login_redirect'       => array(
						'label' => __( 'Login Redirect', 'forumwp' ),
						'value' => FMWP()->options()->get( 'login_redirect' ),
					),
					'register_redirect'    => array(
						'label' => __( 'Registration Redirect', 'forumwp' ),
						'value' => FMWP()->options()->get( 'register_redirect' ),
					),
					'logout_redirect'      => array(
						'label' => __( 'Logout Redirect', 'forumwp' ),
						'value' => FMWP()->options()->get( 'logout_redirect' ),
					),
					'forum_categories'     => array(
						'label' => __( 'Forum categories', 'forumwp' ),
						'value' => FMWP()->options()->get( 'forum_categories' ) ? $labels['yes'] : $labels['no'],
					),
					'default_forum'        => array(
						'label' => __( 'Default forum', 'forumwp' ),
						'value' => FMWP()->options()->get( 'default_forum' ) ? FMWP()->options()->get( 'default_forum' ) : $labels['none'],
					),
					'default_forums_order' => array(
						'label' => __( 'Default forums order', 'forumwp' ),
						'value' => ! empty( FMWP()->options()->get( 'default_forums_order' ) ) ? $order_options[ FMWP()->options()->get( 'default_forums_order' ) ] : $order_options['date_desc'],
					),
					'topic_tags'           => array(
						'label' => __( 'Topic Tags', 'forumwp' ),
						'value' => FMWP()->options()->get( 'topic_tags' ) ? $labels['yes'] : $labels['no'],
					),
					'topic_throttle'       => array(
						'label' => __( 'Time between new topics (seconds)', 'forumwp' ),
						'value' => ! empty( FMWP()->options()->get( 'topic_throttle' ) ) ? FMWP()->options()->get( 'topic_throttle' ) : $labels['nolimit'],
					),
					'show_forum'           => array(
						'label' => __( 'Show forum title', 'forumwp' ),
						'value' => FMWP()->options()->get( 'show_forum' ) ? $labels['yes'] : $labels['no'],
					),
					'default_topics_order' => array(
						'label' => __( 'Default topics order', 'forumwp' ),
						'value' => ! empty( FMWP()->options()->get( 'default_topics_order' ) ) ? $order_options[ FMWP()->options()->get( 'default_topics_order' ) ] : $order_options['date_desc'],
					),
					'reply_throttle'       => array(
						'label' => __( 'Time between new replies', 'forumwp' ),
						'value' => ! empty( FMWP()->options()->get( 'reply_throttle' ) ) ? FMWP()->options()->get( 'reply_throttle' ) : $labels['nolimit'],
					),
					'reply_delete'         => array(
						'label' => __( 'Reply deletion: sub-reply action to take', 'forumwp' ),
						'value' => ! empty( FMWP()->options()->get( 'reply_throttle' ) ) ? $delete_options[ FMWP()->options()->get( 'reply_delete' ) ] : $delete_options['sub_delete'],
					),
					'reply_user_role'      => array(
						'label' => __( 'Show user role tag on replies', 'forumwp' ),
						'value' => FMWP()->options()->get( 'reply_user_role' ) ? $labels['yes'] : $labels['no'],
					),
					'admin_email'          => array(
						'label' => __( 'Admin E-mail Address', 'forumwp' ),
						'value' => FMWP()->options()->get( 'admin_email' ),
					),
					'mail_from'            => array(
						'label' => __( 'Mail appears from', 'forumwp' ),
						'value' => stripslashes( FMWP()->options()->get( 'mail_from' ) ),
					),
					'mail_from_addr'       => array(
						'label' => __( 'Mail appears from address', 'forumwp' ),
						'value' => FMWP()->options()->get( 'mail_from_addr' ),
					),
				),
			);

			foreach ( FMWP()->config()->get( 'email_notifications' ) as $key => $email ) {
				$enabled = FMWP()->options()->get( $key . '_on' );
				if ( ! empty( $enabled ) ) {
					$info['forumwp']['fields'] = array_merge(
						$info['forumwp']['fields'],
						array(
							'email_' . $key       => array(
								'label' => $email['title'] . __( ' Subject', 'forumwp' ),
								'value' => FMWP()->options()->get( $key . '_sub' ),
							),
							'email_theme_' . $key => array(
								'label' => __( 'Template ', 'forumwp' ) . $email['title'] . __( ' in theme?', 'forumwp' ),
								'value' => '' !== locate_template( array( 'forumwp/emails/' . $key . '.php' ) ) ? $labels['yes'] : $labels['no'],
							),
						)
					);
				}
			}

			$modules      = array();
			$module_plans = FMWP()->modules()->get_list();

			foreach ( $module_plans['basic']['modules'] as $key => $module ) {
				$key = str_replace( '-', '_', $key );
				if ( 1 === absint( FMWP()->options()->get( 'module_' . $key . '_on' ) ) ) {
					$modules[ $key ] = $module['title'];
				}
			}

			if ( ! empty( $module_plans['pro']['modules'] ) ) {
				foreach ( $module_plans['pro']['modules'] as $key => $module ) {
					$key = str_replace( '-', '_', $key );
					if ( 1 === absint( FMWP()->options()->get( 'module_' . $key . '_on' ) ) ) {
						$modules[ $key ] = $module['title'];
					}
				}
			}

			$modules = implode( ', ', $modules );

			$info['forumwp']['fields'] = array_merge(
				$info['forumwp']['fields'],
				array(
					'disable-fa-styles'         => array(
						'label' => __( 'Disable FontAwesome styles', 'forumwp' ),
						'value' => FMWP()->options()->get( 'disable-fa-styles' ) ? $labels['yes'] : $labels['no'],
					),
					'uninstall-delete-settings' => array(
						'label' => __( 'Delete settings on uninstall', 'forumwp' ),
						'value' => FMWP()->options()->get( 'uninstall-delete-settings' ) ? $labels['yes'] : $labels['no'],
					),
					'modules'                   => array(
						'label' => __( 'Active modules', 'forumwp' ),
						'value' => $modules,
					),
				)
			);

			return $info;
		}
	}
}
