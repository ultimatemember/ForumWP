<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-parent-reply">
	<div class="fmwp-reply-row <?php do_action( 'fmwp_js_template_new_reply_row_classes' ) ?>"
		 data-reply_id="{{{data.reply_id}}}"
		 data-editable="1"
		 data-is_author="1"
		 data-unreport="<# if ( data.can_unreport ) { #>1<# } #>"
		 data-reported=""
		 data-trashed="">
		<div class="fmwp-reply-base">
			<div class="fmwp-reply-avatar">
				<a href="{{{data.author_url}}}" title="{{{data.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
					{{{data.author_avatar}}}
				</a>
			</div>
			<div class="fmwp-reply-data">
				<div class="fmwp-reply-top">
					<span class="fmwp-reply-head">
						<span class="fmwp-reply-data-head-line1">
							<a href="{{{data.author_url}}}" title="{{{data.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{data.author}}}
							</a>
							<span class="fmwp-reply-subdata fmwp-reply-date fmwp-responsive fmwp-ui-xs">
								{{{data.beauty_date}}}
							</span>
						</span>
						<span class="fmwp-reply-data-head-line2">
							<# if ( data.author_tags.length ) { #>
								<span class="fmwp-reply-author-tags-wrapper">
									<# _.each( data.author_tags, function( tag, key, list ) { #>
										<span class="fmwp-reply-tag <# if ( typeof tag.class !== 'undefined' ) { #>{{{tag.class}}}<# } #>">
											{{{tag.title}}}
										</span>
									<# }); #>
								</span>
							<# } #>

							<?php FMWP()->shortcodes()->get_template_part( 'reply-status-tags' ); ?>

							<span class="fmwp-reply-subdata fmwp-reply-date fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
								{{{data.beauty_date}}}
							</span>
						</span>
					</span>
					<span class="fmwp-reply-top-actions">
						<# if ( Object.keys( data.dropdown_actions ).length > 0 ) { #>
							<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
								<div class="fmwp-dropdown" data-element=".fmwp-reply-top-actions-dropdown" data-trigger="click">
									<ul>
										<# _.each( data.dropdown_actions, function( title, key, list ) { #>
											<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
										<# }); #>
									</ul>
								</div>
							</span>
						<# } #>
					</span>
				</div>
				<div class="fmwp-reply-content">
					{{{data.content}}}
				</div>
				<div class="fmwp-reply-bottom">
					<div class="fmwp-reply-left-panel">
						<# if ( data.has_children ) { #>
							<# if ( data.answers.length > 0 ) { #>
								<span class="fmwp-reply-avatars">
									<a href="javascript:void(0);" title="<?php esc_attr_e( 'Show all replies', 'forumwp' ) ?>" class="fmwp-show-child-replies">
										<span class="fmwp-replies-count">{{{data.total_replies}}}</span>
										<# if ( data.total_replies == 1 ) { #>
											 <?php _e( 'reply', 'forumwp' ) ?>
										<# } else { #>
											 <?php _e( 'replies', 'forumwp' ) ?>
										<# } #>
									</a>&nbsp;&nbsp;
									<# _.each( data.answers, function( user, key, list ) { #>
										{{{user.avatar}}}
									<# }); #>
									<# if ( data.more_answers ) { #>
										<span class="fmwp-reply-more-answers">
											<i class="fas fmwp-fa-ellipsis-h"></i>
										</span>
									<# } #>
								</span>
							<# } #>
						<# } #>
					</div>
					<div class="fmwp-reply-right-panel">
						<# if ( ! data.is_locked ) { #>
							<span class="fmwp-write-reply fmwp-reply-action-link fmwp-tip-n" title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>" data-reply_id="{{{data.reply_id}}}" data-mention="{{{data.mention}}}">
								<i class="fas fmwp-fa-reply"></i>
							</span>
						<# } #>

						<?php if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
							<span class="fmwp-reply-likes-wrapper">
								<span class="fmwp-reply-likes-counter">{{{data.likes}}}</span>
								<span class="fmwp-reply-like fmwp-reply-action-link <# if ( data.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-heart"></i>
									<i class="far fmwp-fa-heart"></i>
								</span>
							</span>
						<?php }

						if ( FMWP()->is_feature_enabled( 'bookmarks' ) ) { ?>
							<span class="fmwp-reply-bookmark fmwp-reply-action-link <# if ( data.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
								<i class="far fmwp-fa-bookmark"></i>
								<i class="fas fmwp-fa-bookmark"></i>
							</span>
						<?php } ?>
						<!--<span class="fmwp-reply-share fmwp-tip-n" title="<?php /*esc_attr_e( 'Share', 'forumwp' ) */?>">
							<i class="fas fmwp-fa-share-alt"></i>
						</span>-->
					</div>
				</div>
			</div>
		</div>
		<div class="fmwp-reply-children"></div>
		<div class="clear"></div>
	</div>
