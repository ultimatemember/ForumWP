<?php
/**
 * Base test case for ForumWP.
 *
 * @package FMWP\Tests
 */

/**
 * Class FMWP_UnitTestCase
 *
 * Every test runs inside a DB transaction (WP_UnitTestCase), so forums, topics, users and options
 * created here are rolled back. In-memory state that survives the rollback is reset in set_up().
 */
abstract class FMWP_UnitTestCase extends WP_UnitTestCase {

	/**
	 * Reset in-memory state that survives the DB rollback between tests.
	 */
	public function set_up() {
		parent::set_up();

		// `FMWP()->options()->update()` changes the in-memory copy too, which the DB rollback doesn't restore.
		self::reload_options();

		$this->reset_request_state();
		wp_set_current_user( 0 );
	}

	/**
	 * Restore in-memory state changed by the test.
	 */
	public function tear_down() {
		$this->reset_request_state();

		parent::tear_down();
	}

	/**
	 * Re-read the ForumWP settings (`fmwp_options`) into FMWP()->options().
	 */
	public static function reload_options() {
		$options = new ReflectionProperty( FMWP()->options(), 'options' );
		if ( PHP_VERSION_ID < 80100 ) {
			$options->setAccessible( true );
		}
		$options->setValue( FMWP()->options(), get_option( 'fmwp_options', array() ) );
	}

	/**
	 * Clear the request superglobals.
	 */
	protected function reset_request_state() {
		$_GET     = array();
		$_POST    = array();
		$_REQUEST = array();
	}

	/**
	 * Create a user with the given role.
	 *
	 * @param string $role Role ID, e.g. `fmwp_participant`.
	 *
	 * @return int User ID.
	 */
	protected function create_user( $role ) {
		return self::factory()->user->create( array( 'role' => $role ) );
	}

	/**
	 * Create a forum through the ForumWP API.
	 *
	 * @param array $data Overrides: `title`, `content`, `visibility`, `author_id`.
	 *
	 * @return int Forum ID.
	 */
	protected function create_forum( array $data = array() ) {
		return FMWP()->common()->forum()->create(
			array_merge(
				array(
					'title'      => 'Test forum',
					'content'    => 'Forum description',
					'visibility' => 'public',
					'author_id'  => self::factory()->user->create( array( 'role' => 'administrator' ) ),
				),
				$data
			)
		);
	}

	/**
	 * Create a topic through the ForumWP API.
	 *
	 * @param int   $forum_id Forum ID.
	 * @param array $data     Overrides: `title`, `content`, `type`, `author_id`, `tags`.
	 *
	 * @return int Topic ID.
	 */
	protected function create_topic( $forum_id, array $data = array() ) {
		return FMWP()->common()->topic()->create(
			array_merge(
				array(
					'forum_id'  => $forum_id,
					'title'     => 'Test topic',
					'content'   => 'Topic content',
					'type'      => 'normal',
					'author_id' => $this->create_user( 'fmwp_participant' ),
				),
				$data
			)
		);
	}

	/**
	 * Create a reply through the ForumWP API.
	 *
	 * @param int   $topic_id Topic ID.
	 * @param array $data     Overrides: `content`, `author_id`, `post_parent`.
	 *
	 * @return int Reply ID.
	 */
	protected function create_reply( $topic_id, array $data = array() ) {
		return FMWP()->common()->reply()->create(
			array_merge(
				array(
					'forum_id'  => FMWP()->common()->topic()->get_forum_id( $topic_id ),
					'topic_id'  => $topic_id,
					'content'   => 'Reply content',
					'author_id' => $this->create_user( 'fmwp_participant' ),
				),
				$data
			)
		);
	}

	/**
	 * Put a request into $_POST/$_REQUEST, the way an AJAX request from the front-end does.
	 *
	 * @param array       $data         Request data.
	 * @param string|null $nonce_action Nonce action to add as `nonce`, null for none.
	 */
	protected function set_request( array $data, $nonce_action = 'fmwp-frontend-nonce' ) {
		if ( null !== $nonce_action ) {
			$data['nonce'] = wp_create_nonce( $nonce_action );
		}

		$_POST    = $data;
		$_REQUEST = $data;
	}

	/**
	 * Run an AJAX handler and return its decoded JSON response.
	 *
	 * `wp_send_json_*()` and `check_ajax_referer()` end with `wp_die()`; while the handler runs, it
	 * throws instead of exiting.
	 *
	 * @param callable $callback AJAX handler, e.g. array( FMWP()->ajax()->topic(), 'create' ).
	 *
	 * @return array|int Decoded JSON, or -1 when the handler died with `-1` (failed check_ajax_referer()).
	 */
	protected function call_ajax( callable $callback ) {
		$die_handler = static function () {
			return static function ( $message ) {
				throw new WPAjaxDieContinueException( is_scalar( $message ) ? (string) $message : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Not output.
			};
		};

		add_filter( 'wp_doing_ajax', '__return_true' );
		add_filter( 'wp_die_ajax_handler', $die_handler, PHP_INT_MAX );

		$ob_level = ob_get_level();
		ob_start();
		$message = '';
		try {
			$callback();
		} catch ( WPAjaxDieContinueException $e ) {
			$message = $e->getMessage();
		} finally {
			$output = '';
			while ( ob_get_level() > $ob_level ) {
				$output = ob_get_clean() . $output;
			}
			remove_filter( 'wp_doing_ajax', '__return_true' );
			remove_filter( 'wp_die_ajax_handler', $die_handler, PHP_INT_MAX );
		}

		if ( '' === $output && '-1' === $message ) {
			return -1;
		}

		$this->assertJson( $output, 'The AJAX handler did not send JSON.' );
		return json_decode( $output, true );
	}
}
