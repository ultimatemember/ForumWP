<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = ! empty( $_POST['user_login'] ) ? $_POST['user_login'] : '';
$user_email = ! empty( $_POST['user_email'] ) ? $_POST['user_email'] : '';
$first_name = ! empty( $_POST['first_name'] ) ? $_POST['first_name'] : '';
$last_name = ! empty( $_POST['last_name'] ) ? $_POST['last_name'] : '';

$user_description = ! empty( $_POST['description'] ) ? $_POST['description'] : ''; ?>

<form action="" method="post" name="fmwp-edit-profile">
	<input type="hidden" name="fmwp-action" value="edit-profile" />
	<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-edit-profile' ) ) ?>" />

	<p>
		<label><?php _e( 'Username', 'forumwp' ) ?>
			<input type="text" name="user_login" value="<?php echo esc_attr( $user_login ) ?>" disabled readonly />
		</label>
	</p>

	<p>
		<label><?php _e( 'Email', 'forumwp' ) ?>
			<input type="email" name="user_email" value="<?php echo esc_attr( $user_email ) ?>" />
		</label>
	</p>

	<p>
		<label><?php _e( 'First Name', 'forumwp' ) ?>
			<input type="text" name="first_name" value="<?php echo esc_attr( $first_name ) ?>" />
		</label>
	</p>

	<p>
		<label><?php _e( 'Last Name', 'forumwp' ) ?>
			<input type="text" name="last_name" value="<?php echo esc_attr( $last_name ) ?>" />
		</label>
	</p>

	<p>
		<label><?php _e( 'Website', 'forumwp' ) ?>
			<input type="url" name="user_url" value="" />
		</label>
	</p>

	<p>
		<label><?php _e( 'Description', 'forumwp' ) ?>
			<textarea name="description">
				<?php echo esc_textarea( $user_description ); ?>
			</textarea>
		</label>
	</p>

	<p>
		<label><?php _e( 'Password', 'forumwp' ) ?>
			<input type="password" name="user_pass" value="" />
		</label>
	</p>

	<p>
		<label><?php _e( 'Password Confirm', 'forumwp' ) ?>
			<input type="password" name="user_pass2" value="" />
		</label>
	</p>

	<input type="submit" value="<?php esc_attr_e( 'Sign Up', 'forumwp' ) ?>" name="submit" />
</form>