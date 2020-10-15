<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = ! empty( $_POST['user_login'] ) ? $_POST['user_login'] : '';
$user_email = ! empty( $_POST['user_email'] ) ? $_POST['user_email'] : '';
$first_name = ! empty( $_POST['first_name'] ) ? $_POST['first_name'] : '';
$last_name = ! empty( $_POST['last_name'] ) ? $_POST['last_name'] : ''; ?>

<div id="fmwp-register-form-wrapper">
	<?php if ( FMWP()->frontend()->forms()->has_error( 'global' ) ) { ?>
		<?php foreach ( FMWP()->frontend()->forms()->get_errors( 'global' ) as $error ) { ?>
			<span class="fmwp-register-form-notice"><?php echo $error ?></span>
		<?php } ?>
	<?php } ?>

	<form action="" method="post" name="fmwp-registration" id="fmwp-register">
		<input type="hidden" name="fmwp-action" value="registration" />
		<input type="hidden" name="redirect_to" value="<?php echo ! empty( $fmwp_registration_args['redirect'] ) ? esc_attr( $fmwp_registration_args['redirect'] ) : '' ?>" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-registration' ) ) ?>" />

		<?php $login_error = FMWP()->frontend()->forms()->has_error( 'user_login' ) ? 'fmwp-form-error-row' : ''; ?>
		<p class="<?php echo $login_error ?>">
			<label for="fmwp_user_login"><?php _e( 'Username', 'forumwp' ) ?></label>
			<span class="fmwp-form-field-content">
				<input type="text" id="fmwp_user_login" name="user_login" value="<?php echo esc_attr( $user_login ) ?>" />

				<?php if ( ! empty( $login_error ) ) { ?>
					<span class="fmwp-form-field-error"><?php echo FMWP()->frontend()->forms()->get_errors( 'user_login' ) ?></span>
				<?php } ?>
			</span>
		</p>

		<?php $email_error = FMWP()->frontend()->forms()->has_error( 'user_email' ) ? 'fmwp-form-error-row' : ''; ?>
		<p class="<?php echo $email_error ?>">
			<label for="fmwp_user_email"><?php _e( 'Email', 'forumwp' ) ?></label>
			<span class="fmwp-form-field-content">
				<input type="email" id="fmwp_user_email" name="user_email" value="<?php echo esc_attr( $user_email ) ?>" />

				<?php if ( ! empty( $email_error ) ) { ?>
					<span class="fmwp-form-field-error"><?php echo FMWP()->frontend()->forms()->get_errors( 'user_email' ) ?></span>
				<?php } ?>
			</span>
		</p>

		<?php if ( 'hide' !== $fmwp_registration_args['first_name'] ) { ?>
			<p>
				<label for="fmwp_first_name"><?php _e( 'First Name', 'forumwp' ) ?></label>
				<span class="fmwp-form-field-content">
					<input type="text" id="fmwp_first_name" name="first_name" value="<?php echo esc_attr( $first_name ) ?>" />
				</span>
			</p>
		<?php } ?>

		<?php if ( 'hide' !== $fmwp_registration_args['last_name'] ) { ?>
			<p>
				<label for="fmwp_last_name"><?php _e( 'Last Name', 'forumwp' ) ?></label>
				<span class="fmwp-form-field-content">
					<input type="text" id="fmwp_last_name" name="last_name" value="<?php echo esc_attr( $last_name ) ?>" />
				</span>
			</p>
		<?php } ?>

		<?php $password_error = FMWP()->frontend()->forms()->has_error( 'user_pass' ) ? 'fmwp-form-error-row' : ''; ?>
		<p class="<?php echo $password_error ?>">
			<label for="fmwp_user_pass"><?php _e( 'Password', 'forumwp' ) ?></label>
			<span class="fmwp-form-field-content">
				<input type="password" id="fmwp_user_pass" name="user_pass" value="" />

				<?php if ( ! empty( $password_error ) ) { ?>
					<span class="fmwp-form-field-error"><?php echo FMWP()->frontend()->forms()->get_errors( 'user_pass' ) ?></span>
				<?php } ?>
			</span>
		</p>

		<?php $password2_error = FMWP()->frontend()->forms()->has_error( 'user_pass2' ) ? 'fmwp-form-error-row' : ''; ?>
		<p class="<?php echo $password2_error ?>">
			<label for="fmwp_user_pass2"><?php _e( 'Password Confirm', 'forumwp' ) ?></label>
			<span class="fmwp-form-field-content">
				<input type="password" id="fmwp_user_pass2" name="user_pass2" value="" />

				<?php if ( ! empty( $password2_error ) ) { ?>
					<span class="fmwp-form-field-error"><?php echo FMWP()->frontend()->forms()->get_errors( 'user_pass2' ) ?></span>
				<?php } ?>
			</span>
		</p>

		<p class="fmwp-submit-row">
			<input type="submit" value="<?php esc_attr_e( 'Sign Up', 'forumwp' ) ?>" name="submit" />
		</p>
	</form>
</div>