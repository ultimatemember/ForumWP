<?php
/**
 * Post types, taxonomies and shortcodes registered on load.
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_Core_RegistrationTest
 *
 * @group core
 */
class FMWP_Core_RegistrationTest extends FMWP_UnitTestCase {

	/**
	 * @dataProvider data_post_types
	 *
	 * @param string $post_type      Post type.
	 * @param string $edit_posts_cap Expected `edit_posts` capability.
	 */
	public function test_post_type_is_registered_with_own_capabilities( $post_type, $edit_posts_cap ) {
		$this->assertTrue( post_type_exists( $post_type ) );
		$this->assertSame( $edit_posts_cap, get_post_type_object( $post_type )->cap->edit_posts );
	}

	/**
	 * @return array[]
	 */
	public static function data_post_types() {
		return array(
			'forum' => array( 'fmwp_forum', 'edit_fmwp_forums' ),
			'topic' => array( 'fmwp_topic', 'edit_fmwp_topics' ),
			'reply' => array( 'fmwp_reply', 'edit_fmwp_replies' ),
		);
	}

	public function test_replies_cannot_be_created_in_wp_admin_by_moderators() {
		// `create_fmwp_replies` is deliberately not granted: replies are written on the front-end only.
		$moderator = $this->create_user( 'fmwp_moderator' );
		$cap       = get_post_type_object( 'fmwp_reply' )->cap->create_posts;

		$this->assertFalse( user_can( $moderator, $cap ) );
	}

	public function test_taxonomies_are_registered() {
		// Both are on by default (`forum_categories`, `topic_tags` settings).
		$this->assertTrue( taxonomy_exists( 'fmwp_forum_category' ) );
		$this->assertTrue( is_object_in_taxonomy( 'fmwp_forum', 'fmwp_forum_category' ) );
		$this->assertTrue( taxonomy_exists( 'fmwp_topic_tag' ) );
		$this->assertTrue( is_object_in_taxonomy( 'fmwp_topic', 'fmwp_topic_tag' ) );
	}

	/**
	 * @dataProvider data_shortcodes
	 *
	 * @param string $tag Shortcode tag.
	 */
	public function test_shortcode_is_registered( $tag ) {
		$this->assertTrue( shortcode_exists( $tag ) );
	}

	/**
	 * @return array[]
	 */
	public static function data_shortcodes() {
		return array(
			'login form'        => array( 'fmwp_login_form' ),
			'registration form' => array( 'fmwp_registration_form' ),
			'new forum'         => array( 'fmwp_new_forum' ),
			'forums'            => array( 'fmwp_forums' ),
			'topics'            => array( 'fmwp_topics' ),
			'forum'             => array( 'fmwp_forum' ),
			'topic'             => array( 'fmwp_topic' ),
			'user profile'      => array( 'fmwp_user_profile' ),
		);
	}
}
