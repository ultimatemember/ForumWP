<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<!--<script type="text/html" id="tmpl-fmwp-topics-list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<div class="fmwp-topic-row <# if ( topic.is_trashed ) { #>fmwp-topic-trashed<# } #> <# if ( topic.is_reported ) { #>fmwp-topic-reported<# } #>"
			     data-topic_id="{{{topic.topic_id}}}"
			     data-reported="<# if ( topic.is_reported_ms ) { #>1<# } #>"
			     data-trashed="<# if ( topic.is_trashed ) { #>1<# } #>">

				<div class="fmwp-topic-avatar" data-fmwp_tooltip="{{topic.avatar_tooltip}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
					{{{topic.author_avatar}}}
				</div>

				<div class="fmwp-topic-data">
					<span class="fmwp-topic-data-line">
						<# if ( topic.locked ) { #>
							<span class="fmwp-topic-locked fmwp-tip-n" title="<?php /*esc_attr_e( 'Locked Topic', 'forumwp' ) */?>">
								<i class="fas fmwp-fa-lock"></i>
							</span>
						<# } #>
						<h3><a href="{{{topic.permalink}}}">{{{topic.title}}}</a></h3>
					</span>
					<span class="fmwp-topic-tags-wrapper">
						<?php /*if ( FMWP()->options()->get('topic_tags') ) { */?>
							<# if ( topic.tags.length > 0 ) { #>
								<# _.each( topic.tags, function( tag, key, list ) { #>
									<span class="fmwp-topic-tag"><a href="{{{tag.href}}}">{{{tag.name}}}</a></span>
								<# }); #>
							<# } #>
						<?php /*}

						foreach ( FMWP()->topic()->status_tags() as $class => $label ) { */?>
							<span class="fmwp-topic-tag fmwp-topic-tag-<?php /*echo esc_attr( $class ) */?>">
								<?php /*echo $label */?>
							</span>
						<?php /*} */?>
					</span>
				</div>

				<div class="fmwp-topic-replies">
					<span class="fmwp-topic-replies-count fmwp-tip-n" title="<?php /*esc_attr_e( 'Replies', 'forumwp' ) */?>">
						{{{topic.replies}}}
					</span>
					<# if ( topic.replies > 0 ) { #>
						<div class="fmwp-topic-respondents fmwp-tip-n" title="<?php /*esc_attr_e( '{{{topic.respondents_count}}} people have replied', 'forumwp' ) */?>">
							<# if ( topic.respondents.length > 0 ) { #>
								<# _.each( topic.respondents, function( user, key, list ) { #>
									{{{user.avatar}}}
								<# }); #>
							<# } #>
						</div>
					<# } #>
				</div>

				<div class="fmwp-topic-likes fmwp-tip-n" title="<?php /*esc_attr_e( '{{{topic.likes}}} people like this', 'forumwp' ) */?>">
					{{{topic.likes}}}
				</div>

				<div class="fmwp-topic-views fmwp-tip-n" title="<?php /*esc_attr_e( 'Views', 'forumwp' ) */?>">
					{{{topic.views}}}
				</div>

				<div class="fmwp-topic-last-upgrade fmwp-tip-n" title="<?php /*esc_attr_e( 'Last Updated', 'forumwp' ) */?>">
					{{{topic.last_upgrade}}}
				</div>

				<div class="fmwp-topic-actions">
					<?php /*if ( is_user_logged_in() ) { */?>
						<# if ( Object.keys( topic.dropdown_actions ).length > 0 ) { #>
							<span class="fmwp-topic-actions-dropdown" title="<?php /*esc_attr_e( 'More Actions', 'forumwp' ) */?>">
								<i class="fas fmwp-fa-angle-down"></i>
								<div class="fmwp-dropdown" data-element=".fmwp-topic-actions-dropdown" data-trigger="click">
									<ul>
										<# _.each( topic.dropdown_actions, function( title, key, list ) { #>
											<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
										<# }); #>
									</ul>
								</div>
							</span>
						<# } #>
					<?php /*} */?>
				</div>
			</div>
			<div class="clear"></div>
		<# }); #>
	<# } #>
