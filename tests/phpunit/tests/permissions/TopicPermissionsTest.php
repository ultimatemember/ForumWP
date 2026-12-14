<?php
/**
 * Who can create, reply to, edit, pin, lock and trash topics (fmwp\common\User::can_*()).
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_Permissions_TopicPermissionsTest
 *
 * @group permissions
 * @group security
 * @covers \fmwp\common\User
 */
class FMWP_Permissions_TopicPermissionsTest extends FMWP_UnitTestCase {

	/**
	 * @dataProvider data_roles
	 *
	 * @param string $role            Role of the acting user.
	 * @param bool   $can_post        Expected can_create_topic() / can_reply() in an open forum/topic.
	 * @param bool   $manages_topics  Expected moderation rights on other users' topics.
	 * @param bool   $manages_forums  Expected bypass of a forum lock.
	 */
	public function test_create_topic_and_reply( $role, $can_post, $manages_topics, $manages_forums ) {
		$user_id  = $this->create_user( $role );
		$forum_id = $this->create_forum();
		$topic_id = $this->create_topic( $forum_id );

		$this->assertSame( $can_post, FMWP()->user()->can_create_topic( $forum_id, $user_id ) );
		$this->assertSame( $can_post, FMWP()->user()->can_reply( $topic_id, $user_id ) );
	}

	/**
	 * @dataProvider data_roles
	 *
	 * @param string $role            Role of the acting user.
	 * @param bool   $can_post        Expected can_create_topic() / can_reply() in an open forum/topic.
	 * @param bool   $manages_topics  Expected moderation rights on other users' topics.
	 * @param bool   $manages_forums  Expected bypass of a forum lock.
	 */
	public function test_moderate_other_users_topic( $role, $can_post, $manages_topics, $manages_forums ) {
		$user_id = $this->create_user( $role );
		$topic   = get_post( $this->create_topic( $this->create_forum() ) );

		$this->assertSame( $manages_topics, FMWP()->user()->can_edit_topic( $user_id, $topic ), 'edit' );
		$this->assertSame( $manages_topics, FMWP()->user()->can_pin_topic( $user_id, $topic ), 'pin' );
		$this->assertSame( $manages_topics, FMWP()->user()->can_lock_topic( $user_id, $topic ), 'lock' );
		$this->assertSame( $manages_topics, FMWP()->user()->can_trash_topic( $user_id, $topic ), 'trash' );
	}

	/**
	 * @dataProvider data_roles
	 *
	 * @param string $role            Role of the acting user.
	 * @param bool   $can_post        Expected can_create_topic() / can_reply() in an open forum/topic.
	 * @param bool   $manages_topics  Expected moderation rights on other users' topics.
	 * @param bool   $manages_forums  Expected bypass of a forum lock.
	 */
	public function test_nobody_creates_topics_in_locked_forum( $role, $can_post, $manages_topics, $manages_forums ) {
		$user_id  = $this->create_user( $role );
		$forum_id = $this->create_forum();
		FMWP()->common()->forum()->lock( $forum_id );

		$this->assertTrue( FMWP()->common()->forum()->is_locked( $forum_id ) );
		$this->assertFalse( FMWP()->user()->can_create_topic( $forum_id, $user_id ) );
	}

	/**
	 * @dataProvider data_roles
	 *
	 * @param string $role            Role of the acting user.
	 * @param bool   $can_post        Expected can_create_topic() / can_reply() in an open forum/topic.
	 * @param bool   $manages_topics  Expected moderation rights on other users' topics.
	 * @param bool   $manages_forums  Expected bypass of a forum lock.
	 */
	public function test_locked_forum_blocks_moderation_unless_forum_manager( $role, $can_post, $manages_topics, $manages_forums ) {
		$user_id  = $this->create_user( $role );
		$forum_id = $this->create_forum();
		$topic    = get_post( $this->create_topic( $forum_id ) );
		FMWP()->common()->forum()->lock( $forum_id );

		$expected = $manages_topics && $manages_forums;
		$this->assertSame( $expected, FMWP()->user()->can_edit_topic( $user_id, $topic ), 'edit' );
		$this->assertSame( $expected, FMWP()->user()->can_trash_topic( $user_id, $topic ), 'trash' );
	}

