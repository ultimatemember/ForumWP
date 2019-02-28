<?php
namespace fmwp\common;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Roles' ) ) {


	/**
	 * Class Roles
	 *
	 * @package fmwp\common
	 */
	class Roles {


		/**
		 * @var array
		 */
		var $capabilities_map = array();


		/**
		 * @var array
		 */
		var $custom_roles = array();


		/**
		 * Roles constructor.
		 */
		function __construct() {
			$this->set_roles_capabilities();
		}


		/**
		 *
		 */
		function set_roles_capabilities() {
			$this->custom_roles = apply_filters( 'fmwp_custom_roles_list', array(
				'fmwp_manager'      => __( 'Forum Manager', 'forumwp' ),
				'fmwp_moderator'    => __( 'Moderator', 'forumwp' ),
				'fmwp_participant'  => __( 'Participant', 'forumwp' ),
				'fmwp_spectator'    => __( 'Spectator', 'forumwp' ),
			) );

			$this->capabilities_map = apply_filters( 'fmwp_roles_capabilities_list', array(
				'administrator'     => array(
					'manage_fmwp_forums',

					'edit_fmwp_forum',
					'read_fmwp_forum',
					'delete_fmwp_forum',
					'edit_fmwp_forums',
					'edit_others_fmwp_forums',
					'publish_fmwp_forums',
					'read_private_fmwp_forums',
					'delete_fmwp_forums',
					'delete_private_fmwp_forums',
					'delete_published_fmwp_forums',
					'delete_others_fmwp_forums',
					'edit_private_fmwp_forums',
					'edit_published_fmwp_forums',

					'edit_fmwp_topic',
					'read_fmwp_topic',
					'delete_fmwp_topic',
					'edit_fmwp_topics',
					'edit_others_fmwp_topics',
					'publish_fmwp_topics',
					'read_private_fmwp_topics',
					'delete_fmwp_topics',
					'delete_private_fmwp_topics',
					'delete_published_fmwp_topics',
					'delete_others_fmwp_topics',
					'edit_private_fmwp_topics',
					'edit_published_fmwp_topics',

					'edit_fmwp_reply',
					'read_fmwp_reply',
					'delete_fmwp_reply',
					'edit_fmwp_replies',
					'edit_others_fmwp_replies',
					//'create_fmwp_replies', lock the creation of replies via wp-admin
					'publish_fmwp_replies',
					'read_private_fmwp_replies',
					'delete_fmwp_replies',
					'delete_private_fmwp_replies',
					'delete_published_fmwp_replies',
					'delete_others_fmwp_replies',
					'edit_private_fmwp_replies',
					'edit_published_fmwp_replies',

					'manage_fmwp_topic_tags',
					'edit_fmwp_topic_tags',
					'delete_fmwp_topic_tags',

					'manage_fmwp_forum_categories',
					'edit_fmwp_forum_categories',
					'delete_fmwp_forum_categories',
				),
				'fmwp_manager'    => array(
					'manage_fmwp_forums',
				),
				'fmwp_moderator'    => array(
					'read',
				),
				'fmwp_participant'  => array(
					'read',
				),
				'fmwp_spectator'    => array(
					'read',
				),

			) );
		}


		/**
		 *
		 */
		function create_roles() {
			global $wp_roles;

			if ( ! class_exists( '\WP_Roles' ) ) {
				return;
			}

			if ( ! isset( $wp_roles ) ) {
				$wp_roles = new \WP_Roles();
			}

			foreach ( $this->custom_roles as $role_id => $role_title ) {
				$wp_roles->remove_role( $role_id );

				if ( empty( $this->capabilities_map[ $role_id ] ) ) {
					$this->capabilities_map[ $role_id ] = array();
				}

				add_role( $role_id, $role_title, $this->capabilities_map[ $role_id ] );
			}

			foreach ( $this->capabilities_map as $role_id => $caps ) {
				foreach ( $caps as $cap ) {
					$wp_roles->add_cap( $role_id, $cap );
				}
			}
		}
	}
}