</script>-->

<script type="text/html" id="tmpl-fmwp-topics-list">
	<# if ( data.topics.length > 0 ) { #>
	<# _.each( data.topics, function( topic, key, list ) { #>
	<div class="fmwp-topic-row
		<# if ( topic.is_trashed ) { #>fmwp-topic-trashed<# } #>
		<# if ( topic.is_pending ) { #>fmwp-topic-pending<# } #>
		<# if ( topic.is_reported ) { #>fmwp-topic-reported<# } #>
		<# if ( topic.is_locked ) { #>fmwp-topic-locked<# } #>
		<# if ( topic.is_pinned ) { #>fmwp-topic-pinned<# } #>
		<# if ( topic.is_announcement ) { #>fmwp-topic-announcement<# } #>"
	     data-topic_id="{{{topic.topic_id}}}"
	     data-editable="<# if ( topic.can_edit ) { #>1<# } #>"
	     data-is_author="<# if ( topic.is_author ) { #>1<# } #>"
	     data-reported="<# if ( topic.is_reported_ms ) { #>1<# } #>"
	     data-trashed="<# if ( topic.is_trashed ) { #>1<# } #>"
	     data-locked="<# if ( topic.is_locked ) { #>1<# } #>"
	     data-pinned="<# if ( topic.is_pinned ) { #>1<# } #>"
	     data-announcement="<# if ( topic.is_announcement ) { #>1<# } #>">
		<div class="fmwp-topic-avatar" data-fmwp_tooltip="{{topic.avatar_tooltip}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
			{{{topic.author_avatar}}}
		</div>

		<div class="fmwp-topic-data">
				<span class="fmwp-topic-data-line">
					<span class="fmwp-topic-status-marker fmwp-topic-locked-marker fmwp-tip-n" title="<?php esc_attr_e( 'Locked Topic', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-lock"></i>
					</span>
					<span class="fmwp-topic-status-marker fmwp-topic-pinned-marker fmwp-tip-n" title="<?php esc_attr_e( 'Pinned Topic', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-thumbtack"></i>
					</span>
					<span class="fmwp-topic-status-marker fmwp-topic-announcement-marker fmwp-tip-n" title="<?php esc_attr_e( 'Announcement Topic', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-bullhorn"></i>
					</span>
					<h3><a href="{{{topic.permalink}}}">{{{topic.title}}}</a></h3>
				</span>
			<span class="fmwp-topic-tags-wrapper">
					<?php if ( FMWP()->options()->get('topic_tags') ) { ?>
						<# if ( topic.tags.length > 0 ) { #>
						<# _.each( topic.tags, function( tag, key, list ) { #>
						<span class="fmwp-topic-tag"><a href="{{{tag.href}}}">{{{tag.name}}}</a></span>
						<# }); #>
						<# } #>
					<?php }

					foreach ( FMWP()->topic()->status_tags() as $class => $label ) { ?>
						<span class="fmwp-topic-tag fmwp-topic-tag-<?php echo esc_attr( $class ) ?>">
							<?php echo $label ?>
						</span>
					<?php } ?>
				</span>
		</div>

		<div class="fmwp-topic-replies fmwp-tip-n" title="<?php esc_attr_e( '{{{topic.respondents_count}}} people have replied', 'forumwp' ) ?>">
			<# if ( topic.replies > 0 ) { #>
			<# _.each( topic.respondents, function( user, key, list ) { #>
			{{{user.avatar}}}
			<# }); #>
			<# if ( topic.more_answers ) { #>
			<span class="fmwp-topic-more-respondents">
							<i class="fas fmwp-fa-ellipsis-h"></i>
						</span>
			<# } #>
			<# } #>
		</div>

		<div class="fmwp-topic-replies-count fmwp-tip-n" title="<?php esc_attr_e( 'Replies', 'forumwp' ) ?>">
			{{{topic.replies}}}
		</div>

		<div class="fmwp-topic-likes fmwp-tip-n" title="<?php esc_attr_e( '{{{topic.likes}}} people like this', 'forumwp' ) ?>">
			{{{topic.likes}}}
		</div>

		<div class="fmwp-topic-views fmwp-tip-n" title="<?php esc_attr_e( 'Views', 'forumwp' ) ?>">
			{{{topic.views}}}
		</div>

		<div class="fmwp-topic-last-upgrade fmwp-tip-n" title="<?php esc_attr_e( 'Last Updated', 'forumwp' ) ?>">
			{{{topic.last_upgrade}}}
		</div>

		<div class="fmwp-topic-actions">
			<?php if ( is_user_logged_in() ) { ?>
				<# if ( Object.keys( topic.dropdown_actions ).length > 0 ) { #>
				<span class="fmwp-topic-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-angle-down"></i>
							<div class="fmwp-dropdown" data-element=".fmwp-topic-actions-dropdown" data-trigger="click">
								<ul>
									<# _.each( topic.dropdown_actions, function( title, key, list ) { #>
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
	<# }); #>
	<# } #>
</script>

<?php $align = '';
if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) {
	if ( ! isset( $fmwp_topics_list_args['new_topic'] ) || 'yes' !== $fmwp_topics_list_args['new_topic'] ) {
		$align = 'fmwp-align-right';
	}
} ?>

