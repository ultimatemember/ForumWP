<?php
namespace fmwpm\photos;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwpm\photos\Init' ) ) {


	/**
	 * Class Init
	 *
	 * @package fmwpm\photos
	 */
	final class Init {


		/**
		 * @var string
		 */
		private $slug = 'photos';


		/**
		 * @var
		 */
		private static $instance;


		/**
		 * @var array
		 */
		var $extensions = array(
			'jpg',
			'jpeg',
			'png',
			'gif',
		);

		/**
		 * @return Init
		 */
		static public function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}


		/**
		 * Init constructor.
		 */
		function __construct() {
			add_filter( 'fmwp_settings_defaults', array( &$this, 'default_settings' ), 10, 1 );

			add_filter( 'fmwp_modules_settings_sections', array( &$this, 'add_settings_section' ), 10, 1 );

			add_action( 'fmwp_topic_editor_extra', array( &$this, 'topic_attach_photo_button' ), 10 );
			add_action( 'fmwp_reply_editor_extra', array( &$this, 'reply_attach_photo_button' ), 10 );

			/********* TinyMCE Buttons ***********/
			add_action( 'fmwp_on_topic_popup_loading', array( &$this, 'swp1_buttons' ) );
			add_action( 'fmwp_on_reply_popup_loading', array( &$this, 'swp1_buttons' ) );


			add_action( 'wp_enqueue_scripts', array( &$this, 'styles' ), 10 );

			add_action( 'wp_ajax_fmwp_attach_image', array( &$this, 'image_upload' ) );


			add_filter( 'fmwp_create_reply_args', array( &$this, 'parse_url_and_replace' ), 10, 1 );
			add_filter( 'fmwp_edit_reply_args', array( &$this, 'parse_url_and_replace' ), 10, 1 );
			add_filter( 'fmwp_create_topic_args', array( &$this, 'parse_url_and_replace' ), 10, 1 );
			add_filter( 'fmwp_edit_topic_args', array( &$this, 'parse_url_and_replace' ), 10, 1 );
		}


		/**
		 * @param $defaults
		 *
		 * @return array
		 */
		function default_settings( $defaults ) {
			$defaults = array_merge( $defaults, FMWP()->modules()->install( $this->slug )->settings_defaults );
			return $defaults;
		}


		/**
		 * Add module's settings section
		 *
		 * @param $sections
		 *
		 * @return mixed
		 */
		function add_settings_section( $sections ) {
			$data = FMWP()->modules()->get_data( $this->slug );

			$sections[ $this->slug ] = array(
				'title'     => $data['title'],
				'fields'    => array(
					array(
						'id'        => 'max_image_size',
						'type'      => 'text',
						'label'     => __( 'Max image size (in bytes)', 'forumwp' ),
						'helptip'   => __( 'Set image size limitation, by default 10Mb', 'forumwp' ),
						'size'      => 'small',
					),
					array(
						'id'        => 'image_quality',
						'type'      => 'text',
						'label'     => __( 'Image quality (*.jpg, *.jpeg only)', 'forumwp' ),
						'helptip'   => __( 'Set image quality < 100, to make auto-shrink after uploading', 'forumwp' ),
						'size'      => 'small',
					),
				),
			);

			return $sections;
		}


		/**
		 * @param $args
		 *
		 * @return mixed
		 */
		function parse_url_and_replace( $args ) {
			$content = $args['post_content'];
			$origin_content = $args['orig_content'];

			preg_match_all( '/data-fmwp-replace-link="(.*?)"/', $content, $matches );

			if ( isset( $matches[1] ) && is_array( $matches[1] ) ) {
				foreach ( $matches[1] as $match ) {

					$temp_filepath = FMWP()->filesystem()->temp_upload_dir . str_replace( '/', DIRECTORY_SEPARATOR, str_replace( FMWP()->filesystem()->temp_upload_url, '', $match ) );

					$new_link = '';
					if ( file_exists( $temp_filepath ) ) {
						$parse_url = pathinfo( $temp_filepath );
						$new_filepath = FMWP()->filesystem()->get_upload_dir( 'forumwp/attachments', 'allow' );

						$unique_basename = wp_unique_filename( $new_filepath, $parse_url['basename'] );

						$new_filepath .= DIRECTORY_SEPARATOR . $unique_basename;

						rename( $temp_filepath, $new_filepath );

						$new_link = FMWP()->filesystem()->get_upload_url( 'forumwp/attachments' ) . '/' . $unique_basename;
					}

					if ( empty( $new_link ) ) {
						$content = str_replace( '<p><img src="' . $match . '" data-fmwp-replace-link="' . $match . '"/></p>','', $content );
						$origin_content = str_replace( addslashes( '<p><img src="' . $match . '" data-fmwp-replace-link="' . $match . '"/></p>' ), '', $origin_content );
					} else {
						$content = str_replace( 'src="' . $match . '"','src="' . $new_link . '"', $content );
						$content = str_replace( 'data-fmwp-replace-link="' . $match . '"', '', $content );

						$origin_content = str_replace( addslashes( 'src="' . $match . '"' ),addslashes( 'src="' . $new_link . '"' ), $origin_content );
						$origin_content = str_replace( addslashes( 'data-fmwp-replace-link="' . $match . '"' ), '', $origin_content );
					}
				}
			}

			$args['post_content'] = $content;
			$args['orig_content'] = $origin_content;

			return $args;
		}


		/**
		 * Set upload directory
		 *
		 * @param array $args
		 *
		 * @return array
		 */
		public function set_upload_directory( $args ) {
			$args['path'] = FMWP()->filesystem()->temp_upload_dir;
			$args['url'] = FMWP()->filesystem()->temp_upload_url;

			return $args;
		}


		/**
		 * Validate file size
		 *
		 * @param  array $file
		 * @return array
		 */
		public function validate_upload( $file ) {
			$error = false;

			if ( ! function_exists( 'wp_get_image_editor' ) ) {
				require_once( ABSPATH . 'wp-admin/includes/media.php' );
			}

			if ( ! isset( $file['tmp_name'] ) ) {
				$error = __( 'Your image is invalid!', 'forumwp' );
			} else {
				$image = wp_get_image_editor( $file['tmp_name'] );
				if ( is_wp_error( $image ) ) {
					$error = __( 'Your image is invalid!', 'forumwp' );
				} else {
					$image_sizes = $image->get_size();
					$image_info['width'] = $image_sizes['width'];
					$image_info['height'] = $image_sizes['height'];
					$image_info['ratio'] = $image_sizes['width'] / $image_sizes['height'];

					$image_info['quality'] = $image->get_quality();

					$image_type = wp_check_filetype( $file['tmp_name'] );
					$image_info['extension'] = $image_type['ext'];
					$image_info['mime']= $image_type['type'];
					$image_info['size'] = filesize( $file['tmp_name'] );

					if ( isset( $image_info['invalid_image'] ) && $image_info['invalid_image'] == true ) {
						$error = __( 'Your image is invalid or too large!', 'forumwp' );
					}
				}
			}

			if ( $error ) {
				$file['error'] = $error;
			}

			return $file;
		}

		function change_image_upload_quality( $data ) {
			if ( ! isset( $data['file'] ) || ! isset( $data['type'] ) ) {
				return $data;
			}

			// Target jpeg images
			if ( in_array( $data['type'], [ 'image/jpg', 'image/jpeg' ] ) ) {
				// Check for a valid image editor
				$editor = wp_get_image_editor( $data['file'] );

				if ( ! is_wp_error( $editor ) ) {
					// Set the new image quality
					$quality = FMWP()->options()->get( 'image_quality' );
					if ( ! is_numeric( $quality ) ) {
						$quality = 90;
					}

//					$image_width = FMWP()->options()->get( 'image_size_w' );
//					$image_height = FMWP()->options()->get( 'image_size_h' );
//					$image_crop = FMWP()->options()->get( 'image_crop' );
//					$editor->resize( $image_width, $image_height, $image_crop );

					$result = $editor->set_quality( $quality );
					// Re-save the original image file
					if ( ! is_wp_error( $result ) ) {
						$editor->save( $data['file'] );
					}
				}
			}

			return $data;
		}


		function image_upload() {
			FMWP()->check_ajax_nonce();

			if ( empty( $_FILES ) || $_FILES['file']['error'] ) {
				wp_send_json( array(
					'OK'    => 0,
					'info'  => 'Failed to move uploaded file.'
				) );
				exit;
			}
			// Default uploader
			if ( ! function_exists( 'wp_handle_upload' ) ) {
				require_once( ABSPATH . 'wp-admin/includes/file.php' );
			}

			//to avoid loop on 'upload_dir' hook
			FMWP()->filesystem()->init_paths();

			add_filter( 'upload_dir', array( $this, 'set_upload_directory' ), 10, 1 );
			add_filter( 'wp_handle_upload_prefilter', array( $this, 'validate_upload' ) );
			add_filter( 'wp_handle_upload', array( &$this, 'change_image_upload_quality' ), 10, 1 );

			$allowed_image_mimes = array();
			foreach ( $this->extensions as $a ) {
				$atype = wp_check_filetype( "test.{$a}" );
				$allowed_image_mimes[ $atype['ext'] ] = $atype['type'];
			}

			$upload_overrides = array(
				'test_form' => false,
				'mimes'     => apply_filters( 'fmwp_uploader_allowed_image_mimes', $allowed_image_mimes ),
			);

			$uploadedfile = $_FILES['file'];

			$movefile = wp_handle_upload( $uploadedfile, $upload_overrides );

			if ( isset( $movefile['error'] ) ) {
				/*
				 * Error generated by _wp_handle_upload()
				 * @see _wp_handle_upload() in wp-admin/includes/file.php
				 */
				$response['error'] = $movefile['error'];
			} else {

				$movefile['url'] = set_url_scheme( $movefile['url'] );
				$movefile['file_info']['basename'] = wp_basename( $movefile['file'] );

				$file_type = wp_check_filetype( $movefile['file_info']['basename'] );

				$movefile['file_info']['name'] = $movefile['url'];
				$movefile['file_info']['original_name'] = $uploadedfile['name'];
				$movefile['file_info']['ext'] = $file_type['ext'];
				$movefile['file_info']['type'] = $file_type['type'];
				$movefile['file_info']['size'] = filesize( $movefile['file'] );
				$movefile['file_info']['size_format'] = size_format( $movefile['file_info']['size'] );
				$movefile['file'] = $movefile['file_info']['basename'];

				$response['handle_upload'] = $movefile;
			}

			remove_filter( 'upload_dir', array( $this, 'set_upload_directory' ) );
			remove_filter( 'wp_handle_upload_prefilter', array( $this, 'validate_upload' ) );
			remove_filter( 'wp_handle_upload', array( &$this, 'change_image_upload_quality' ) );

			wp_send_json_success( $response );
			exit;
		}


		/**
		 *
		 */
		function styles() {
			$data = FMWP()->modules()->get_data( $this->slug );
			if ( ! empty( $data['url'] ) ) {
				$css_url = $data['url'] . 'assets/css/';
				$js_url = $data['url'] . 'assets/js/';

				wp_register_style( 'fmwp-photos', $css_url . 'photos' . FMWP()->scrips_prefix . '.css', array(), fmwp_version );
				wp_register_script( 'fmwp-photos', $js_url . 'photos' . FMWP()->scrips_prefix . '.js', array( 'jquery', 'wp-util', 'plupload' ), fmwp_version, true );

				$max_size = FMWP()->filesystem()->format_bytes( FMWP()->options()->get( 'max_image_size' ) );
				$max_size = preg_replace('/\s+/', '', $max_size );

				wp_localize_script( 'fmwp-photos', 'fmwp_photos_data', array(
					'max_size' => strtolower( $max_size ),
				) );
			}
		}


		function swp1_buttons() {
			wp_enqueue_style( 'fmwp-photos' );
			wp_enqueue_script( 'fmwp-photos' );

			add_filter( 'mce_external_plugins', array( &$this, 'swp1_add_buttons' ) );
			add_filter( 'mce_buttons', array( &$this, 'swp1_register_buttons' ) );
		}


		function swp1_add_buttons( $plugin_array ) {
			$data = FMWP()->modules()->get_data( $this->slug );
			if ( ! empty( $data['url'] ) ) {
				$plugin_array['fmwp_image_attach'] = $data['url'] . '/assets/js/tinymce.attach.js';
			}
			return $plugin_array;
		}


		function swp1_register_buttons( $buttons ) {
			array_push( $buttons, 'fmwp_image_attach' );
			return $buttons;
		}
	}
}