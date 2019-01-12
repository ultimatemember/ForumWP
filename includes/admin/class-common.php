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
		 * @return Actions
		 */
		function actions() {
			if ( empty( FMWP()->classes['fmwp\admin\actions'] ) ) {
				FMWP()->classes['fmwp\admin\actions'] = new Actions();
			}
			return FMWP()->classes['fmwp\admin\actions'];
		}



	}
}