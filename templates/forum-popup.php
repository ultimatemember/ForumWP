<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div id="fmwp-topic-popup-wrapper">
	<span id="fmwp-topic-popup-toolbar">
		<span id="fmwp-topic-popup-fullsize" class="fmwp-topic-popup-action">
			<i class="fas fmwp-fa-expand-arrows-alt"></i>
			<i class="fas fmwp-fa-compress-arrows-alt"></i>
		</span>
	</span>
	<form action="" method="post" name="fmwp-create-topic">
		<span id="fmwp-topic-popup-head">
			<?php echo FMWP()->user()->get_avatar( get_current_user_id() ); ?>

			<span id="fmwp-topic-popup-quote">
				<label>
					<input type="text" id="fmwp-topic-title" name="fmwp-topic[title]" placeholder="<?php esc_attr_e( 'Topic Title', 'forumwp' ) ?>" />
				</label>
				<?php if ( FMWP()->options()->get( 'topic_tags' ) ) { ?>
					<label>
						<input type="text" id="fmwp-topic-tags" name="fmwp-topic[tags]" placeholder="<?php esc_attr_e( 'Topic Tags', 'forumwp' ) ?>" />
					</label>
				<?php } ?>
			</span>

			<span id="fmwp-topic-popup-actions">
				<label class="fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
					<input type="checkbox" id="fmwp-topic-subscribe" name="fmwp-topic[subscribe]" value="1" />
					<?php _e( 'Notify me', 'forumwp' ) ?>
				</label>
				<a href="javascript:void(0);" id="fmwp-topic-popup-discard" class="fmwp-button" title="<?php esc_attr_e( 'Back to Forum', 'forumwp' ) ?>">
					<?php _e( 'Discard', 'forumwp' ) ?>
				</a>
				<a href="javascript:void(0);" id="fmwp-topic-popup-submit" class="fmwp-button fmwp-primary-button" title="<?php esc_attr_e( 'Create a Topic', 'forumwp' ) ?>">
					<?php _e( 'Create a Topic', 'forumwp' ) ?>
				</a>
			</span>
		</span>
		<div class="clear"></div>

		<input type="hidden" name="fmwp-action" value="create-topic" />
		<input type="hidden" name="fmwp-topic[forum_id]" value="<?php echo esc_attr( get_the_ID() ) ?>" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-create-topic' ) ) ?>" />

		<div id="fmwp-topic-popup-editors">
			<span id="fmwp-topic-popup-preview-action" data-show_label="<?php esc_attr_e( 'Show preview', 'forumwp' ) ?>" data-hide_label="<?php esc_attr_e( 'Hide preview', 'forumwp' ) ?>">
				<?php _e( 'Hide preview', 'forumwp' ) ?>
			</span>
			<div id="fmwp-topic-popup-editor">
				<label>
					<?php wp_editor( '', 'fmwptopiccontent', array(
						'wpautop'       => true,
						'media_buttons' => false,
						'textarea_name' => 'fmwp-topic[content]',
						'textarea_rows' => 5,
						'teeny'         => true,
						'dfw'           => 0,
						'tinymce'       => false,
						'quicktags'     => true,
					) ) ?>
				</label>
			</div>
			<div id="fmwp-topic-popup-editor-preview">
				<div id="fmwptopiccontent-preview"></div>
			</div>
		</div>
	</form>
	<div class="clear"></div>
</div>