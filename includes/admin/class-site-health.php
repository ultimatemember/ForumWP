<?php
namespace fmwp\admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


if ( ! class_exists( 'fmwp\admin\Site_Health' ) ) {


	/**
	 * Class Site_Health
	 *
	 * @package fmwp\admin
	 */
	class Site_Health {


		/**
		 * Site_Health constructor.
		 */
		public function __construct() {
			add_filter( 'debug_information', array( $this, 'debug_information' ), 20, 1 );
		}


		public function debug_information( $info ) {
			$labels = array(
				'yes'     => __( 'Yes', 'jobboardwp' ),
				'no'      => __( 'No', 'jobboardwp' ),
				'all'     => __( 'All', 'jobboardwp' ),
				'default' => __( 'Default', 'jobboardwp' ),
				'nopages' => __( 'No predefined page', 'jobboardwp' ),
			);

			$pages_array = array();
			foreach ( FMWP()->config()->get( 'core_pages' ) as $slug => $data ) {
				$page_id                       = FMWP()->options()->get( $slug . '_page' );
				$pages_array[ $data['title'] ] = null !== $page_id ? get_the_title( $page_id ) . ' (ID#' . $page_id . ') | ' . get_permalink( $page_id ) : $labels['nopages'];
			}

			/**
			 * Filters Page settings array on Site Health screen.
			 *
			 * @since 1.2.1
			 * @hook jb_debug_information_pages
			 *
			 * @param {array} $pages JobBoardWP Pages list in the format: {Predefined page title} => "{Assigned WordPress Page title} (ID# {Page ID}) | {Page permalink}"
			 *
			 * @return {array} JobBoardWP Pages list.
			 */
			$pages = apply_filters( 'fmwp_debug_information_pages', $pages_array );

			$info['forumwp'] = array(
				'label'       => __( 'ForumWP', 'forumwp' ),
				'description' => __( 'This debug information about ForumWP plugin.', 'forumwp' ),
				'fields'      => array(
					'predefined-pages' => array(
						'label' => __( 'Pages', 'forumwp' ),
						'value' => $pages,
					),
				),
			);

			return $info;
		}
	}
}
