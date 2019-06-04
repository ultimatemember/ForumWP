<?php if ( ! defined( 'ABSPATH' ) ) exit;


$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', urldecode( $user_login ) );

$user_login = ! empty( $_POST['user_login'] ) ? $_POST['user_login'] : $user->user_login;
$user_email = ! empty( $_POST['user_email'] ) ? $_POST['user_email'] : $user->user_email;
$first_name = ! empty( $_POST['first_name'] ) ? $_POST['first_name'] : $user->first_name;
$last_name = ! empty( $_POST['last_name'] ) ? $_POST['last_name'] : $user->last_name;
$url = ! empty( $_POST['user_url'] ) ? $_POST['user_url'] : $user->user_url;

$user_description = ! empty( $_POST['description'] ) ? $_POST['description'] : get_user_meta( $user->ID, 'description', true ); ?>

<form action="" method="post" name="fmwp-edit-profile" id="fmwp-edit-profile">
	<input type="hidden" name="fmwp-action" value="edit-profile" />
	<input type="hidden" name="user_id" value="<?php echo esc_attr( $user->ID ) ?>" />
	<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-edit-profile' ) ) ?>" />

	<p>
		<label for="fmwp-profile-user_login"><?php _e( 'Username', 'forumwp' ) ?></label>
		<input type="text" name="user_login" id="fmwp-profile-user_login" value="<?php echo esc_attr( $user_login ) ?>" disabled readonly />
	</p>

	<p>
		<label for="fmwp-profile-user_email"><?php _e( 'Email', 'forumwp' ) ?></label>
		<input type="email" name="user_email" id="fmwp-profile-user_email" value="<?php echo esc_attr( $user_email ) ?>" />
	</p>

	<p>
		<label for="fmwp-profile-first_name"><?php _e( 'First Name', 'forumwp' ) ?></label>
		<input type="text" name="first_name" id="fmwp-profile-first_name" value="<?php echo esc_attr( $first_name ) ?>" />
	</p>

	<p>
		<label for="fmwp-profile-last_name"><?php _e( 'Last Name', 'forumwp' ) ?></label>
		<input type="text" name="last_name" id="fmwp-profile-last_name" value="<?php echo esc_attr( $last_name ) ?>" />
	</p>

	<p>
		<label for="fmwp-profile-user_url"><?php _e( 'Website', 'forumwp' ) ?></label>
		<input type="url" name="user_url" id="fmwp-profile-user_url" value="<?php echo esc_attr( $url ) ?>" />
	</p>

	<p class="fmwp-align-top">
		<label for="fmwp-profile-description"><?php _e( 'Description', 'forumwp' ) ?></label>
		<textarea name="description" id="fmwp-profile-description"><?php echo esc_textarea( $user_description ); ?></textarea>
	</p>
	<p class="fmwp-submit-row">
		<input type="submit" value="<?php esc_attr_e( 'Update', 'forumwp' ) ?>" name="submit" />
	</p>
</form>