<?php
/**
 * PHPUnit bootstrap for ForumWP integration tests.
 *
 * Runs on a real WordPress test install (WP_UnitTestCase). In wp-env, WP_TESTS_DIR
 * is already set to the WordPress PHPUnit library that matches the installed core.
 *
 * @package FMWP\Tests
 */

$fmwp_tests_wp_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $fmwp_tests_wp_dir ) {
	$fmwp_tests_wp_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $fmwp_tests_wp_dir . '/includes/functions.php' ) ) {
	fwrite( STDERR, "Could not find the WordPress test library in {$fmwp_tests_wp_dir}.\nRun the tests through wp-env: npm run test:php (see CLAUDE.md).\n" );
	exit( 1 );
}

$fmwp_tests_polyfills = __DIR__ . '/vendor/yoast/phpunit-polyfills';
if ( ! file_exists( $fmwp_tests_polyfills . '/phpunitpolyfills-autoload.php' ) ) {
	fwrite( STDERR, "Yoast PHPUnit Polyfills are missing. Run: npm run test:php:setup\n" );
	exit( 1 );
}
define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $fmwp_tests_polyfills );

require_once $fmwp_tests_wp_dir . '/includes/functions.php';

/*
 * ForumWP only boots when `forumwp/forumwp.php` is in `active_plugins`
 * (fmwp\Dependencies::check_folder()), so the test install reports it as active.
 */
$GLOBALS['wp_tests_options'] = array(
	'active_plugins' => array( 'forumwp/forumwp.php' ),
);

tests_add_filter(
	'muplugins_loaded',
	static function () {
		require dirname( __DIR__, 2 ) . '/forumwp.php';
	}
);

require $fmwp_tests_wp_dir . '/includes/bootstrap.php';

if ( ! function_exists( 'FMWP' ) ) {
	fwrite( STDERR, "ForumWP did not boot (FMWP() is undefined). Check fmwp\\Dependencies.\n" );
	exit( 1 );
}

require_once __DIR__ . '/includes/class-fmwp-unittestcase.php';

/*
 * Emulate plugin activation once per run: version, default settings, roles and capabilities,
 * user permalinks, custom tables. Written outside of test transactions, so this is the baseline
 * state every test starts from.
 */
FMWP()->install()->activation();
// WP_Roles::add_cap() updates the stored roles but not the loaded WP_Role objects; reload them.
wp_roles()->for_site();
// Settings are read once in the Options constructor; reload them after activation wrote the defaults.
FMWP_UnitTestCase::reload_options();
// Taxonomies depend on settings (`forum_categories`, `topic_tags`) that didn't exist yet on `init` of a fresh
// test install; register the post types and taxonomies again, as the next request after activation would.
FMWP()->common()->create_post_types();
FMWP()->common()->register_post_statuses();
