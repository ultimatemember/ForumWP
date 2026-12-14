<?php
/**
 * Front-end topic AJAX actions: create (nonce, capability, locked forum, validation, throttle) and
 * moderation (trash, pin, delete) on other users' topics.
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_Ajax_TopicAjaxTest
 *
 * @group ajax
 * @group security
 * @covers \fmwp\ajax\Topic
 */
class FMWP_Ajax_TopicAjaxTest extends FMWP_UnitTestCase {

	/**
	 * @var int
	 */
	private $forum_id;

	public function set_up() {
		parent::set_up();

		$this->forum_id = $this->create_forum();
	}

	public function test_topic_actions_are_not_open_to_visitors() {
		// ForumWP registers the AJAX handlers when it loads fmwp\ajax\Common on AJAX requests. Hooks added by an
		// earlier test are removed after it, so register them on a new instance.
		new fmwp\ajax\Common();

		foreach ( array( 'fmwp_create_topic', 'fmwp_edit_topic', 'fmwp_trash_topic', 'fmwp_delete_topic', 'fmwp_pin_topic', 'fmwp_lock_topic' ) as $action ) {
			$this->assertNotFalse( has_action( "wp_ajax_{$action}" ), "{$action} is not registered." );
			$this->assertFalse( has_action( "wp_ajax_nopriv_{$action}" ), "{$action} must not be open to visitors." );
		}
		$this->assertNotFalse( has_action( 'wp_ajax_nopriv_fmwp_get_topics' ), 'Visitors can list topics.' );
	}

