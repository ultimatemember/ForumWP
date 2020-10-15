<?php
namespace fmwp\ajax;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\ajax\Profile' ) ) {


	/**
	 * Class Profile
	 *
	 * @package fmwp\ajax
	 */
	class Profile {


		/**
		 * Profile constructor.
		 */
		function __construct() {
		}


		/**
		 *
		 */
		function ajax_get_tab_content() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			$tabs = array_keys( FMWP()->frontend()->profile()->tabs_list() );

			if ( empty( $_POST['tab'] ) || ! in_array( $_POST['tab'], $tabs ) ) {
				wp_send_json_error( __( 'Invalid Tab', 'forumwp' ) );
			}

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$tab_data = call_user_func( array( FMWP()->frontend()->profile(), 'get_' . $_POST['tab'] . '_tab_data' ), $user );
			wp_send_json_success( $tab_data );
		}


		/**
		 *
		 */
		function ajax_get_profile_topics() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$data = array();

			$topics = FMWP()->common()->topic()->get_topics_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
			) );

			$post_status = array( 'publish', 'fmwp_locked' );
			if ( is_user_logged_in() && current_user_can( 'manage_fmwp_topics' ) ) {
				$post_status[] = 'pending';
				$post_status[] = 'fmwp_spam';
//				$post_status[] = 'trash';
			}

			foreach ( $topics as $topic ) {
				$data[] = FMWP()->ajax()->topic()->response_data( $topic, $post_status );
			}

			wp_send_json_success( $data );
		}


		/**
		 *
		 */
		function ajax_get_profile_replies() {
			FMWP()->ajax()->check_nonce( 'fmwp-frontend-nonce' );

			if ( empty( $_POST['user_id'] ) || ! $user = get_userdata( $_POST['user_id'] ) ) {
				wp_send_json_error( __( 'Invalid User', 'forumwp' ) );
			}

			$data = array();

			$replies = FMWP()->common()->reply()->get_replies_by_author( $_POST['user_id'], array(
				'paged'             => $_POST['page'],
				'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
			) );

//			$post_status = array( 'publish', 'fmwp_locked' );
//			if ( is_user_logged_in() ) {
//				if ( current_user_can( 'manage_fmwp_replies_all' ) ) {
//					$post_status[] = 'pending';
//					$post_status[] = 'fmwp_spam';
////					$post_status[] = 'trash';
//				} elseif ( current_user_can( 'manage_fmwp_replies_own' ) ) {
//					$post_status[] = 'pending';
//				}
//			}

			foreach ( $replies as $reply ) {
				$data[] = FMWP()->ajax()->reply()->response_data( $reply );
			}

			wp_send_json_success( $data );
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
			$submenu_items = FMWP()->frontend()->profile()->get_profile_subtabs( $user, $tab );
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
	}
}