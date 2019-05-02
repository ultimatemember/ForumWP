<?php
namespace fmwp\common;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Forum_Category' ) ) {


	/**
	 * Class Forum
	 *
	 * @package fmwp\common
	 */
	class Forum_Category {


		/**
		 * Rewrite constructor.
		 */
		function __construct() {

		}


		/**
		 * @param $category_id
		 *
		 * @return int
		 */
		function get_replies_count( $category_id ) {
			$forums = $this->get_forums( $category_id );

			$count = 0;

			foreach ( $forums as $forum_id ) {
				$count += FMWP()->forum()->get_statistics( $forum_id, 'posts' );
			}

			return $count;
		}


		/**
		 * @param $category_id
		 *
		 * @return int
		 */
		function get_topics_count( $category_id ) {
			$forums = $this->get_forums( $category_id );

			$count = 0;

			foreach ( $forums as $forum_id ) {
				$count += FMWP()->forum()->get_statistics( $forum_id, 'topics' );
			}

			return $count;
		}


		/**
		 * @param $category_id
		 * @param string $fields
		 *
		 * @return int[]|\WP_Post[]
		 */
		function get_forums( $category_id, $fields = 'ids' ) {
			$forums = get_posts( array(
				'numberposts'   => -1,
				'post_type'     => 'fmwp_forum',
				'tax_query'     => array(
					array(
						'taxonomy'          => 'fmwp_forum_category',
						'field'             => 'term_id ',
						'terms'             => array( $category_id ),
						'include_children ' => false
					)
				),
				'fields'        => $fields
			) );

			return $forums;
		}


		/**
		 * AJAX get topics
		 */
		function ajax_get_categories() {
			FMWP()->check_ajax_nonce();

			$child_offset = ! empty( $_POST['child_offset'] ) ? $_POST['child_offset'] : 0;
			$offset = ! empty( $_POST['offset'] ) ? $_POST['offset'] : 0;

			$search = ! empty( $_POST['search'] ) ? $_POST['search'] : '';

			$skip_parent = false;
			if ( ! empty( $child_offset ) ) {
				$offset--;
				$skip_parent = true;
			}

			$data = array(
				'taxonomy'      => 'fmwp_forum_category',
				'get'           => 'all',
				'fields'        => 'id=>parent',
			);

			if ( ! empty( $search ) ) {
				$data['search'] = $search;
			}

			$terms_all = get_terms( $data );

			$data = array(
				'taxonomy'      => 'fmwp_forum_category',
				'number'        => FMWP()->options()->get_variable( 'forum_categories_per_page' ),
				'offset'        => $offset,
				'parent'        => 0,
				'hide_empty'    => false,
				'orderby'       => 'name',
				'order'         => 'ASC',
			);

			if ( ! empty( $search ) ) {
				$data['search'] = $search;
			}

			$terms = get_terms( $data );

			$parent_enabled = true;

			if ( ! empty( $search ) && empty( $terms ) && ! empty( $terms_all ) ) {
				$data = array(
					'taxonomy'      => 'fmwp_forum_category',
					'number'        => FMWP()->options()->get_variable( 'forum_categories_per_page' ),
					'offset'        => $offset,
					'include'       => array_values( $terms_all ),
					'orderby'       => 'name',
					'order'         => 'ASC',
				);

				$terms = get_terms( $data );

				$parent_enabled = false;
			}

			$response = array();
			if ( ! empty( $terms ) ) {
				foreach ( $terms as $term ) {

					if ( count( $response ) >= FMWP()->options()->get_variable( 'forum_categories_per_page' ) ) {
						break;
					}

					if ( ! $skip_parent ) {
						$term_args = array(
							'id'                => $term->term_id,
							'title'             => $term->name,
							'content'           => $term->description,
							'permalink'         => get_term_link( $term, 'fmwp_forum_category' ),
							'child'             => false,
							'has_children'      => false,
							'dropdown_actions'  => array(),
							'forums'            => $term->count,
							'topics'            => $this->get_topics_count( $term->term_id ),
							'replies'           => $this->get_replies_count( $term->term_id ),
							'enabled'           => $parent_enabled,
						);

						$response[ $term->term_id ] = $term_args;

						$child_offset = 0;
					}

					$offset++;


					$data = array(
						'taxonomy'      => 'fmwp_forum_category',
						'number'        => FMWP()->options()->get_variable( 'forum_categories_per_page' ),
						'offset'        => $child_offset,
						'parent'        => $term->term_id,
						'hide_empty'    => false,
						'orderby'       => 'name',
						'order'         => 'ASC',
					);

					if ( ! empty( $search ) ) {
						$data['search'] = $search;
					}

					$child_terms = get_terms( $data );

					if ( ! empty( $child_terms ) ) {

						if ( ! $skip_parent ) {
							$response[ $term->term_id ]['has_children'] = true;
						}

						foreach ( $child_terms as $child_term ) {
							if ( count( $response ) >= FMWP()->options()->get_variable( 'forum_categories_per_page' ) ) {
								break;
							}

							$term_args = array(
								'id'                => $child_term->term_id,
								'title'             => $child_term->name,
								'content'           => $child_term->description,
								'permalink'         => get_term_link( $child_term, 'fmwp_forum_category' ),
								'forums'            => $child_term->count,
								'topics'            => $this->get_topics_count( $child_term->term_id ),
								'replies'           => $this->get_replies_count( $child_term->term_id ),
								'child'             => true,
								'has_children'      => false,
								'dropdown_actions'  => array(),
							);

							$response[ $child_term->term_id ] = $term_args;
							$child_offset++;
						}
					}

					$skip_parent = false;
				}
			}

			wp_send_json_success( array(
				'categories'    => array_values( $response ),
				'pagination'    => array(
					'offset'        => $offset,
					'child_offset'  => $child_offset,
				)
			) );
		}
	}
}