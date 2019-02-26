<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Profile' ) ) {


	/**
	 * Class Profile
	 *
	 * @package fmwp\common
	 */
	class Profile {


		/**
		 * Profile constructor.
		 */
		function __construct() {
			add_filter( 'fmwp_profile_tab_visible', array( &$this, 'tab_visibility' ), 10, 3 );
		}


		/**
		 *
		 */
		function ajax_get_tab_content() {
			FMWP()->check_ajax_nonce();

			$tabs = array_keys( $this->tabs_list() );

			if ( empty( $_POST['tab'] ) || ! in_array( $_POST['tab'], $tabs ) ) {
				wp_send_json_error( __( 'Invalid Tab', 'forumwp' ) );
			}

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			if ( empty( $_POST['subtab'] ) ) {
				$tab_data = call_user_func( array( &$this, 'get_' . $_POST['tab'] . '_tab_data' ), $user );
			} else {
				$tab_data = call_user_func( array( &$this, 'get_' . $_POST['tab'] . '_' . $_POST['subtab'] .'_subtab_data' ), $user );
			}
			wp_send_json_success( $tab_data );
		}


		/**
		 *
		 */
		function ajax_get_profile_topics() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$data = array();

			$topics = FMWP()->topic()->get_topics_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			foreach ( $topics as $topic ) {
				$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
				$forum = get_post( $forum_id );

				$data[] = array(
					'title'         => $topic->post_title,
					'url'           => get_permalink( $topic->ID ),
					'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
					'forum_url'     => get_permalink( $forum_id ),
					'forum_title'   => $forum->post_title,
					'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
					'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
					'date'          => human_time_diff( strtotime( $topic->post_date ) ),
				);
			}

			wp_send_json_success( $data );
		}


		/**
		 *
		 */
		function ajax_get_profile_replies() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$data = array();

			$replies = FMWP()->reply()->get_replies_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
			) );

			foreach ( $replies as $reply ) {
				$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
				$topic = get_post( $topic_id );
				$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
				$forum = get_post( $forum_id );

				$data[] = array(
					'topic_url'     => get_permalink( $topic_id ),
					'forum_url'     => get_permalink( $forum_id ),
					'content'       => nl2br( $reply->post_content ),
					'topic_title'   => $topic->post_title,
					'forum_title'   => $forum->post_title,
				);
			}

			wp_send_json_success( $data );
		}


		/**
		 *
		 */
		function ajax_get_profile_liked_topics() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$topics = array();

			$topic_likes = FMWP()->topic()->get_likes_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			if ( ! empty( $topic_likes ) ) {
				foreach ( $topic_likes as $topic ) {
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			wp_send_json_success( $topics );
		}


		/**
		 *
		 */
		function ajax_get_profile_liked_replies() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$replies = array();

			$reply_likes = FMWP()->reply()->get_likes_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
			) );

			if ( ! empty( $reply_likes ) ) {
				foreach ( $reply_likes as $reply ) {
					$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
					$topic = get_post( $topic_id );
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$replies[] = array(
						'id' => $reply->ID,
						'topic_url'     => get_permalink( $topic_id ),
						'topic_title'   => $topic->post_title,
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'content'       => apply_filters( 'the_content', $reply->post_content, $reply->ID )
					);
				}
			}

			wp_send_json_success( $replies );
		}


		/**
		 *
		 */
		function ajax_get_profile_bookmarked_topics() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$topics = array();

			$topic_bookmarks = FMWP()->topic()->get_bookmarks_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			if ( ! empty( $topic_bookmarks ) ) {
				foreach ( $topic_bookmarks as $topic ) {
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			wp_send_json_success( $topics );
		}


		/**
		 *
		 */
		function ajax_get_profile_bookmarked_replies() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$replies = array();

			$reply_bookmarks = FMWP()->reply()->get_bookmarks_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
			) );

			if ( ! empty( $reply_bookmarks ) ) {
				foreach ( $reply_bookmarks as $reply ) {
					$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
					$topic = get_post( $topic_id );
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$replies[] = array(
						'id' => $reply->ID,
						'topic_url'     => get_permalink( $topic_id ),
						'topic_title'   => $topic->post_title,
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'content'       => apply_filters( 'the_content', $reply->post_content, $reply->ID )
					);
				}
			}

			wp_send_json_success( $replies );
		}


		/**
		 *
		 */
		function ajax_get_profile_subscribed_forums() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$forums = array();

			$subscribed_forums = FMWP()->forum()->get_subscription_by_user( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'forums_per_page' ),
			) );

			if ( ! empty( $subscribed_forums ) ) {
				foreach ( $subscribed_forums as $forum_id ) {
					$forum = get_post( $forum_id );
					if ( empty( $forum ) || is_wp_error( $forum ) ) {
						continue;
					}

					$forums[] = array(
						'id'        => $forum_id,
						'url'       => get_permalink( $forum_id ),
						'title'     => $forum->post_title,
						'content'   => apply_filters( 'the_content', $forum->post_content, $forum_id ),
						'topics'    => FMWP()->forum()->get_statistics( $forum_id, 'topics' ),
						'posts'     => FMWP()->forum()->get_statistics( $forum_id, 'posts' ),
						'date'      => human_time_diff( strtotime( $forum->post_date ) ),
					);
				}
			}

			wp_send_json_success( $forums );
		}


		/**
		 *
		 */
		function ajax_get_profile_subscribed_topics() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$topics = array();

			$subscribed_topic = FMWP()->topic()->get_subscription_by_user( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			if ( ! empty( $subscribed_topic ) ) {
				foreach ( $subscribed_topic as $topic_id ) {
					$topic = get_post( $topic_id );
					if ( empty( $topic ) || is_wp_error( $topic ) ) {
						continue;
					}

					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			wp_send_json_success( $topics );
		}


		/**
		 * Get subtabs data for JS template
		 *
		 * @param string $tab
		 * @param \WP_User $user
		 *
		 * @return array
		 */
		function get_ajax_subtabs_data( $tab, $user ) {

			$active_subtab = false;
			$submenu_items = FMWP()->profile()->get_profile_subtabs( $user, $tab );
			if ( ! empty( $submenu_items ) ) {
				$slug_array = array_keys( $submenu_items );
				$active_subtab = get_query_var( 'fmwp_profilesubtab' );
				$active_subtab = empty( $active_subtab ) ? $slug_array[0] : $active_subtab;
			}

			$data = array(
				'subtabs'       => empty( $submenu_items ) ? array() : $submenu_items,
				'active_subtab' => $active_subtab,
			);

			return $data;
		}


		/**
		 * @param \WP_User $user
		 *
		 * @return array
		 */
/*		function get_profile_tab_data( $user ) {
			/*$topics = FMWP()->user()->get_topics_count( $user->ID );
			$replies = FMWP()->user()->get_replies_count( $user->ID );

			$date = date_i18n( FMWP()->datetime_format( 'date' ), strtotime( $user->user_registered ) );
			$url = $user->user_url;

			$user_description = get_user_meta( $user->ID, 'description', true );
			$user_description = nl2br( $user_description );

			$data = array(
				/*'topics'            => $topics,
				'replies'           => $replies,
				'user_registered'   => $date,
				'url'               => $url,
				'description'       => $user_description
			);

			return $data;
		}*/


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_edit_tab_data( $user ) {

			$data = array(
				'id'            => $user->ID,
				'login'         => $user->user_login,
				'email'         => $user->user_email,
				'first_name'    => $user->first_name,
				'last_name'     => $user->last_name,
				'url'           => $user->user_url,
				'description'   => get_user_meta( $user->ID, 'description', true )
			);

			return $data;
		}


		/**
		 * @param \WP_User $user
		 *
		 * @return array
		 */
		function get_likes_tab_data( $user ) {

			/*$topics = array();
			$replies = array();

			$topic_likes = FMWP()->topic()->get_likes_by_author( $user->ID, array(
				'paged'             => 1,
				'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
			) );

			if ( ! empty( $topic_likes ) ) {
				foreach ( $topic_likes as $topic ) {
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			$reply_likes = FMWP()->reply()->get_likes_by_author( $user->ID, array(
				'paged'             => 1,
				'posts_per_page'    => FMWP()->options()->get( 'replies_per_page' ),
			) );

			if ( ! empty( $reply_likes ) ) {
				foreach ( $reply_likes as $reply ) {
					$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
					$topic = get_post( $topic_id );
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$replies[] = array(
						'id' => $reply->ID,
						'topic_url'     => get_permalink( $topic_id ),
						'topic_title'   => $topic->post_title,
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'content'       => apply_filters( 'the_content', $reply->post_content, $reply->ID )
					);
				}
			}

			$data = array(
				'topics'    => $topics,
				'replies'   => $replies,
			);*/

			/*$active_subtab = false;
			$submenu_items = FMWP()->profile()->get_profile_subtabs( $user, 'likes' );
			if ( ! empty( $submenu_items ) ) {
				$slug_array = array_keys( $submenu_items );
				$active_subtab = get_query_var( 'fmwp_profilesubtab' );
				$active_subtab = empty( $active_subtab ) ? $slug_array[0] : $active_subtab;
			}

			$data = array(
				'subtabs'       => empty( $submenu_items ) ? array() : $submenu_items,
				'active_subtab' => $active_subtab,
			);*/

			$data = $this->get_ajax_subtabs_data( 'likes', $user );

			return $data;
		}


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_likes_topics_subtab_data( $user ) {
			$topics = array();

			$topic_likes = FMWP()->topic()->get_likes_by_author( $user->ID, array(
				'paged'             => 1,
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			if ( ! empty( $topic_likes ) ) {
				foreach ( $topic_likes as $topic ) {
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			return $topics;
		}


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_likes_replies_subtab_data( $user ) {
			$replies = array();

			$reply_likes = FMWP()->reply()->get_likes_by_author( $user->ID, array(
				'paged'             => 1,
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
			) );

			if ( ! empty( $reply_likes ) ) {
				foreach ( $reply_likes as $reply ) {
					$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
					$topic = get_post( $topic_id );
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$replies[] = array(
						'id' => $reply->ID,
						'topic_url'     => get_permalink( $topic_id ),
						'topic_title'   => $topic->post_title,
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'content'       => apply_filters( 'the_content', $reply->post_content, $reply->ID )
					);
				}
			}

			return $replies;
		}


		/**
		 * @param \WP_User $user
		 *
		 * @return array
		 */
		function get_bookmarks_tab_data( $user ) {
			$data = $this->get_ajax_subtabs_data( 'bookmarks', $user );
			return $data;
		}


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_bookmarks_topics_subtab_data( $user ) {
			$topics = array();

			$topic_bookmarks = FMWP()->topic()->get_bookmarks_by_author( $user->ID, array(
				'paged'             => 1,
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			if ( ! empty( $topic_bookmarks ) ) {
				foreach ( $topic_bookmarks as $topic ) {
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			return $topics;
		}


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_bookmarks_replies_subtab_data( $user ) {
			$replies = array();

			$reply_bookmarks = FMWP()->reply()->get_bookmarks_by_author( $user->ID, array(
				'paged'             => 1,
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
			) );

			if ( ! empty( $reply_bookmarks ) ) {
				foreach ( $reply_bookmarks as $reply ) {
					$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
					$topic = get_post( $topic_id );
					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$replies[] = array(
						'id' => $reply->ID,
						'topic_url'     => get_permalink( $topic_id ),
						'topic_title'   => $topic->post_title,
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'content'       => apply_filters( 'the_content', $reply->post_content, $reply->ID )
					);
				}
			}

			return $replies;
		}


		/**
		 * @param \WP_User $user
		 *
		 * @return array
		 */
		function get_subscriptions_tab_data( $user ) {
			$data = $this->get_ajax_subtabs_data( 'subscriptions', $user );
			return $data;
		}


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_subscriptions_forums_subtab_data( $user ) {
			$forums = array();

			$subscribed_forums = FMWP()->user()->subscription_forums( $user->ID );

			if ( ! empty( $subscribed_forums ) ) {
				foreach ( $subscribed_forums as $forum_id ) {
					$forum = get_post( $forum_id );
					if ( empty( $forum ) || is_wp_error( $forum ) ) {
						continue;
					}

					$forums[] = array(
						'id'        => $forum_id,
						'url'       => get_permalink( $forum_id ),
						'title'     => $forum->post_title,
						'content'   => apply_filters( 'the_content', $forum->post_content, $forum_id ),
						'topics'    => FMWP()->forum()->get_statistics( $forum_id, 'topics' ),
						'posts'     => FMWP()->forum()->get_statistics( $forum_id, 'posts' ),
						'date'      => human_time_diff( strtotime( $forum->post_date ) ),
					);
				}
			}

			return $forums;
		}


		/**
		 * @param $user
		 *
		 * @return array
		 */
		function get_subscriptions_topics_subtab_data( $user ) {
			$topics = array();

			$subscribed_topic = FMWP()->user()->subscription_topics( $user->ID );

			if ( ! empty( $subscribed_topic ) ) {
				foreach ( $subscribed_topic as $topic_id ) {
					$topic = get_post( $topic_id );
					if ( empty( $topic ) || is_wp_error( $topic ) ) {
						continue;
					}

					$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
					$forum = get_post( $forum_id );

					$topics[] = array(
						'id'            => $topic->ID,
						'url'           => get_permalink( $topic->ID ),
						'title'         => $topic->post_title,
						'content'       => apply_filters( 'the_content', $topic->post_content, $topic->ID ),
						'forum_url'     => get_permalink( $forum_id ),
						'forum_title'   => $forum->post_title,
						'replies'       => FMWP()->topic()->get_statistics( $topic->ID, 'replies' ),
						'views'         => FMWP()->topic()->get_statistics( $topic->ID, 'views' ),
						'date'          => human_time_diff( strtotime( $topic->post_date ) ),
					);
				}
			}

			return $topics;
		}


		/**
		 * Profile Tabs
		 *
		 * @return array
		 */
		function tabs_list() {
			$tabs = array(
//				'profile'       => __( 'Profile', 'forumwp' ),
				'topics'        => __( 'Topics', 'forumwp' ),
				'replies'       => __( 'Replies', 'forumwp' ),
				'likes'         => __( 'Likes', 'forumwp' ),
				'bookmarks'     => __( 'Bookmarks', 'forumwp' ),
				'subscriptions' => __( 'Subscriptions', 'forumwp' ),
				'edit'          => __( 'Edit Profile', 'forumwp' ),
			);

			$tabs = apply_filters( 'fmwp_profile_tabs', $tabs );
			return $tabs;
		}


		/**
		 * Profile Tabs
		 *
		 * @return array
		 */
		function subtabs_list() {
			$subtabs = array(
				'likes'         => array(
					'topics'    => __( 'Liked Topics', 'forumwp' ),
					'replies'   => __( 'Liked Replies', 'forumwp' ),
				),
				'bookmarks'     => array(
					'topics'    => __( 'Bookmarked Topics', 'forumwp' ),
					'replies'   => __( 'Bookmarked Replies', 'forumwp' ),
				),
				'subscriptions' => array(
					'forums'    => __( 'Subscribed Forums', 'forumwp' ),
					'topics'    => __( 'Subscribed Topics', 'forumwp' ),
				),
			);

			$subtabs = apply_filters( 'fmwp_profile_subtabs', $subtabs );
			return $subtabs;
		}


		/**
		 * @param $visible
		 * @param $slug
		 * @param $user
		 *
		 * @return bool
		 */
		function tab_visibility( $visible, $slug, $user ) {
			if ( in_array( $slug, array( 'edit', 'likes', 'bookmarks', 'subscriptions' ) ) ) {
				if ( ! is_user_logged_in() || $user->ID != get_current_user_id() ) {
					$visible = false;
				}
			}

			return $visible;
		}


		/**
		 * Get Profile Tabs for User
		 *
		 * @param \WP_User $user
		 *
		 * @return array
		 */
		function get_profile_tabs( $user ) {
			$menu_items = array();

			$tabs = $this->tabs_list();
			foreach ( $tabs as $slug => $title ) {
				$visible = apply_filters( 'fmwp_profile_tab_visible', true, $slug, $user );
				if ( ! $visible ) {
					continue;
				}

				$menu_items[ $slug ] = array(
					'title' => $title,
					'link'  => FMWP()->user()->get_profile_link( $user->ID, $slug ),
				);
			}

			return $menu_items;
		}


		/**
		 * Get Profile Tabs for User
		 *
		 * @param \WP_User $user
		 * @param string $tab Profile Tab's slug
		 *
		 * @return array
		 */
		function get_profile_subtabs( $user, $tab ) {
			$menu_items = array();

			$subtabs = $this->subtabs_list();
			if ( empty( $subtabs[ $tab ] ) ) {
				return $menu_items;
			}

			foreach ( $subtabs[ $tab ] as $slug => $title ) {
				$visible = apply_filters( 'fmwp_profile_subtab_visible', true, $slug, $tab, $user );
				if ( ! $visible ) {
					continue;
				}

				$menu_items[ $slug ] = array(
					'title' => $title,
					'link'  => FMWP()->user()->get_profile_link( $user->ID, $tab, $slug ),
				);
			}

			return $menu_items;
		}
	}
}