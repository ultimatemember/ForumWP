<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_id = isset( $fmwp_profile_edit_form['user_id'] ) ? $fmwp_profile_edit_form['user_id'] : '{{{data.id}}}';
$user_login = isset( $fmwp_profile_edit_form['user_login'] ) ? $fmwp_profile_edit_form['user_login'] : '{{{data.login}}}';
$user_email = isset( $fmwp_profile_edit_form['user_email'] ) ? $fmwp_profile_edit_form['user_email'] : '{{{data.email}}}';
$first_name = isset( $fmwp_profile_edit_form['first_name'] ) ? $fmwp_profile_edit_form['first_name'] : '{{{data.first_name}}}';
$last_name = isset( $fmwp_profile_edit_form['last_name'] ) ? $fmwp_profile_edit_form['last_name'] : '{{{data.last_name}}}';
$user_url = isset( $fmwp_profile_edit_form['user_url'] ) ? $fmwp_profile_edit_form['user_url'] : '{{{data.url}}}';
$description = isset( $fmwp_profile_edit_form['description'] ) ? $fmwp_profile_edit_form['description'] : '{{{data.description}}}'; ?>

<form action="" method="post" name="fmwp-edit-profile" id="fmwp-edit-profile">
	<input type="hidden" name="fmwp-action" value="edit-profile" />
	<input type="hidden" name="user_id" value="<?php echo esc_attr( $user_id ) ?>" />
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
		<input type="url" name="user_url" id="fmwp-profile-user_url" value="<?php echo esc_attr( $user_url ) ?>" />
	</p>

	<p>
		<label for="fmwp-profile-description"><?php _e( 'Description', 'forumwp' ) ?></label>
		<textarea name="description" id="fmwp-profile-description"><?php echo esc_textarea( $description ); ?></textarea>
	</p>
	<p class="fmwp-submit-row">
		<input type="submit" value="<?php esc_attr_e( 'Update', 'forumwp' ) ?>" name="submit" />
	</p>
</form>