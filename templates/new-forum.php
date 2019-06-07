<?php if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! empty( $_POST['fmwp-forum'] ) ) {
	$request = $_POST['fmwp-forum'];
}

$content = ! empty( $request['content'] ) ? $request['content'] : '';
$visibility = ! empty( $request['fmwp_visibility'] ) ? $request['fmwp_visibility'] : '';
$subscribe = ! empty( $request['subscribe'] ) ? true : false; ?>

<div class="fmwp-new-forum-wrapper">
    <?php if ( ! empty( $_GET['fmwp-forum-created'] ) ) { ?>
        <span class="fmwp-new-forum-form-success"><?php _e( 'Forum created successfully', 'forumwp' ) ?></span>
    <?php } ?>

	<?php if ( FMWP()->forms()->has_error( 'global' ) ) { ?>
		<?php foreach ( FMWP()->forms()->get_errors( 'global' ) as $error ) { ?>
            <span class="fmwp-new-forum-form-notice"><?php echo $error ?></span>
		<?php } ?>
	<?php } ?>

	<form action="" method="post" name="fmwp-create-forum">
		<input type="hidden" name="fmwp-action" value="create-forum" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-create-forum' ) ) ?>" />

		<?php $title_error = FMWP()->forms()->has_error( 'fmwp-forum[title]' ) ? 'fmwp-form-error-row' : ''; ?>
		<div class="fmwp-form-line <?php echo $title_error ?>">
			<label for="fmwp-forum-title"><?php _e( 'Title', 'forumwp' ) ?></label>
            <div class="fmwp-form-field-content">
                <input type="text" id="fmwp-forum-title" name="fmwp-forum[title]" value="<?php echo ! empty( $request['title'] ) ? esc_attr( $request['title'] ) : '' ?>" />

                <?php if ( ! empty( $title_error ) ) { ?>
                    <span class="fmwp-form-field-error"><?php echo FMWP()->forms()->get_errors( 'fmwp-forum[title]' ) ?></span>
                <?php } ?>
            </div>
		</div>

		<?php $content_error = FMWP()->forms()->has_error( 'fmwp-forum[content]' ) ? 'fmwp-form-error-row' : ''; ?>
		<div class="fmwp-form-line <?php echo $content_error ?>">
			<label for="fmwpforumcontent"><?php _e( 'Content', 'forumwp' ) ?></label>
            <div class="fmwp-form-field-content">
                <textarea name="fmwp-forum[content]" id="fmwpforumcontent"><?php echo ! empty( $request['content'] ) ? esc_textarea( $request['content'] ) : '' ?></textarea>
                <?php /*FMWP()->common()->render_editor( 'forum', $content );*/ ?>

                <?php if ( ! empty( $content_error ) ) { ?>
                    <span class="fmwp-form-field-error"><?php echo FMWP()->forms()->get_errors( 'fmwp-forum[content]' ) ?></span>
                <?php } ?>
		    </div>
		</div>

		<div class="fmwp-form-line">
			<label for="fmwp-forum-privacy"><?php _e( 'Visibility', 'forumwp' ) ?></label>
            <div class="fmwp-form-field-content">
                <select type="text" id="fmwp-forum-privacy" name="fmwp-forum[fmwp_visibility]">
                    <option value="public" <?php selected( $visibility, 'public' ) ?>><?php _e( 'Public', 'forumwp' ) ?></option>
                    <option value="private" <?php selected( $visibility, 'private' ) ?>><?php _e( 'Private', 'forumwp' ) ?></option>
                    <option value="hidden" <?php selected( $visibility, 'hidden' ) ?>><?php _e( 'Hidden', 'forumwp' ) ?></option>
                </select>
		    </div>
		</div>

		<?php if ( FMWP()->options()->get( 'forum_categories' ) ) { ?>
			<div class="fmwp-form-line">
				<label for="fmwp-forum-categories"><?php _e( 'Categories', 'forumwp' ) ?></label>
                <div class="fmwp-form-field-content">
				    <input type="text" id="fmwp-forum-categories" name="fmwp-forum[categories]" value="<?php echo ! empty( $request['categories'] ) ? esc_attr( $request['categories'] ) : '' ?>" />
                </div>
			</div>
		<?php } ?>

		<div class="fmwp-form-line fmwp-submit-row">
			<?php if ( FMWP()->is_feature_enabled( 'subscriptions' ) ) { ?>
				<label for="fmwp-forum-subscribe">
					<?php _e( 'Notify me', 'forumwp' ) ?>&nbsp;<input type="checkbox" id="fmwp-forum-subscribe" name="fmwp-forum[subscribe]" value="1" <?php checked( $subscribe ) ?> />
				</label>
			<?php } ?>

			<input type="submit" id="fmwp-forum-popup-submit" title="<?php esc_attr_e( 'Create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Create', 'forumwp' ) ?>" />
		</div>
	</form>
</div>