	/**
	 * @return array[]
	 */
	public static function data_roles() {
		return array(
			'administrator' => array( 'administrator', true, true, true ),
			'manager'       => array( 'fmwp_manager', true, true, true ),
			'moderator'     => array( 'fmwp_moderator', true, true, false ),
			'participant'   => array( 'fmwp_participant', true, false, false ),
			'spectator'     => array( 'fmwp_spectator', false, false, false ),
			// ForumWP grants the participant capabilities to the WP subscriber role.
			'subscriber'    => array( 'subscriber', true, false, false ),
		);
	}

	public function test_visitor_cannot_post() {
		$forum_id = $this->create_forum();
		$topic_id = $this->create_topic( $forum_id );

		$this->assertFalse( FMWP()->user()->can_create_topic( $forum_id, 0 ) );
		$this->assertFalse( FMWP()->user()->can_reply( $topic_id, 0 ) );
	}

	public function test_author_manages_own_topic() {
		$author = $this->create_user( 'fmwp_participant' );
		$topic  = get_post( $this->create_topic( $this->create_forum(), array( 'author_id' => $author ) ) );

		$this->assertTrue( FMWP()->user()->can_edit_topic( $author, $topic ) );
		$this->assertTrue( FMWP()->user()->can_lock_topic( $author, $topic ) );
		$this->assertTrue( FMWP()->user()->can_trash_topic( $author, $topic ) );
		$this->assertFalse( FMWP()->user()->can_pin_topic( $author, $topic ), 'Only moderators pin topics.' );
	}

	public function test_author_cannot_edit_own_locked_or_spam_topic() {
		$author   = $this->create_user( 'fmwp_participant' );
		$topic_id = $this->create_topic( $this->create_forum(), array( 'author_id' => $author ) );

		FMWP()->common()->topic()->lock( $topic_id );
		$this->assertFalse( FMWP()->user()->can_edit_topic( $author, get_post( $topic_id ) ), 'locked' );

		FMWP()->common()->topic()->unlock( $topic_id );
		FMWP()->common()->topic()->spam( $topic_id );
		$this->assertFalse( FMWP()->user()->can_edit_topic( $author, get_post( $topic_id ) ), 'spam' );
	}

	public function test_nobody_replies_to_locked_topic() {
		$topic_id = $this->create_topic( $this->create_forum() );
		FMWP()->common()->topic()->lock( $topic_id );

		$this->assertTrue( FMWP()->common()->topic()->is_locked( $topic_id ) );
		$this->assertFalse( FMWP()->user()->can_reply( $topic_id, $this->create_user( 'fmwp_participant' ) ) );
		$this->assertFalse( FMWP()->user()->can_reply( $topic_id, $this->create_user( 'administrator' ) ) );
	}

	/**
	 * A locked forum is closed to new replies, as it is to new topics (regression: can_reply() only
	 * checked the topic lock).
	 *
	 * @dataProvider data_roles
	 *
	 * @param string $role            Role of the acting user.
	 * @param bool   $can_post        Expected can_create_topic() / can_reply() in an open forum/topic.
	 * @param bool   $manages_topics  Expected moderation rights on other users' topics.
	 * @param bool   $manages_forums  Expected bypass of a forum lock.
	 */
	public function test_nobody_replies_in_locked_forum( $role, $can_post, $manages_topics, $manages_forums ) {
		$user_id  = $this->create_user( $role );
		$forum_id = $this->create_forum();
		$topic_id = $this->create_topic( $forum_id );
		FMWP()->common()->forum()->lock( $forum_id );

		$this->assertFalse( FMWP()->user()->can_reply( $topic_id, $user_id ) );

		FMWP()->common()->forum()->unlock( $forum_id );
		$this->assertSame( $can_post, FMWP()->user()->can_reply( $topic_id, $user_id ), 'Unlocking the forum reopens it.' );
	}

	public function test_password_protected_forum_blocks_new_topics() {
		$forum_id = $this->create_forum();
		wp_update_post(
			array(
				'ID'            => $forum_id,
				'post_password' => 'secret',
			)
		);

		$this->assertFalse( FMWP()->user()->can_create_topic( $forum_id, $this->create_user( 'fmwp_participant' ) ) );
	}
}