</script>


<script type="text/html" id="tmpl-fmwp-child-reply">
	<div class="fmwp-reply-row fmwp-child-reply <?php do_action( 'fmwp_js_template_new_subreply_row_classes' ) ?>"
		 data-reply_id="{{{data.reply_id}}}"
		 data-editable="1"
		 data-is_author="1"
		 data-unreport="<# if ( data.can_unreport ) { #>1<# } #>"
		 data-reported=""
		 data-trashed="">
		<# if ( ! data.subsub ) { #>
			<div class="fmwp-reply-child-connect"></div>
		<# } #>
		<div class="fmwp-reply-base">
			<div class="fmwp-reply-avatar">
				<a href="{{{data.author_url}}}" title="{{{data.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
					{{{data.author_avatar}}}
				</a>
			</div>
			<div class="fmwp-reply-data">
				<div class="fmwp-reply-top">
					<span class="fmwp-reply-head">
						<span class="fmwp-reply-data-head-line1">
							<a href="{{{data.author_url}}}" title="{{{data.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{data.author}}}
							</a>
							<span class="fmwp-reply-subdata fmwp-reply-date fmwp-responsive fmwp-ui-xs">
								{{{data.beauty_date}}}
							</span>
						</span>
						<span class="fmwp-reply-data-head-line2">
							<# if ( data.author_tags.length ) { #>
								<span class="fmwp-reply-author-tags-wrapper">
									<# _.each( data.author_tags, function( tag, key, list ) { #>
										<span class="fmwp-reply-tag <# if ( typeof tag.class !== 'undefined' ) { #>{{{tag.class}}}<# } #>">
											{{{tag.title}}}
										</span>
									<# }); #>
								</span>
							<# } #>

							<?php FMWP()->shortcodes()->get_template_part( 'reply-status-tags' ); ?>

							<span class="fmwp-reply-subdata fmwp-reply-date fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
								{{{data.beauty_date}}}
							</span>
						</span>
					</span>
					<span class="fmwp-reply-top-actions">
						<# if ( Object.keys( data.dropdown_actions ).length > 0 ) { #>
							<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
								<div class="fmwp-dropdown" data-element=".fmwp-reply-top-actions-dropdown" data-trigger="click">
									<ul>
										<# _.each( data.dropdown_actions, function( title, key, list ) { #>
											<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
										<# }); #>
									</ul>
								</div>
							</span>
						<# } #>
					</span>
				</div>
				<div class="fmwp-reply-content">
					{{{data.content}}}
				</div>
				<div class="fmwp-reply-bottom">
					<div class="fmwp-reply-left-panel">
						<# if ( data.has_children ) { #>
							<# if ( data.answers.length > 0 ) { #>
								<span class="fmwp-reply-avatars">
									<a href="javascript:void(0);" title="<?php esc_attr_e( 'Show all replies', 'forumwp' ) ?>" class="fmwp-show-child-replies">
										<span class="fmwp-replies-count">{{{data.total_replies}}}</span>
										<# if ( data.total_replies == 1 ) { #>
											 <?php _e( 'reply', 'forumwp' ) ?>
										<# } else { #>
											 <?php _e( 'replies', 'forumwp' ) ?>
										<# } #>
									</a>&nbsp;&nbsp;
									<# _.each( data.answers, function( user, key, list ) { #>
										{{{user.avatar}}}
									<# }); #>
									<# if ( data.more_answers ) { #>
										<span class="fmwp-reply-more-answers">
											<i class="fas fmwp-fa-ellipsis-h"></i>
										</span>
									<# } #>
								</span>
							<# } #>
						<# } #>
					</div>
					<div class="fmwp-reply-right-panel">
						<# if ( ! data.is_locked ) { #>
							<# if ( ! data.subsub ) { #>
								<span class="fmwp-write-reply fmwp-reply-action-link fmwp-tip-n" title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>" data-reply_id="{{{data.reply_id}}}" data-mention="{{{data.mention}}}">
									<i class="fas fmwp-fa-reply"></i>
								</span>
							<# } #>
						<# } #>
						<span class="fmwp-reply-likes-wrapper">
							<span class="fmwp-reply-likes-counter">0</span>
							<span class="fmwp-reply-like fmwp-reply-action-link fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-heart"></i>
								<i class="far fmwp-fa-heart"></i>
							</span>
						</span>
						<span class="fmwp-reply-bookmark fmwp-reply-action-link fmwp-tip-n" title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bookmark"></i>
							<i class="fas fmwp-fa-bookmark"></i>
						</span>
						<!--<span class="fmwp-reply-share fmwp-tip-n" title="<?php /*esc_attr_e( 'Share', 'forumwp' ) */?>">
							<i class="fas fmwp-fa-share-alt"></i>
						</span>-->
					</div>
				</div>
			</div>
		</div>
		<div class="fmwp-reply-children"></div>
		<div class="clear"></div>
	</div>