	public function test_participant_creates_topic() {
		$user_id = $this->create_user( 'fmwp_participant' );
		wp_set_current_user( $user_id );
		$this->set_create_request( 'My first topic', 'Hello <b>everyone</b>' );

		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) );

		$this->assertTrue( $response['success'], wp_json_encode( $response ) );
		$topics = get_posts(
			array(
				'post_type'  => 'fmwp_topic',
				'author'     => $user_id,
				'meta_key'   => 'fmwp_forum',
				'meta_value' => $this->forum_id,
			)
		);
		$this->assertCount( 1, $topics );
		$this->assertSame( 'My first topic', $topics[0]->post_title );
		// Raw HTML is off by default: tags are stripped.
		$this->assertStringNotContainsString( '<b>', $topics[0]->post_content );
	}

	public function test_wrong_nonce_is_rejected() {
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_create_request( 'Title', 'Content', 'wrong-action' );

		$this->assertSame( -1, $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) ) );
		$this->assertSame( 0, $this->count_topics() );
	}

	/**
	 * @dataProvider data_cannot_post
	 *
	 * @param string $role Role, '' for a visitor.
	 */
	public function test_user_without_capability_cannot_create_topic( $role ) {
		wp_set_current_user( '' === $role ? 0 : $this->create_user( $role ) );
		$this->set_create_request( 'Title', 'Content' );

		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertSame( 0, $this->count_topics() );
	}

	/**
	 * @return array[]
	 */
	public static function data_cannot_post() {
		return array(
			'visitor'    => array( '' ),
			'spectator'  => array( 'fmwp_spectator' ),
		);
	}

	public function test_cannot_create_topic_in_locked_forum() {
		FMWP()->common()->forum()->lock( $this->forum_id );
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_create_request( 'Title', 'Content' );

		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertSame( 0, $this->count_topics() );
	}

	public function test_title_and_content_are_required() {
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_create_request( '', '' );

		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertCount( 2, $response['data']['errors'] );
		$this->assertSame( 0, $this->count_topics() );
	}

	public function test_topic_creation_is_throttled() {
		$user_id = $this->create_user( 'fmwp_participant' );
		wp_set_current_user( $user_id );

		$this->set_create_request( 'First', 'Content' );
		$this->assertTrue( $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) )['success'] );
		$this->assertNotEmpty( get_user_meta( $user_id, 'fmwp_latest_topic_date', true ) );

		$this->set_create_request( 'Second', 'Content' );
		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertSame( 1, $this->count_topics() );
	}

	/**
	 * @dataProvider data_moderation
	 *
	 * @param string $handler  Method of FMWP()->ajax()->topic().
	 * @param string $role     Role of the acting user (not the author).
	 * @param bool   $allowed  Expected success.
	 */
	public function test_moderation_of_other_users_topic( $handler, $role, $allowed ) {
		$topic_id = $this->create_topic( $this->forum_id );
		if ( 'delete' === $handler ) {
			// Only trashed topics can be deleted permanently.
			FMWP()->common()->topic()->move_to_trash( $topic_id );
		}
		wp_set_current_user( $this->create_user( $role ) );
		$this->set_request( array( 'topic_id' => $topic_id ) );

		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), $handler ) );

		$this->assertSame( $allowed, $response['success'], wp_json_encode( $response ) );

		$post = get_post( $topic_id );
		switch ( $handler ) {
			case 'trash':
				$this->assertSame( $allowed ? 'trash' : 'publish', $post->post_status );
				break;
			case 'delete':
				$this->assertSame( $allowed, null === $post );
				break;
			case 'pin':
				$this->assertSame( $allowed, FMWP()->common()->topic()->is_pinned( $post ) );
				break;
		}
	}

	/**
	 * @return array[]
	 */
	public static function data_moderation() {
		return array(
			'participant cannot trash' => array( 'trash', 'fmwp_participant', false ),
			'moderator can trash'      => array( 'trash', 'fmwp_moderator', true ),
			'participant cannot pin'   => array( 'pin', 'fmwp_participant', false ),
			'moderator can pin'        => array( 'pin', 'fmwp_moderator', true ),
			'participant cannot delete' => array( 'delete', 'fmwp_participant', false ),
			'spectator cannot delete'  => array( 'delete', 'fmwp_spectator', false ),
			'administrator can delete' => array( 'delete', 'administrator', true ),
		);
	}

	public function test_published_topic_cannot_be_deleted_without_trashing_first() {
		$topic_id = $this->create_topic( $this->forum_id );
		wp_set_current_user( $this->create_user( 'administrator' ) );
		$this->set_request( array( 'topic_id' => $topic_id ) );

		$this->assertFalse( $this->call_ajax( array( FMWP()->ajax()->topic(), 'delete' ) )['success'] );
		$this->assertSame( 'publish', get_post_status( $topic_id ) );
	}

	public function test_author_trashes_and_restores_own_topic() {
		$author   = $this->create_user( 'fmwp_participant' );
		$topic_id = $this->create_topic( $this->forum_id, array( 'author_id' => $author ) );
		wp_set_current_user( $author );
		$this->set_request( array( 'topic_id' => $topic_id ) );

		$this->assertTrue( $this->call_ajax( array( FMWP()->ajax()->topic(), 'trash' ) )['success'] );
		$this->assertSame( 'trash', get_post_status( $topic_id ) );
		$this->assertSame( $author, (int) get_post_meta( $topic_id, 'fmwp_user_trash_id', true ) );

		$response = $this->call_ajax( array( FMWP()->ajax()->topic(), 'restore' ) );
		$this->assertTrue( $response['success'], wp_json_encode( $response ) );
		$this->assertSame( 'publish', get_post_status( $topic_id ) );
	}

	/**
	 * Fill the request of the Create Topic form.
	 *
	 * @param string $title        Topic title.
	 * @param string $content      Topic content.
	 * @param string $nonce_action Nonce action.
	 */
	private function set_create_request( $title, $content, $nonce_action = 'fmwp-create-topic' ) {
		$this->set_request(
			array(
				'fmwp-topic' => array(
					'forum_id' => $this->forum_id,
					'title'    => $title,
					'content'  => $content,
				),
			),
			$nonce_action
		);
	}

	/**
	 * @return int Number of topics in the test forum.
	 */
	private function count_topics() {
		return count(
			get_posts(
				array(
					'post_type'      => 'fmwp_topic',
					'post_status'    => 'any',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'meta_key'       => 'fmwp_forum',
					'meta_value'     => $this->forum_id,
				)
			)
		);
	}
}
