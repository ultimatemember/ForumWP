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


		var $previous_licenses;


		/**
		 * Settings constructor.
		 */
		function __construct() {
			$this->init();

			add_action( 'fmwp_before_settings_email__content', array( $this, 'email_templates_list_table' ), 10 );
			add_filter( 'fmwp_section_fields', array( $this, 'email_template_fields' ), 10, 3 );

			//save licenses options
			add_action( 'fmwp_settings_before_save', array( $this, 'before_licenses_save' ) );
			add_action( 'fmwp_settings_save', array( $this, 'licenses_save' ) );
		}


		/**
		 * Set FMWP Settings
		 */
		function init() {
			$pages = get_posts(
				array(
					'post_type'         => 'page',
					'post_status'       => 'publish',
					'posts_per_page'    => -1,
					'fields'            => array( 'ID', 'post_title' )
				)
			);
			$page_options = array( '' => __( '(None)', 'forumwp' ) );
			if ( ! empty( $pages ) ) {
				foreach ( $pages as $page ) {
					$page_options[ $page->ID ] = $page->post_title;
				}
			}

			$general_pages_fields = array();
			foreach ( FMWP()->config()->get( 'core_pages' ) as $page_id => $page ) {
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
					'helptip'   => __( 'Enable tags for topics', 'forumwp' ),
				),
				array(
					'id'            => 'topic_throttle',
					'type'          => 'number',
					'size'          => 'small',
					'label'         => __( 'Time between new topics (seconds)', 'forumwp' ),
				),
				array(
					'id'            => 'show_forum',
					'type'          => 'checkbox',
					'size'          => 'small',
					'label'         => __( 'Show forum title', 'forumwp' ),
					'helptip'       => __( 'Show forum title at individual topic page and at topics lists', 'forumwp' ),
				),
				array(
					'id'            => 'default_topics_order',
					'type'          => 'select',
					'size'          => 'small',
					'options'       => FMWP()->topic()->sort_by,
					'label'         => __( 'Default topics order', 'forumwp' ),
					'helptip'       => __( 'Default topics order on latest topics list', 'forumwp' ),
				),
			);

			$custom_templates = FMWP()->forum()->get_templates( 'fmwp_topic' );
			if ( count( $custom_templates ) ) {
				$topic_fields[] = array(
					'id'        => 'default_topic_template',
					'type'      => 'select',
					'label'     => __( 'Default topics template', 'forumwp' ),
					'options'   => array_merge( array(
						''  => __( 'Default Template', 'forumwp' ),
					), $custom_templates ),
					'helptip'   => __( 'Default template for all topics at your site. You may set different for each topic in the topic\'s styling section', 'forumwp' ),
					'size'      => 'small',
				);
			} else {
				$topic_fields[] = array(
					'id'        => 'default_topic_template',
					'type'      => 'hidden',
					'value'     => '',
				);
			}


			if ( defined( 'WP_CACHE' ) && WP_CACHE ) {
				$topic_fields[] = array(
					'id'            => 'ajax_increment_views',
					'type'          => 'checkbox',
					'label'         => __( 'Use AJAX To Update Views', 'forumwp' ),
					'helptip'       => __( 'There is an ability to count views via AJAX in some cases when WP cache is active', 'forumwp' ),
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


			$forums_fields = array(
				array(
					'id'            => 'forum_categories',
					'type'          => 'checkbox',
					'label'         => __( 'Forum categories', 'forumwp' ),
					'helptip'       => __( 'Enable categories for forums', 'forumwp' ),
				),
				array(
					'id'            => 'default_forum',
					'type'          => 'select',
					'size'          => 'medium',
					'options'       => $forum_options,
					'label'         => __( 'Default forum', 'forumwp' ),
					'helptip'       => __( 'When you create a topic from topics list it will be added to the default forum', 'forumwp' ),
				),
				array(
					'id'            => 'default_forums_order',
					'type'          => 'select',
					'size'          => 'small',
					'options'       => array(
						'date_desc'     => __( 'Newest to Oldest', 'forumwp' ),
						'date_asc'      => __( 'Oldest to Newest', 'forumwp' ),
						'order_desc'    => __( 'Most Priority', 'forumwp' ),
						'order_asc'     => __( 'Lower Priority', 'forumwp' ),
					),
					'label'         => __( 'Default forums order', 'forumwp' ),
					'helptip'       => __( 'Default forums order on latest forums list', 'forumwp' ),
				),
			);

			$custom_templates = FMWP()->forum()->get_templates( 'fmwp_forum' );
			if ( count( $custom_templates ) ) {
				$forums_fields[] = array(
					'id'        => 'default_forums_template',
					'type'      => 'select',
					'label'     => __( 'Default forums template', 'forumwp' ),
					'options'   => array_merge( array(
						''  => __( 'Default Template', 'forumwp' ),
					), $custom_templates ),
					'helptip'   => __( 'Default template for all forums at your site. You may set different for each forum in the forum\'s styling section', 'forumwp' ),
					'size'      => 'small',
				);
			} else {
				$forums_fields[] = array(
					'id'        => 'default_forums_template',
					'type'      => 'hidden',
					'value'     => '',
				);
			}

			$permalink_fields = array(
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
			);

			if ( FMWP()->options()->get( 'forum_categories' ) ) {
				$permalink_fields[] = array(
					'id'    => 'forum_category_slug',
					'type'  => 'text',
					'size'  => 'small',
					'label' => __( 'Forum Category', 'forumwp' ),
				);
			}

			if ( FMWP()->options()->get( 'topic_tags' ) ) {
				$permalink_fields[] = array(
					'id'    => 'topic_tag_slug',
					'type'  => 'text',
					'size'  => 'small',
					'label' => __( 'Topic Tag', 'forumwp' ),
				);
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
									'id'        => 'default_role',
									'type'      => 'select',
									'size'      => 'small',
									'label'     => __( 'Default Role', 'forumwp' ),
									'helptip'   => __( 'New members will get this forum role automatically', 'forumwp' ),
									'options'   => FMWP()->config()->get( 'custom_roles' ),
								),
								array(
									'id'            => 'raw_html_enabled',
									'type'          => 'checkbox',
									'label'         => __( 'Enable raw HTML in topic/reply content', 'forumwp' ),
									'helptip'       => __( 'If enabled can be less secure. Please enable only if you plan to get an ability for users create topics and replies with HTML tags', 'forumwp' ),
								),
								array(
									'id'        => 'login_redirect',
									'type'      => 'text',
									'size'      => 'small',
									'label'     => __( 'Login Redirect', 'forumwp' ),
									'helptip'   => __( 'If empty user will be redirected to the same page. This option can be rewritten via login shortcode "redirect" attribute', 'forumwp' ),
								),
								array(
									'id'        => 'register_redirect',
									'type'      => 'text',
									'size'      => 'small',
									'label'     => __( 'Registration Redirect', 'forumwp' ),
									'helptip'   => __( 'If empty user will be redirected to the Profile page. This option can be rewritten via register shortcode "redirect" attribute', 'forumwp' ),
								),
							),
						),
						'forums'            => array(
							'title'     => __( 'Forums', 'forumwp' ),
							'fields'    => $forums_fields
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
									'helptip'       => __( 'When a reply to a topic is removed/deleted, what would you like to happen to replies to that reply (sub replies)?', 'forumwp' ),
								),
								array(
									'id'            => 'reply_user_role',
									'type'          => 'checkbox',
									'label'         => __( 'Show user role tag on replies', 'forumwp' ),
									'helptip'       => __( 'If turned on the role of the user will appear to the right of their name on topic page', 'forumwp' ),
								),
							)
						),
						'permalinks'        => array(
							'title'     => __( 'Permalinks', 'forumwp' ),
							'fields'    => $permalink_fields,
						),
					)
				),
				'email'     => array(
					'title'       => __( 'Email', 'forumwp' ),
					'fields'      => array(
						array(
							'id'        => 'admin_email',
							'type'      => 'text',
							'label'     => __( 'Admin E-mail Address', 'forumwp' ),
							'helptip'   => __( 'e.g. admin@companyname.com','forumwp' ),
						),
						array(
							'id'        => 'mail_from',
							'type'      => 'text',
							'label'     => __( 'Mail appears from','forumwp' ),
							'helptip'   => __( 'e.g. Site Name','forumwp' ),
						),
						array(
							'id'        => 'mail_from_addr',
							'type'      => 'text',
							'label'     => __( 'Mail appears from address','forumwp' ),
							'helptip'   => __( 'e.g. admin@companyname.com','forumwp' ),
						)
					)
				),
			) );

			$module_plans = FMWP()->modules()->get_list();
			if ( ! empty( $module_plans ) ) {

				$modules_settings_fields = array();
				foreach ( $module_plans as $plan_key => $plan_data ) {
					if ( empty( $plan_data['modules'] ) ) {
						continue;
					}

					$modules_settings_fields[] = array(
						'id'            => $plan_key . '_label',
						'type'          => 'separator',
						'value'         => sprintf( __( '%s modules', 'forumwp' ), $plan_data['title'] ),
						'without_label' => true
					);

					foreach ( $plan_data['modules'] as $slug => $data ) {
						$slug = FMWP()->undash( $slug );

						$modules_settings_fields[] = array(
							'id'        => 'module_' . $slug . '_on',
							'type'      => 'checkbox',
							'label'     => $data['title'],
							'helptip'   => $data['description'],
						);
					}
				}

				$sections = array(
					'modules'   => array(
						'title'     => __( 'Enabled Modules', 'forumwp' ),
						'fields'    => $modules_settings_fields,
					),
				);
				$sections = apply_filters( 'fmwp_modules_settings_sections', $sections );

				$this->config['modules'] = array(
					'title'     => __( 'Modules', 'forumwp' ),
					'sections'  => $sections,
				);
			}


			$licenses_fields = array(
				array(
					'id'            => 'licenses_settings',
					'type'          => 'hidden',
					'value'         => '1'
				),
				array(
					'id'            => 'basic_license',
					'type'          => 'text',
					'label'         => __( 'ForumWP License Key', 'forumwp' ),
					'description'   => FMWP()->admin()->licenses()->get_license_message( 'basic_license' ),
					'size'          => 'medium',
				),
			);
			$licenses_fields = apply_filters( 'fmwp_license_settings_fields', $licenses_fields );

			$this->config['licenses'] = array(
				'title'     => __( 'Licenses', 'forumwp' ),
				'fields'    => $licenses_fields,
			);
		}


		/**
		 * @param $current_tab
		 * @param $current_subtab
		 *
		 * @return bool
		 */
		function section_is_custom( $current_tab, $current_subtab ) {
			$custom_section = in_array( $current_tab, apply_filters( 'fmwp_settings_custom_tabs', array() ) )
			                  || in_array( $current_subtab, apply_filters( 'fmwp_settings_custom_subtabs', array(), $current_tab ) );
			return $custom_section;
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

				$custom_section = FMWP()->admin()->settings()->section_is_custom( $current_tab, $slug );

				if ( ! $custom_section && empty( $subtab['fields'] ) ) {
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
			$email_notifications = FMWP()->config()->get( 'email_notifications' );

			if ( empty( $email_key ) || empty( $email_notifications[ $email_key ] ) ) {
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
			$email_notifications = FMWP()->config()->get( 'email_notifications' );
			if ( empty( $email_key ) || empty( $email_notifications[ $email_key ] ) ) {
				return $fields;
			}

			//$in_theme = UM()->mail()->template_in_theme( $email_key );
			$in_theme = false;

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_admin_settings_email_section_fields
			 * @description Extend FMWP Email Settings
			 * @input_vars
			 * [{"var":"$settings","type":"array","desc":"FMWP Email Settings"},
			 * {"var":"$email_key","type":"string","desc":"Email Key"}]
			 * @change_log
			 * ["Since: 1.0"]
			 * @usage add_filter( 'fmwp_admin_settings_email_section_fields', 'function_name', 10, 2 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_admin_settings_email_section_fields', 'my_admin_settings_email_section', 10, 2 );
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
					'label'         => $email_notifications[ $email_key ]['title'],
					'helptip'       => $email_notifications[ $email_key ]['description'],
				),
				array(
					'id'            => $email_key . '_sub',
					'type'          => 'text',
					'label'         => __( 'Subject Line', 'forumwp' ),
					'helptip'       => __( 'This is the subject line of the e-mail', 'forumwp' ),
					'conditional'   => array( $email_key . '_on', '=', 1 ),
				),
				array(
					'id'            => $email_key,
					'type'          => 'email_template',
					'label'         => __( 'Message Body', 'forumwp' ),
					'helptip'       => __( 'This is the content of the e-mail', 'forumwp' ),
					'value'         => FMWP()->mail()->get_template( $email_key ),
					'in_theme'      => $in_theme,
					'conditional'   => array( $email_key . '_on', '=', 1 ),
				),
			), $email_key );

			return $fields;
		}



		/**
		 *
		 */
		function before_licenses_save() {
			if ( empty( $_POST['fmwp_options']['licenses_settings'] ) ) {
				return;
			}

			foreach ( $_POST['fmwp_options'] as $key => $value ) {
				if ( $key == 'licenses_settings' ) {
					continue;
				}

				$this->previous_licenses[ $key ] = FMWP()->options()->get( $key );
			}
		}


		/**
		 *
		 */
		function licenses_save() {
			if ( empty( $_POST['fmwp_options']['licenses_settings'] ) ) {
				return;
			}

			unset( $_POST['fmwp_options']['licenses_settings'] );

			foreach ( $_POST['fmwp_options'] as $slug => $value ) {
				$edd_action = '';
				$license_key = '';

				delete_transient( "fmwp_{$slug}_license_message" );
				$license_data = get_option( "fmwp_{$slug}_license_active" );

				if ( ( isset( $license_data->license ) && 'valid' != $license_data->license ) || empty( $this->previous_licenses[ $slug ] ) && ! empty( $value ) || ( ! empty( $this->previous_licenses[ $slug ] ) && ! empty( $value ) && $this->previous_licenses[ $slug ] != $value ) ) {
					$edd_action = 'activate_license';
					$license_key = $value;
				} elseif ( ! empty( $this->previous_licenses[ $slug ] ) && empty( $value ) ) {
					$edd_action = 'deactivate_license';
					$license_key = $this->previous_licenses[ $slug ];
				} elseif ( ! empty( $this->previous_licenses[ $slug ] ) && ! empty( $value ) ) {
					$edd_action = 'check_license';
					$license_key = $value;
				}

				if ( empty( $edd_action ) ) {
					continue;
				}

				$api_params = array(
					'edd_action' => $edd_action,
					'license'    => $license_key,
					'item_name'  => FMWP()->admin()->licenses()->get_item_name( $slug ),
					'version'    => FMWP()->admin()->licenses()->get_version( $slug ),
					'author'     => FMWP()->admin()->licenses()->get_author( $slug ),
					'url'        => home_url(),
				);

				$response = wp_remote_post(
					FMWP()->store_url,
					array(
						'timeout'   => FMWP()->request_timeout,
						'sslverify' => false,
						'body'      => $api_params
					)
				);

				if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {

					$license_data = json_decode( wp_remote_retrieve_body( $response ) );

					if ( $edd_action == 'activate_license' || $edd_action == 'check_license' ) {
						update_option( "fmwp_{$slug}_license_active", $license_data );
						set_transient( "fmwp_{$slug}_license_message", FMWP()->admin()->licenses()->parse_message( $response ), ( 60 * 60 * 24 ) );
					} else {
						delete_option( "fmwp_{$slug}_license_active" );
						delete_transient( "fmwp_{$slug}_license_message" );
					}

				}
			}
		}
	}
}