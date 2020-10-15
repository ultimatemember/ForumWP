<?php
namespace fmwp\frontend;


if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( 'fmwp\frontend\Actions_Listener' ) ) {


	/**
	 * Class Actions_Listener
	 *
	 * @package fmwp\frontend
	 */
	class Actions_Listener {


		/**
		 * Actions_Listener constructor.
		 */
		function __construct() {
			//filter edit/show profile handler
			add_action( 'init', [ &$this, 'submit_form_handler' ] );
		}


		/**
		 * Handler $_POST forms to avoid headers already sent after wp_redirect function
		 *
		 * @since 2.0
		 */
		function submit_form_handler() {
			if ( ! empty( $_POST['fmwp-action'] ) && 'registration' === $_POST['fmwp-action'] ) {
				FMWP()->frontend()->forms()->flush_errors();

				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-registration' ) ) {
					FMWP()->frontend()->forms()->add_error( 'global', __( 'Security issue, Please try again', 'forumwp' ) );
				}

				if ( empty( $_POST['user_login'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_login', __( 'Login is empty', 'forumwp' ) );
				}
				$user_login = trim( $_POST['user_login'] );
				if ( username_exists( $user_login ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_login', __( 'A user with this username already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_email'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_email', __( 'Email is empty', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_email', __( 'Email is invalid', 'forumwp' ) );
				}
				if ( email_exists( $user_email ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_email', __( 'A user with this email already exists', 'forumwp' ) );
				}


				if ( empty( $_POST['user_pass'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_pass', __( 'Password cannot be an empty', 'forumwp' ) );
				}
				if ( empty( $_POST['user_pass2'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_pass2', __( 'Please confirm the password', 'forumwp' ) );
				}
				$user_pass = trim( $_POST['user_pass'] );
				$user_pass2 = trim( $_POST['user_pass2'] );
				if ( $user_pass != $user_pass2 ) {
					FMWP()->frontend()->forms()->add_error( 'user_pass2', __( 'Sorry, passwords do not match!', 'forumwp' ) );
				}

				if ( ! FMWP()->frontend()->forms()->has_errors() ) {
					$userdata = array(
						'user_login'    => $user_login,
						'user_pass'     => $user_pass,
						'user_email'    => $user_email,
						'first_name'    => ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '',
						'last_name'     => ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '',
						'role'          => FMWP()->options()->get( 'default_role' ),
					);
					$user_id = wp_insert_user( $userdata );

					do_action( 'fmwp_user_register', $user_id );

					//login after registration
					wp_signon( array( 'user_login' => $user_login, 'user_password' => $user_pass ) );

					//redirect to profile page
					$redirect = FMWP()->user()->get_profile_link( get_current_user_id() );
					if ( ! empty( $_POST['redirect_to'] ) ) {
						$redirect = $_POST['redirect_to'];
					}

					wp_safe_redirect( $redirect );
					exit;
				}
			}


			if ( ! empty( $_POST['fmwp-action'] ) && 'edit-profile' === $_POST['fmwp-action'] ) {
				FMWP()->frontend()->forms()->flush_errors();

				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-edit-profile' ) ) {
					FMWP()->frontend()->forms()->add_error( 'global', __( 'Security issue, Please try again', 'forumwp' ) );
				}

				if ( empty( $_POST['user_id'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'global', __( 'Empty User', 'forumwp' ) );
				}

				$user_id = $_POST['user_id'];

				$previous_data = get_userdata( $user_id );

				if ( empty( $_POST['user_email'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_email', __( 'Empty Email', 'forumwp' ) );
				}
				$user_email = trim( $_POST['user_email'] );
				if ( ! is_email( $user_email ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_email', __( 'Invalid email', 'forumwp' ) );
				}
				if ( $previous_data->user_email != $user_email && email_exists( $user_email ) ) {
					FMWP()->frontend()->forms()->add_error( 'user_email', __( 'Email already exists', 'forumwp' ) );
				}

				if ( ! empty( $_POST['user_url'] ) && filter_var( $_POST['user_url'], FILTER_VALIDATE_URL ) === false ) {
					FMWP()->frontend()->forms()->add_error( 'user_url', __( 'Invalid user URL', 'forumwp' ) );
				}

				if ( ! FMWP()->frontend()->forms()->has_errors() ) {
					$first_name = ! empty( $_POST['first_name'] ) ? trim( $_POST['first_name'] ) : '';
					$last_name = ! empty( $_POST['last_name'] ) ? trim( $_POST['last_name'] ) : '';
					$display_name = $first_name . ' ' . $last_name;
					$display_name = trim( $display_name );
					$display_name = empty( $display_name ) ? $previous_data->user_login : $display_name;

					$userdata = array(
						'ID'            => $user_id,
						'user_email'    => $user_email,
						'first_name'    => $first_name,
						'last_name'     => $last_name,
						'user_url'      => ! empty( $_POST['user_url'] ) ? trim( $_POST['user_url'] ) : '',
						'display_name'  => $display_name,
					);
					wp_update_user( $userdata );

					update_user_meta( $user_id, 'description', trim( $_POST['description'] ) );

					do_action( 'fmwp_user_update_profile', $user_id );

					//redirect to profile page
					$profile_link = FMWP()->user()->get_profile_link( get_current_user_id(), 'edit' );
					wp_redirect( $profile_link );
					exit;
				}
			}


			if ( ! empty( $_POST['fmwp-action'] ) && 'create-forum' === $_POST['fmwp-action'] ) {
				FMWP()->frontend()->forms()->flush_errors();

				if ( empty( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'fmwp-create-forum' ) ) {
					FMWP()->frontend()->forms()->add_error( 'global', __( 'Security issue, Please try again', 'forumwp' ) );
				}

				if ( ! FMWP()->user()->can_create_forum() ) {
					FMWP()->frontend()->forms()->add_error( 'global', __( 'You do not have capability to create forums', 'forumwp' ) );
				}

				if ( empty( $_POST['fmwp-forum'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'global', __( 'Invalid data', 'forumwp' ) );
				}

				$request = $_POST['fmwp-forum'];

				if ( empty( $request['title'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'fmwp-forum[title]', __( 'Name is required', 'forumwp' ) );
				}

				if ( empty( $request['content'] ) ) {
					FMWP()->frontend()->forms()->add_error( 'fmwp-forum[content]', __( 'Description is required', 'forumwp' ) );
				}

				if ( ! FMWP()->frontend()->forms()->has_errors() ) {
					FMWP()->common()->forum()->create( array(
						'title'         => $request['title'],
						'content'       => $request['content'],
						'categories'    => $request['categories'],
						'visibility'    => $request['fmwp_visibility']
					) );

					wp_redirect( add_query_arg( array( 'fmwp-forum-created' => true ), FMWP()->get_current_url() ) );
					exit;
				}
			}
		}

	}
}