</script>


<div id="fmwp-reply-popup-wrapper" class="fmwp">
	<span id="fmwp-reply-popup-toolbar">
		<span id="fmwp-reply-popup-fullsize" class="fmwp-reply-popup-action">
			<i class="fas fmwp-fa-expand-arrows-alt"></i>
			<i class="fas fmwp-fa-compress-arrows-alt"></i>
		</span>
	</span>
	<form action="" method="post" name="fmwp-create-reply">
		<span id="fmwp-reply-popup-head">
			<span id="fmwp-reply-popup-avatar">
				<?php echo FMWP()->user()->get_avatar( get_current_user_id() ); ?>
			</span>

			<span id="fmwp-reply-popup-quote">
				<i class="fas fmwp-fa-reply"></i>
				<span><?php _e( 'Replying to:', 'forumwp' )?> "<?php the_title() ?>"</span>
			</span>

			<span id="fmwp-reply-popup-actions" class="fmwp-responsive fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
				<?php do_action( 'fmwp_reply_popup_actions' ); ?>

                <input type="button" id="fmwp-reply-popup-discard" title="<?php esc_attr_e( 'Back to topic', 'forumwp' ) ?>" value="<?php _e( 'Discard', 'forumwp' ) ?>" />
				<!--<a href="javascript:void(0);" id="fmwp-reply-popup-discard" class="fmwp-button" title="<?php /*esc_attr_e( 'Back to topic', 'forumwp' ) */?>">
					<?php /*_e( 'Discard', 'forumwp' ) */?>
				</a>-->
                <input type="button" id="fmwp-reply-popup-submit" title="<?php esc_attr_e( 'Submit Reply', 'forumwp' ) ?>" value="<?php _e( 'Submit Reply', 'forumwp' ) ?>" />
				<!--<a href="javascript:void(0);" id="fmwp-reply-popup-submit" class="fmwp-button fmwp-primary-button" title="<?php /*esc_attr_e( 'Submit Reply', 'forumwp' ) */?>">
					<?php /*_e( 'Submit Reply', 'forumwp' ) */?>
				</a>-->
			</span>
		</span>
		<div class="clear"></div>

		<input type="hidden" name="fmwp-action" value="create-reply" />
		<input type="hidden" name="fmwp-reply[reply_id]" value="" />
		<input type="hidden" name="fmwp-reply[topic_id]" value="<?php echo esc_attr( get_the_ID() ) ?>" />
		<input type="hidden" name="fmwp-reply[parent_id]" value="" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-create-reply' ) ) ?>" />

		<div id="fmwp-reply-popup-editors">
			<div id="fmwp-reply-popup-editor">
				<label>
					<?php wp_editor( '', 'fmwpreplycontent', array(
						'wpautop'       => true,
						'media_buttons' => false,
						'textarea_name' => 'fmwp-reply[content]',
						'textarea_rows' => 5,
						'teeny'         => true,
						'dfw'           => 0,
						'tinymce'       => false,
						'quicktags'     => true,
					) ) ?>
				</label>
			</div>
			<span id="fmwp-reply-popup-preview-action" data-show_label="<?php esc_attr_e( 'Show preview', 'forumwp' ) ?>" data-hide_label="<?php esc_attr_e( 'Hide preview', 'forumwp' ) ?>">
				<?php _e( 'Hide preview', 'forumwp' ) ?>
			</span>
			<div id="fmwp-reply-popup-editor-preview">
				<div id="fmwpreplycontent-preview"></div>
			</div>
		</div>

		<span class="fmwp-reply-popup-actions-bottom fmwp-responsive fmwp-ui-xs fmwp-ui-s">
			<?php do_action( 'fmwp_reply_popup_actions' ); ?>

            <input type="button" id="fmwp-reply-popup-discard" title="<?php esc_attr_e( 'Back to topic', 'forumwp' ) ?>" value="<?php _e( 'Discard', 'forumwp' ) ?>" />
			<!--<a href="javascript:void(0);" id="fmwp-reply-popup-discard" class="fmwp-button" title="<?php /*esc_attr_e( 'Back to topic', 'forumwp' ) */?>">
				<?php /*_e( 'Discard', 'forumwp' ) */?>
			</a>-->
            <input type="button" id="fmwp-reply-popup-submit" title="<?php esc_attr_e( 'Submit Reply', 'forumwp' ) ?>" value="<?php _e( 'Submit Reply', 'forumwp' ) ?>" />
			<!--<a href="javascript:void(0);" id="fmwp-reply-popup-submit" class="fmwp-button fmwp-primary-button" title="<?php /*esc_attr_e( 'Submit Reply', 'forumwp' ) */?>">
				<?php /*_e( 'Submit Reply', 'forumwp' ) */?>
			</a>-->
		</span>
	</form>
	<div class="clear"></div>
</div>