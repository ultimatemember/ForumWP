<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Common' ) ) {


	/**
	 * Class Common
	 *
	 * @package fmwp\admin
	 */
	class Common {


		/**
		 * @var string
		 */
		var $templates_path = '';


		/**
		 * Common constructor.
		 */
		function __construct() {
			$this->templates_path = fmwp_path . 'includes' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR;
		}


		/**
		 * Check backend nonce
		 *
		 * @param bool $action
		 */
		function check_ajax_nonce( $action = false ) {
			$nonce = isset( $_REQUEST['nonce'] ) ? $_REQUEST['nonce'] : '';
			$action = empty( $action ) ? 'fmwp-backend-nonce' : $action;

			if ( ! wp_verify_nonce( $nonce, $action ) ) {
				wp_send_json_error( __( 'Wrong Backend Nonce', 'forumwp' ) );
			}
		}


		/**
		 * JS redirect for some pages after headers loading
		 *
		 * @since 1.0
		 *
		 * @param $url
		 */
		function js_redirect( $url ) {
			if ( headers_sent() || empty( $url ) ) {
				//for blank redirects
				if ( '' == $url ) {
					$url = set_url_scheme( '//' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] );
				}

				register_shutdown_function( function( $url ) {
					echo '<script data-cfasync="false" type="text/javascript">window.location = "' . $url . '"</script>';
				}, $url );

				if ( 1 < ob_get_level() ) {
					while ( ob_get_level() > 1 ) {
						ob_end_clean();
					}
				} ?>
				<script data-cfasync="false" type="text/javascript">
					window.location = '<?php echo $url; ?>';
				</script>
				<?php exit;
			} else {
				wp_redirect( $url );
			}
			exit;
		}


		/**
		 * Check if ForumWP screen is loaded
		 *
		 * @return bool
		 */
		function is_own_screen() {
			global $current_screen;
			$screen_id = $current_screen->id;

			if ( strstr( $screen_id, 'forumwp' ) || strstr( $screen_id, 'fmwp_' ) ) {
				return true;
			}

			if ( $this->is_own_post_type() ) {
				return true;
			}

			return false;
		}


		/**
		 * Check if current page load ForumWP CPT
		 *
		 * @return bool
		 */
		function is_own_post_type() {
			$cpt = array_keys( FMWP()->get_cpt() );

			if ( isset( $_REQUEST['post_type'] ) ) {
				$post_type = $_REQUEST['post_type'];
				if ( in_array( $post_type, $cpt ) ) {
					return true;
				}
			} elseif ( isset( $_REQUEST['action'] ) && $_REQUEST['action'] == 'edit' ) {
				$post_type = get_post_type();
				if ( in_array( $post_type, $cpt ) ) {
					return true;
				}
			}

			return false;
		}


		/**
		 * @since 1.0
		 *
		 * @return Settings
		 */
		function settings() {
			if ( empty( FMWP()->classes['fmwp\admin\settings'] ) ) {
				FMWP()->classes['fmwp\admin\settings'] = new Settings();
			}
			return FMWP()->classes['fmwp\admin\settings'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Licenses
		 */
		function licenses() {
			if ( empty( FMWP()->classes['fmwp\admin\licenses'] ) ) {
				FMWP()->classes['fmwp\admin\licenses'] = new Licenses();
			}
			return FMWP()->classes['fmwp\admin\licenses'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Actions
		 */
		function actions() {
			if ( empty( FMWP()->classes['fmwp\admin\actions'] ) ) {
				FMWP()->classes['fmwp\admin\actions'] = new Actions();
			}
			return FMWP()->classes['fmwp\admin\actions'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Enqueue
		 */
		function enqueue() {
			if ( empty( FMWP()->classes['fmwp\admin\enqueue'] ) ) {
				FMWP()->classes['fmwp\admin\enqueue'] = new Enqueue();
			}
			return FMWP()->classes['fmwp\admin\enqueue'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Menu
		 */
		function menu() {
			if ( empty( FMWP()->classes['fmwp\admin\menu'] ) ) {
				FMWP()->classes['fmwp\admin\menu'] = new Menu();
			}
			return FMWP()->classes['fmwp\admin\menu'];
		}



		/**
		 * @since 1.0
		 *
		 * @return Metabox()
		 */
		function metabox() {
			if ( empty( FMWP()->classes['fmwp\admin\metabox'] ) ) {
				FMWP()->classes['fmwp\admin\metabox'] = new Metabox();
			}
			return FMWP()->classes['fmwp\admin\metabox'];
		}


		/**
		 * @since 1.0
		 *
		 * @param array|bool $data
		 *
		 * @return Forms
		 */
		function forms( $data = false ) {
			if ( empty( FMWP()->classes[ 'admin_forms_' . $data['class'] ] ) ) {
				FMWP()->classes[ 'admin_forms_' . $data['class'] ] = new Forms( $data );
			}
			return FMWP()->classes[ 'admin_forms_' . $data['class'] ];
		}


		/**
		 * @since 1.0
		 *
		 * @return Notices()
		 */
		function notices() {
			if ( empty( FMWP()->classes['fmwp\admin\notices'] ) ) {
				FMWP()->classes['fmwp\admin\notices'] = new Notices();
			}
			return FMWP()->classes['fmwp\admin\notices'];
		}


		/**
		 * @since 1.0
		 */
		function ajax_hooks() {
			if ( empty( FMWP()->classes['fmwp\admin\ajax_hooks'] ) ) {
				FMWP()->classes['fmwp\admin\ajax_hooks'] = new Ajax_Hooks();
			}
			return FMWP()->classes['fmwp\admin\ajax_hooks'];
		}


		/**
		 * @since 1.0
		 *
		 * @return Columns()
		 */
		function columns() {
			if ( empty( FMWP()->classes['fmwp\admin\columns'] ) ) {
				FMWP()->classes['fmwp\admin\columns'] = new Columns();
			}

			return FMWP()->classes['fmwp\admin\columns'];
		}
	}
}