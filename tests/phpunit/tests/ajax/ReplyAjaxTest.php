<?php
/**
 * Front-end reply AJAX: create (nonce, capability, locked topic/forum, validation, nesting).
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_Ajax_ReplyAjaxTest
 *
 * @group ajax
 * @group security
 * @covers \fmwp\ajax\Reply::create
 */
class FMWP_Ajax_ReplyAjaxTest extends FMWP_UnitTestCase {

	/**
	 * @var int
	 */
	private $forum_id;

	/**
	 * @var int
	 */
	private $topic_id;

	public function set_up() {
		parent::set_up();

		$this->forum_id = $this->create_forum();
		$this->topic_id = $this->create_topic( $this->forum_id );
	}

	public function test_participant_replies() {
		$user_id = $this->create_user( 'fmwp_participant' );
		wp_set_current_user( $user_id );
		$this->set_reply_request( 'Thanks for the topic' );

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertTrue( $response['success'], wp_json_encode( $response ) );
		$replies = $this->replies();
		$this->assertCount( 1, $replies );
		$this->assertSame( $user_id, (int) $replies[0]->post_author );
		$this->assertSame( $this->forum_id, (int) get_post_meta( $replies[0]->ID, 'fmwp_forum', true ) );
		$this->assertSame( 'Thanks for the topic', $replies[0]->post_content );
	}

	public function test_reply_to_reply_is_nested() {
		$parent_id = $this->create_reply( $this->topic_id );
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_reply_request( 'Nested', array( 'parent_id' => $parent_id ) );

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertTrue( $response['success'], wp_json_encode( $response ) );
		$child = wp_list_filter( $this->replies(), array( 'post_parent' => $parent_id ) );
		$this->assertCount( 1, $child );
	}

	public function test_wrong_nonce_is_rejected() {
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_reply_request( 'Content', array(), 'fmwp-create-topic' );

		$this->assertSame( -1, $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) ) );
		$this->assertCount( 0, $this->replies() );
	}

	/**
	 * @dataProvider data_cannot_reply
	 *
	 * @param string $role Role, '' for a visitor.
	 */
	public function test_user_without_capability_cannot_reply( $role ) {
		wp_set_current_user( '' === $role ? 0 : $this->create_user( $role ) );
		$this->set_reply_request( 'Content' );

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertCount( 0, $this->replies() );
	}

	/**
	 * @return array[]
	 */
	public static function data_cannot_reply() {
		return array(
			'visitor'    => array( '' ),
			'spectator'  => array( 'fmwp_spectator' ),
		);
	}

	public function test_cannot_reply_to_locked_topic() {
		FMWP()->common()->topic()->lock( $this->topic_id );
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_reply_request( 'Content' );

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertCount( 0, $this->replies() );
	}

	/**
	 * Regression: the reply was accepted because can_reply() only checked the topic lock.
	 */
	public function test_cannot_reply_in_locked_forum() {
		FMWP()->common()->forum()->lock( $this->forum_id );
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_reply_request( 'Content' );

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertCount( 0, $this->replies() );
	}

	public function test_content_is_required() {
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_reply_request( '' );

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertCount( 1, $response['data']['errors'] );
	}

	public function test_reply_to_non_topic_is_rejected() {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_set_current_user( $this->create_user( 'fmwp_participant' ) );
		$this->set_request(
			array(
				'fmwp-reply' => array(
					'topic_id' => $page_id,
					'content'  => 'Content',
				),
			),
			'fmwp-create-reply'
		);

		$response = $this->call_ajax( array( FMWP()->ajax()->reply(), 'create' ) );

		$this->assertFalse( $response['success'] );
		$this->assertSame( 0, (int) $this->count_all_replies() );
	}

	/**
	 * Fill the request of the reply form.
	 *
	 * @param string $content      Reply content.
	 * @param array  $extra        Extra form fields, e.g. `parent_id`.
	 * @param string $nonce_action Nonce action.
	 */
	private function set_reply_request( $content, array $extra = array(), $nonce_action = 'fmwp-create-reply' ) {
		$this->set_request(
			array(
				'fmwp-reply' => array_merge(
					array(
						'topic_id' => $this->topic_id,
						'content'  => $content,
					),
					$extra
				),
			),
			$nonce_action
		);
	}

	/**
	 * @return WP_Post[] Replies of the test topic.
	 */
	private function replies() {
		return get_posts(
			array(
				'post_type'      => 'fmwp_reply',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'meta_key'       => 'fmwp_topic',
				'meta_value'     => $this->topic_id,
			)
		);
	}

	/**
	 * @return int Number of all replies.
	 */
	private function count_all_replies() {
		global $wpdb;

		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'fmwp_reply'" );
	}
}
