<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Notices' ) ) {


	/**
	 * Class Notices
	 *
	 * @package fmwp\admin
	 */
	class Notices {


		/**
		 * Notices list
		 *
		 * @var array
		 */
		var $list = array();


		/**
		 * Notices constructor.
		 */
		function __construct() {
			add_action( 'admin_init', array( &$this, 'create_list' ), 10 );
			add_action( 'admin_notices', array( &$this, 'render_notices' ), 1 );
		}


		/**
		 *
		 */
		function create_list() {
			$this->install_core_page_notice();
			$this->future_upgrade();

			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_admin_create_notices
			 * @description Add notices to wp-admin
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_action( 'fmwp_admin_create_notices', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_admin_create_notices', 'my_admin_create_notices', 10 );
			 * function my_admin_create_notices() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( 'fmwp_admin_create_notices' );
		}


		/**
		 * Render all admin notices
		 */
		function render_notices() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$admin_notices = $this->get_admin_notices();

			$hidden = get_option( 'fmwp_hidden_admin_notices', array() );

			uasort( $admin_notices, array( &$this, 'notice_priority_sort' ) );

			foreach ( $admin_notices as $key => $admin_notice ) {
				if ( empty( $hidden ) || ! in_array( $key, $hidden ) ) {
					$this->display_notice( $key );
				}
			}

			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_admin_after_main_notices
			 * @description Insert some content after main admin notices
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_action( 'fmwp_admin_after_main_notices', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_admin_after_main_notices', 'my_admin_after_main_notices', 10 );
			 * function my_admin_after_main_notices() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( 'fmwp_admin_after_main_notices' );
		}


		/**
		 * @return array
		 */
		function get_admin_notices() {
			return $this->list;
		}


		/**
		 * @param $admin_notices
		 */
		function set_admin_notices( $admin_notices ) {
			$this->list = $admin_notices;
		}


		/**
		 * @param $a
		 * @param $b
		 *
		 * @return mixed
		 */
		function notice_priority_sort( $a, $b ) {
			if ( $a['priority'] == $b['priority'] ) {
				return 0;
			}
			return ( $a['priority'] < $b['priority'] ) ? -1 : 1;
		}


		/**
		 * Add notice to FMWP notices array
		 *
		 * @param string $key
		 * @param array $data
		 * @param int $priority
		 */
		function add_notice( $key, $data, $priority = 10 ) {
			$admin_notices = $this->get_admin_notices();

			if ( empty( $admin_notices[ $key ] ) ) {
				$admin_notices[ $key ] = array_merge( $data, array( 'priority' => $priority ) );
				$this->set_admin_notices( $admin_notices );
			}
		}


		/**
		 * Remove notice from FMWP notices array
		 *
		 * @param string $key
		 */
		function remove_notice( $key ) {
			$admin_notices = $this->get_admin_notices();

			if ( ! empty( $admin_notices[ $key ] ) ) {
				unset( $admin_notices[ $key ] );
				$this->set_admin_notices( $admin_notices );
			}
		}


		/**
		 * Display single admin notice
		 *
		 * @param string $key
		 * @param bool $echo
		 *
		 * @return string
		 */
		function display_notice( $key, $echo = true ) {
			$admin_notices = $this->get_admin_notices();

			if ( empty( $admin_notices[ $key ] ) ) {
				return '';
			}

			$notice_data = $admin_notices[ $key ];

			$class = ! empty( $notice_data['class'] ) ? $notice_data['class'] : 'updated';
			if ( ! empty( $admin_notices[ $key ]['dismissible'] ) ) {
				$class .= ' is-dismissible';
			}

			$message = ! empty( $notice_data['message'] ) ? $notice_data['message'] : '';

			ob_start();

			printf( '<div class="fmwp-admin-notice notice %s" data-key="%s">%s</div>',
				esc_attr( $class ),
				esc_attr( $key ),
				$message
			);

			$notice = ob_get_clean();

			if ( $echo ) {
				echo $notice;
				return '';
			} else {
				return $notice;
			}
		}


		/**
		 * Regarding page setup
		 */
		function install_core_page_notice() {
			if ( FMWP()->install()->are_pages_installed() || ! current_user_can( 'manage_options' ) ) {
				return;
			}

			ob_start(); ?>

			<p>
				<?php printf( __( 'To add forum functionality to your website %s needs to create several front-end pages (Forums, Topics, Profile, Registration & Login).', 'forumwp' ), fmwp_plugin_name ); ?>
			</p>
			<p>
				<a href="<?php echo esc_attr( add_query_arg( 'fmwp_adm_action', 'install_core_pages' ) ); ?>" class="button button-primary">
					<?php _e( 'Create Pages', 'forumwp' ) ?>
				</a>
				&nbsp;
				<a href="javascript:void(0);" class="button-secondary fmwp_secondary_dimiss">
					<?php _e( 'No thanks', 'forumwp' ) ?>
				</a>
			</p>

			<?php $message = ob_get_clean();

			$this->add_notice( 'wrong_pages', array(
				'class'         => 'updated',
				'message'       => $message,
				'dismissible'   => true
			), 20 );
		}


		function future_upgrade() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			ob_start(); ?>

			<p>
				<?php _e( 'ForumWP: Upcoming changes -  We will be making some changes to ForumWP shortly and releasing a free version of the plugin onto the official WordPress plugin directory. Please see this <a href="https://forumwpplugin.com/topic/changes-to-forumwp/" target="_blank">topic</a> for more information on what will happen and what you need to do when you update to version 2.0 of ForumWP.', 'forumwp' ); ?>
			</p>
			<p>
				<a href="javascript:void(0);" class="button-secondary fmwp_secondary_dimiss">
					<?php _e( 'Dismiss', 'forumwp' ) ?>
				</a>
			</p>

			<?php $message = ob_get_clean();

			$this->add_notice( 'future_upgrade', [
				'class'         => 'notice-info',
				'message'       => $message,
				'dismissible'   => true,
			], 20 );
		}


		/**
		 * AJAX dismiss notices
		 */
		function ajax_dismiss_notice() {
			FMWP()->admin()->check_ajax_nonce();

			if ( empty( $_POST['key'] ) ) {
				wp_send_json_error( __( 'Wrong Data', 'forumwp' ) );
			}

			$this->dismiss_notice( $_POST['key'] );
			wp_send_json_success();
		}


		/**
		 * Dismiss notices by key
		 *
		 * @param string $key
		 */
		function dismiss_notice( $key ) {
			$hidden_notices = get_option( 'fmwp_hidden_admin_notices', array() );
			$hidden_notices[] = $key;
			update_option( 'fmwp_hidden_admin_notices', $hidden_notices );
		}
	}
}