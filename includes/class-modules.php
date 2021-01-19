<?php
namespace fmwp;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\Modules' ) ) {


	/**
	 * Class Modules
	 *
	 * @package fmwp
	 */
	class Modules {


		/**
		 * Modules list
		 *
		 * @var array
		 */
		private $list = array();


		/**
		 * Modules constructor.
		 */
		function __construct() {
			add_action( 'fmwp_core_loaded', [ &$this, 'predefined_modules' ], 0 );
			//$this->list = $this->predefined_modules();
		}


		/**
		 * Set modules list
		 *
		 * @return array
		 */
		function predefined_modules() {
			$this->list = array(
				'basic' => array(
					'title'     => __( 'Basic', 'forumwp' ),
					'modules'   => array(
						'bookmarks'     => array(
							'plan'          => 'basic',
							'title'         => __( 'Bookmarks', 'forumwp' ),
							'description'   => __( 'Ability to bookmark topics and replies', 'forumwp' ),
							'path'          => fmwp_path . 'modules' . DIRECTORY_SEPARATOR . 'bookmarks',
						),
						'likes'         => array(
							'title'         => __( 'Likes', 'forumwp' ),
							'description'   => __( 'Ability to like topics and replies', 'forumwp' ),
							'path'          => fmwp_path . 'modules' . DIRECTORY_SEPARATOR . 'likes',
						),
						'subscriptions' => array(
							'title'         => __( 'Subscriptions', 'forumwp' ),
							'description'   => __( 'Ability to subscribe to forums and topics', 'forumwp' ),
							'path'          => fmwp_path . 'modules' . DIRECTORY_SEPARATOR . 'subscriptions',
						),
						'photos'        => array(
							'title'         => __( 'Photos', 'forumwp' ),
							'description'   => __( 'Ability to attach images to topics and replies', 'forumwp' ),
							'path'          => fmwp_path . 'modules' . DIRECTORY_SEPARATOR . 'photos',
							'url'           => fmwp_url . 'modules/photos/',
						),
						'migration'     => array(
							'title'         => __( 'Migration', 'forumwp' ),
							'description'   => __( 'Ability to migration forums, topics and replies from bbPress', 'forumwp' ),
							'path'          => fmwp_path . 'modules' . DIRECTORY_SEPARATOR . 'migration',
							'url'           => fmwp_url . 'modules/migration/',
						),
					),
				),
			);

			$this->list = apply_filters( 'fmwp_predefined_modules', $this->list );

			return $this->list;
		}


		/**
		 * Get list of modules
		 *
		 * @return array
		 */
		function get_list() {
			return $this->list;
		}


		/**
		 * @return array
		 */
		function get_raw_list() {
			$modules = $this->get_list();

			if ( empty( $modules ) ) {
				return array();
			}

			$raw_list = array();
			foreach ( $modules as $plan_key => $plan_data ) {
				if ( empty( $plan_data['modules'] ) ) {
					continue;
				}

				$raw_list = array_merge( $raw_list, $plan_data['modules'] );
			}

			return $raw_list;
		}


		/**
		 * Get module data
		 *
		 * @param string $slug
		 *
		 * @return array
		 */
		function get_data( $slug ) {
			$list = $this->get_raw_list();
			return $list[ $slug ];
		}


		/**
		 * Check if module is active
		 *
		 * @param string $slug Module slug
		 *
		 * @return bool
		 */
		function is_active( $slug ) {
			$slug = FMWP()->undash( $slug );
			$is_active = FMWP()->options()->get( "module_{$slug}_on" );

			return ! empty( $is_active );
		}


		/**
		 * Run main class of module
		 *
		 * @param string $slug Module slug
		 * @param array $data Module data
		 */
		private function run( $slug, $data ) {
			if ( ! empty( $data['path'] ) ) {
				$slug = FMWP()->undash( $slug );
				FMWP()->call_class( "fmwpm\\{$slug}\\Init" );
			}
		}


		/**
		 * @param string $slug
		 *
		 * @return mixed
		 */
		function install( $slug ) {
			$slug = FMWP()->undash( $slug );
			return FMWP()->call_class( "fmwpm\\{$slug}\\Install" );
		}


		/**
		 * Load all modules
		 */
		function load_modules() {
			$modules = $this->get_raw_list();
			if ( empty( $modules ) ) {
				return;
			}

			foreach ( $modules as $slug => $data ) {
				if ( ! $this->is_active( $slug ) ) {
					continue;
				}

				$this->run( $slug, $data );
			}
		}


		/**
		 * First install for all modules
		 */
		function install_modules() {
			$modules = $this->get_raw_list();
			if ( empty( $modules ) ) {
				return;
			}

			foreach ( $modules as $slug => $data ) {
				if ( ! $this->is_active( $slug ) ) {
					continue;
				}

				if ( ! empty( $data['path'] ) ) {
					FMWP()->modules()->install( $slug )->start();
				}
			}
		}
	}
}