<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-topic">
	<div class="fmwp-topic-row <# if ( data.is_trashed ) { #>fmwp-topic-trashed<# } #> <# if ( data.is_reported ) { #>fmwp-topic-reported<# } #>"
		 data-topic_id="{{{data.topic_id}}}"
		 data-reported="<# if ( data.is_reported_ms ) { #>1<# } #>"
		 data-trashed="<# if ( data.is_trashed ) { #>1<# } #>">

		<div class="fmwp-topic-row-lines">
			<div class="fmwp-topic-row-line fmwp-topic-primary-data">
				<div class="fmwp-topic-avatar" data-fmwp_tooltip="{{data.avatar_tooltip}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
					{{{data.author_avatar}}}
				</div>
				<div class="fmwp-topic-data">
					<div class="fmwp-topic-data-line">
						<span class="fmwp-topic-status-marker fmwp-topic-locked-marker fmwp-tip-n" title="<?php esc_attr_e( 'Locked Topic', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-lock"></i>
						</span>
						<span class="fmwp-topic-status-marker fmwp-topic-pinned-marker fmwp-tip-n" title="<?php esc_attr_e( 'Pinned Topic', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-thumbtack"></i>
						</span>
						<span class="fmwp-topic-status-marker fmwp-topic-announcement-marker fmwp-tip-n" title="<?php esc_attr_e( 'Announcement', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-bullhorn"></i>
						</span>
						<span class="fmwp-topic-status-marker fmwp-topic-global-marker fmwp-tip-n" title="<?php esc_attr_e( 'Global', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-globe-americas"></i>
						</span>
						<h3><a href="{{{data.permalink}}}">{{{data.title}}}</a></h3>
					</div>
					<span class="fmwp-topic-tags-wrapper">
						<?php if ( FMWP()->options()->get('topic_tags') ) { ?>
							<# if ( data.tags.length > 0 ) { #>
								<# _.each( data.tags, function( tag, key, list ) { #>
									<span class="fmwp-topic-tag"><a href="{{{tag.href}}}">{{{tag.name}}}</a></span>
								<# }); #>
							<# } #>
						<?php }

						FMWP()->shortcodes()->get_template_part( 'topic-status-tags' ); ?>
					</span>
				</div>
			</div>
			<div class="fmwp-topic-row-line fmwp-topic-statistics-data">
				<div class="fmwp-topic-replies fmwp-tip-n" title="<?php esc_attr_e( '{{{data.respondents_count}}} people have replied', 'forumwp' ) ?>">
					<# if ( data.replies > 0 ) { #>
						<# _.each( data.respondents, function( user, key, list ) { #>
							{{{user.avatar}}}
						<# }); #>
						<# if ( data.more_answers ) { #>
							<span class="fmwp-topic-more-respondents">
								<i class="fas fmwp-fa-ellipsis-h"></i>
							</span>
						<# } #>
					<# } #>
				</div>

				<div class="fmwp-topic-replies-count fmwp-tip-n" title="<?php esc_attr_e( 'Replies', 'forumwp' ) ?>">
					{{{data.replies}}}
				</div>

				<div class="fmwp-topic-likes fmwp-tip-n" title="<?php esc_attr_e( '{{{data.likes}}} people like this', 'forumwp' ) ?>">
					{{{data.likes}}}
				</div>

				<div class="fmwp-topic-views fmwp-tip-n" title="<?php esc_attr_e( 'Views', 'forumwp' ) ?>">
					{{{data.views}}}
				</div>

				<div class="fmwp-topic-last-upgrade fmwp-tip-n" title="<?php esc_attr_e( 'Last Updated', 'forumwp' ) ?>">
					{{{data.last_upgrade}}}
				</div>
			</div>
		</div>

		<div class="fmwp-topic-actions">
			<?php if ( is_user_logged_in() ) { ?>
				<# if ( Object.keys( data.dropdown_actions ).length > 0 ) { #>
					<span class="fmwp-topic-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-angle-down"></i>
						<div class="fmwp-dropdown" data-element=".fmwp-topic-actions-dropdown" data-trigger="click">
							<ul>
								<# _.each( data.dropdown_actions, function( title, key, list ) { #>
									<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
								<# }); #>
							</ul>
						</div>
					</span>
				<# } #>
			<?php } ?>
		</div>
	</div>
	<div class="clear"></div>
