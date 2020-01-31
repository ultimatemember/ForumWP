<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\User' ) ) {


	/**
	 * Class User
	 *
	 * @package fmwp\common
	 */
	class User {


		/**
		 * User constructor.
		 */
		function __construct() {
		}


		function generate_permalinks() {
			global $wpdb;

			$exsist_meta = $wpdb->get_col( "SELECT meta_value FROM {$wpdb->usermeta} WHERE meta_key = 'fmwp_permalink'" );
			if ( empty( $exsist_meta ) ) {
				$exsist_meta = array();
			}


			$display_names = $wpdb->get_results(
				"SELECT u.ID, u.display_name 
				FROM {$wpdb->users} u 
				LEFT JOIN {$wpdb->usermeta} um ON um.user_id = u.ID AND um.meta_key = 'fmwp_permalink'
				WHERE um.meta_value IS NULL"
			);

			if ( ! empty( $display_names ) ) {
				foreach ( $display_names as $user ) {
					$i = 1;
					$permalink = sanitize_title( $user->display_name );
					if ( ! empty( $exsist_meta ) ) {
						while( in_array( $permalink, $exsist_meta ) ) {
							$permalink = sanitize_title( $user->display_name . ' ' . $i );
							$i++;
						}
					}

					$exsist_meta[] = $permalink;
					update_user_meta( $user->ID, 'fmwp_permalink', $permalink );
				}
			}
		}


		/**
		 * @param \WP_User $user
		 *
		 * @return string
		 */
		function get_unique_permalink( $user ) {
			global $wpdb;

			$meta = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM {$wpdb->usermeta} WHERE meta_key = 'fmwp_permalink' AND user_id != %d", $user->ID ) );

			$i = 1;
			$permalink = sanitize_title( $user->display_name );
			if ( ! empty( $meta ) ) {
				while( in_array( $permalink, $meta ) ) {
					$permalink = sanitize_title( $user->display_name . ' ' . $i );
					$i++;
				}
			}

			return $permalink;
		}


		/**
		 * @param string $permalink
		 *
		 * @return bool|string
		 */
		function get_user_by_permalink( $permalink ) {
			global $wpdb;

			$user_id = $wpdb->get_var( $wpdb->prepare( "SELECT user_id FROM {$wpdb->usermeta} WHERE meta_key='fmwp_permalink' AND meta_value = %s", $permalink ) );

			if ( empty( $user_id ) ) {
				$user_id = false;
			}

			return $user_id;
		}


		function ajax_get_suggestions() {
			FMWP()->check_ajax_nonce();

			$data = array();
			$term = str_replace( '@', '', $_GET['term'] );
			$term = urldecode( $term );

			if ( empty( $term ) ) {
				wp_send_json( $data );
			}

			global $wpdb;
			$users = $wpdb->get_results( $wpdb->prepare(
				"SELECT u.*, um.meta_value AS permalink
				FROM {$wpdb->users} u LEFT JOIN {$wpdb->usermeta} um ON ( um.user_id = u.ID AND um.meta_key = 'fmwp_permalink' )
				WHERE ( u.display_name LIKE %s OR 
				      um.meta_value LIKE %s ) AND ( u.display_name NOT LIKE %s AND 
				      um.meta_value NOT LIKE %s )",
				$term . '%',
				$term . '%',
				$term,
				$term
			), ARRAY_A );

			if ( $users ) {
				foreach ( $users as $k => $user ) {
					if ( ! stristr( $user['display_name'], $term ) && ! stristr( $user['permalink'], $term ) ) {
						continue;
					}


					$data[ $user['ID'] ]['list_item'] = FMWP()->user()->get_avatar( $user['ID'], 'inline', '24' ) . '<strong>' . $user['display_name'] . '</strong> (@' . $user['permalink'] . ')';
					$data[ $user['ID'] ]['replace_item'] = '@' . $user['permalink'];
					//$data[ $user['ID'] ]['replace_item'] = '<a href="' . FMWP()->user()->get_profile_link( $user['ID'] ) . '" data-mention="' . $user['ID'] . '">' . $user['display_name'] . '</a>';
				}
			}

			$data = array_unique( $data, SORT_REGULAR );

			wp_send_json( $data );
		}


		/**
		 * @param int $user_id
		 * @param bool|string $tab
		 * @param bool|string $subtab
		 *
		 * @return string
		 */
		function get_profile_link( $user_id, $tab = false, $subtab = false ) {
			$profile_page_link = FMWP()->common()->get_preset_page_link( 'profile' );



			$username = get_user_meta( $user_id, 'fmwp_permalink', true );
			if ( empty( $username ) ) {
				$user = get_userdata( $user_id );
				$username = $this->get_unique_permalink( $user );
				update_user_meta( $user_id, 'fmwp_permalink', $username );
			}


			if ( FMWP()->is_permalinks ) {
				$link = user_trailingslashit( $profile_page_link ) . $username;
				if ( ! empty( $tab ) ) {
					$link .= '/' . $tab;

					if ( ! empty( $subtab ) ) {
						$link .= '/' . $subtab;
					}
				}
			} else {
				$args = array(
					'fmwp_user' => $username
				);

				if ( ! empty( $tab ) ) {
					$args['fmwp_profiletab'] = $tab;

					if ( ! empty( $subtab ) ) {
						$args['fmwp_profilesubtab'] = $subtab;
					}
				}

				$link = add_query_arg( $args, $profile_page_link );
			}

			$link = apply_filters( 'fmwp_user_profile_link', $link, $user_id );

			return $link;
		}


		/**
		 * @param $user_id
		 * @param $forum_id
		 *
		 * @return bool
		 */
		function subscribe_forum( $user_id, $forum_id ) {
			if ( empty( $user_id ) || empty( $forum_id ) ) {
				return false;
			}

			$forum = FMWP()->forum()->exists( $forum_id );
			if ( ! $forum ) {
				return false;
			}

			$subscriptions = $this->subscription_forums( $user_id );
			if ( ! in_array( $forum_id, $subscriptions ) ) {
				$subscriptions[] = (string) $forum_id;
				$subscriptions = array_filter( $subscriptions );
				update_user_meta( $user_id, 'fmwp_forum_subscriptions', $subscriptions );
			}

			do_action( 'fmwp_add_user_forum_subscription', $user_id, $forum_id );
			return true;
		}


		/**
		 * @param $user_id
		 * @param $topic_id
		 *
		 * @return bool
		 */
		function subscribe_topic( $user_id, $topic_id ) {
			if ( empty( $user_id ) || empty( $topic_id ) ) {
				return false;
			}

			$topic = FMWP()->topic()->exists( $topic_id );
			if ( ! $topic ) {
				return false;
			}

			$subscriptions = $this->subscription_topics( $user_id );
			if ( ! in_array( $topic_id, $subscriptions ) ) {
				$subscriptions[] = (string) $topic_id;
				$subscriptions = array_filter( $subscriptions );
				update_user_meta( $user_id, 'fmwp_topic_subscriptions', $subscriptions );
			}

			do_action( 'fmwp_add_user_topic_subscription', $user_id, $topic_id );
			return true;
		}


		/**
		 * @param $user_id
		 * @param $forum_id
		 *
		 * @return bool
		 */
		function unsubscribe_forum( $user_id, $forum_id ) {
			if ( empty( $user_id ) || empty( $forum_id ) ) {
				return false;
			}

			$forum = FMWP()->forum()->exists( $forum_id );
			if ( ! $forum ) {
				return false;
			}

			$subscriptions = $this->subscription_forums( $user_id );
			if ( ! in_array( $forum_id, $subscriptions ) ) {
				return false;
			}

			unset( $subscriptions[ array_search( $forum_id, $subscriptions ) ] );
			update_user_meta( $user_id, 'fmwp_forum_subscriptions', $subscriptions );

			do_action( 'fmwp_remove_user_forum_subscription', $user_id, $forum_id );
			return true;
		}


		/**
		 * @param $user_id
		 * @param $topic_id
		 *
		 * @return bool
		 */
		function unsubscribe_topic( $user_id, $topic_id ) {
			if ( empty( $user_id ) || empty( $topic_id ) ) {
				return false;
			}

			$topic = FMWP()->topic()->exists( $topic_id );
			if ( ! $topic ) {
				return false;
			}

			$subscriptions = $this->subscription_topics( $user_id );
			if ( ! in_array( $topic_id, $subscriptions ) ) {
				return false;
			}

			unset( $subscriptions[ array_search( $topic_id, $subscriptions ) ] );
			update_user_meta( $user_id, 'fmwp_topic_subscriptions', $subscriptions );

			do_action( 'fmwp_remove_user_topic_subscription', $user_id, $topic_id );
			return true;
		}


		/**
		 * Get a user's subscribed forum ids
		 *
		 * @param $user_id
		 *
		 * @return array
		 */
		function subscription_forums( $user_id ) {
			if ( empty( $user_id ) ) {
				return array();
			}

			$subscriptions = get_user_meta( $user_id, 'fmwp_forum_subscriptions', true );
			if ( empty( $subscriptions ) ) {
				$subscriptions = array();
			}
			$subscriptions = array_filter( $subscriptions );

			return (array) apply_filters( 'fmwp_user_subscribed_forum_ids', $subscriptions, $user_id );
		}


		/**
		 * Get a user's subscribed topics' ids
		 *
		 * @param $user_id
		 *
		 * @return array
		 */
		function subscription_topics( $user_id ) {
			if ( empty( $user_id ) ) {
				return array();
			}

			$subscriptions = get_user_meta( $user_id, 'fmwp_topic_subscriptions', true );
			if ( empty( $subscriptions ) ) {
				$subscriptions = array();
			}
			$subscriptions = array_filter( $subscriptions );

			return (array) apply_filters( 'fmwp_user_subscribed_topic_ids', $subscriptions, $user_id );
		}


		/**
		 * @param int|bool $user_id
		 *
		 * @return bool
		 */
		function can_create_forum( $user_id = false ) {
			if ( ! $user_id ) {
				$user_id = get_current_user_id();
			}

			if ( ! user_can( $user_id, 'manage_fmwp_forums' ) && ! user_can( $user_id, 'fmwp_post_forum' ) ) {
				return false;
			}

			return true;
		}


		/**
		 * @param int $forum_id
		 * @param int|bool $user_id
		 *
		 * @return bool
		 */
		function can_create_topic( $forum_id, $user_id = false ) {
			if ( ! $user_id ) {
				$user_id = get_current_user_id();
			}

			if ( get_post_status( $forum_id ) == 'fmwp_locked' ) {
				return false;
			}

			if ( ! user_can( $user_id, 'manage_fmwp_topics' ) && ! user_can( $user_id, 'fmwp_post_topic' ) ) {
				return false;
			}

			$can_create = apply_filters( 'fmwp_user_can_create_topic', true, $user_id, $forum_id );
			return $can_create;
		}


		/**
		 * @param int $topic_id
		 * @param int|bool $user_id
		 *
		 * @return bool
		 */
		function can_reply( $topic_id, $user_id = false ) {
			if ( ! $user_id ) {
				$user_id = get_current_user_id();
			}

			if ( get_post_status( $topic_id ) == 'fmwp_locked' ) {
				return false;
			}

			if ( ! user_can( $user_id, 'manage_fmwp_replies' ) && ! user_can( $user_id, 'fmwp_post_reply' ) ) {
				return false;
			}

			$can_reply = apply_filters( 'fmwp_user_can_create_reply', true, $user_id, $topic_id );
			return $can_reply;
		}


		/**
		 * @param int $user_id
		 * @param string $displaying
		 * @param int $size
		 * @param array $attrs
		 *
		 * @return bool|mixed
		 */
		function get_avatar( $user_id, $displaying = 'inline', $size = 50, $attrs = array() ) {
			$classes = ! empty( $attrs['class'] ) ? $attrs['class'] : '';
			$title = ! empty( $attrs['title'] ) ? $attrs['title'] : '';
			return get_avatar( $user_id, $size, '', '', array( 'class' => "fmwp-user-avatar fmwp-$displaying $classes", 'extra_attr' => 'title="' . $title . '"' ) );
		}



		/**
		 * @param \WP_User $user
		 *
		 * @return string
		 */
		function display_name( $user ) {
			return ! empty( $user->display_name ) ? $user->display_name : $user->user_login;
		}


		/**
		 * Check visibility of reply for selected reply
		 *
		 * @param int $user_id
		 * @param int $reply_id
		 *
		 * @return bool
		 */
		function can_view_reply( $user_id, $reply_id ) {
			return apply_filters( 'fmwp_user_can_view_reply', true, $user_id, $reply_id );
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $reply
		 *
		 * @return bool
		 */
		function can_edit_reply( $user_id, $reply ) {
			$can_edit = false;

			if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
				$can_edit = true;
			} else {
				if ( user_can( $user_id, 'fmwp_edit_own_reply' ) && $user_id == $reply->post_author ) {
					$can_edit = true;
				}
			}

			return $can_edit;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $reply
		 *
		 * @return bool
		 */
		function can_delete_reply( $user_id, $reply ) {
			$can_delete = false;
			if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
				$can_delete = true;
			}

			return $can_delete;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $reply
		 *
		 * @return bool
		 */
		function can_spam_reply( $user_id, $reply ) {
			$can_spam = false;
			if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
				$can_spam = true;
			}

			return $can_spam;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $reply
		 *
		 * @return bool
		 */
		function can_restore_spam_reply( $user_id, $reply ) {
			$can_restore_spam = false;
			if ( user_can( $user_id, 'manage_fmwp_replies_all' ) ) {
				$can_restore_spam = true;
			}

			return $can_restore_spam;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $topic
		 *
		 * @return bool
		 */
		function can_spam_topic( $user_id, $topic ) {
			$can_spam = false;
			if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {
				$can_spam = true;
			}

			return $can_spam;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $topic
		 *
		 * @return bool
		 */
		function can_restore_spam_topic( $user_id, $topic ) {
			$can_restore_spam = false;
			if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {
				$can_restore_spam = true;
			}

			return $can_restore_spam;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $topic
		 *
		 * @return bool
		 */
		function can_edit_topic( $user_id, $topic ) {
			$can_edit = false;

			if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {
				$can_edit = true;
			} else {
				if ( user_can( $user_id, 'fmwp_edit_own_topic' ) && $user_id == $topic->post_author ) {
					$can_edit = true;
				}
			}

			return $can_edit;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $forum
		 *
		 * @return bool
		 */
		function can_edit_forum( $user_id, $forum ) {
			$can_edit = false;

			if ( user_can( $user_id, 'manage_fmwp_forums_all' ) ) {
				$can_edit = true;
			} else {
				if ( user_can( $user_id, 'manage_fmwp_forums_own' ) && $user_id == $forum->post_author ) {
					$can_edit = true;
				}
			}

			return $can_edit;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $forum
		 *
		 * @return bool
		 */
		function can_delete_forum( $user_id, $forum ) {
			$can_delete = false;
			if ( user_can( $user_id, 'manage_fmwp_forums_all' ) ) {
				$can_delete = true;
			}

			return $can_delete;
		}


		/**
		 * @param int $user_id
		 * @param \WP_Post $topic
		 *
		 * @return bool
		 */
		function can_delete_topic( $user_id, $topic ) {
			$can_delete = false;
			if ( user_can( $user_id, 'manage_fmwp_topics_all' ) ) {
				$can_delete = true;
			}

			return $can_delete;
		}


		/**
		 * @param int $user_id
		 *
		 * @return integer
		 */
		function get_topics_count( $user_id ) {
			return count_user_posts( $user_id , 'fmwp_topic' );
		}


		/**
		 * @param int $user_id
		 *
		 * @return integer
		 */
		function get_replies_count( $user_id ) {
			return count_user_posts( $user_id , 'fmwp_reply' );
		}


		/**
		 * Get ForumWP user's role
		 *
		 *
		 * @param int|\WP_User $user
		 *
		 * @return bool|array
		 */
		function get_roles( $user ) {
			if ( is_numeric( $user ) ) {
				$user = get_userdata( $user );
				if ( empty( $user ) || is_wp_error( $user ) ) {
					return false;
				}
			}

			return $user->roles;
		}


		/**
		 * @param $user_id
		 *
		 * @return false|string
		 */
		function generate_card( $user_id ) {
			$user = get_userdata( $user_id );

			global $wp_query;

			$wp_query->fmwp_user_card = $user;

			ob_start();

			FMWP()->get_template_part( 'user_card' );

			$content = ob_get_clean();
			return $content;
		}


		/**
		 * @param $user_id
		 * @param $post_id
		 *
		 * @return bool
		 */
		function can_unreport( $user_id, $post_id ) {
			if ( user_can( $user_id, 'fmwp_remove_reports' ) ) {
				$can_unreport = true;
			} else {
				$can_unreport = FMWP()->reports()->is_reported_by_user( $post_id, $user_id );
			}

			return $can_unreport;
		}


		/**
		 * Function for getting SQL string for getting posts count by author
		 *
		 * @see get_posts_by_author_sql WP native function as base
		 * added only custom post statuses 'fmwp_locked'
		 *
		 * @param $post_type
		 * @param bool $full
		 * @param null $post_author
		 * @param bool $public_only
		 *
		 * @return string
		 */
		function get_sql_for_author( $post_type, $full = true, $post_author = null, $public_only = false ) {
			global $wpdb;

			if ( is_array( $post_type ) ) {
				$post_types = $post_type;
			} else {
				$post_types = array( $post_type );
			}

			$post_type_clauses = array();
			foreach ( $post_types as $post_type ) {
				$post_type_obj = get_post_type_object( $post_type );
				if ( ! $post_type_obj ) {
					continue;
				}

				/**
				 * Filters the capability to read private posts for a custom post type
				 * when generating SQL for getting posts by author.
				 *
				 * @since 2.2.0
				 * @deprecated 3.2.0 The hook transitioned from "somewhat useless" to "totally useless".
				 *
				 * @param string $cap Capability.
				 */
				if ( ! $cap = apply_filters( 'pub_priv_sql_capability', '' ) ) {
					$cap = current_user_can( $post_type_obj->cap->read_private_posts );
				}

				// Only need to check the cap if $public_only is false.
				$post_status_sql = "post_status = 'publish' OR post_status = 'fmwp_locked' ";
				$post_status_sql = apply_filters( 'fmwp_sql_query_statuses', $post_status_sql );

				if ( false === $public_only ) {
					if ( $cap ) {
						// Does the user have the capability to view private posts? Guess so.
						$post_status_sql .= " OR post_status = 'private'";
					} elseif ( is_user_logged_in() ) {
						// Users can view their own private posts.
						$id = get_current_user_id();
						if ( null === $post_author || ! $full ) {
							$post_status_sql .= " OR post_status = 'private' AND post_author = $id";
						} elseif ( $id == (int) $post_author ) {
							$post_status_sql .= " OR post_status = 'private'";
						} // else none
					} // else none
				}

				$post_type_clauses[] = "( post_type = '" . $post_type . "' AND ( $post_status_sql ) )";
			}

			if ( empty( $post_type_clauses ) ) {
				return $full ? 'WHERE 1 = 0' : '1 = 0';
			}

			$sql = '( ' . implode( ' OR ', $post_type_clauses ) . ' )';

			if ( null !== $post_author ) {
				$sql .= $wpdb->prepare( ' AND post_author = %d', $post_author );
			}

			if ( $full ) {
				$sql = 'WHERE ' . $sql;
			}

			return $sql;
		}
	}
}