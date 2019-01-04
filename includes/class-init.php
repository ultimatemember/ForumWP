<?php if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'FMWP' ) ) {


	/**
	 * Main FMWP Class
	 *
	 * @class FMWP
	 * @version 1.0
	 */
	final class FMWP extends FMWP_Functions {


		/**
		 * @var FMWP the single instance of the class
		 */
		protected static $instance = null;


		/**
		 * @var array all plugin's classes
		 */
		public $classes = array();


		/**
		 * Main FMWP Instance
		 *
		 * Ensures only one instance of FMWP is loaded or can be loaded.
		 *
		 * @since 1.0
		 * @static
		 * @see FMWP()
		 * @return FMWP - Main instance
		 */
		static public function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
				self::$instance->_fmwp_construct();
			}

			return self::$instance;
		}


		/**
		 * Create plugin classes - not sure if it needs!!!!!!!!!!!!!!!
		 *
		 * @since 1.0
		 * @see FMWP()
		 *
		 * @param $name
		 * @param array $params
		 * @return mixed
		 */
		public function __call( $name, array $params ) {

			if ( empty( $this->classes[ $name ] ) ) {

				/**
				 * FMWP hook
				 *
				 * @hooktype filter
				 * @title fmwp_call_object_{$class_name}
				 * @description Extend call classes of Extensions for use FMWP()->class_name()->method|function
				 * @input_vars
				 * [{"var":"$class","type":"object","desc":"Class Instance"}]
				 * @change_log
				 * ["Since: 2.0"]
				 * @usage add_filter( 'fmwp_call_object_{$class_name}', 'function_name', 10, 1 );
				 * @example
				 * <?php
				 * add_filter( 'fmwp_call_object_{$class_name}', 'my_extension_class', 10, 1 );
				 * function my_extension_class( $class ) {
				 *     // your code here
				 *     return $class;
				 * }
				 * ?>
				 */
				$this->classes[ $name ] = apply_filters( 'fmwp_call_object_' . $name, false );
			}

			return $this->classes[ $name ];

		}


		/**
		 * Function for add classes to $this->classes
		 * for run using FMWP()
		 *
		 * @since 1.0
		 *
		 * @param string $class_name
		 * @param bool $instance
		 */
		public function set_class( $class_name, $instance = false ) {
			if ( empty( $this->classes[ $class_name ] ) ) {
				$class = 'FMWP_' . $class_name;
				$this->classes[ $class_name ] = $instance ? $class::instance() : new $class;
			}
		}


		/**
		 * Cloning is forbidden.
		 * @since 1.0
		 */
		public function __clone() {
			_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'forumwp' ), '1.0' );
		}


		/**
		 * Unserializing instances of this class is forbidden.
		 * @since 1.0
		 */
		public function __wakeup() {
			_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'forumwp' ), '1.0' );
		}


		/**
		 * FMWP constructor.
		 *
		 * @since 1.0
		 */
		function __construct() {
			parent::__construct();
		}


		/**
		 * FMWP pseudo-constructor.
		 *
		 * @since 1.0
		 */
		function _fmwp_construct() {
			//register autoloader for include FMWP classes
			spl_autoload_register( array( $this, 'fmwp__autoloader' ) );

			if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {

				if ( get_option( 'permalink_structure' ) ) {
					$this->is_permalinks = true;
				}

				$this->scrips_prefix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

				//run activation
				register_activation_hook( fmwp_plugin, array( &$this, 'activation' ) );

				// textdomain loading
				$this->localize();

				// include FMWP classes
				$this->includes();



				// init widgets
				//add_action( 'widgets_init', array( &$this, 'widgets_init' ) );
			}
		}


		/**
		 * Autoload FMWP classes handler
		 *
		 * @since 1.0
		 *
		 * @param $class
		 */
		function fmwp__autoloader( $class ) {
			if ( strpos( $class, 'fmwp' ) === 0 ) {

				$array = explode( '\\', strtolower( $class ) );
				$array[ count( $array ) - 1 ] = 'class-'. end( $array );
				if ( strpos( $class, 'fmwp_ext' ) === 0 ) {
					$full_path = str_replace( 'forumwp', '', untrailingslashit( fmwp_path ) ) . str_replace( '_', '-', $array[1] ) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR;
					unset( $array[0], $array[1] );
					$path = implode( DIRECTORY_SEPARATOR, $array );
					$path = str_replace( '_', '-', $path );
					$full_path .= $path . '.php';
				} elseif ( strpos( $class, 'fmwp\\' ) === 0 ) {
					$class = implode( '\\', $array );
					$path = str_replace( array( 'fmwp\\', '_', '\\' ), array( DIRECTORY_SEPARATOR, '-', DIRECTORY_SEPARATOR ), $class );
					$full_path =  fmwp_path . 'includes' . $path . '.php';
				}

				if ( isset( $full_path ) && file_exists( $full_path ) ) {
					include_once $full_path;
				}
			}
		}


		/**
		 * Loading FMWP textdomain
		 *
		 * 'forumwp' by default
		 */
		function localize() {
			$language_locale = ( get_locale() != '' ) ? get_locale() : 'en_US';

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_language_locale
			 * @description Change FMWP language locale
			 * @input_vars
			 * [{"var":"$locale","type":"string","desc":"FMWP language locale"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_filter( 'fmwp_language_locale', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_language_locale', 'my_language_locale', 10, 1 );
			 * function my_language_locale( $locale ) {
			 *     // your code here
			 *     return $locale;
			 * }
			 * ?>
			 */
			$language_locale = apply_filters( 'fmwp_language_locale', $language_locale );


			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_language_textdomain
			 * @description Change FMWP textdomain
			 * @input_vars
			 * [{"var":"$domain","type":"string","desc":"FMWP Textdomain"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_filter( 'fmwp_language_textdomain', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_language_textdomain', 'my_textdomain', 10, 1 );
			 * function my_textdomain( $domain ) {
			 *     // your code here
			 *     return $domain;
			 * }
			 * ?>
			 */
			$language_domain = apply_filters( 'fmwp_language_textdomain', 'forumwp' );

			$language_file = WP_LANG_DIR . DIRECTORY_SEPARATOR . 'plugins' . DIRECTORY_SEPARATOR . $language_domain . '-' . $language_locale . '.mo';

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_language_file
			 * @description Change FMWP language file path
			 * @input_vars
			 * [{"var":"$language_file","type":"string","desc":"FMWP language file path"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_filter( 'fmwp_language_file', 'function_name', 10, 1 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_language_file', 'my_language_file', 10, 1 );
			 * function my_language_file( $language_file ) {
			 *     // your code here
			 *     return $language_file;
			 * }
			 * ?>
			 */
			$language_file = apply_filters( 'fmwp_language_file', $language_file );

			load_textdomain( $language_domain, $language_file );
		}


		/**
		 * Plugin Activation
		 *
		 * @since 1.0
		 */
		function activation() {
			if ( is_multisite() ) {
				//get all blogs
				$blogs = get_sites();
				if ( ! empty( $blogs ) ) {
					foreach ( $blogs as $blog ) {
						switch_to_blog( $blog->blog_id );
						//make activation script for each sites blog
						$this->single_site_activation();
						restore_current_blog();
					}
				}
			} else {
				$this->single_site_activation();
			}
		}


		/**
		 * Single site plugin activation handler
		 */
		function single_site_activation() {
			//first install
			$version = get_option( 'fmwp_version' );
			if ( ! $version ) {
				update_option( 'fmwp_last_version_upgrade', fmwp_version );
				add_option( 'fmwp_first_activation_date', time() );
			}

			if ( $version != fmwp_version ) {
				update_option( 'fmwp_version', fmwp_version );
			}


			//create custom roles + upgrade capabilities
			FMWP()->roles()->create_custom_roles();

			// @todo run first activation setup here
		}


		/**
		 * Include required core files used in admin and on the frontend.
		 *
		 * @since 1.0
		 *
		 * @return void
		 */
		public function includes() {
			$this->common();

			if ( $this->is_request( 'ajax' ) ) {

			} elseif ( $this->is_request( 'admin' ) ) {
				FMWP()->admin_menu();
				FMWP()->admin_metabox();
				FMWP()->admin_enqueue();
			} elseif ( $this->is_request( 'frontend' ) ) {
				FMWP()->shortcodes();
			}
		}


		/**
		 * Get extension API
		 *
		 * @since 1.0
		 *
		 * @param $slug
		 *
		 * @return fmwp_ext\fmwp_bbpress\Init
		 */
		function extension( $slug ) {
			if ( empty( $this->classes[ $slug ] ) ) {
				$class = "fmwp_ext\fmwp_{$slug}\Init";

				/**
				 * @var $class fmwp_ext\fmwp_bbpress\Init
				 */
				$this->classes[ $slug ] = $class::instance();
			}

			return $this->classes[ $slug ];
		}


		/**
		 * @param $class
		 *
		 * @return mixed
		 */
		function call_class( $class ) {
			$key = strtolower( $class );

			if ( empty( $this->classes[ $key ] ) ) {
				$this->classes[ $key ] = new $class;
			}

			return $this->classes[ $key ];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\Extensions
		 */
		function extensions() {
			if ( empty( $this->classes['extensions'] ) ) {
				$this->classes['extensions'] = new fmwp\Extensions();
			}

			return $this->classes['extensions'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\Dependencies
		 */
		/*function dependencies() {
			if ( empty( $this->classes['dependencies'] ) ) {
				$this->classes['dependencies'] = new um\Dependencies();
			}

			return $this->classes['dependencies'];
		}*/


		/**
		 * @since 1.0
		 *
		 * @return um\core\Setup
		 */
		/*function setup() {
			if ( empty( $this->classes['setup'] ) ) {
				$this->classes['setup'] = new um\core\Setup();
			}

			return $this->classes['setup'];
		}*/


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Common()
		 */
		function common() {
			if ( empty( $this->classes['fmwp\common\common'] ) ) {
				$this->classes['fmwp\common\common'] = new fmwp\common\Common();
			}
			return $this->classes['fmwp\common\common'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Options()
		 */
		function options() {
			if ( empty( $this->classes['fmwp\common\options'] ) ) {
				$this->classes['fmwp\common\options'] = new fmwp\common\Options();
			}
			return $this->classes['fmwp\common\options'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Roles
		 */
		function roles() {
			if ( empty( $this->classes['fmwp\common\roles'] ) ) {
				$this->classes['fmwp\common\roles'] = new fmwp\common\Roles();
			}

			return $this->classes['fmwp\common\roles'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\admin\Common()
		 */
		function admin() {
			if ( empty( $this->classes['fmwp\admin\common'] ) ) {
				$this->classes['fmwp\admin\common'] = new fmwp\admin\Common();
			}
			return $this->classes['fmwp\admin\common'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\admin\Menu
		 */
		function admin_menu() {
			if ( empty( $this->classes['fmwp\admin\menu'] ) ) {
				$this->classes['fmwp\admin\menu'] = new fmwp\admin\Menu();
			}
			return $this->classes['fmwp\admin\menu'];
		}


		/**
		 * @since 1.0
		 *
		 * @param array|bool $data
		 *
		 * @return fmwp\admin\Forms()
		 */
		function admin_forms( $data = false ) {
			if ( empty( $this->classes[ 'admin_forms_' . $data['class'] ] ) ) {
				$this->classes[ 'admin_forms_' . $data['class'] ] = new fmwp\admin\Forms( $data );
			}
			return $this->classes[ 'admin_forms_' . $data['class'] ];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\admin\Metabox()
		 */
		function admin_metabox() {
			if ( empty( $this->classes['fmwp\admin\metabox'] ) ) {
				$this->classes['fmwp\admin\metabox'] = new fmwp\admin\Metabox();
			}
			return $this->classes['fmwp\admin\metabox'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\admin\Enqueue()
		 */
		function admin_enqueue() {
			if ( empty( $this->classes['fmwp\admin\enqueue'] ) ) {
				$this->classes['fmwp\admin\enqueue'] = new fmwp\admin\Enqueue();
			}
			return $this->classes['fmwp\admin\enqueue'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\frontend\Shortcodes
		 */
		function shortcodes() {
			if ( empty( $this->classes['fmwp\frontend\shortcodes'] ) ) {
				$this->classes['fmwp\frontend\shortcodes'] = new fmwp\frontend\Shortcodes();
			}

			return $this->classes['fmwp\frontend\shortcodes'];
		}



		/**
		 * @since 1.0
		 *
		 * @return um\core\External_Integrations()
		 */
		function external_integrations() {
			if ( empty( $this->classes['external_integrations'] ) ) {
				$this->classes['external_integrations'] = new um\core\External_Integrations();
			}
			return $this->classes['external_integrations'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Plugin_Updater()
		 */
		function plugin_updater() {
			if ( empty( $this->classes['plugin_updater'] ) ) {
				$this->classes['plugin_updater'] = new um\core\Plugin_Updater();
			}
			return $this->classes['plugin_updater'];
		}


		/**
		 * @since 1.0
		 */
		function ajax_init() {
			new um\core\AJAX_Common();
		}


		/**
		 * @since 1.0
		 */
		function admin_ajax_hooks() {
			if ( empty( $this->classes['admin_ajax_hooks'] ) ) {
				$this->classes['admin_ajax_hooks'] = new um\admin\core\Admin_Ajax_Hooks();
			}
			return $this->classes['admin_ajax_hooks'];
		}





		/**
		 * @since 1.0
		 *
		 * @return um\admin\core\Admin_Navmenu()
		 */
		function admin_navmenu() {
			if ( empty( $this->classes['admin_navmenu'] ) ) {
				$this->classes['admin_navmenu'] = new um\admin\core\Admin_Navmenu();
			}
			return $this->classes['admin_navmenu'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\admin\core\Admin_Settings()
		 */
		function admin_settings() {
			if ( empty( $this->classes['admin_settings'] ) ) {
				$this->classes['admin_settings'] = new um\admin\core\Admin_Settings();
			}
			return $this->classes['admin_settings'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\admin\core\Admin_Upgrade()
		 */
		function admin_upgrade() {
			if ( empty( $this->classes['admin_upgrade'] ) ) {
				$this->classes['admin_upgrade'] = um\admin\core\Admin_Upgrade::instance();
				//$this->classes['admin_upgrade'] = new um\admin\core\Admin_Upgrade();
			}
			return $this->classes['admin_upgrade'];
		}


		/**
		 * GDPR privacy policy
		 *
		 * @since 1.0
		 *
		 * @return bool|um\admin\core\Admin_GDPR()
		 */
		function admin_gdpr() {
			global $wp_version;

			if ( version_compare( $wp_version, '4.9.6', '<' ) ) {
				return false;
			}

			if ( empty( $this->classes['admin_gdpr'] ) ) {
				$this->classes['admin_gdpr'] = new um\admin\core\Admin_GDPR();
			}
			return $this->classes['admin_gdpr'];
		}


		/**
		 * GDPR privacy policy
		 *
		 * @since 1.0
		 *
		 * @return bool|um\core\GDPR()
		 */
		function gdpr() {
			global $wp_version;

			if ( version_compare( $wp_version, '4.9.6', '<' ) ) {
				return false;
			}

			if ( empty( $this->classes['gdpr'] ) ) {
				$this->classes['gdpr'] = new um\core\GDPR();
			}
			return $this->classes['gdpr'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\admin\core\Admin_Columns()
		 */
		function columns() {
			if ( empty( $this->classes['admin_columns'] ) ) {
				$this->classes['admin_columns'] = new um\admin\core\Admin_Columns();
			}

			return $this->classes['admin_columns'];
		}





		/**
		 * @since 1.0
		 *
		 * @return um\admin\core\Admin_Notices()
		 */
		function notices() {
			if ( empty( $this->classes['admin_notices'] ) ) {
				$this->classes['admin_notices'] = new um\admin\core\Admin_Notices();
			}
			return $this->classes['admin_notices'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\admin\core\Admin_Users()
		 */
		function users() {
			if ( empty( $this->classes['admin_users'] ) ) {
				$this->classes['admin_users'] = new um\admin\core\Admin_Users();
			}
			return $this->classes['admin_users'];
		}


		/**
		 * @since 1.0
		 *
		 * @param $data array
		 * @return um\admin\core\Admin_Forms_Settings()
		 */
		function admin_forms_settings( $data = false ) {
			if ( empty( $this->classes['admin_forms_settings_' . $data['class']] ) ) {
				$this->classes['admin_forms_settings_' . $data['class']] = new um\admin\core\Admin_Forms_Settings( $data );
			}
			return $this->classes['admin_forms_settings_' . $data['class']];
		}





		/**
		 * @since 1.0
		 *
		 * @return um\Config
		 */
		function config() {
			if ( empty( $this->classes['config'] ) ) {
				$this->classes['config'] = new um\Config();
			}

			return $this->classes['config'];
		}




		/**
		 * @since 1.0
		 *
		 * @return um\core\Rewrite
		 */
		function rewrite() {
			if ( empty( $this->classes['rewrite'] ) ) {
				$this->classes['rewrite'] = new um\core\Rewrite();
			}

			return $this->classes['rewrite'];
		}





		/**
		 * @since 1.0
		 *
		 * @return um\core\FontIcons
		 */
		function fonticons() {
			if ( empty( $this->classes['fonticons'] ) ) {
				$this->classes['fonticons'] = new um\core\FontIcons();
			}

			return $this->classes['fonticons'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Enqueue
		 */
		function enqueue() {
			if ( empty( $this->classes['enqueue'] ) ) {
				$this->classes['enqueue'] = new um\core\Enqueue();
			}

			return $this->classes['enqueue'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Account
		 */
		function account() {
			if ( empty( $this->classes['account'] ) ) {
				$this->classes['account'] = new um\core\Account();
			}

			return $this->classes['account'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Form
		 */
		function form() {
			if ( empty( $this->classes['form'] ) ) {
				$this->classes['form'] = new um\core\Form();
			}

			return $this->classes['form'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\User
		 */
		function user() {
			if ( empty( $this->classes['user'] ) ) {
				$this->classes['user'] = new um\core\User();
			}

			return $this->classes['user'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Profile
		 */
		function profile() {
			if ( empty( $this->classes['profile'] ) ) {
				$this->classes['profile'] = new um\core\Profile();
			}

			return $this->classes['profile'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Date_Time
		 */
		function datetime() {
			if ( empty( $this->classes['datetime'] ) ) {
				$this->classes['datetime'] = new um\core\Date_Time();
			}

			return $this->classes['datetime'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Builtin
		 */
		function builtin() {
			if ( empty( $this->classes['builtin'] ) ) {
				$this->classes['builtin'] = new um\core\Builtin();
			}

			return $this->classes['builtin'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Files
		 */
		function files() {
			if ( empty( $this->classes['files'] ) ) {
				$this->classes['files'] = new um\core\Files();
			}

			return $this->classes['files'];
		}

		
		/**
		 * @since 1.0
		 *
		 * @return um\core\Uploader
		 */
		function uploader() {
			if ( empty( $this->classes['uploader'] ) ) {
				$this->classes['uploader'] = new um\core\Uploader();
			}
			return $this->classes['uploader'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Validation
		 */
		function validation() {
			if ( empty( $this->classes['validation'] ) ) {
				$this->classes['validation'] = new um\core\Validation();
			}

			return $this->classes['validation'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Permalinks
		 */
		function permalinks() {
			if ( empty( $this->classes['permalinks'] ) ) {
				$this->classes['permalinks'] = new um\core\Permalinks();
			}

			return $this->classes['permalinks'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Mail
		 */
		function mail() {
			if ( empty( $this->classes['mail'] ) ) {
				$this->classes['mail'] = new um\core\Mail();
			}

			return $this->classes['mail'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Members
		 */
		function members() {
			if ( empty( $this->classes['members'] ) ) {
				$this->classes['members'] = new um\core\Members();
			}

			return $this->classes['members'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Modal
		 */
		function modal() {
			if ( empty( $this->classes['modal'] ) ) {
				$this->classes['modal'] = new um\core\Modal();
			}

			return $this->classes['modal'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Cron
		 */
		function cron() {
			if ( empty( $this->classes['cron'] ) ) {
				$this->classes['cron'] = new um\core\Cron();
			}

			return $this->classes['cron'];
		}


		/**
		 * @since 1.0
		 *
		 * @return um\core\Templates
		 */
		function templates() {
			if ( empty( $this->classes['templates'] ) ) {
				$this->classes['templates'] = new um\core\Templates();
			}

			return $this->classes['templates'];
		}


		/**
		 * Init FMWP widgets
		 *
		 * @since 1.0
		 */
		/*function widgets_init() {
			register_widget( 'um\widgets\FMWP_Search_Widget' );
		}*/

	}
}


/**
 * Function for calling FMWP methods and variables
 *
 * @since 1.0
 *
 * @return FMWP
 */
function FMWP() {
	return FMWP::instance();
}