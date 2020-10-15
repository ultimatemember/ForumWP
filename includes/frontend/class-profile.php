<?php
namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Profile' ) ) {


	/**
	 * Class Profile
	 *
	 * @package fmwp\frontend
	 */
	class Profile {


		/**
		 * Profile constructor.
		 */
		function __construct() {
			add_filter( 'fmwp_profile_tab_visible', array( &$this, 'tab_visibility' ), 10, 3 );
		}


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
		 * Profile Tabs
		 *
		 * @return array
		 */
		function tabs_list() {
			$tabs = array(
				'topics'        => array(
					'title' => __( 'Topics', 'forumwp' ),
					'ajax'  => false,
				),
				'replies'       => array(
					'title' => __( 'Replies', 'forumwp' ),
					'ajax'  => false,
				),
				'edit'          =>array(
					'title' => __( 'Edit Profile', 'forumwp' ),
					'ajax'  => true,
				),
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
			$subtabs = [];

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
			if ( in_array( $slug, array( 'edit' ) ) ) {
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
			foreach ( $tabs as $slug => $data ) {
				$visible = apply_filters( 'fmwp_profile_tab_visible', true, $slug, $user );
				if ( ! $visible ) {
					continue;
				}

				$menu_items[ $slug ] = array(
					'title' => $data['title'],
					'link'  => FMWP()->user()->get_profile_link( $user->ID, $slug ),
					'ajax'  => $data['ajax'],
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