</script>

<div id="fmwp-topic-popup-wrapper" class="fmwp">
	<span id="fmwp-topic-popup-toolbar">
		<span id="fmwp-topic-popup-fullsize" class="fmwp-topic-popup-action">
			<i class="fas fmwp-fa-expand-arrows-alt"></i>
			<i class="fas fmwp-fa-compress-arrows-alt"></i>
		</span>
	</span>
	<form action="" method="post" name="fmwp-create-topic">
		<span id="fmwp-topic-popup-head">

			<span id="fmwp-topic-popup-avatar">
				<?php echo FMWP()->user()->get_avatar( get_current_user_id() ); ?>
			</span>

			<span id="fmwp-topic-popup-quote">
				<label class="fmwp-topic-popup-label fmwp-topic-title-label">
					<input type="text" id="fmwp-topic-title" name="fmwp-topic[title]" placeholder="<?php esc_attr_e( 'Topic Title', 'forumwp' ) ?>" />
				</label>
				<?php if ( FMWP()->options()->get( 'topic_tags' ) ) { ?>
					<label class="fmwp-topic-popup-label fmwp-topic-tags-label">
						<input type="text" id="fmwp-topic-tags" name="fmwp-topic[tags]" placeholder="<?php esc_attr_e( 'Topic Tags', 'forumwp' ) ?>" />
					</label>
				<?php } ?>
			</span>

			<span id="fmwp-topic-popup-actions" class="fmwp-responsive fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
				<label class="fmwp-topic-popup-label fmwp-topic-subscribe-label fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
					<input type="checkbox" class="fmwp-topic-subscribe-checkbox" name="fmwp-topic[subscribe]" value="1" />
					<?php _e( 'Notify me', 'forumwp' ) ?>
				</label>
				<input type="button" id="fmwp-topic-popup-discard" title="<?php esc_attr_e( 'Back to forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Discard', 'forumwp' ) ?>" />
				<input type="button" id="fmwp-topic-popup-submit" title="<?php esc_attr_e( 'Submit topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Submit topic', 'forumwp' ) ?>" />
			</span>
		</span>
		<div class="clear"></div>

		<input type="hidden" name="fmwp-action" value="create-topic" />

		<?php if ( FMWP()->is_forum_page() ) {
			$forum_id = get_the_ID();
		} elseif ( FMWP()->is_topic_page() ) {
			$forum_id = FMWP()->topic()->get_forum_id( get_the_ID() );
		} ?>

        <input type="hidden" name="fmwp-topic[topic_id]" value="" />
		<input type="hidden" name="fmwp-topic[forum_id]" value="<?php echo esc_attr( $forum_id ) ?>" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-create-topic' ) ) ?>" />

		<div id="fmwp-topic-popup-editors">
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
			<span id="fmwp-topic-popup-preview-action" data-show_label="<?php esc_attr_e( 'Show preview', 'forumwp' ) ?>" data-hide_label="<?php esc_attr_e( 'Hide preview', 'forumwp' ) ?>">
				<?php _e( 'Hide preview', 'forumwp' ) ?>
			</span>
			<div id="fmwp-topic-popup-editor-preview">
				<div id="fmwptopiccontent-preview"></div>
			</div>
		</div>

		<span class="fmwp-topic-popup-actions-bottom fmwp-responsive fmwp-ui-xs fmwp-ui-s">
			<label class="fmwp-topic-popup-label fmwp-topic-subscribe-label fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
				<input type="checkbox" class="fmwp-topic-subscribe-checkbox" name="fmwp-topic[subscribe]" value="1" />
				<?php _e( 'Notify me', 'forumwp' ) ?>
			</label>
			<input type="button" id="fmwp-topic-popup-discard" title="<?php esc_attr_e( 'Back to Forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Discard', 'forumwp' ) ?>" />
			<input type="button" id="fmwp-topic-popup-submit" title="<?php esc_attr_e( 'Submit topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Submit topic', 'forumwp' ) ?>" />
		</span>
	</form>
	<div class="clear"></div>
</div>