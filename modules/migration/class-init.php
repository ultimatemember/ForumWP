<?php
namespace fmwpm\migration;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\migration\Init' ) ) {


	/**
	 * Class Init
	 *
	 * @package fmwpm\likes
	 */
	final class Init {


		/**
		 * @var string
		 */
		private $slug = 'migration';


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

			add_filter( 'fmwp_modules_settings_sections', array( &$this, 'add_settings_section' ), 10, 1 );

			add_action( 'fmwp_settings_page_modules_migration_before_section', array( &$this, 'add_settings_migration_section' ), 10, 1 );

			if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
				add_action( 'wp_ajax_fmwp_run_migration_forums_bbpress', array( $this, 'fmwp_run_migration_forums_bbpress' ) );
				add_action( 'wp_ajax_fmwp_run_migration_topics_bbpress', array( $this, 'fmwp_run_migration_topics_bbpress' ) );
				add_action( 'wp_ajax_fmwp_run_migration_replies_bbpress', array( $this, 'fmwp_run_migration_replies_bbpress' ) );
			}
		}


		/**
		 * Add module's settings section
		 *
		 * @param $sections
		 *
		 * @return mixed
		 */
		function add_settings_section( $sections ) {
			$data = FMWP()->modules()->get_data( $this->slug );

			$sections[ $this->slug ] = array(
				'title'     => $data['title'],
				'fields'    => array(
					array(
						'id'        => 'run_migration',
						'type'      => 'hidden',
						'label'     => __( 'Max image size (in bytes)', 'forumwp' ),
						'helptip'   => __( 'Set image size limitation, by default 10Mb', 'forumwp' ),
						'size'      => 'small',
					),
				),
			);

			return $sections;
		}


		function add_settings_migration_section( $settings_section ){ ?>
			<div class="fmwp-wrap">
				<h2><?php _e( 'Migration forums from bbPress', 'forumwp' ) ?></h2>
				<ul style="list-style: inside;">
					<li><?php _e( 'Create full site\'s backup.', 'forumwp' ) ?></li>
					<li><?php _e( 'Set maintenance mode (if you need)', 'forumwp' ) ?></li>
					<li><?php _e( 'You have nice Internet connection', 'forumwp' ) ?></li>
				</ul>
				<p><?php _e( 'After the click to "Run migration" button, the migration process will be started. All information will be displayed in "migration Log" field.', 'forumwp' ); ?></p>
				<p><?php _e( 'If the migration was successful, you will see a corresponding message. Otherwise, contact technical support if the migration failed.', 'forumwp' ); ?></p>
				<div id="migration_log" style="width: 100%;height:300px; overflow: auto;border: 1px solid #a1a1a1;margin: 0 0 10px 0;"></div>
				<div>
					<input type="button" id="run_migration" class="button button-primary" value="<?php esc_attr_e( 'Run migration', 'forumwp' ) ?>"/>
				</div>
			</div>

			<script type="text/javascript">
				// var um_packages;

				jQuery( document ).ready( function() {
					jQuery( '#run_migration' ).click( function() {
						jQuery(this).prop( 'disabled', true );

						fmwp_add_migration_log( 'Migration Process Started...' );
						fmwp_add_migration_log( 'Get bbPress forums...' );

						jQuery.ajax({
							url: '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ) ?>',
							type: 'POST',
							dataType: 'json',
							data: {
								action: 'fmwp_run_migration_forums_bbpress',
								nonce: fmwp_admin_data.nonce
							},
							success: function( response ) {
								console.log(response);
								var fmwp_forums_migrated = response.data.migrate_forums;
								// console.log(fmwp_forums_migrated);
								if ( fmwp_forums_migrated === 'success' ){
									fmwp_add_migration_log( 'bbPress forums migrated' );
									fmwp_topics_migration();
								} else {
									fmwp_wrong_ajax();
								}

							},
							error: function() {
								fmwp_something_wrong();
							}
						});
					});
				});

				function fmwp_topics_migration() {

					fmwp_add_migration_log( '<br />=================================================================' );
					fmwp_add_migration_log( 'Get bbPress topics...' );
					jQuery.ajax({
						url: '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ) ?>',
						type: 'POST',
						dataType: 'json',
						data: {
							action: 'fmwp_run_migration_topics_bbpress',
							nonce: fmwp_admin_data.nonce
						},
						success: function( response ) {
							console.log(response);
							var fmwp_topics_migrated = response.data.migrate_topics;
							if ( fmwp_topics_migrated === 'success' ){
								fmwp_add_migration_log( 'bbPress topics migrated' );
								fmwp_replies_migration();
							} else {
								fmwp_wrong_ajax();
							}
						},
						error: function() {
							fmwp_something_wrong();
						}
					});

				}


				function fmwp_replies_migration() {

					fmwp_add_migration_log( '<br />=================================================================' );
					fmwp_add_migration_log( 'Get bbPress replies...' );
					jQuery.ajax({
						url: '<?php echo esc_js( admin_url( 'admin-ajax.php' ) ) ?>',
						type: 'POST',
						dataType: 'json',
						data: {
							action: 'fmwp_run_migration_replies_bbpress',
							nonce: fmwp_admin_data.nonce
						},
						success: function( response ) {
							console.log(response);
							var fmwp_replies_migrated = response.data.migrate_replies;
							if ( fmwp_replies_migrated === 'success' ){
								fmwp_add_migration_log( 'bbPress replies migrated' );
								fmwp_add_migration_log( '<br />=================================================================' );
								fmwp_add_migration_log( 'Migration finished' );
							} else {
								fmwp_wrong_ajax();
							}
						},
						error: function() {
							fmwp_something_wrong();
						}
					});

				}


				/**
				 *
				 * @param line
				 */
				function fmwp_add_migration_log( line ) {
					console.log(line)
					var log_field = jQuery( '#migration_log' );
					var previous_html = log_field.html();
					log_field.html( previous_html + line + "<br />" );
				}

				function fmwp_wrong_ajax() {
					fmwp_add_migration_log( 'Wrong AJAX response...' );
					fmwp_add_migration_log( 'Your migration was crashed, please contact with support' );
				}

				function fmwp_something_wrong() {
					fmwp_add_migration_log( 'Something went wrong with AJAX request...' );
					fmwp_add_migration_log( 'Your migration was crashed, please contact with support' );
				}
			</script>
			<?php
		}


		function fmwp_run_migration_forums_bbpress( $forum_parent = null, $cat_id = null ) {
			FMWP()->admin()->check_ajax_nonce();

			global $wpdb;

			$check_forums = $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'forum'" );
			if ( ! $check_forums ) {
				wp_send_json_success( array( 'migrate_forums' => 'success' ) );
			}

			if ( ! $cat_id ) {
				$cat_id = 0;
			}

			if ( ! $forum_parent ) {
				$forum_parent = 0;
			}


			$forum_id = $wpdb->get_row( "SELECT * FROM {$wpdb->posts} WHERE post_parent = $forum_parent AND post_type = 'forum'" );

			if( ! empty ( $forum_id ) ) {

				$child_id = $wpdb->get_row( "SELECT * FROM {$wpdb->posts} WHERE post_parent = $forum_id->ID AND post_type = 'forum'" );

				$cat_id = $this->fmwp_check_forum_category( $forum_id, $cat_id );

				if ( ! empty ( $child_id ) ) {


					$this->fmwp_run_migration_forums_bbpress( $child_id->ID, $cat_id );

				} else {

					$this->fmwp_edit_forum( $forum_id, $cat_id );
					$this->fmwp_run_migration_forums_bbpress();
				}

			} else {

				$this->fmwp_edit_forum( $forum_parent );
				$this->fmwp_run_migration_forums_bbpress();

			}

		}


		function fmwp_check_forum_category( $forum, $cat_id = null ){
			global $wpdb;

			if( ! is_object ( $forum ) ){
				$forum = $wpdb->get_row( "SELECT * FROM {$wpdb->posts} WHERE ID = $forum" );
			}

			if ( ! $cat_id ){
				$cat_id = 0;
			}

			$term_id = $wpdb->get_var( "SELECT term_id FROM {$wpdb->terms} WHERE name = '" .$forum->post_title . "'" );



			if ( $term_id ) {
				if ( $cat_id != 0 ){
					$wpdb->update( $wpdb->term_taxonomy,
						array( 'parent' => $cat_id ),
						array( 'term_id' => $term_id )
					);
				}
			} else {
				$insert_forum_cat = array(
					'cat_name'				=> $forum->post_title,
					'category_description'	=> $forum->post_content,
					'category_nicename'		=> $forum->post_name,
					'category_parent'		=> $cat_id,
					'taxonomy'				=> 'fmwp_forum_category'
				);
				$term_id = wp_insert_category( $insert_forum_cat );
			}

			return $term_id;
		}


		function fmwp_edit_forum( $forum, $cat_id = null ) {
			if( ! is_object ( $forum ) ){
				global $wpdb;
				$forum = $wpdb->get_row( "SELECT * FROM {$wpdb->posts} WHERE ID = $forum" );
			}


			$forum_guid = str_replace( 'post_type=forum', 'post_type=fmwp_forum', $forum->guid );
			if ( get_post_meta( $forum->ID, '_bbp_status', true ) == 'closed' ) {
				$forum_status = 'fmwp_locked';
			} else {
				$forum_status = 'publish';
			}

			$new_data = array(
				'ID'				=> $forum->ID,
				'post_type'			=> 'fmwp_forum',
				'post_parent'		=> 0,
				'post_title'		=> $forum->post_title,
				'post_content'		=> $forum->post_content,
				'post_excerpt'		=> $forum->post_excerpt,
				'post_status'		=> $forum->post_status,
				'post_date'			=> $forum->post_date,
				'post_date_gmt'		=> $forum->post_date_gmt,
				'post_modified'		=> $forum->post_modified,
				'post_modified_gmt'	=> $forum->post_modified_gmt,
				'guid'				=> $forum_guid,
				'meta_input'		=> array(
					'fmwp_status'		=> $forum_status,
					'fmwp_visibility'	=> $forum->post_status,
					'fmwp_order'		=> '',
					'fmwp_template'		=> '',
					'fmwp_icon_bgcolor'	=> '',
					'fmwp_icon_color'	=> '',
					'fmwp_last_update'	=> '',
				),
				'tax_input'			=> array(
					'fmwp_forum_category' => array( $cat_id )
				),
			);

			wp_insert_post( $new_data, true );
		}


		function fmwp_run_migration_topics_bbpress(){
			FMWP()->admin()->check_ajax_nonce();

			global $wpdb;

			$wpdb->update( $wpdb->term_taxonomy,
				array( 'taxonomy' => 'fmwp_topic_tag' ),
				array( 'taxonomy' => 'topic-tag' )
			);

			$args = array( 'post_type' => 'topic', 'posts_per_page' => -1 );
			$topics = get_posts( $args );

			if ( $topics ) {
				foreach ( $topics as $topic ) {
					$topic_guid = get_site_url() . '/topic&p=' . $topic->ID;
					if ( $topic->post_status == 'closed' ){
						$post_status = 'fmwp_locked';
					} elseif ( $topic->post_status == 'spam' ) {
						$post_status = 'fmwp_spam';
					} else {
						$post_status = $topic->post_status;
					}
					$last_update = strtotime( get_post_meta( $topic->ID, '_bbp_last_active_time', true ) );
					$new_data = array(
						'ID'				=> $topic->ID,
						'post_type'			=> 'fmwp_topic',
						'post_parent'		=> 0,
						'post_title'		=> $topic->post_title,
						'post_content'		=> $topic->post_content,
						'post_excerpt'		=> $topic->post_excerpt,
						'post_status'		=> $post_status,
						'post_date'			=> $topic->post_date,
						'post_date_gmt'		=> $topic->post_date_gmt,
						'post_modified'		=> $topic->post_modified,
						'post_modified_gmt'	=> $topic->post_modified_gmt,
						'guid'				=> $topic_guid,
						'meta_input'		=> array(
							'fmwp_last_update'		=> $last_update,
							'fmwp_likes'			=> array(),
							'fmwp_likes_count'		=> 0,
							'fmwp_views'			=> 0,
							'fmwp_count_replies'	=> get_post_meta( $topic->ID, '_bbp_reply_count', true ),
							'fmwp_forum'			=> $topic->post_parent,
							'fmwp_type'				=> 'normal',
							'fmwp_type_order'		=> 4,
							'fmwp_status'			=> 'open',
							'fmwp_original_content'	=> $topic->post_content,
							'fmwp_template'			=> ''
						),
					);

					wp_insert_post( $new_data, true );
				}
			}
			wp_reset_postdata();

			wp_send_json_success( array( 'migrate_topics' => 'success' ) );
		}


		function fmwp_run_migration_replies_bbpress(){
			FMWP()->admin()->check_ajax_nonce();

			$args = array( 'post_type' => 'reply', 'posts_per_page' => -1 );
			$replies = get_posts( $args );
			if ( $replies ) {
				foreach ( $replies as $reply ) {
					$reply_guid = get_site_url() . '/fmwp_reply&p=' . $reply->ID;

					$new_data = array(
						'ID'				=> $reply->ID,
						'post_type'			=> 'fmwp_reply',
						'post_parent'		=> 0,
						'post_title'		=> get_the_title( $reply->ID ),
						'post_content'		=> $reply->post_content,
						'post_excerpt'		=> $reply->post_excerpt,
						'post_status'		=> $reply->post_status,
						'post_date'			=> $reply->post_date,
						'post_date_gmt'		=> $reply->post_date_gmt,
						'post_modified'		=> $reply->post_modified,
						'post_modified_gmt'	=> $reply->post_modified_gmt,
						'guid'				=> $reply_guid,
						'meta_input'		=> array(
							'fmwp_likes'			=> array(),
							'fmwp_likes_count'		=> 0,
							'fmwp_forum'			=> get_post_meta( $reply->ID, '_bbp_forum_id', true ),
							'fmwp_topic'			=> get_post_meta( $reply->ID, '_bbp_topic_id', true ),
							'fmwp_original_content'	=> $reply->post_content,
						),
					);

					wp_insert_post( $new_data, true );
				}
			}
			wp_reset_postdata();

			global $wpdb;
			$wpdb->query(
				"DELETE
				FROM {$wpdb->postmeta}
				WHERE meta_key LIKE '_bbp_%'"
			);
			$wpdb->query(
				"DELETE
				FROM {$wpdb->usermeta}
				WHERE meta_key LIKE 'wp__bbp_%'"
			);

			wp_send_json_success( array( 'migrate_replies' => 'success' ) );
		}


	}
}


//					if ( get_post_meta( $forum_id, '_bbp_forum_type', true ) == 'category' ) {
//
////						$forum = get_post( $forum_id );
//						$insert_forum_cat = array(
//							'cat_name'				=> $forum_id['post_title'],
//							'category_description'	=> $forum_id['post_content'],
//							'category_nicename'		=> $forum_id['>post_name'],
//							'category_parent'		=> $cat_id,
//							'taxonomy'				=> 'fmwp_forum_category'
//						);
//						wp_insert_category( $insert_forum_cat );
//
//					}