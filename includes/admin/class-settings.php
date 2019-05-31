<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Settings' ) ) {


	/**
	 * Class Settings
	 *
	 * @package fmwp\admin
	 */
	class Settings {


		/**
		 * @var array
		 */
		var $config;


		/**
		 * @var array
		 */
		var $email_notifications;


		/**
		 * @var array
		 */
		var $defaults;


		/**
		 * @var bool
		 */
		var $need_change_permalinks;


		/**
		 * @var array
		 */
		var $permalink_options;


		/**
		 * @var
		 */
		var $core_pages;


		/**
		 * Settings constructor.
		 */
		function __construct() {
			$this->init_variables();

			add_action( 'fmwp_before_settings_email__content', array( $this, 'email_templates_list_table' ), 10 );
			add_filter( 'fmwp_section_fields', array( $this, 'email_template_fields' ), 10, 3 );

			//save handlers
			add_filter( 'fmwp_change_settings_before_save', array( $this, 'save_email_templates' ) );

			add_filter( 'fmwp_change_settings_before_save', array( $this, 'multi_checkbox_formatting' ) );

			//save pages options
			add_action( 'fmwp_settings_before_save', array( $this, 'check_permalinks_changes' ) );

			//reset rules
			add_action( 'fmwp_settings_save', array( $this, 'reset_rules' ), 10 );
		}


		/**
		 * Set FMWP Settings
		 */
		function init_variables() {
			$this->core_pages = apply_filters( 'fmwp_core_pages', array(
				'login'     => array(
					'title' => __( 'Login', 'forumwp' ),
				),
				'register'  => array(
					'title' => __( 'Registration', 'forumwp' ),
				),
				'profile'      => array(
					'title' => __( 'User Profile', 'forumwp' ),
				),
				'forums'      => array(
					'title' => __( 'All Forums', 'forumwp' ),
				),
				'topics'      => array(
					'title' => __( 'All Topics', 'forumwp' ),
				),
				'forum_categories'      => array(
					'title' => __( 'Forum Categories', 'forumwp' ),
				),
			) );

			$pages = get_posts(
				array(
					'post_type'         => 'page',
					'post_status'       => 'publish',
					'posts_per_page'    => -1,
					'fields'            => array( 'ID', 'post_title' )
				)
			);
			$page_options = array();
			if ( ! empty( $pages ) ) {
				foreach ( $pages as $page ) {
					$page_options[ $page->ID ] = $page->post_title;
				}
			}

			$general_pages_fields = array();
			foreach ( $this->core_pages as $page_id => $page ) {
				$page_title = ! empty( $page['title'] ) ? $page['title'] : '';

				$general_pages_fields[] = array(
					'id'            => $page_id . '_page',
					'type'          => 'select',
					'label'         => sprintf( __( '%s page', 'forumwp' ), $page_title ),
					'options'       => $page_options,
					'placeholder'   => __( 'Choose a page...', 'forumwp' ),
					'size'          => 'small'
				);
			}

			$topic_fields = array(
				array(
					'id'            => 'topic_tags',
					'type'          => 'checkbox',
					'label'         => __( 'Topic Tags', 'forumwp' ),
					'tooltip'   => __( 'Enable tags for topics', 'forumwp' ),
				),
				array(
					'id'            => 'topic_throttle',
					'type'          => 'number',
					'size'          => 'small',
					'label'         => __( 'Time between new topics (seconds)', 'forumwp' ),
				),
			);

			if ( defined( 'WP_CACHE' ) && WP_CACHE ) {
				$topic_fields[] = array(
					'id'            => 'ajax_increment_views',
					'type'          => 'checkbox',
					'label'         => __( 'Use AJAX To Update Views', 'forumwp' ),
					'tooltip'       => __( 'There is an ability to count views via AJAX in some cases when WP cache is active', 'forumwp' ),
				);
			} else {
				$topic_fields[] = array(
					'id'            => 'ajax_increment_views',
					'type'          => 'hidden',
					'value'         => 0,
				);
			}

			$forums = get_posts( array(
				'post_type'         => 'fmwp_forum',
				'posts_per_page'    => -1,
				'post_status'       => 'publish',
				'fields'            => array( 'ID', 'post_title' ),
			) );

			$forum_options = array( '' => __( 'None', 'forumwp' ) );
			if ( ! empty( $forums ) && ! is_wp_error( $forums ) ) {
				foreach ( $forums as $forum ) {
					$forum_options[ $forum->ID ] = $forum->post_title;
				}
			}

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_settings
			 * @description Extend FMWP Settings
			 * @input_vars
			 * [{"var":"$settings","type":"array","desc":"FMWP Settings"}]
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_filter( 'fmwp_settings', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_settings', 'my_settings', 10, 1 );
			 * function my_settings( $settings ) {
			 *     // your code here
			 *     return $settings;
			 * }
			 * ?>
			 */
			$this->config = apply_filters( 'fmwp_settings', array(
				'general'   => array(
					'title'     => __( 'General', 'forumwp' ),
					'sections'  => array(
						'pages'   => array(
							'title'     => __( 'Pages', 'forumwp' ),
							'fields'    => $general_pages_fields,
						),
						'general_options'   => array(
							'title'     => __( 'General Options', 'forumwp' ),
							'fields'    => array(
								array(
									'id'            => 'features',
									'type'          => 'multi_checkbox',
									'label'         => __( 'Enabled Features', 'forumwp' ),
									'tooltip'       => __( 'Some features may enable additional options', 'forumwp' ),
									'options'       => array(
										'bookmarks'     => __( 'Bookmarks', 'forumwp' ),
										'likes'         => __( 'Likes', 'forumwp' ),
										'subscriptions' => __( 'Subscriptions', 'forumwp' ),
									),
									'columns'       => 1,
								),
								array(
									'id'            => 'raw_html_enabled',
									'type'          => 'checkbox',
									'label'         => __( 'Enable raw HTML in topic/reply content', 'forumwp' ),
									'tooltip'       => __( 'If enabled can be un-secure. Please enable only if you plan to get an ability for users create topics and replies with HTML tags', 'forumwp' ),
								),
								array(
									'id'        => 'default_role',
									'type'      => 'select',
									'size'      => 'small',
									'label'     => __( 'Default Role', 'forumwp' ),
									'tooltip'   => __( 'New members will get this forum role automatically', 'forumwp' ),
									'options'   => FMWP()->roles()->custom_roles,
								),
								array(
									'id'            => 'publish_notice_login',
									'type'          => 'textarea',
									'label'         => __( 'Login to Publish Notice', 'forumwp' ),
									'placeholder'   => __( 'You need to login to create a topic', 'forumwp' ),
								),
								array(
									'id'            => 'reply_notice_login',
									'type'          => 'textarea',
									'label'         => __( 'Login to Reply Notice', 'forumwp' ),
									'placeholder'   => __( 'You need to login to reply to this topic', 'forumwp' ),
								),
							),
						),
						/*'pagination'        => array(
							'title'     => __( 'Pagination', 'forumwp' ),
							'fields'    => array(
								array(
									'id'            => 'forums_per_page',
									'type'          => 'number',
									'size'          => 'small',
									'label'         => __( 'Forums Per Page', 'forumwp' ),
									'description'   => __( 'Number of forums to load per page', 'forumwp' ),
								),
								array(
									'id'            => 'topics_per_page',
									'type'          => 'number',
									'size'          => 'small',
									'label'         => __( 'Topics Per Page', 'forumwp' ),
									'description'   => __( 'Number of topics to load per page', 'forumwp' ),
								),
								array(
									'id'            => 'replies_per_page',
									'type'          => 'number',
									'size'          => 'small',
									'label'         => __( 'Replies Per Page', 'forumwp' ),
									'description'   => __( 'Number of replies to load per page', 'forumwp' ),
								),
							)
						),*/
						'forums'            => array(
							'title'     => __( 'Forums', 'forumwp' ),
							'fields'    => array(
								array(
									'id'            => 'forum_categories',
									'type'          => 'checkbox',
									'label'         => __( 'Forum Categories', 'forumwp' ),
									'tooltip'       => __( 'Enable categories for forums', 'forumwp' ),
								),
								array(
									'id'            => 'default_forum',
									'type'          => 'select',
									'size'          => 'medium',
									'options'       => $forum_options,
									'label'         => __( 'Default Forum', 'forumwp' ),
									'tooltip'       => __( 'When you create a topic from all topics list it will be added to the default forum', 'forumwp' ),
								),
							)
						),
						'topics'            => array(
							'title'     => __( 'Topics', 'forumwp' ),
							'fields'    => $topic_fields
						),
						'replies'           => array(
							'title'     => __( 'Replies', 'forumwp' ),
							'fields'    => array(
								array(
									'id'            => 'reply_throttle',
									'type'          => 'number',
									'size'          => 'small',
									'label'         => __( 'Time between new replies', 'forumwp' ),
								),
								array(
									'id'            => 'reply_delete',
									'type'          => 'select',
									'size'          => 'small',
									'label'         => __( 'Reply deletion: sub-reply action to take', 'forumwp' ),
									'options'       => array(
										'sub_delete'     => __( 'Delete all sub replies', 'forumwp' ),
										'change_level'   => __( 'Change sub replies\' level', 'forumwp' ),
									),
									'tooltip'       => __( 'When a reply to a topic is removed/deleted, what would you like to happen to replies to that reply (sub replies)?', 'forumwp' ),
								),
								array(
									'id'            => 'reply_user_role',
									'type'          => 'checkbox',
									'label'         => __( 'Show user role tag on replies', 'forumwp' ),
									'tooltip'       => __( 'If turned on the role of the user will appear to the right of their name on topic page', 'forumwp' ),
								),
							)
						),
						/*'mentions'          => array(
							'title'     => __( 'Mentions', 'forumwp' ),
							'fields'    => array(
								array(
									'id'            => 'mentions_new_tab',
									'type'          => 'checkbox',
									'label'         => __( 'Open mention links in new tab?', 'forumwp' ),
								),
							)
						),*/
						'permalinks'        => array(
							'title'     => __( 'Permalinks', 'forumwp' ),
							'fields'    => array(
								array(
									'id'    => 'forums_root',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Forums Root', 'forumwp' ),
								),
								array(
									'id'            => 'use_forums_root',
									'type'          => 'checkbox',
									'label'         => __( 'Use Forums Prefix', 'forumwp' ),
									'description'   => __( 'Prefix all forum content with the Forums Root slug (Recommended)', 'forumwp' ),
								),
								array(
									'id'    => 'forum_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Forum', 'forumwp' ),
								),
								array(
									'id'    => 'topic_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Topic', 'forumwp' ),
								),
								array(
									'id'    => 'topic_tag_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Topic Tag', 'forumwp' ),
								),
								array(
									'id'    => 'topic_view_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Topic View', 'forumwp' ),
								),
								array(
									'id'    => 'reply_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Reply', 'forumwp' ),
								),
								array(
									'id'    => 'search_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Search', 'forumwp' ),
								),
								array(
									'id'    => 'profile_topics_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Topics Created', 'forumwp' ),
								),
								array(
									'id'    => 'profile_replies_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Replies Created', 'forumwp' ),
								),
								array(
									'id'    => 'profile_bookmarks_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Bookmarked Topics', 'forumwp' ),
								),
								array(
									'id'    => 'profile_subscriptions_slug',
									'type'  => 'text',
									'size'  => 'small',
									'label' => __( 'Topic Subscriptions', 'forumwp' ),
								),
							)
						),
					)
				),
				'email'     => array(
					'title'       => __( 'Email', 'forumwp' ),
					'fields'      => array(
						array(
							'id'            => 'admin_email',
							'type'          => 'text',
							'label'         => __( 'Admin E-mail Address', 'forumwp' ),
							'tooltip'   => __( 'e.g. admin@companyname.com','forumwp' ),
						),
						array(
							'id'            => 'mail_from',
							'type'          => 'text',
							'label'         => __( 'Mail appears from','forumwp' ),
							'tooltip' 	=> __( 'e.g. Site Name','forumwp' ),
						),
						array(
							'id'            => 'mail_from_addr',
							'type'          => 'text',
							'label'         => __( 'Mail appears from address','forumwp' ),
							'tooltip'   => __( 'e.g. admin@companyname.com','forumwp' ),
						)
					)
				),
			) );


			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_email_notifications
			 * @description Extend ForumWP email notifications
			 * @input_vars
			 * [{"var":"$emails","type":"array","desc":"FMWP email notifications"}]
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage
			 * <?php add_filter( 'fmwp_email_notifications', 'function_name', 10, 1 ); ?>
			 * @example
			 * <?php
			 * add_filter( 'fmwp_email_notifications', 'my_email_notifications', 10, 1 );
			 * function my_email_notifications( $emails ) {
			 *     // your code here
			 *    $emails['my_email'] = array(
			 *        'key'           => 'my_email',
			 *        'title'         => __( 'my_email_title','textdomain' ),
			 *        'description'   => 'my_email_description',
			 *        'recipient'     => 'user', // set 'admin' for make administrator as recipient
			 *        'default_active' => true // can be false for make disabled by default
			 *     );
			 *
			 *     return $emails;
			 * }
			 * ?>
			 */
			$this->email_notifications = apply_filters( 'fmwp_email_notifications', array(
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
				'mention'   => array(
					'key'               => 'mention',
					'title'             => __( 'Mention', 'forumwp' ),
					'description'       => __( 'Whether to send the user an email when his was mentioned', 'forumwp' ),
					'recipient'         => 'user',
					'default_active'    => false
				),
			) );


			$this->defaults = apply_filters( 'fmwp_settings_defaults', array(
				'features'                      => array(
					'bookmarks',
					'likes',
					'subscriptions',
				),
				'default_role'                  => 'fmwp_participant',
				'publish_notice_login'          => __( 'You need to login to create a topic', 'forumwp' ),
				'reply_notice_login'            => __( 'You need to login to reply to this topic', 'forumwp' ),
				'pagination_layout'             => '1',
				'pagination_extra_pages'        => 2,
				'forum_categories'              => true,
				'default_forum'                 => '',
				'topic_tags'                    => true,
				'raw_html_enabled'              => false,
				'topic_throttle'                => 30,
				'ajax_increment_views'          => false,
				'reply_throttle'                => 10,
//				'mentions_new_tab'              => false,
				'forums_root'                   => 'forums',
				'use_forums_root'               => true,
				'forum_slug'                    => 'forum',
				'topic_slug'                    => 'topic',
				'topic_tag_slug'                => 'topic-tag',
				'topic_view_slug'               => 'view',
				'reply_slug'                    => 'reply',
				'search_slug'                   => 'search',
				'profile_topics_slug'           => 'topics',
				'profile_replies_slug'          => 'replies',
				'profile_bookmarks_slug'        => 'bookmarks',
				'profile_subscriptions_slug'    => 'subscriptions',
				'admin_email'                   => get_bloginfo( 'admin_email' ),
				'mail_from'                     => get_bloginfo( 'name' ),
				'mail_from_addr'                => get_bloginfo( 'admin_email' ),
				'new_topic_on'                  => true,
				'new_topic_sub'                 => 'New Topic: {{topic_title}}',
				'new_reply_on'                  => true,
				'new_reply_sub'                 => 'New Reply in {{topic_title}}',
				'mention_on'                    => true,
				'mention_sub'                   => 'Mention in {{topic_title}}',
			) );


			$this->permalink_options = apply_filters( 'fmwp_permalink_options', array(
				'forums_root',
				'use_forums_root',
				'forum_slug',
				'topic_slug',
				'topic_tag_slug',
				'topic_view_slug',
				'reply_slug',
				'search_slug',
				'profile_topics_slug',
				'profile_replies_slug',
				'profile_bookmarks_slug',
				'profile_subscriptions_slug',
			) );
		}


		/**
		 * Set default FMWP settings
		 */
		function set_defaults() {
			$options = get_option( 'fmwp_options', array() );

			foreach ( $this->defaults as $key => $value ) {
				//set new options to default
				if ( ! isset( $options[ $key ] ) ) {
					$options[ $key ] = $value;
				}
			}

			update_option( 'fmwp_options', $options );
		}


		/**
		 * Get settings section
		 *
		 * @param string $tab
		 * @param string $section
		 * @param bool $assoc Return Associated array
		 *
		 * @return bool|array
		 */
		function get_settings( $tab = '', $section = '', $assoc = false ) {
			if ( empty( $tab ) ) {
				$tabs = array_keys( $this->config );
				$tab = $tabs[0];
			}

			if ( ! isset( $this->config[ $tab ] ) ) {
				return false;
			}

			if ( ! empty( $section ) && empty( $this->config[ $tab ]['sections'] ) ) {
				return false;
			}

			if ( ! empty( $this->config[ $tab ]['sections'] ) ) {
				if ( empty( $section ) ) {
					$sections = array_keys( $this->config[ $tab ]['sections'] );
					$section = $sections[0];
				}

				if ( isset( $this->config[ $tab ]['sections'] ) && ! isset( $this->config[ $tab ]['sections'][ $section ] ) ) {
					return false;
				}

				$fields = $this->config[ $tab ]['sections'][ $section ]['fields'];
			} else {
				$fields = $this->config[ $tab ]['fields'];
			}

			$fields = apply_filters( 'fmwp_section_fields', $fields, $tab, $section );

			$assoc_fields = array();
			foreach ( $fields as &$data ) {
				if ( ! isset( $data['value'] ) ) {
					$data['value'] = FMWP()->options()->get( $data['id'] );
				}

				if ( $assoc ) {
					$assoc_fields[ $data['id'] ] = $data;
				}
			}

			return $assoc ? $assoc_fields : $fields;
		}


		/**
		 * Generate pages tabs
		 *
		 * @param string $page
		 *
		 * @return string
		 */
		function tabs_menu( $page = 'settings' ) {
			switch( $page ) {
				case 'settings': {
					$current_tab = empty( $_GET['tab'] ) ? '' : urldecode( $_GET['tab'] );
					if ( empty( $current_tab ) ) {
						$all_tabs = array_keys( $this->config );
						$current_tab = $all_tabs[0];
					}

					$i = 0;
					$tabs = '';
					foreach ( $this->config as $slug => $tab ) {
						if ( empty( $tab['fields'] ) && empty( $tab['sections'] ) ) {
							continue;
						}

						$link_args = array(
							'page' => 'forumwp-settings',
						);
						if ( ! empty( $i ) ) {
							$link_args['tab'] = $slug;
						}

						$tab_link = add_query_arg(
							$link_args,
							admin_url( 'admin.php' )
						);

						$active = ( $current_tab == $slug ) ? 'nav-tab-active' : '';
						$tabs .= sprintf( "<a href=\"%s\" class=\"nav-tab %s\">%s</a>",
							$tab_link,
							$active,
							$tab['title']
						);

						$i++;
					}
					break;
				}
				default: {
					/**
					 * FMWP hook
					 *
					 * @hooktype filter
					 * @title fmwp_generate_tabs_menu_{$page}
					 * @description Generate tabs menu
					 * @input_vars
					 * [{"var":"$tabs","type":"array","desc":"FMWP menu tabs"}]
					 * @change_log
					 * ["Since: 1.0"]
					 * @usage add_filter( 'fmwp_generate_tabs_menu_{$page}', 'function_name', 10, 1 );
					 * @example
					 * <?php
					 * add_filter( 'fmwp_generate_tabs_menu_{$page}', 'my_tabs_menu', 10, 1 );
					 * function my_tabs_menu( $tabs ) {
					 *     // your code here
					 *     return $tabs;
					 * }
					 * ?>
					 */
					$tabs = apply_filters( 'fmwp_generate_tabs_menu_' . $page, '' );
					break;
				}
			}

			return '<h2 class="nav-tab-wrapper fmwp-nav-tab-wrapper">' . $tabs . '</h2>';
		}


		/**
		 * Generate sub-tabs
		 *
		 * @param string $tab
		 *
		 * @return string
		 */
		function subtabs_menu( $tab = '' ) {
			if ( empty( $tab ) ) {
				$all_tabs = array_keys( $this->config );
				$tab = $all_tabs[0];
			}

			if ( empty( $this->config[ $tab ]['sections'] ) ) {
				return '';
			}

			$current_tab = empty( $_GET['tab'] ) ? '' : urldecode( $_GET['tab'] );

			$current_subtab = empty( $_GET['section'] ) ? '' : urldecode( $_GET['section'] );
			if ( empty( $current_subtab ) ) {
				$sections = array_keys( $this->config[ $tab ]['sections'] );
				$current_subtab = $sections[0];
			}

			$i = 0;
			$subtabs = '';
			foreach ( $this->config[ $tab ]['sections'] as $slug => $subtab ) {
				if ( empty( $subtab['fields'] ) ) {
					continue;
				}

				$link_args = array(
					'page' => 'forumwp-settings',
				);
				if ( ! empty( $current_tab ) ) {
					$link_args['tab'] = $current_tab;
				}
				if ( ! empty( $i ) ) {
					$link_args['section'] = $slug;
				}

				$tab_link = add_query_arg(
					$link_args,
					admin_url( 'admin.php' )
				);

				$active = ( $current_subtab == $slug ) ? 'current' : '';

				$subtabs .= sprintf( "<a href=\"%s\" class=\"%s\">%s</a> | ",
					$tab_link,
					$active,
					$subtab['title']
				);

				$i++;
			}

			return '<div><ul class="subsubsub">' . substr( $subtabs, 0, -3 ) . '</ul></div>';
		}


		/**
		 * Render settings section
		 *
		 * @param $current_tab
		 * @param $current_subtab
		 *
		 * @return false|string
		 */
		function display_section( $current_tab, $current_subtab ) {
			$fields = $this->get_settings( $current_tab, $current_subtab );

			if ( ! $fields ) {
				return '';
			}

			return FMWP()->admin()->forms( array(
				'class'     => 'fmwp-options-' . $current_tab . '-' . $current_subtab . ' fmwp-third-column',
				'prefix_id' => 'fmwp_options',
				'fields'    => $fields,
			) )->display( false );
		}


		/**
		 * Display Email Notifications Templates List
		 */
		function email_templates_list_table() {
			$email_key = empty( $_GET['email'] ) ? '' : urldecode( $_GET['email'] );

			if ( empty( $email_key ) || empty( $this->email_notifications[ $email_key ] ) ) {
				include_once FMWP()->admin()->templates_path . 'settings' . DIRECTORY_SEPARATOR . 'emails-list-table.php';
			}
		}


		/**
		 * Edit email template fields
		 *
		 * @param array $fields
		 * @param string $tab
		 * @param string $section
		 *
		 * @return array
		 */
		function email_template_fields( $fields, $tab, $section ) {
			if ( 'email' !== $tab ) {
				return $fields;
			}

			$email_key = empty( $_GET['email'] ) ? '' : urldecode( $_GET['email'] );
			if ( empty( $email_key ) || empty( $this->email_notifications[ $email_key ] ) ) {
				return $fields;
			}

			//$in_theme = UM()->mail()->template_in_theme( $email_key );
			$in_theme = false;

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title um_admin_settings_email_section_fields
			 * @description Extend UM Email Settings
			 * @input_vars
			 * [{"var":"$settings","type":"array","desc":"UM Email Settings"},
			 * {"var":"$email_key","type":"string","desc":"Email Key"}]
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_filter( 'um_admin_settings_email_section_fields', 'function_name', 10, 2 );
			 * @example
			 * <?php
			 * add_filter( 'um_admin_settings_email_section_fields', 'my_admin_settings_email_section', 10, 2 );
			 * function my_admin_settings_email_section( $settings, $email_key ) {
			 *     // your code here
			 *     return $settings;
			 * }
			 * ?>
			 */
			$fields = apply_filters( 'fmwp_settings_email_section_fields', array(
				array(
					'id'            => 'fmwp_email_template',
					'type'          => 'hidden',
					'value'         => $email_key,
				),
				array(
					'id'            => $email_key . '_on',
					'type'          => 'checkbox',
					'label'         => $this->email_notifications[ $email_key ]['title'],
					'tooltip'       => $this->email_notifications[ $email_key ]['description'],
				),
				array(
					'id'            => $email_key . '_sub',
					'type'          => 'text',
					'label'         => __( 'Subject Line', 'forumwp' ),
					'tooltip'       => __( 'This is the subject line of the e-mail', 'forumwp' ),
					'conditional'   => array( $email_key . '_on', '=', 1 ),
				),
				array(
					'id'            => $email_key,
					'type'          => 'email_template',
					'label'         => __( 'Message Body', 'forumwp' ),
					'tooltip'       => __( 'This is the content of the e-mail', 'forumwp' ),
					'value'         => FMWP()->mail()->get_template( $email_key ),
					'in_theme'      => $in_theme,
					'conditional'   => array( $email_key . '_on', '=', 1 ),
				),
			), $email_key );

			return $fields;
		}


		/**
		 * Handler for settings forms
		 * when "Save Settings" button click
		 *
		 */
		function save_settings() {
			if ( ! isset( $_POST['fmwp-settings-action'] ) || 'save' !== $_POST['fmwp-settings-action'] ) {
				return;
			}

			if ( empty( $_POST['fmwp_options'] ) ) {
				return;
			}

			$nonce = ! empty( $_POST['__fmwpnonce'] ) ? $_POST['__fmwpnonce'] : '';
			if ( ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'fmwp-settings-nonce' ) ) ||
			     ! current_user_can( 'manage_options' ) ) {

				// This nonce is not valid.
				wp_die( 'Security Check', 'forumwp' );
			}



			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_settings_before_save
			 * @description Before settings save action
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_action( 'fmwp_settings_before_save', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_settings_before_save', 'my_settings_before_save', 10 );
			 * function my_settings_before_save() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( 'fmwp_settings_before_save' );

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_change_settings_before_save
			 * @description Change settings before save
			 * @input_vars
			 * [{"var":"$settings","type":"array","desc":"FMWP Settings on save"}]
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_filter( 'fmwp_change_settings_before_save', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_change_settings_before_save', 'my_change_settings_before_save', 10, 1 );
			 * function my_change_settings_before_save( $settings ) {
			 *     // your code here
			 *     return $settings;
			 * }
			 * ?>
			 */
			$settings = apply_filters( 'fmwp_change_settings_before_save', $_POST['fmwp_options'] );

			foreach ( $settings as $key => $value ) {
				FMWP()->options()->update( $key, $value );
			}

			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_settings_save
			 * @description After settings save action
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_action( 'fmwp_settings_save', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_settings_save', 'my_settings_save', 10 );
			 * function my_settings_save() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( 'fmwp_settings_save' );


			//redirect after save settings
			$arg = array(
				'page' => 'forumwp-settings',
			);
			if ( ! empty( $_GET['tab'] ) ) {
				$arg['tab'] = $_GET['tab'];
			}
			if ( ! empty( $_GET['section'] ) ) {
				$arg['section'] = $_GET['section'];
			}
			FMWP()->admin()->js_redirect( add_query_arg( $arg, admin_url( 'admin.php' ) ) );
		}


		/**
		 * Check if is it necessary to upgrade permalinks
		 */
		function check_permalinks_changes() {
			foreach ( $this->permalink_options as $option ) {
				if ( ! empty( $_POST['fmwp_options'][ $option ] ) ) {
					if ( FMWP()->options()->get( $option ) != $_POST['fmwp_options'][ $option ] ) {
						$this->need_change_permalinks = true;
						break;
					}
				}
			}
		}


		/**
		 * Reset permalinks
		 */
		function reset_rules() {
			if ( $this->need_change_permalinks ) {
				FMWP()->rewrite()->reset_rules();
			}
		}


		/**
		 * @param $settings
		 *
		 * @return mixed
		 */
		function save_email_templates( $settings ) {

			if ( empty( $settings['fmwp_email_template'] ) ) {
				return $settings;
			}

			$template = $settings['fmwp_email_template'];
			$content = stripslashes( $settings[ $template ] );

			$theme_template_path = FMWP()->mail()->get_template_file( 'theme', $template );

			FMWP()->mail()->copy_template( $template );

			$fp = fopen( $theme_template_path, "w" );
			$result = fputs( $fp, $content );
			fclose( $fp );

			if ( $result !== false ) {
				unset( $settings['fmwp_email_template'] );
				unset( $settings[ $template ] );
			}

			return $settings;
		}


		function multi_checkbox_formatting( $settings ) {
			$current_tab = empty( $_GET['tab'] ) ? '' : urldecode( $_GET['tab'] );
			$current_subtab = empty( $_GET['section'] ) ? '' : urldecode( $_GET['section'] );

			$fields = $this->get_settings( $current_tab, $current_subtab, true );

			if ( ! $fields ) {
				return $settings;
			}

			foreach ( $settings as $key => &$value ) {

				if ( ! isset( $fields[ $key ]['type'] ) || $fields[ $key ]['type'] !== 'multi_checkbox' ) {
					continue;
				}

				if ( empty( $value ) ) {
					continue;
				}

				$value = array_keys( $value );
			}

			return $settings;
		}
	}
}