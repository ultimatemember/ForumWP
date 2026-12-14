<?php
/**
 * Topic API: create (forum relation, type, tags), lock, pin, spam, trash and restore.
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_Topics_TopicLifecycleTest
 *
 * @group topics
 * @covers \fmwp\common\Topic
 */
class FMWP_Topics_TopicLifecycleTest extends FMWP_UnitTestCase {

	public function test_create_topic_stores_forum_type_and_tags() {
		$forum_id = $this->create_forum();
		$author   = $this->create_user( 'fmwp_participant' );

		$topic_id = $this->create_topic(
			$forum_id,
			array(
				'title'     => 'Hello forum',
				'author_id' => $author,
				'tags'      => 'alpha, beta ,',
			)
		);

		$this->assertIsInt( $topic_id );
		$topic = get_post( $topic_id );
		$this->assertSame( 'fmwp_topic', $topic->post_type );
		$this->assertSame( 'publish', $topic->post_status );
		$this->assertSame( 'Hello forum', $topic->post_title );
		$this->assertSame( $author, (int) $topic->post_author );
		$this->assertSame( $forum_id, (int) FMWP()->common()->topic()->get_forum_id( $topic_id ) );
		$this->assertSame( 'normal', get_post_meta( $topic_id, 'fmwp_type', true ) );

		$tags = wp_get_post_terms( $topic_id, 'fmwp_topic_tag', array( 'fields' => 'names' ) );
		sort( $tags );
		$this->assertSame( array( 'alpha', 'beta' ), $tags );
	}

	public function test_lock_and_unlock() {
		$topic_id = $this->create_topic( $this->create_forum() );

		$this->assertFalse( FMWP()->common()->topic()->is_locked( $topic_id ) );
		FMWP()->common()->topic()->lock( $topic_id );
		$this->assertTrue( FMWP()->common()->topic()->is_locked( $topic_id ) );
		FMWP()->common()->topic()->unlock( $topic_id );
		$this->assertFalse( FMWP()->common()->topic()->is_locked( $topic_id ) );
	}

	public function test_pin_and_unpin() {
		$topic_id = $this->create_topic( $this->create_forum() );

		FMWP()->common()->topic()->pin( get_post( $topic_id ) );
		$this->assertTrue( FMWP()->common()->topic()->is_pinned( get_post( $topic_id ) ) );

		FMWP()->common()->topic()->unpin( get_post( $topic_id ) );
		$this->assertFalse( FMWP()->common()->topic()->is_pinned( get_post( $topic_id ) ) );
	}

	public function test_spam_and_restore() {
		$topic_id = $this->create_topic( $this->create_forum() );

		FMWP()->common()->topic()->spam( $topic_id );
		$this->assertTrue( FMWP()->common()->topic()->is_spam( $topic_id ) );

		FMWP()->common()->topic()->restore_spam( $topic_id );
		$this->assertFalse( FMWP()->common()->topic()->is_spam( $topic_id ) );
	}

	public function test_trash_and_restore_keep_previous_status() {
		$topic_id = $this->create_topic( $this->create_forum() );
		wp_set_current_user( $this->create_user( 'fmwp_moderator' ) );

		FMWP()->common()->topic()->move_to_trash( $topic_id );
		$this->assertSame( 'trash', get_post_status( $topic_id ) );
		$this->assertSame( get_current_user_id(), (int) get_post_meta( $topic_id, 'fmwp_user_trash_id', true ) );

		FMWP()->common()->topic()->restore( $topic_id );
		$this->assertSame( 'publish', get_post_status( $topic_id ) );
		$this->assertSame( '', get_post_meta( $topic_id, 'fmwp_user_trash_id', true ) );
	}

	public function test_delete_removes_topic_permanently() {
		$topic_id = $this->create_topic( $this->create_forum() );

		FMWP()->common()->topic()->delete( $topic_id );

		$this->assertNull( get_post( $topic_id ) );
	}

	public function test_topics_of_hidden_forums_are_not_listed_to_visitors() {
		$public_forum = $this->create_forum();
		$hidden_forum = $this->create_forum( array( 'visibility' => 'hidden' ) );
		$public_topic = $this->create_topic( $public_forum );
		$hidden_topic = $this->create_topic( $hidden_forum );
		$spam_topic   = $this->create_topic( $public_forum );
		FMWP()->common()->topic()->spam( $spam_topic );

		$visible = $this->query_ids( 'fmwp_topic' );
		$this->assertContains( $public_topic, $visible );
		$this->assertNotContains( $hidden_topic, $visible, 'A topic of a hidden forum is listed to a visitor.' );
		$this->assertNotContains( $spam_topic, $visible, 'A spam topic is listed to a visitor.' );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$visible = $this->query_ids( 'fmwp_topic' );
		$this->assertContains( $hidden_topic, $visible );
		$this->assertContains( $spam_topic, $visible );
	}

	/**
	 * @dataProvider data_visibility
	 *
	 * @param string $visibility Forum visibility.
	 * @param bool   $listed     Expected: listed to a visitor.
	 */
	public function test_forum_visibility_for_visitors( $visibility, $listed ) {
		$forum_id = $this->create_forum( array( 'visibility' => $visibility ) );

		$this->assertSame( $listed, in_array( $forum_id, $this->query_ids( 'fmwp_forum' ), true ) );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertContains( $forum_id, $this->query_ids( 'fmwp_forum' ), 'Administrators see every forum.' );
	}

	/**
	 * @return array[]
	 */
	public static function data_visibility() {
		return array(
			'public'  => array( 'public', true ),
			'private' => array( 'private', false ),
			'hidden'  => array( 'hidden', false ),
		);
	}

	/**
	 * Run a front-end query (with the `the_posts` filters) and return the post IDs.
	 *
	 * @param string $post_type Post type.
	 *
	 * @return int[]
	 */
	private function query_ids( $post_type ) {
		$query = new WP_Query(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
			)
		);

		return array_map( 'intval', wp_list_pluck( $query->posts, 'ID' ) );
	}
}