<div class="fmwp-topics-list-head <?php echo esc_attr( $align ) ?>">
	<?php if ( isset( $fmwp_topics_list_args['new_topic'] ) && 'yes' === $fmwp_topics_list_args['new_topic'] ) { ?>
		<?php if ( is_user_logged_in() ) { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>">
				<?php _e( 'New Topic', 'forumwp' ) ?>
			</a>
		<?php } else { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
				<?php _e( 'Login to create', 'forumwp' ) ?>
			</a>
		<?php } ?>
	<?php }

	if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) {
		$primary = '';
		if ( ! isset( $fmwp_topics_list_args['new_topic'] ) || 'yes' !== $fmwp_topics_list_args['new_topic'] ) {
			$primary = 'fmwp-primary-button';
		} ?>
		<div class="fmwp-topics-search">
			<input type="text" value="" class="fmwp-topics-search-line" />
			<a href="javascript:void(0);" class="fmwp-button <?php echo esc_attr( $primary ) ?> fmwp-search-topic" title="<?php esc_attr_e( 'Search Topics', 'forumwp' ) ?>">
				<?php _e( 'Search', 'forumwp' ) ?>
			</a>
		</div>
	<?php } ?>
</div>
<div class="fmwp-topics-wrapper" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_topics_list_args['forum_id'] ) ?>"
     data-topic_tag_id="<?php if ( isset( $fmwp_topics_list_args['tag'] ) ) { echo esc_attr( $fmwp_topics_list_args['tag'] ); } ?>"
     data-status="<?php if ( isset( $fmwp_topics_list_args['status'] ) ) { echo esc_attr( $fmwp_topics_list_args['status'] ); } ?>"
     data-type="<?php if ( isset( $fmwp_topics_list_args['type'] ) ) { echo esc_attr( $fmwp_topics_list_args['type'] ); } ?>">
</div>

<div class="fmwp-topics-list-footer">
	<?php if ( isset( $fmwp_topics_list_args['new_forum'] ) && 'yes' === $fmwp_topics_list_args['new_forum'] ) { ?>
		<?php if ( is_user_logged_in() ) { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>">
				<?php _e( 'New Topic', 'forumwp' ) ?>
			</a>
		<?php } else { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
				<?php _e( 'Login to create', 'forumwp' ) ?>
			</a>
		<?php } ?>
	<?php } ?>
</div>
<div class="clear"></div>

<?php //Topics dropdown actions
$items = FMWP()->topic()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-topic-actions-dropdown', 'click', $items );