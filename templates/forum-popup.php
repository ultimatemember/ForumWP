<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-forum">
	<div class="fmwp-forum-row" data-forum_id="{{{data.forum_id}}}">
		<div class="fmwp-forum-row-lines">

			<div class="fmwp-forum-row-line fmwp-forum-primary-data">

				<# if ( data.thumbnail ) { #>
				<div class="fmwp-forum-avatar">{{{data.thumbnail}}}</div>
				<# } else if ( data.icon ) { #>
				<div class="fmwp-forum-avatar fmwp-forum-icon" style="color: {{{data.icon_color}}}; background-color: {{{data.icon_bgcolor}}};">
					<i class="fas fmwp-fa-{{{data.icon}}}"></i>
				</div>
				<# } #>
				<div class="fmwp-forum-data <# if ( ! data.thumbnail && ! data.icon ) { #>fmwp-forum-fullwidth-data<# } #>">
							<span class="fmwp-forum-first-line">
								<h3><a href="{{{data.permalink}}}">{{{data.title}}}</a></h3>
								<span class="fmwp-forum-categories-wrapper">
								<?php if ( FMWP()->options()->get('forum_categories') ) { ?>
									<# if ( data.categories.length > 0 ) { #>
									<# _.each( data.categories, function( category, key, list ) { #>
									<span class="fmwp-forum-category"><a href="{{{category.href}}}">{{{category.name}}}</a></span>
									<# }); #>
									<# } #>
								<?php }

								foreach ( FMWP()->forum()->status_tags() as $class => $label ) { ?>
									<span class="fmwp-forum-category fmwp-forum-category-<?php echo esc_attr( $class ) ?>">
										<?php echo $label ?>
									</span>
								<?php } ?>
							</span>
							</span>
					<div class="fmwp-forum-description">{{{data.strip_content}}}</div>
					<# if ( data.latest_topic ) { #>
					<div class="fmwp-forum-latest-topic">
						<strong><?php _e('Latest topic:', 'forumwp' ) ?></strong> <a href="{{{data.latest_topic_url}}}">{{{data.latest_topic}}}</a>
					</div>
					<# } #>
				</div>

			</div>

			<div class="fmwp-forum-row-line fmwp-forum-statistics-data">

				<div class="fmwp-forum-replies fmwp-tip-n" title="<?php esc_attr_e( '{{{data.respondents_count}}} people have replied', 'forumwp' ) ?>">
					<# if ( data.replies > 0 ) { #>
					<# _.each( data.respondents, function( user, key, list ) { #>
					{{{user.avatar}}}
					<# }); #>
					<# if ( data.more_answers ) { #>
					<span class="fmwp-forum-more-respondents">
										<i class="fas fmwp-fa-ellipsis-h"></i>
									</span>
					<# } #>
					<# } #>
				</div>

				<div class="fmwp-forum-topics fmwp-tip-n" title="<?php esc_attr_e( '{{{data.topics}}} topics', 'forumwp' ) ?>">
					{{{data.topics}}}
				</div>
				<div class="fmwp-forum-replies-count fmwp-tip-n" title="<?php esc_attr_e( '{{{data.replies}}} people have replied', 'forumwp' ) ?>">
					{{{data.replies}}}
				</div>

				<div class="fmwp-forum-last-upgrade fmwp-tip-n" title="<?php esc_attr_e( 'Last Updated', 'forumwp' ) ?>">
					{{{data.beauty_date}}}
				</div>

			</div>

		</div>

		<div class="fmwp-forum-actions">
			<?php if ( is_user_logged_in() ) { ?>
				<# if ( Object.keys( data.dropdown_actions ).length > 0 ) { #>
				<span class="fmwp-forum-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
								<div class="fmwp-dropdown" data-element=".fmwp-forum-actions-dropdown" data-trigger="click">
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

<div id="fmwp-forum-popup-wrapper" class="fmwp">
	<span id="fmwp-forum-popup-toolbar">
		<span id="fmwp-forum-popup-fullsize" class="fmwp-forum-popup-action">
			<i class="fas fmwp-fa-expand-arrows-alt"></i>
			<i class="fas fmwp-fa-compress-arrows-alt"></i>
		</span>
	</span>
	<form action="" method="post" name="fmwp-create-forum">
		<span id="fmwp-forum-popup-head">
			<span id="fmwp-forum-popup-quote">
				<label class="fmwp-forum-popup-label fmwp-forum-title-label">
					<input type="text" id="fmwp-forum-title" name="fmwp-forum[title]" placeholder="<?php esc_attr_e( 'Forum Title', 'forumwp' ) ?>" />
				</label>
				<?php if ( FMWP()->options()->get( 'forum_categories' ) ) { ?>
					<label class="fmwp-forum-popup-label fmwp-forum-categories-label">
						<input type="text" id="fmwp-forum-categories" name="fmwp-forum[categories]" placeholder="<?php esc_attr_e( 'Forum Categories', 'forumwp' ) ?>" />
					</label>
				<?php } ?>
			</span>

			<span id="fmwp-forum-popup-actions" class="fmwp-responsive fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
				<label class="fmwp-forum-popup-label fmwp-forum-subscribe-label fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
					<input type="checkbox" class="fmwp-forum-subscribe-checkbox" name="fmwp-forum[subscribe]" value="1" />
					<?php _e( 'Notify me', 'forumwp' ) ?>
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
					<?php wp_editor( '', 'fmwpforumcontent', array(
						'wpautop'       => true,
						'media_buttons' => false,
						'textarea_name' => 'fmwp-forum[content]',
						'textarea_rows' => 5,
						'teeny'         => true,
						'dfw'           => 0,
						'tinymce'       => false,
						'quicktags'     => true,
					) ) ?>
				</label>
			</div>
			<span id="fmwp-forum-popup-preview-action" data-show_label="<?php esc_attr_e( 'Show preview', 'forumwp' ) ?>" data-hide_label="<?php esc_attr_e( 'Hide preview', 'forumwp' ) ?>">
				<?php _e( 'Hide preview', 'forumwp' ) ?>
			</span>
			<div id="fmwp-forum-popup-editor-preview">
				<div id="fmwpforumcontent-preview"></div>
			</div>
		</div>

		<span class="fmwp-forum-popup-actions-bottom fmwp-responsive fmwp-ui-xs fmwp-ui-s">
			<label class="fmwp-forum-popup-label fmwp-forum-subscribe-label fmwp-tip-n" title="<?php esc_attr_e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>">
				<input type="checkbox" class="fmwp-forum-subscribe-checkbox" name="fmwp-forum[subscribe]" value="1" />
				<?php _e( 'Notify me', 'forumwp' ) ?>
			</label>
			<input type="button" id="fmwp-forum-popup-discard" title="<?php esc_attr_e( 'Back to Forums', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Discard', 'forumwp' ) ?>" />
			<input type="button" id="fmwp-forum-popup-submit" title="<?php esc_attr_e( 'Submit forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Submit forum', 'forumwp' ) ?>" />
		</span>
	</form>
	<div class="clear"></div>
</div>