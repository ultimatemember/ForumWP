<?php
/**
 * Plugin activation: version, default settings, roles and capabilities, user permalinks, custom tables,
 * core pages.
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_Core_InstallTest
 *
 * @group core
 * @covers \fmwp\common\Install
 */
class FMWP_Core_InstallTest extends FMWP_UnitTestCase {

	public function test_activation_stores_current_version() {
		$this->assertSame( FMWP_VERSION, get_option( 'fmwp_version' ) );
		$this->assertNotEmpty( get_option( 'fmwp_first_activation_date' ) );
	}

	public function test_activation_writes_default_settings() {
		$options = get_option( 'fmwp_options' );

		foreach ( FMWP()->config()->get( 'defaults' ) as $key => $value ) {
			$this->assertArrayHasKey( $key, $options, "Default setting {$key} was not written on activation." );
			$this->assertSame( $value, $options[ $key ] );
			$this->assertSame( $value, FMWP()->options()->get( $key ) );
		}
	}

	public function test_default_settings_do_not_overwrite_saved_settings() {
		FMWP()->options()->update( 'topic_throttle', 5 );

		FMWP()->options()->set_defaults( FMWP()->config()->get( 'defaults' ) );

		$this->assertSame( 5, get_option( 'fmwp_options' )['topic_throttle'] );
	}

	/**
	 * @dataProvider data_role_caps
	 *
	 * @param string   $role    Role ID.
	 * @param string[] $has     Capabilities the role must have.
	 * @param string[] $has_not Capabilities the role must not have.
	 */
	public function test_role_capabilities( $role, array $has, array $has_not ) {
		$role_object = get_role( $role );
		$this->assertNotNull( $role_object, "Role {$role} does not exist." );

		foreach ( $has as $cap ) {
			$this->assertTrue( $role_object->has_cap( $cap ), "{$role} lacks {$cap}." );
		}
		foreach ( $has_not as $cap ) {
			$this->assertFalse( $role_object->has_cap( $cap ), "{$role} must not have {$cap}." );
		}
	}

	/**
	 * @return array[]
	 */
	public static function data_role_caps() {
		return array(
			'administrator' => array(
				'administrator',
				array( 'manage_fmwp_forums_all', 'manage_fmwp_topics_all', 'manage_fmwp_replies_all', 'fmwp_see_reports', 'fmwp_remove_reports' ),
				array(),
			),
			'manager'       => array(
				'fmwp_manager',
				array( 'manage_fmwp_forums_all', 'manage_fmwp_topics_all', 'fmwp_post_forum', 'fmwp_post_topic', 'fmwp_post_reply' ),
				array( 'manage_options' ),
			),
			'moderator'     => array(
				'fmwp_moderator',
				array( 'manage_fmwp_topics_all', 'manage_fmwp_replies_all', 'fmwp_see_reports', 'fmwp_post_topic', 'fmwp_post_reply' ),
				array( 'manage_fmwp_forums_all', 'fmwp_post_forum', 'manage_options' ),
			),
			'participant'   => array(
				'fmwp_participant',
				array( 'read', 'fmwp_post_topic', 'fmwp_edit_own_topic', 'fmwp_post_reply', 'fmwp_edit_own_reply' ),
				array( 'manage_fmwp_topics_all', 'manage_fmwp_replies_all', 'manage_fmwp_forums', 'fmwp_post_forum', 'fmwp_see_reports' ),
			),
			'spectator'     => array(
				'fmwp_spectator',
				array( 'read' ),
				array( 'fmwp_post_topic', 'fmwp_post_reply', 'manage_fmwp_topics', 'manage_fmwp_replies' ),
			),
		);
	}

	/**
	 * @dataProvider data_tables
	 *
	 * @param string $table Table name without the prefix.
	 */
	public function test_custom_table_exists( $table ) {
		global $wpdb;

		$this->assertSame( $wpdb->prefix . $table, $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->prefix . $table ) ) );
	}

	/**
	 * @return array[]
	 */
	public static function data_tables() {
		return array(
			'reports'     => array( 'fmwp_reports' ),
			'topic views' => array( 'fmwp_topic_views' ),
		);
	}

	public function test_permalinks_are_generated_unique_for_users_without_one() {
		$first  = self::factory()->user->create( array( 'display_name' => 'Jane Forum Tester' ) );
		$second = self::factory()->user->create( array( 'display_name' => 'Jane Forum Tester' ) );
		delete_user_meta( $first, 'fmwp_permalink' );
		delete_user_meta( $second, 'fmwp_permalink' );

		FMWP()->install()->generate_permalinks();

		$permalinks = array( get_user_meta( $first, 'fmwp_permalink', true ), get_user_meta( $second, 'fmwp_permalink', true ) );
		sort( $permalinks );
		$this->assertSame( array( 'jane-forum-tester', 'jane-forum-tester-1' ), $permalinks );
	}

	public function test_core_pages_are_created_once() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );

		FMWP()->install()->core_pages();

		$ids = array();
		foreach ( array_keys( FMWP()->config()->get( 'core_pages' ) ) as $slug ) {
			$page_id = (int) FMWP()->options()->get( $slug . '_page' );
			$page    = get_post( $page_id );

			$this->assertInstanceOf( WP_Post::class, $page, "Core page {$slug} was not created." );
			$this->assertSame( 'page', $page->post_type );
			$this->assertSame( 'publish', $page->post_status );
			$ids[ $slug ] = $page_id;
		}
		$this->assertStringContainsString( '[fmwp_forums', get_post( $ids['forums'] )->post_content );

		// A second run keeps the existing pages.
		FMWP()->install()->core_pages();
		foreach ( $ids as $slug => $page_id ) {
			$this->assertSame( $page_id, (int) FMWP()->options()->get( $slug . '_page' ) );
		}
	}
}
