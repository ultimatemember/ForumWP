<?php
namespace fmwp;


if ( ! defined( 'ABSPATH' ) ) exit;


/**
 * Ultimate Member Dependency Checker
 *
 * Checks if Ultimate Member plugin is enabled
 */
if ( ! class_exists( 'fmwp\Dependencies' ) ) {


	/**
	 * Class Dependencies
	 *
	 * @package fmwp
	 */
	class Dependencies {


		/**
		 * @var
		 */
		private static $active_plugins;


		/**
		 * For backward compatibility checking
		 *
		 * @var array
		 */
		public $compatible_addons = array(
			'private-replies'   => '1.0.0',
			'vote'              => '1.0.0',
		);


		/**
		 * Get all active plugins
		 */
		public static function init() {
			self::$active_plugins = (array) get_option( 'active_plugins', array() );

			if ( is_multisite() ) {
				self::$active_plugins = array_merge( self::$active_plugins, get_site_option( 'active_sitewide_plugins', array() ) );
			}
		}


		/**
		 * @return mixed
		 */
		public function get_active_plugins() {
			if ( ! self::$active_plugins ) {
				self::init();
			}

			return self::$active_plugins;
		}


		/**
		 * Check if ForumWP core plugin is active
		 *
		 * @return bool
		 */
		public static function is_core_active() {
			if ( ! self::$active_plugins ) {
				self::init();
			}

			return in_array( 'forumwp/forumwp.php', self::$active_plugins ) || array_key_exists( 'forumwp/forumwp.php', self::$active_plugins );
		}


		/**
		 * Compare ForumWP core and extension versions
		 *
		 * @param string $um_required_ver
		 * @param string $ext_ver
		 * @param string $ext_key
		 * @param string $ext_title
		 * @return bool
		 */
		public function compare_versions( $um_required_ver, $ext_ver, $ext_key, $ext_title ) {

			if ( version_compare( fmwp_version, $um_required_ver, '<' )
			     || empty( $this->compatible_addons[ $ext_key ] )
			     || version_compare( $this->compatible_addons[ $ext_key ], $ext_ver, '>' ) ) {

				$message = '';
				if ( version_compare( fmwp_version, $um_required_ver, '<' ) ) {
					$message = sprintf( __( 'This version of <strong>"%s"</strong> requires the core <strong>%s</strong> plugin to be <strong>%s</strong> or higher.', 'forumwp' ), $ext_title, fmwp_plugin_name, $um_required_ver ) .
					           '<br />' .
					           sprintf( __( 'Please update <strong>%s</strong> to the latest version.', 'forumwp' ), fmwp_plugin_name );
				} elseif ( empty( $this->compatible_addons[$ext_key] ) || version_compare( $this->compatible_addons[$ext_key], $ext_ver, '>' ) ) {
					$message = sprintf( __( 'Sorry, but this version of <strong>%s</strong> does not work with extension <strong>"%s" %s</strong> version.', 'forumwp' ), fmwp_plugin_name, $ext_title, $ext_ver ) .
					           '<br />' .
					           sprintf( __( 'Please update extension <strong>"%s"</strong> to the latest version, or install previous versions of <strong>%s</strong>.', 'forumwp' ), $ext_title, fmwp_plugin_name );
				}

				return $message;
			} else {
				//check correct folder name for extensions
				if ( ! self::$active_plugins ) self::init();

				if ( ! in_array( "fmwp-{$ext_key}/fmwp-{$ext_key}.php", self::$active_plugins ) && ! array_key_exists( "fmwp-{$ext_key}/fmwp-{$ext_key}.php", self::$active_plugins ) ) {
					$message = sprintf( __( 'Please check <strong>"%s" %s</strong> extension\'s folder name.', 'forumwp' ), $ext_title, $ext_ver ) .
					           '<br />' .
					           sprintf( __( 'Correct folder name is <strong>"%s"</strong>', 'forumwp' ), "fmwp-{$ext_key}" );

					return $message;
				}
			}

			return true;
		}


		/**
		 * @param string $extension_version Extension version
		 * @return mixed
		 */
		public static function php_version_check( $extension_version ) {

			return version_compare( phpversion(), $extension_version, '>=' );

		}

	}
}


if ( ! function_exists( 'is_forumwp_active' ) ) {


	/**
	 * Check ForumWP core is active
	 *
	 * @return bool active - true | inactive - false
	 */
	function is_forumwp_active() {
		return Dependencies::is_core_active();
	}

}