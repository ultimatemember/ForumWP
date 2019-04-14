<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-edit">
	<form action="" method="post" name="fmwp-edit-profile" id="fmwp-edit-profile">
		<input type="hidden" name="fmwp-action" value="edit-profile" />
		<input type="hidden" name="user_id" value="{{{data.id}}}" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-edit-profile' ) ) ?>" />

		<p>
			<label for="fmwp-profile-user_login"><?php _e( 'Username', 'forumwp' ) ?></label>
			<input type="text" name="user_login" id="fmwp-profile-user_login" value="{{{data.login}}}" disabled readonly />
		</p>

		<p>
			<label for="fmwp-profile-user_email"><?php _e( 'Email', 'forumwp' ) ?></label>
			<input type="email" name="user_email" id="fmwp-profile-user_email" value="{{{data.email}}}" />
		</p>

		<p>
			<label for="fmwp-profile-first_name"><?php _e( 'First Name', 'forumwp' ) ?></label>
			<input type="text" name="first_name" id="fmwp-profile-first_name" value="{{{data.first_name}}}" />
		</p>

		<p>
			<label for="fmwp-profile-last_name"><?php _e( 'Last Name', 'forumwp' ) ?></label>
			<input type="text" name="last_name" id="fmwp-profile-last_name" value="{{{data.last_name}}}" />
		</p>

		<p>
			<label for="fmwp-profile-user_url"><?php _e( 'Website', 'forumwp' ) ?></label>
			<input type="url" name="user_url" id="fmwp-profile-user_url" value="{{{data.url}}}" />
		</p>

		<p>
			<label for="fmwp-profile-description"><?php _e( 'Description', 'forumwp' ) ?></label>
			<textarea name="description" id="fmwp-profile-description">{{{data.description}}}</textarea>
		</p>
		<p class="fmwp-submit-row">
			<input type="submit" value="<?php esc_attr_e( 'Update', 'forumwp' ) ?>" name="submit" />
		</p>
	</form>
</script>