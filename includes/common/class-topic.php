<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Topic' ) ) {


	/**
	 * Class Topic
	 *
	 * @package fmwp\common
	 */
	class Topic {


		/**
		 * @var array
		 */
		var $statuses = array();


		/**
		 * @var array
		 */
		var $types = array();


		/**
		 * Rewrite constructor.
		 */
		function __construct() {
			$this->statuses = array(
				'open'      => __( 'Open', 'forumwp' ),
				'locked'    => __( 'Locked', 'forumwp' ),
				'pending'   => __( 'Pending', 'forumwp' ),
				'spam'      => __( 'Spam', 'forumwp' ),
				'trash'     => __( 'Trash', 'forumwp' )
			);

			$this->types = array(
				'normal'        => __( 'Normal', 'forumwp' ),
				'pinned'        => __( 'Pinned', 'forumwp' ),
				'announcement'  => __( 'Announcement', 'forumwp' ),
				'global'        => __( 'Global', 'forumwp' ),
			);

			add_action( 'save_post_fmwp_topic', array( &$this, 'save_post' ), 10, 3 );
		}


		/**
		 * @param int $post_ID
		 * @param \WP_Post $post
		 * @param bool $update
		 */
		function save_post( $post_ID, $post, $update ) {
			if ( $update ) {
				return;
			}

			$ip = ! empty( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
			update_post_meta( $post_ID, 'fmwp-author-ip', $ip );
		}


		/**
		 * AJAX get topics
		 */
		function ajax_get_topics() {
			FMWP()->check_ajax_nonce();

			$args = array(
				'post_type'         => 'fmwp_topic',
				'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
				'post_status'       => 'publish',
				'paged'             => $_REQUEST['page'],
			);

			if ( ! empty( $_REQUEST['forum_id'] ) ) {
				$forum = get_post( $_REQUEST['forum_id'] );

				if ( ! empty( $forum ) && ! is_wp_error( $forum ) ) {
					$args = array_merge( $args, array(
						'meta_key'      => 'fmwp_forum',
						'meta_value'    => $_REQUEST['forum_id'],
					) );
				}
			}

			$response = array();
			$topics = get_posts( $args );

			if ( ! empty( $topics ) ) {
				foreach ( $topics as $topic ) {
					$author = get_userdata( $topic->post_author );

					$replies = get_posts( array(
						'post_type'         => 'fmwp_reply',
						'posts_per_page'    => -1,
						'post_status'       => 'publish',
						'meta_key'          => 'fmwp_topic',
						'meta_value'        => $topic->ID,
						'fields'            => array('ID', 'post_author'),
					) );
					$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0;

					$respondents = array();
					foreach ( $replies as $reply ) {
						if ( isset( $respondents[ $reply->post_author ] ) ) {
							continue;
						}

						$respondents[ $reply->post_author ] = array(
							'avatar' => get_avatar( $reply->post_author ),
						);

						if ( count( $respondents ) > 3 ) {
							break;
						}
					}

					$topic_args = array(
						'topic_id'      => $topic->ID,
						'title'         => $topic->post_title,
						'permalink'     => get_permalink( $topic->ID ),
						'author'        => FMWP()->me_or_display_name( $author ),
						'author_url'    => FMWP()->user()->get_profile_link( $author->ID ),
						'author_avatar' => get_avatar( $author->ID ),
						'last_upgrade'  => date_i18n( FMWP()->datetime_format(), strtotime( $topic->post_date ) ),
						'replies'       => $replies_count,
						'respondents'   => array_values( $respondents )
					);

					if ( empty( $_REQUEST['forum_id'] ) ) {
						$forum_id = get_post_meta( $topic->ID, 'fmwp_forum', true );
						$forum = get_post( $forum_id );

						$topic_args['forum'] = $forum->post_title;
						$topic_args['forum_permalink'] = get_permalink( $forum->ID );
					}

					$response[] = $topic_args;
				}
			}

			wp_send_json_success( $response );
		}


		/**
		 * AJAX handler for Create Topic Form
		 *
		 */
		function ajax_create() {
			FMWP()->check_ajax_nonce( 'fmwp-create-topic' );

			if ( ! FMWP()->user()->can_create_topic() ) {
				wp_send_json_error( __( 'You haven\'t capabilities to make this action', 'forumwp' ) );
			}

			if ( empty( $_POST['fmwp-topic'] ) ) {
				wp_send_json_error( __( 'Invalid Data', 'forumwp' ) );
			}

			$request = $_POST['fmwp-topic'];

			if ( empty( $request['forum_id'] ) ) {
				wp_send_json_error( __( 'Empty Forum ID', 'forumwp' ) );
			}

			if ( empty( $request['title'] ) ) {
				wp_send_json_error( __( 'Title is required', 'forumwp' ) );
			}

			$topic_id = $this->create( array(
				'forum_id'  => $request['forum_id'],
				'title'     => $request['title'],
				'content'   => $request['content'],
				'type'      => $request['type'],
				'status'    => $request['status'],
				'tags'      => $request['tags']
			) );

			if ( ! empty( $request['subscribe'] ) ) {
				FMWP()->user()->subscribe_forum( get_current_user_id(), $request['forum_id'] );
				FMWP()->user()->subscribe_topic( get_current_user_id(), $topic_id );
			}

			$response = $this->get_data( $topic_id );

			wp_send_json_success( $response );
		}


		/**
		 * Create Topic
		 *
		 * @param array $data
		 *
		 * @return int
		 */
		function create( $data ) {
			$author = ! empty( $data['author_id'] ) ? $data['author_id'] : get_current_user_id();

			$topic_id = wp_insert_post( array(
				'post_type'     => 'fmwp_topic',
				'post_status'   => 'publish',
				'post_title'    => $data['title'],
				'post_content'  => $data['content'],
				'post_author'   => $author,
			) );

			update_post_meta( $topic_id, 'fmwp_forum', $data['forum_id'] );
			update_post_meta( $topic_id, 'fmwp_type', $data['type'] );
			update_post_meta( $topic_id, 'fmwp_status', $data['status'] );

			if ( ! empty( $data['tags'] ) ) {
				if ( ! is_array( $data['tags'] ) ) {
					$list = preg_split( '/[\s,]+/', trim( $data['tags'] ) );
					if ( is_array( $list ) ) {
						$data['tags'] = array_filter( $list );
					}
				} else {
					$data['tags'] = array_filter( $data['tags'] );
				}

				$ids = array();
				foreach ( $data['tags'] as $name ) {
					$term = get_term_by( 'name', $name, 'fmwp_topic_tag' );
					if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
						$ids[] = $term->term_id;
					}
				}

				wp_set_post_terms( $topic_id, $ids, 'fmwp_topic_tag' );
			}

			return $topic_id;
		}



		/**
		 * @param int $topic_id
		 * @param string $output
		 *
		 * @return bool
		 */
		function get_data( $topic_id, $output = ARRAY_A ) {
			if ( empty( $topic_id ) ) {
				return false;
			}

			$topic = get_post( $topic_id, $output );

			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				return false;
			}

			return $topic;
		}


		/**
		 * Get Topic subscribers
		 *
		 * @param $topic_id
		 *
		 * @return array
		 */
		function get_subscribers( $topic_id ) {
			$users = get_users( array(
				'meta_query'    => array(
					array(
						'key'      => 'fmwp_topic_subscriptions',
						'value'    => serialize( strval( $topic_id ) ),
						'compare'  => 'LIKE'
					),
				),
				'fields'        => 'ids'
			) );

			if ( empty( $users ) || is_wp_error( $users ) ) {
				return array();
			}

			return $users;
		}
	}
}