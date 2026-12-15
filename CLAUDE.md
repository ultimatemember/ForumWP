# ForumWP – notes for Claude and contributors

WordPress plugin (`forumwp.php`, PHP ≥ 7.2). Main code lives in `includes/`; the `FMWP()` singleton
(`includes/class-fmwp.php`) lazily creates services such as `FMWP()->common()->forum()`,
`FMWP()->common()->topic()`, `FMWP()->common()->reply()`, `FMWP()->user()` (permission checks `can_*()`),
`FMWP()->options()`, `FMWP()->ajax()->topic()`. Post types `fmwp_forum`, `fmwp_topic`, `fmwp_reply`; roles
`fmwp_manager`, `fmwp_moderator`, `fmwp_participant`, `fmwp_spectator`.

The plugin only boots when `forumwp/forumwp.php` is in `active_plugins` (`fmwp\Dependencies::check_folder()`).

## Tests

Integration tests run PHPUnit 9.6 with the official WordPress test suite (`WP_UnitTestCase`) against a
real WordPress + MySQL in Docker (`wp-env`). Each test runs in a DB transaction that is rolled back.

Requirements: Docker running, Node ≥ 22.13, `npm install` done once (provides `wp-env`).

```sh
npm run test:php:setup                             # once: start the tests environment, install PHPUnit in it
npm run test:php                                   # run all tests; exit code ≠ 0 on failure
npm run test:php -- --filter FMWP_Ajax_TopicAjaxTest # a single class / test
npm run test:php -- --group security               # a group
npm run test:php -- --group known-bug              # confirmed, not yet fixed bugs (excluded by default)
npm run test:env:stop                              # stop containers (test:env:destroy removes them)
```

- The tests environment is configured in `.wp-env.tests.json` (ports 8893/8894, so it can run next to the
  Ultimate Member and JobBoardWP ones) and is separate from any dev site. Running PHPUnit wipes and
  reinstalls its database; do not point it at data you care about.
- Local overrides (PHP version, ports): `.wp-env.tests.override.json` (git-ignored).
- PHPUnit + Yoast Polyfills are installed **inside the container** from `tests/phpunit/composer.json`, so
  they always match the container PHP. Do not add them to the root `composer.json`.
- CI: `.github/workflows/phpunit.yml` runs the same commands on PHP 7.4 and PHP 8.4 with the latest WP.

### Layout

- `tests/phpunit/bootstrap.php` – loads the WP test suite, marks `forumwp/forumwp.php` active and loads it,
  runs the activation (`FMWP()->install()->activation()`: version, default settings, roles/caps, user
  permalinks, custom tables) once per run, then reloads `wp_roles()` and the settings and registers the post
  types/taxonomies again (taxonomies depend on settings that did not exist yet on `init` of a fresh install).
- `tests/phpunit/includes/class-fmwp-unittestcase.php` – base class `FMWP_UnitTestCase`: `create_user()`,
  `create_forum()`, `create_topic()`, `create_reply()` (through the ForumWP API), `set_request()` (POST data +
  nonce, `fmwp-frontend-nonce` by default), `call_ajax()` (runs an AJAX handler, returns the decoded JSON,
  or -1 when `check_ajax_referer()` fails), `reload_options()`. `set_up()` re-reads the settings (the
  Options class keeps them in memory) and clears the request superglobals.
- `tests/phpunit/tests/<area>/<Name>Test.php` – tests; class names `FMWP_<Area>_<Name>Test`.

### Gotchas

- AJAX handlers are only hooked when `fmwp\ajax\Common` is created, which ForumWP does on AJAX requests.
  Call the handler methods directly (`FMWP()->ajax()->topic()->create()`); to test hook registration create
  a new `fmwp\ajax\Common` (WP restores hooks after every test).
- Topic/reply creation is throttled per user (`topic_throttle`, `reply_throttle`): use a new user per
  created topic/reply in AJAX tests.
- Forum visibility and spam topics are filtered on `the_posts`: query with `WP_Query`, not `get_posts()`
  (which suppresses filters), when testing what a visitor sees.

### Rules

- New logic or a bug fix comes with a test in the same change. A bug fix starts with a failing test.
- Extend `FMWP_UnitTestCase`, not `WP_UnitTestCase`. Use factories and the helpers; no hard-coded IDs.
- Combinations (roles × settings × expected result) go into a `@dataProvider` with named cases.
- Use `set_up()` / `tear_down()` (snake_case, from the polyfills), not `setUp()`.
- Tag security-relevant tests with `@group security`.
- A confirmed bug that is not fixed in the same change gets a failing test tagged `@group known-bug`
  (excluded by default in `phpunit.xml.dist`). The fix removes the tag.
- Keep the suite fast: no external HTTP, no `sleep()`.
- Code must stay PHP 7.2 compatible (`phpcs.xml` has PHPCompatibilityWP); tests need PHP ≥ 7.4.

## Coding standards

`vendor/bin/phpcs --standard=phpcs.xml <files>` (WordPress Coding Standards).
