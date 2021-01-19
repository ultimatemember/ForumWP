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
		 * @var string
		 */
		var $store_url = 'https://forumwpplugin.com';


		/**
		 * @var int
		 */
		var $request_timeout = 45;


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
				 * @description Extend call classes of Addons for use FMWP()->class_name()->method|function
				 * @input_vars
				 * [{"var":"$class","type":"object","desc":"Class Instance"}]
				 * @change_log
				 * ["Since: 1.0"]
				 * @usage add_filter( 'fmwp_call_object_{$class_name}', 'function_name', 10, 1 );
				 * @example
				 * <?php
				 * add_filter( 'fmwp_call_object_{$class_name}', 'my_addon_class', 10, 1 );
				 * function my_addon_class( $class ) {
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
				register_activation_hook( fmwp_plugin, array( $this->install(), 'activation' ) );

				// textdomain loading
				$this->localize();

				// include FMWP classes
				$this->includes();

				//init template path
				add_action( 'plugins_loaded', array( $this, 'init_template_path' ), 10 );

				// init widgets
				//add_action( 'widgets_init', array( &$this, 'widgets_init' ) );
			}
		}


		/**
		 * Init variables for getting templates
		 */
		function init_template_path() {
			$this->templates_path = fmwp_path . 'templates' . DIRECTORY_SEPARATOR;
			$this->theme_templates = get_stylesheet_directory() . DIRECTORY_SEPARATOR . 'forumwp' . DIRECTORY_SEPARATOR;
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
				if ( strpos( $class, 'fmwpa' ) === 0 ) {

					$subject = untrailingslashit( fmwp_path );
					$pos = strrpos( $subject, 'forumwp' );
					if ( $pos !== false ) {
						$subject = substr_replace( untrailingslashit( fmwp_path ), '', $pos, strlen( 'forumwp' ) );
					}
					$full_path = $subject . str_replace( '_', '-', $array[1] ) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR;
					unset( $array[0], $array[1] );
					$path = implode( DIRECTORY_SEPARATOR, $array );
					$path = str_replace( '_', '-', $path );
					$full_path .= $path . '.php';
				} elseif ( strpos( $class, 'fmwpm' ) === 0 ) {

					$module_slug = str_replace( '_', '-', $array[1] );
					$module_data = $this->modules()->get_data( $module_slug );

					if ( ! empty( $module_data['path'] ) ) {
						$full_path = $module_data['path'] . DIRECTORY_SEPARATOR;

						unset( $array[0], $array[1] );
						$path = implode( DIRECTORY_SEPARATOR, $array );
						$path = str_replace( '_', '-', $path );
						$full_path .= $path . '.php';
					}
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
			 * ["Since: 1.0"]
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
			 * ["Since: 1.0"]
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
			 * ["Since: 1.0"]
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
		 * Include required core files used in admin and on the frontend.
		 *
		 * @since 1.0
		 *
		 * @return void
		 */
		public function includes() {
			$this->modules();

			$this->updater();

			$this->common();
			$this->rewrite();

			$this->topic();
			$this->reply();

			if ( $this->is_request( 'ajax' ) ) {
				FMWP()->admin()->ajax_hooks();
				FMWP()->ajax_hooks();
				FMWP()->admin()->columns();
				FMWP()->shortcodes();
			} elseif ( $this->is_request( 'admin' ) ) {
				FMWP()->admin()->menu();
				FMWP()->admin()->metabox();
				FMWP()->admin()->enqueue();
				FMWP()->admin()->actions();
				FMWP()->admin()->notices();
				FMWP()->admin()->columns();
			} elseif ( $this->is_request( 'frontend' ) ) {
				FMWP()->enqueue();
				FMWP()->shortcodes();
			}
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
		 * @return fmwp\Config
		 */
		function config() {
			if ( empty( $this->classes['fmwp\config'] ) ) {
				$this->classes['fmwp\config'] = new fmwp\Config();
			}

			return $this->classes['fmwp\config'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\Modules
		 */
		function modules() {
			if ( empty( $this->classes['fmwp\modules'] ) ) {
				$this->classes['fmwp\modules'] = new fmwp\Modules();
			}

			return $this->classes['fmwp\modules'];
		}


		/**
		 * Get addons API
		 *
		 * @since 1.0
		 *
		 * @param $slug
		 *
		 * @return mixed
		 */
		function module( $slug ) {

			$data = $this->modules()->get_data( $slug );
			if ( ! empty( $data['path'] ) ) {
				$slug = $this->undash( $slug );

				$class = "fmwpm\\{$slug}\\Init";

				if ( empty( $this->classes[ strtolower( $class ) ] ) ) {
					/**
					 * @var $class fmwpm\private_replies\Init
					 * @var $class fmwpm\votes\Init
					 */
					$this->classes[ strtolower( $class ) ] = $class::instance();
				}

				return $this->classes[ strtolower( $class ) ];
			} else {
				return false;
			}
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Install()
		 */
		function install() {
			if ( empty( $this->classes['fmwp\common\install'] ) ) {
				$this->classes['fmwp\common\install'] = new fmwp\common\Install();
			}
			return $this->classes['fmwp\common\install'];
		}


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
		 * @since 1.1
		 *
		 * @return fmwp\common\Filesystem()
		 */
		function filesystem() {
			if ( empty( $this->classes['fmwp\common\filesystem'] ) ) {
				$this->classes['fmwp\common\filesystem'] = new fmwp\common\Filesystem();
			}
			return $this->classes['fmwp\common\filesystem'];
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
		 * @return fmwp\frontend\Ajax_Hooks
		 */
		function ajax_hooks() {
			if ( empty( $this->classes['fmwp\frontend\ajax_hooks'] ) ) {
				$this->classes['fmwp\frontend\ajax_hooks'] = new fmwp\frontend\Ajax_Hooks();
			}
			return $this->classes['fmwp\frontend\ajax_hooks'];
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
		 * @return fmwp\common\Rewrite
		 */
		function rewrite() {
			if ( empty( $this->classes['fmwp\common\rewrite'] ) ) {
				$this->classes['fmwp\common\rewrite'] = new fmwp\common\Rewrite();
			}

			return $this->classes['fmwp\common\rewrite'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Reports
		 */
		function reports() {
			if ( empty( $this->classes['fmwp\common\reports'] ) ) {
				$this->classes['fmwp\common\reports'] = new fmwp\common\Reports();
			}

			return $this->classes['fmwp\common\reports'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Mail
		 */
		function mail() {
			if ( empty( $this->classes['fmwp\common\mail'] ) ) {
				$this->classes['fmwp\common\mail'] = new fmwp\common\Mail();
			}

			return $this->classes['fmwp\common\mail'];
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
		 * @return fmwp\frontend\Enqueue
		 */
		function enqueue() {
			if ( empty( $this->classes['fmwp\frontend\enqueue'] ) ) {
				$this->classes['fmwp\frontend\enqueue'] = new fmwp\frontend\Enqueue();
			}

			return $this->classes['fmwp\frontend\enqueue'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\frontend\Forms
		 */
		function forms() {
			if ( empty( $this->classes['fmwp\frontend\forms'] ) ) {
				$this->classes['fmwp\frontend\forms'] = new fmwp\frontend\Forms();
			}

			return $this->classes['fmwp\frontend\forms'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Forum
		 */
		function forum() {
			if ( empty( $this->classes['fmwp\common\forum'] ) ) {
				$this->classes['fmwp\common\forum'] = new fmwp\common\Forum();
			}

			return $this->classes['fmwp\common\forum'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Forum_Category
		 */
		function forum_category() {
			if ( empty( $this->classes['fmwp\common\forum_category'] ) ) {
				$this->classes['fmwp\common\forum_category'] = new fmwp\common\Forum_Category();
			}

			return $this->classes['fmwp\common\forum_category'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Topic
		 */
		function topic() {
			if ( empty( $this->classes['fmwp\common\topic'] ) ) {
				$this->classes['fmwp\common\topic'] = new fmwp\common\Topic();
			}

			return $this->classes['fmwp\common\topic'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Reply
		 */
		function reply() {
			if ( empty( $this->classes['fmwp\common\reply'] ) ) {
				$this->classes['fmwp\common\reply'] = new fmwp\common\Reply();
			}

			return $this->classes['fmwp\common\reply'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\Profile
		 */
		function profile() {
			if ( empty( $this->classes['fmwp\common\profile'] ) ) {
				$this->classes['fmwp\common\profile'] = new fmwp\common\Profile();
			}

			return $this->classes['fmwp\common\profile'];
		}


		/**
		 * @since 1.0
		 *
		 * @return fmwp\common\User
		 */
		function user() {
			if ( empty( $this->classes['fmwp\common\user'] ) ) {
				$this->classes['fmwp\common\user'] = new fmwp\common\User();
			}

			return $this->classes['fmwp\common\user'];
		}


		/**
		 * @param string $slug
		 *
		 * @return fmwp\updater\Init
		 */
		function updater( $slug = 'basic_license' ) {
			if ( empty( $this->classes[ 'fmwp\updater\init\\' . $slug ] ) ) {
				$this->classes[ 'fmwp\updater\init\\' . $slug ] = new fmwp\updater\Init(
					$this->store_url,
					FMWP()->admin()->licenses()->get_plugin_basename( $slug ),
					array(
						'version'   => FMWP()->admin()->licenses()->get_version( $slug ),
						'license'   => $this->options()->get( $slug ),
						'item_name' => FMWP()->admin()->licenses()->get_item_name( $slug ),
						'author'    => FMWP()->admin()->licenses()->get_author( $slug ),
						'url'       => home_url(),
					)
				);
			}

			return $this->classes[ 'fmwp\updater\init\\' . $slug ];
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