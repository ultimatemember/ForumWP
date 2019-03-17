<?php if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'FMWP_Functions' ) ) {


	/**
	 * Class FMWP_Functions
	 */
	class FMWP_Functions {


		/**
		 * @var bool CPU Links Structure
		 */
		var $is_permalinks;


		/**
		 * @var string Standard or Minified versions
		 */
		var $scrips_prefix = '';


		/**
		 * FMWP_Functions constructor.
		 */
		function __construct() {
		}


		/**
		 * Check frontend nonce
		 *
		 * @param bool $action
		 */
		function check_ajax_nonce( $action = false ) {
			$nonce = isset( $_REQUEST['nonce'] ) ? $_REQUEST['nonce'] : '';
			$action = empty( $action ) ? 'fmwp-frontend-nonce' : $action;

			if ( ! wp_verify_nonce( $nonce, $action ) ) {
				wp_send_json_error( __( 'Wrong Frontend Nonce', 'forumwp' ) );
			}
		}


		/**
		 * Get datetime format from WP native option
		 *
		 * @param string $data
		 *
		 * @return string
		 */
		function datetime_format( $data = 'all' ) {
			switch ( $data ) {
				case 'date':
					$date = get_option( 'date_format' );
					break;
				case 'time':
					$date = get_option( 'time_format' );
					break;
				case 'all':
				default:
					$date = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
					break;
			}

			return $date;
		}


		/**
		 * @param $array
		 * @param $key
		 * @param $insert_array
		 *
		 * @return mixed
		 */
		function array_insert_before( $array, $key, $insert_array ) {
			$index = array_search( $key, array_keys( $array ) );
			if ( $index === false ) {
				return $array;
			}

			$array = array_slice( $array, 0, $index, true ) +
			       $insert_array +
			       array_slice( $array, $index, count( $array ) - 1, true );

			return $array;
		}


		/**
		 * Return username of $user or "Me" if it's my user ID
		 *
		 * @param \WP_User $user
		 *
		 * @return string
		 */
		function me_or_display_name( $user ) {
			if ( is_user_logged_in() && $user->ID === get_current_user_id() ) {
				return __( 'Me', 'forumwp' );
			}

			return ! empty( $user->display_name ) ? $user->display_name : $user->user_login;
		}


		/**
		 * What type of request is this?
		 *
		 * @param string $type String containing name of request type (ajax, frontend, cron or admin)
		 *
		 * @return bool
		 */
		public function is_request( $type ) {
			switch ( $type ) {
				case 'admin' :
					return is_admin();
				case 'ajax' :
					return defined( 'DOING_AJAX' );
				case 'cron' :
					return defined( 'DOING_CRON' );
				case 'frontend' :
					return ( ! is_admin() || defined( 'DOING_AJAX' ) ) && ! defined( 'DOING_CRON' );
			}

			return false;
		}


		/**
		 * Get Custom Post Types arguments
		 *
		 * @return array
		 */
		function get_cpt() {
			$cpt = array(
				'fmwp_forum' => array(
					'labels'              => array(
						'name'                  => __( 'Forums', 'forumwp' ),
						'singular_name'         => __( 'Forum', 'forumwp' ),
						'menu_name'             => _x( 'Forums', 'Admin menu name', 'forumwp' ),
						'add_new'               => __( 'Add New Forum', 'forumwp' ),
						'add_new_item'          => __( 'Add New Forum', 'forumwp' ),
						'edit'                  => __( 'Edit', 'forumwp' ),
						'edit_item'             => __( 'Edit Forum', 'forumwp' ),
						'new_item'              => __( 'New Forum', 'forumwp' ),
						'view'                  => __( 'View Forum', 'forumwp' ),
						'view_item'             => __( 'View Forum', 'forumwp' ),
						'search_items'          => __( 'Search Forums', 'forumwp' ),
						'not_found'             => __( 'No Forums found', 'forumwp' ),
						'not_found_in_trash'    => __( 'No Forums found in trash', 'forumwp' ),
						'parent'                => __( 'Parent Forum', 'forumwp' ),
						'featured_image'        => __( 'Forum Image', 'forumwp' ),
						'set_featured_image'    => __( 'Set forum image', 'forumwp' ),
						'remove_featured_image' => __( 'Remove forum image', 'forumwp' ),
						'use_featured_image'    => __( 'Use as forum image', 'forumwp' ),
					),
					'description'         => __( 'This is where you can add new forums.', 'forumwp' ),
					'public'              => true,
					'menu_icon'           => 'dashicons-format-chat',
					'show_ui'             => true,
					'capability_type'     => 'fmwp_forum',
					'show_in_menu'        => false,
					'map_meta_cap'        => true,
					'publicly_queryable'  => true,
					'exclude_from_search' => false,
					'hierarchical'        => false,
					'rewrite'             => array(
						'slug'       => FMWP()->options()->get( 'forum_slug' ),
						'with_front' => false,
						'feeds'      => true,
					),
					'query_var'           => true,
					'supports'            => array( 'title', 'editor', 'thumbnail', 'author' ),
					'has_archive'         => false,
					'show_in_nav_menus'   => false,
					'show_in_rest'        => true,
					'taxonomies'            => array('fmwp_forum_category')
				),
				'fmwp_topic' => array(
					'labels'              => array(
						'name'               => __( 'Topics', 'forumwp' ),
						'singular_name'      => __( 'Topic', 'forumwp' ),
						'menu_name'          => _x( 'Topics', 'Admin menu name', 'forumwp' ),
						'add_new'            => __( 'Add Topic', 'forumwp' ),
						'add_new_item'       => __( 'Add New Topic', 'forumwp' ),
						'edit'               => __( 'Edit', 'forumwp' ),
						'edit_item'          => __( 'Edit Topic', 'forumwp' ),
						'new_item'           => __( 'New Topic', 'forumwp' ),
						'view'               => __( 'View Topic', 'forumwp' ),
						'view_item'          => __( 'View Topic', 'forumwp' ),
						'search_items'       => __( 'Search Topics', 'forumwp' ),
						'not_found'          => __( 'No Topics found', 'forumwp' ),
						'not_found_in_trash' => __( 'No Topics found in trash', 'forumwp' ),
					),
					'public'              => true,
					'show_ui'             => true,
					'capability_type'     => 'fmwp_topic',
					'show_in_menu'        => false,
					'map_meta_cap'        => true,
					'publicly_queryable'  => true,
					'exclude_from_search' => false,
					'hierarchical'        => false,
					'rewrite'             => array(
						'slug'       => FMWP()->options()->get( 'topic_slug' ),
						'with_front' => false,
						'feeds'      => true,
					),
					'query_var'           => true,
					'supports'            => array( 'title', 'editor', 'author' ),
					'has_archive'         => false,
					'show_in_nav_menus'   => false,
					'show_in_rest'        => true,
					'taxonomies'          => array( 'fmwp_topic_tag' )
				),
				'fmwp_reply' => array(
					'labels'              => array(
						'name'               => __( 'Replies', 'forumwp' ),
						'singular_name'      => __( 'Reply', 'forumwp' ),
						'menu_name'          => _x( 'Replies', 'Admin menu name', 'forumwp' ),
						'add_new'            => __( 'Add Reply', 'forumwp' ),
						'add_new_item'       => __( 'Add New Reply', 'forumwp' ),
						'edit'               => __( 'Edit', 'forumwp' ),
						'edit_item'          => __( 'Edit Reply', 'forumwp' ),
						'new_item'           => __( 'New Reply', 'forumwp' ),
						'view'               => __( 'View Reply', 'forumwp' ),
						'view_item'          => __( 'View Reply', 'forumwp' ),
						'search_items'       => __( 'Search Replies', 'forumwp' ),
						'not_found'          => __( 'No Replies found', 'forumwp' ),
						'not_found_in_trash' => __( 'No Replies found in trash', 'forumwp' ),
					),
					'public'              => true,
					'show_ui'             => true,
					'capability_type'     => array( 'fmwp_reply', 'fmwp_replies' ),
					'capabilities'        => array( 'create_posts' => 'create_fmwp_replies' ), //add this capability to remove an ability to create Reply via wp-admin
					'show_in_menu'        => false,
					'map_meta_cap'        => true,
					'publicly_queryable'  => true,
					'exclude_from_search' => false,
					'hierarchical'        => false,
					'rewrite'             => array(
						'slug'       => FMWP()->options()->get( 'reply_slug' ),
						'with_front' => false,
						'feeds'      => true,
					),
					'query_var'           => true,
					'supports'            => array( 'title', 'editor', 'author' ),
					'has_archive'         => false,
					'show_in_nav_menus'   => false,
					'show_in_rest'        => true,
				)
			);


			if ( ! FMWP()->options()->get( 'forum_categories' ) ) {
				unset( $cpt['fmwp_forum']['taxonomies'] );
			}

			if ( ! FMWP()->options()->get( 'topic_tags' ) ) {
				unset( $cpt['fmwp_topic']['taxonomies'] );
			}

			return apply_filters( 'fmwp_cpt_list', $cpt );
		}


		/**
		 * Get Custom Taxonomies arguments
		 *
		 * @return array
		 */
		function get_taxonomies() {
			$taxonomies = array(
				'fmwp_forum_category'   => array(
					'post_types'    => array( 'fmwp_forum' ),
					'tax_args'      => array(
						'labels'                => array(
							'name'                       => __( 'Forum Categories', 'forumwp' ),
							'singular_name'              => __( 'Forum Category', 'forumwp' ),
							'menu_name'                  => _x( 'Forum Categories', 'Admin menu name', 'forumwp' ),
							'search_items'               => __( 'Search Forum Categories', 'forumwp' ),
							'all_items'                  => __( 'All Forum Categories', 'forumwp' ),
							'edit_item'                  => __( 'Edit Forum Category', 'forumwp' ),
							'update_item'                => __( 'Update Forum Category', 'forumwp' ),
							'add_new_item'               => __( 'Add New Forum Category', 'forumwp' ),
							'new_item_name'              => __( 'New Forum Category Name', 'forumwp' ),
							'popular_items'              => __( 'Popular Forum Categories', 'forumwp' ),
							'separate_items_with_commas' => __( 'Separate Forum Categories with commas', 'forumwp' ),
							'add_or_remove_items'        => __( 'Add or remove Forum Categories', 'forumwp' ),
							'choose_from_most_used'      => __( 'Choose from the most used Forum Categories', 'forumwp' ),
							'not_found'                  => __( 'No Forum Categories found', 'forumwp' ),
						),
						'hierarchical'  => true,
						'label'         => __( 'Forum Categories', 'forumwp' ),
						'show_ui'       => true,
						'show_in_menu'  => false,
						'query_var'     => true,
						'capabilities'  => array(
							'manage_terms' => 'manage_fmwp_forum_categories',
							'edit_terms'   => 'edit_fmwp_forum_categories',
							'delete_terms' => 'delete_fmwp_forum_categories',
							'assign_terms' => 'edit_fmwp_forums',
						),
						'rewrite'               => array(
							'slug'       => _x( FMWP()->options()->get( 'forum_category_slug' ), 'slug', 'forumwp' ),
							'with_front' => false,
						),
						'show_in_rest'      => true
					),
				),
				'fmwp_topic_tag'        => array(
					'post_types'    => array( 'fmwp_topic' ),
					'tax_args'      => array(
						'labels'                => array(
							'name'                       => __( 'Topic Tags', 'forumwp' ),
							'singular_name'              => __( 'Topic Tag', 'forumwp' ),
							'menu_name'                  => _x( 'Topic Tags', 'Admin menu name', 'forumwp' ),
							'search_items'               => __( 'Search Topic Tags', 'forumwp' ),
							'all_items'                  => __( 'All Topic Tags', 'forumwp' ),
							'edit_item'                  => __( 'Edit Topic Tag', 'forumwp' ),
							'update_item'                => __( 'Update Topic Tag', 'forumwp' ),
							'add_new_item'               => __( 'Add New Topic Tag', 'forumwp' ),
							'new_item_name'              => __( 'New Topic Tag Name', 'forumwp' ),
							'popular_items'              => __( 'Popular Topic Tags', 'forumwp' ),
							'separate_items_with_commas' => __( 'Separate Topic Tags with commas', 'forumwp' ),
							'add_or_remove_items'        => __( 'Add or remove Topic Tags', 'forumwp' ),
							'choose_from_most_used'      => __( 'Choose from the most used Topic tags', 'forumwp' ),
							'not_found'                  => __( 'No Topic Tags found', 'forumwp' ),
						),
						'hierarchical'          => false,
						'label'                 => __( 'Topic Tags', 'forumwp' ),
						'show_ui'               => true,
						'show_in_menu'          => false,
						'query_var'             => true,
						'capabilities'          => array(
							'manage_terms' => 'manage_fmwp_topic_tags',
							'edit_terms'   => 'edit_fmwp_topic_tags',
							'delete_terms' => 'delete_fmwp_topic_tags',
							'assign_terms' => 'edit_fmwp_topics',
						),
						'rewrite'               => array(
							'slug'       => _x( FMWP()->options()->get( 'topic_tag_slug' ), 'slug', 'forumwp' ),
							'with_front' => false,
						),
						'show_in_rest'      => true
					),
				)
			);

			if ( ! FMWP()->options()->get( 'forum_categories' ) ) {
				unset( $taxonomies['fmwp_forum_category'] );
			}

			if ( ! FMWP()->options()->get( 'topic_tags' ) ) {
				unset( $taxonomies['fmwp_topic_tag'] );
			}

			return apply_filters( 'fmwp_custom_taxonomies_list', $taxonomies );
		}


		/**
		 * Get FMWP Post Statuses
		 *
		 * @return array
		 */
		function get_post_statuses() {
			$order_statuses = apply_filters( 'fmwp_custom_post_statuses',
				array(
					'fmwp_reported'    => array(
						'label'                     => _x( 'Reported', 'Reply status', 'forumwp' ),
						'public'                    => false,
						'exclude_from_search'       => false,
						'show_in_admin_all_list'    => true,
						'show_in_admin_status_list' => true,
						'label_count'               => _n_noop( 'Reported <span class="count">(%s)</span>', 'Reported <span class="count">(%s)</span>', 'forumwp' ),
					),
					'fmwp_locked'    => array(
						'label'                     => _x( 'Locked', 'Locked status', 'forumwp' ),
						'public'                    => false,
						'exclude_from_search'       => false,
						'show_in_admin_all_list'    => true,
						'show_in_admin_status_list' => true,
						'label_count'               => _n_noop( 'Locked <span class="count">(%s)</span>', 'Locked <span class="count">(%s)</span>', 'forumwp' ),
					),
					'fmwp_spam'    => array(
						'label'                     => _x( 'Spam', 'Spam status', 'forumwp' ),
						'public'                    => false,
						'exclude_from_search'       => false,
						'show_in_admin_all_list'    => true,
						'show_in_admin_status_list' => true,
						'label_count'               => _n_noop( 'Spam <span class="count">(%s)</span>', 'Spam <span class="count">(%s)</span>', 'forumwp' ),
					),
				)
			);

			return $order_statuses;
		}


		/**
		 * Get content link
		 *
		 * @param $content
		 *
		 * @return |null
		 */
		function get_content_link( $content ) {

			$arr_urls = wp_extract_urls( $content );
			if ( ! empty( $arr_urls ) ) {
				foreach ( $arr_urls as $key => $url ) {
//					if ( ! strstr( $url, 'vimeo' ) && ! strstr( $url, 'youtube' ) && ! strstr( $url, 'youtu.be' ) ) {
					return $url;
//					}
				}
			}

			return NULL;
		}


		/**
		 * Check if URL is oEmbed supported
		 *
		 * @param $url
		 *
		 * @return bool|false|string
		 */
		function is_oEmbed( $url ) {

			$providers = array(
				'mixcloud.com'      => array( 'height' => 200 ),
				'soundcloud.com'    => array( 'height' => 200 ),
				'instagram.com'     => array( 'height' => 500, 'width' => 500 ),
				'twitter.com'       => array( 'height' => 500, 'width' => 700 ),
				't.co'              => array( 'height' => 500, 'width' => 700 ),
				'youtube.com'       => array( 'width' => 640, 'height' => 360 ),
				'youtu.be'          => array( 'width' => 640, 'height' => 360 ),
				'kck.st'            => array( 'width' => 640, 'height' => 360 ),
				'imgur.com'         => array( 'width' => 500, 'height' => 500 ),
			);

			$providers = apply_filters( 'fmwp_oembed_providers', $providers );
			foreach ( $providers as $provider => $size ) {
				if ( strstr( $url, $provider ) ) {

					$content = wp_oembed_get( $url, $size );
					if ( 'youtube.com' === $provider ) {
						$content = '<div class="fmwp-video-container">' . $content . '</div>';
					}

					return $content;
				}
			}

			return false;
		}


		/**
		 * @param $content
		 *
		 * @return mixed
		 */
		function parse_embed( $content ) {
			$arr_urls = wp_extract_urls( $content );
			if ( ! empty( $arr_urls ) ) {
				foreach ( $arr_urls as $key => $url ) {
					$shared_link = FMWP()->get_content_link( $url );
					if ( isset( $shared_link ) && $shared_link ) {
						$has_oEmbed = FMWP()->is_oEmbed( $url );
						if ( $has_oEmbed ) {
							$content = str_replace( $shared_link, $has_oEmbed, $content );
						}
					}
				}
			}

			return $content;
		}


		/**
		 * Set url meta
		 *
		 * @param $url
		 * @param $post_id
		 *
		 * @return string
		 */
		function set_url_meta( $url, $post_id ) {

			$request = wp_remote_get( $url );
			$response = wp_remote_retrieve_body( $request );

			$html = new DOMDocument();
			@$html->loadHTML( mb_convert_encoding( $response, 'HTML-ENTITIES', 'UTF-8' ) );
			$tags = NULL;

			$title = $html->getElementsByTagName( 'title' );
			$tags['title'] = $title->item( 0 )->nodeValue;

			foreach ( $html->getElementsByTagName( 'meta' ) as $meta ) {
				if ( $meta->getAttribute( 'property' ) == 'og:image' ) {
					$src = trim( str_replace( '\\', '/', $meta->getAttribute( 'content' ) ) );
					$data = $this->is_image( $src );
					if ( is_array( $data ) ) {
						$tags['image'] = $src;
						$tags['image_width'] = $data[0];
						$tags['image_height'] = $data[1];
					}
				}
				if ( $meta->getAttribute( 'name' ) == 'description' ) {
					$tags['description'] = trim( str_replace( '\\', '/', $meta->getAttribute( 'content' ) ) );
				}
			}

			if ( ! isset( $tags['image'] ) ) {
				$stop = false;
				foreach ( $html->getElementsByTagName( 'img' ) as $img ) {
					if ( $stop == true ) {
						continue;
					}
					$src = trim( str_replace( '\\', '/', $img->getAttribute( 'src' ) ) );
					$data = $this->is_image( $src );
					if ( is_array( $data ) ) {
						$tags['image'] = $src;
						$tags['image_width'] = $data[0];
						$tags['image_height'] = $data[1];
						$stop = true;
					}
				}
			}

			/* Display the meta now */
			if ( isset( $tags['image_width'] ) && $tags['image_width'] <= 400 ) {
				$content = '<span class="post-meta" style="position:relative;min-height: ' . ( absint( $tags['image_height'] / 2 ) - 10 ) . 'px;padding-left:' . $tags['image_width'] / 2 . 'px;"><a href="{post_url}" target="_blank">{post_image} {post_title} {post_excerpt} {post_domain}</a></span>';
			} else {
				$content = '<span class="post-meta"><a href="{post_url}" target="_blank">{post_image} {post_title} {post_excerpt} {post_domain}</a></span>';
			}

			if ( isset( $tags['description'] ) ) {
				if ( isset( $tags['image_width'] ) && $tags['image_width'] <= 400 ) {
					$content = str_replace( '{post_excerpt}', '', $content );
				} else {
					$content = str_replace( '{post_excerpt}', '<span class="post-excerpt">' . $tags['description'] . '</span>', $content );
				}
			} else {
				$content = str_replace( '{post_excerpt}', '', $content );
			}

			if ( isset( $tags['title'] ) ) {
				$content = str_replace( '{post_title}', '<span class="post-title">' . mb_convert_encoding( $tags['title'], 'HTML-ENTITIES', 'UTF-8' ) . '</span>', $content );
			} else {
				$content = str_replace( '{post_title}', '<span class="post-title">' . __( 'Untitled', 'um-activity' ) . '</span>', $content );
			}

			if ( isset( $tags['image'] ) ) {
				if ( isset( $tags['image_width'] ) && $tags['image_width'] <= 400 ) {
					$content = str_replace( '{post_image}', '<span class="post-image" style="position:absolute;left:0;top:0;width:' . $tags['image_width'] / 2 . 'px;"><img src="' . $tags['image'] . '" alt="" title="" class="um-activity-featured-img" /></span>', $content );
				} else {
					$content = str_replace( '{post_image}', '<span class="post-image"><img src="' . $tags['image'] . '" alt="" title="" class="um-activity-featured-img" /></span>', $content );
				}
			} else {
				$content = str_replace( '{post_image}', '', $content );
			}

			$parse = parse_url( $url );

			$content = str_replace( '{post_url}', $url, $content );

			$content = str_replace( '{post_domain}', '<span class="post-domain">' . strtoupper( $parse['host'] ) . '</span>', $content );

			update_post_meta( $post_id, '_shared_link', trim( $content ) );

			return trim( $content );
		}


		/**
		 * Checks if image is valid
		 *
		 * @param $url
		 *
		 * @return array|bool|int
		 */
		function is_image( $url ) {
			$size = @getimagesize( $url );
			if ( isset( $size['mime'] ) && strstr( $size['mime'], 'image' ) &&
			     ! strstr( $size['mime'], 'gif' ) &&
			     ! strstr( $size['mime'], 'png' ) &&
			     isset( $size[0] ) && absint( $size[0] ) > 100 &&
			     isset( $size[1] ) && ( $size[0] / $size[1] >= 1 ) && ( $size[0] / $size[1] <= 3 ) ) {
				return $size;
			}

			return 0;
		}


		/**
		 * Convert hashtags
		 *
		 * @param $content
		 *
		 * @return mixed
		 */
		/*function hashtag_links( $content ) {
			preg_match_all( '/#([\S]+)/', $content, $matches );

			if ( isset( $matches[1] ) && is_array( $matches[1] ) ) {
				foreach ( $matches[1] as $match ) {
					$link = '<a href="' . add_query_arg( 'hashtag', $match, um_get_core_page( 'activity' ) ) . '" class="fmwp-link">#' . $match . '</a>';
					$content = str_replace( '#' . $match, $link, $content );
				}
			}

			return $content;
		}*/


		/**
		 * Convert mentions
		 *
		 * @param $content
		 *
		 * @return mixed
		 */
		function mention_links( $content ) {
			preg_match_all( '/\@([\S]+)/', $content, $matches );

			if ( isset( $matches[1] ) && is_array( $matches[1] ) ) {
				foreach ( $matches[1] as $match ) {
					$user = get_user_by( 'login', $match );
					if ( ! empty( $user ) && ! is_wp_error( $user ) ) {

						$args = apply_filters( 'fmwp_mention_link_args', array(), $user );
						$tag_args = array();
						foreach ( $args as $arg => $value ) {
							$value = esc_attr( $value );
							$tag_args[] = "{$arg}=\"{$value}\"";
						}

						$link = '<a href="' . esc_attr( FMWP()->user()->get_profile_link( $user->ID ) ) . '" class="fmwp-link" ' . implode( ' ', $tag_args ) . '>@' . $match . '</a>';
						$content = str_replace( '@' . $match, $link, $content );
					}
				}
			}

			return $content;
		}


		function is_topic_page() {
			return is_singular( array( 'fmwp_topic' ) );
		}


		function is_forum_page() {
			return is_singular( array( 'fmwp_forum' ) );
		}


		/**
		 * @param int $size
		 * @param string $display
		 * @param bool $echo
		 */
		function ajax_loader( $size, $display = 'absolute_center', $echo = true ) {
			ob_start();

			if ( ! FMWP()->shortcodes()->check_preloader_css( $size, $display ) ) {
				$border = round( $size * 0.08 );
				$font_size = round( $size * 0.7 );

				$style = '';
				if ( $display == 'absolute_center' ) {
					$style = 'position:absolute;left: calc(50% - ' . $font_size . 'px);
					top: calc(50% - ' . $font_size . 'px);';
				}

				$custom_css = '.fmwp-ajax-loading.fmwp-ajax-' . $size . ' {
					border-width:' . $border . 'px;
					font-size:' . $font_size . 'px;' . $style . '
					width:' . $size . 'px;
					height:' . $size . 'px;
				}';

				wp_add_inline_style( 'fmwp-common', $custom_css );
			} ?>

			<div class="fmwp-ajax-loading fmwp-ajax-<?php echo $size ?>"></div>

			<?php if ( $echo ) {
				ob_get_flush();
			}
		}


		/**
		 * @param $key
		 *
		 * @return bool
		 */
		function is_feature_enabled( $key ) {
			$features = FMWP()->options()->get( 'features' );
			return in_array( $key, $features );
		}
	}
}