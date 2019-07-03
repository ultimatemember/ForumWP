<?php if ( ! defined( 'ABSPATH' ) ) exit;

FMWP()->get_template_part( 'js/single-forum' ); ?>

<div id="fmwp-forum-popup-wrapper" class="fmwp fmwp-post-popup-wrapper">
	<span class="fmwp-post-popup-toolbar">
		<span class="fmwp-post-popup-action-fullsize">
			<i class="fas fmwp-fa-expand-arrows-alt"></i>
			<i class="fas fmwp-fa-compress-arrows-alt"></i>
		</span>
	</span>

	<form action="" method="post" name="fmwp-create-forum">
		<span id="fmwp-forum-popup-head" class="fmwp-post-popup-header">
			<span class="fmwp-post-popup-header-section">
				<label class="fmwp-forum-popup-label fmwp-forum-title-label">
					<input type="text" id="fmwp-forum-title" name="fmwp-forum[title]" placeholder="<?php esc_attr_e( 'Forum Title', 'forumwp' ) ?>" />
				</label>
				<?php if ( FMWP()->options()->get( 'forum_categories' ) ) { ?>
					<label class="fmwp-forum-popup-label fmwp-forum-categories-label">
						<input type="text" id="fmwp-forum-categories" name="fmwp-forum[categories]" placeholder="<?php esc_attr_e( 'Forum Categories', 'forumwp' ) ?>" />
					</label>
				<?php } ?>
			</span>

            <span class="fmwp-post-popup-header-section fmwp-post-popup-actions fmwp-responsive fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
				<label class="fmwp-forum-popup-label fmwp-forum-subscribe-label fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
					<input type="checkbox" class="fmwp-forum-subscribe-checkbox" name="fmwp-forum[subscribe]" value="1" />
					&nbsp;<?php _e( 'Notify me', 'forumwp' ) ?>
				</label>
				<input type="button" id="fmwp-forum-popup-discard" title="<?php esc_attr_e( 'Back to forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Discard', 'forumwp' ) ?>" />
				<input type="button" id="fmwp-forum-popup-submit" title="<?php esc_attr_e( 'Submit forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Submit forum', 'forumwp' ) ?>" />
			</span>
		</span>
		<div class="clear"></div>

		<input type="hidden" name="fmwp-action" value="create-forum" />

		<?php $forum_id = '';
		if ( FMWP()->is_forum_page() ) {
			$forum_id = get_the_ID();
		} ?>

		<input type="hidden" name="fmwp-forum[forum_id]" value="<?php echo esc_attr( $forum_id ) ?>" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-create-forum' ) ) ?>" />

		<div id="fmwp-forum-popup-editors">
			<div id="fmwp-forum-popup-editor">
				<label>
					<?php FMWP()->common()->render_editor( 'forum' ); ?>
				</label>
			</div>
			<span id="fmwp-forum-popup-preview-action" data-show_label="<?php esc_attr_e( 'Show preview', 'forumwp' ) ?>" data-hide_label="<?php esc_attr_e( 'Hide preview', 'forumwp' ) ?>">
				<?php _e( 'Hide preview', 'forumwp' ) ?>
			</span>
			<div id="fmwp-forum-popup-editor-preview">
				<div id="fmwpforumcontent-preview"></div>
			</div>
		</div>

		<span class="fmwp-post-popup-actions-bottom fmwp-responsive fmwp-ui-xs fmwp-ui-s">
			<label class="fmwp-forum-popup-label fmwp-forum-subscribe-label fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
				<input type="checkbox" class="fmwp-forum-subscribe-checkbox" name="fmwp-forum[subscribe]" value="1" />
				&nbsp;<?php _e( 'Notify me', 'forumwp' ) ?>
			</label>
			<input type="button" id="fmwp-forum-popup-discard" title="<?php esc_attr_e( 'Back to Forums', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Discard', 'forumwp' ) ?>" />
			<input type="button" id="fmwp-forum-popup-submit" title="<?php esc_attr_e( 'Submit forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Submit forum', 'forumwp' ) ?>" />
		</span>
	</form>
	<div class="clear"></div>
</div>