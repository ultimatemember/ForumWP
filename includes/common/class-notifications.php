<?php
namespace fmwp\common;


// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\common\Notifications' ) ) {


	/**
	 * Class Reports
	 * @package fmwp\common
	 */
	class Notifications {


		/**
		 * Notifications constructor.
		 */
		function __construct() {
		}


		public static function fmwp_cron_notification() {
			if ( ! wp_next_scheduled( 'fmwp_notification' ) ) {
				wp_schedule_event( time(), 'fmwp_notification', 'fmwp_notification' );
			}
		}


		public static function cron_schedules( $schedules ){
			$schedules['fmwp_notification'] = array(
				                'interval' => 30,
				                'display' => __('Every 30 seconds'),
				     );
			return $schedules;
		}


		


		public static function send_notification(){
			global $wpdb;
			$status = 'new';
			$limit = 5;
			$data = $wpdb->get_results( $wpdb->prepare(
				"SELECT * 
				FROM {$wpdb->prefix}fmwp_notifications
				WHERE status = %s  ORDER BY `id` ASC LIMIT 5",
				$status 
			), ARRAY_A );

			if( $data ){
				foreach ( $data as $d ) {
					$id = $d['id'];
					wp_mail( $d['email'], $d['subject'], $d['message'], $d['headers'] );
					$wpdb->delete( "{$wpdb->prefix}fmwp_notifications", [ 'id'   => $id ] );
				}
			}

			
		}



		/**
		 * @param array $data
		 *
		 * @return string|null
		 */
		function push( $data = []) {

			global $wpdb;

			$wpdb->insert( "{$wpdb->prefix}fmwp_notifications", $data );

			return true;

		}



	}
}