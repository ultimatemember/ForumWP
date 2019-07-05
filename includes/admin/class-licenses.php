<?php
namespace fmwp\admin;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\admin\Licenses' ) ) {


	/**
	 * Class Licenses
	 *
	 * @package fmwp\admin
	 */
	class Licenses {


		/**
		 * @var array
		 */
		var $strings;


		/**
		 * Settings constructor.
		 */
		function __construct() {
			$this->strings = array(
				'enter-key'                 => sprintf( __( 'Enter your license key. You can find your license key on your %s <a href="%s">account page</a>.', 'forumwp' ), fmwp_plugin_name, 'https://forumwpplugin.com/account/' ),
				'license-key'               => __( 'License Key', 'forumwp' ),
				'license-action'            => __( 'License Action', 'forumwp' ),
				'deactivate-license'        => __( 'Deactivate License', 'forumwp' ),
				'activate-license'          => __( 'Activate License', 'forumwp' ),
				'status-unknown'            => __( 'License status is unknown.', 'forumwp' ),
				'renew'                     => __( 'Renew?', 'forumwp' ),
				'unlimited'                 => __( 'unlimited', 'forumwp' ),
				'license-key-is-active'     => __( 'License key is active.', 'forumwp' ),
				'expires%s'                 => __( 'Expires %s.', 'forumwp' ),
				'expires-never'             => __( 'Lifetime License.', 'forumwp' ),
				'%1$s/%2$-sites'            => __( 'You have %1$s / %2$s sites activated.', 'forumwp' ),
				'license-key-expired-%s'    => __( 'License key expired %s.', 'forumwp' ),
				'license-key-expired'       => __( 'License key has expired.', 'forumwp' ),
				'license-keys-do-not-match' => __( 'License key does not exist. Please enter a valid license key.', 'forumwp' ),
				'license-is-inactive'       => __( 'License is inactive.', 'forumwp' ),
				'license-key-is-disabled'   => __( 'License key is disabled.', 'forumwp' ),
				'site-is-inactive'          => __( 'Site is inactive.', 'forumwp' ),
				'license-status-unknown'    => __( 'License status is unknown.', 'forumwp' ),
				'update-notice'             => __( "Updating this plugin will lose any code customizations you have made in its files. 'Cancel' to stop, 'OK' to update.", 'forumwp' ),
				'update-available'          => __( '<strong>%1$s %2$s</strong> is available. <a href="%3$s" class="thickbox" title="%4s">Check out what\'s new</a> or <a href="%5$s"%6$s>update now</a>.', 'forumwp' ),
			);
		}


		function get_license_message( $slug ) {
			$license = FMWP()->options()->get( $slug );

			// Checks license status to display under license key
			if ( ! $license ) {
				$message = $this->strings['enter-key'];
			} else {
				if ( ! get_transient( "fmwp_{$slug}_license_message" ) ) {
					set_transient( "fmwp_{$slug}_license_message", $this->check_license( $slug ), ( 60 * 60 * 24 ) );
				}
				$message = get_transient( "fmwp_{$slug}_license_message" );
			}

			return $message;
		}


		/**
		 * @param string $slug
		 *
		 * @return string
		 */
		function get_version( $slug = 'basic_license' ) {
			return apply_filters( 'fmwp_updater_item_version', fmwp_version, $slug );
		}


		/**
		 * @param string $slug
		 *
		 * @return string
		 */
		function get_item_name( $slug = 'basic_license' ) {
			return apply_filters( 'fmwp_updater_item_name', 'ForumWP', $slug );
		}


		/**
		 * @param string $slug
		 *
		 * @return string
		 */
		function get_plugin_basename( $slug = 'basic_license' ) {
			return apply_filters( 'fmwp_updater_item_plugin_file', fmwp_plugin, $slug );
		}


		/**
		 * @param string $slug
		 *
		 * @return string
		 */
		function get_author( $slug = 'basic_license' ) {
			return apply_filters( 'fmwp_updater_item_author', fmwp_author, $slug );
		}


		/**
		 * Checks if license is valid and gets expire date.
		 *
		 * @param string $slug
		 *
		 * @return string $message License status message.
		 */
		function check_license( $slug = 'basic_license' ) {

			$api_params = array(
				'edd_action' => 'check_license',
				'license'    => FMWP()->options()->get( $slug ),
				'item_name'  => $this->get_item_name( $slug ),
				'version'    => $this->get_version( $slug ),
				'author'     => $this->get_author( $slug ),
				'url'        => home_url()
			);

			$response = wp_remote_post(
				FMWP()->store_url,
				array(
					'timeout'   => FMWP()->request_timeout,
					'sslverify' => false,
					'body'      => $api_params
				)
			);

			if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
				$license_data = json_decode( wp_remote_retrieve_body( $response ) );

				// We need to update the license status at the same time the message is updated
				if ( $license_data && isset( $license_data->license ) ) {
					update_option( "fmwp_{$slug}_license_active", $license_data );
				}
			}

			return $this->parse_message( $response );
		}


		/**
		 * @param array|\WP_Error $response
		 *
		 * @return mixed|string
		 */
		function parse_message( $response ) {
			$is_valid = false;
			// make sure the response came back okay
			if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {

				if ( is_wp_error( $response ) ) {
					$message = $response->get_error_message();
				} else {
					$message = $this->strings['license-status-unknown'];
				}

			} else {

				$license_data = json_decode( wp_remote_retrieve_body( $response ) );

				// If response doesn't include license data, return
				if ( ! isset( $license_data->license ) ) {
					$message = $this->strings['license-status-unknown'];
					$message = '<span class="fmwp-invalid-license">' . $message . '</span>';
					return $message;
				}

				// Get expire date
				$expires = false;
				if ( isset( $license_data->expires ) && 'lifetime' != $license_data->expires ) {
					$expires = date_i18n( get_option( 'date_format' ), strtotime( $license_data->expires, current_time( 'timestamp' ) ) );
				} elseif ( isset( $license_data->expires ) && 'lifetime' == $license_data->expires ) {
					$expires = 'lifetime';
				}

				// Get site counts
				$site_count = isset( $license_data->site_count ) ? $license_data->site_count : 0;
				$license_limit = isset( $license_data->license_limit ) ? $license_data->site_count : 0;

				// If unlimited
				if ( 0 == $license_limit ) {
					$license_limit = $this->strings['unlimited'];
				}

				if ( $license_data->license == 'valid' ) {
					$message = $this->strings['license-key-is-active'] . ' ';
					if ( isset( $expires ) && 'lifetime' != $expires ) {
						$message .= sprintf( $this->strings['expires%s'], $expires ) . ' ';
					}
					if ( isset( $expires ) && 'lifetime' == $expires ) {
						$message .= $this->strings['expires-never'];
					}
					if ( $site_count && $license_limit ) {
						$message .= sprintf( $this->strings['%1$s/%2$-sites'], $site_count, $license_limit );
					}

					$is_valid = true;
				} else if ( $license_data->license == 'expired' ) {
					if ( $expires ) {
						$message = sprintf( $this->strings['license-key-expired-%s'], $expires );
					} else {
						$message = $this->strings['license-key-expired'];
					}
				} else if ( $license_data->license == 'invalid' ) {
					if ( isset( $license_data->error ) && $license_data->error == 'invalid-license-for-product' ) {
						$message = $this->strings['license-keys-do-not-match'];
					} else if ( $expires ) {
						$message = sprintf( $this->strings['license-key-expired-%s'], $expires );
					} else {
						$message = $this->strings['license-keys-do-not-match'];
					}
					//$message = $this->strings['license-keys-do-not-match'];
				} else if ( $license_data->license == 'inactive' ) {
					$message = $this->strings['license-is-inactive'];
				} else if ( $license_data->license == 'disabled' ) {
					$message = $this->strings['license-key-is-disabled'];
				} else if ( $license_data->license == 'site_inactive' ) {
					// Site is inactive
					$message = $this->strings['site-is-inactive'];
				} else {
					$message = $this->strings['license-status-unknown'];
				}

			}

			if ( $is_valid ) {
				$message = '<span class="fmwp-valid-license">' . $message . '</span>';
			} else {
				$message = '<span class="fmwp-invalid-license">' . $message . '</span>';
			}

			return $message;
		}
	}
}