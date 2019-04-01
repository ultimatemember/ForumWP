<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-profile-edit">
	<form action="" method="post" name="fmwp-edit-profile" id="fmwp-edit-profile">
		<input type="hidden" name="fmwp-action" value="edit-profile" />
		<input type="hidden" name="user_id" value="{{{data.id}}}" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-edit-profile' ) ) ?>" />

		<p>
			<label><?php _e( 'Username', 'forumwp' ) ?>
				<input type="text" name="user_login" value="{{{data.login}}}" disabled readonly />
			</label>
		</p>

		<p>
			<label><?php _e( 'Email', 'forumwp' ) ?>
				<input type="email" name="user_email" value="{{{data.email}}}" />
			</label>
		</p>

		<p>
			<label><?php _e( 'First Name', 'forumwp' ) ?>
				<input type="text" name="first_name" value="{{{data.first_name}}}" />
			</label>
		</p>

		<p>
			<label><?php _e( 'Last Name', 'forumwp' ) ?>
				<input type="text" name="last_name" value="{{{data.last_name}}}" />
			</label>
		</p>

		<p>
			<label><?php _e( 'Website', 'forumwp' ) ?>
				<input type="url" name="user_url" value="{{{data.url}}}" />
			</label>
		</p>

		<p>
			<label><?php _e( 'Description', 'forumwp' ) ?>
				<textarea name="description">{{{data.description}}}</textarea>
			</label>
		</p>
		<p class="fmwp-submit-row">
			<input type="submit" value="<?php esc_attr_e( 'Update', 'forumwp' ) ?>" name="submit" />
		</p>
	</form>
</script>