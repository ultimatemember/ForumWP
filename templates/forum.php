<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
} ?>

<?php $forum_id = $fmwp_forum_args['id'];
$forum = get_post( $forum_id );

$forum_link = get_permalink( $forum_id );

$author = get_userdata( $forum->post_author );
$author_link = FMWP()->user()->get_profile_link( $forum->post_author );

setup_postdata( $forum_id ); ?>

<script type="text/html" id="tmpl-fmwp-topics-list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<div class="fmwp-topic-row <# if ( topic.is_trashed ) { #>fmwp-topic-trashed<# } #> <# if ( topic.is_reported ) { #>fmwp-topic-reported<# } #>"
			     data-topic_id="{{{topic.topic_id}}}"
			     data-flagged="<# if ( topic.is_reported ) { #>1<# } #>"
			     data-trashed="<# if ( topic.is_trashed ) { #>1<# } #>">
				<div class="fmwp-topic-avatar" data-fmwp_tooltip="{{topic.avatar_tooltip}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
					{{{topic.author_avatar}}}
				</div>

				<div class="fmwp-topic-data">
					<span class="fmwp-topic-data-line">
						<# if ( topic.locked ) { #>
							<span class="fmwp-topic-locked fmwp-tip-n" title="<?php esc_attr_e( 'Locked Topic', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-lock"></i>
							</span>
						<# } #>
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

				<div class="fmwp-topic-replies">
					<span class="fmwp-topic-replies-count fmwp-tip-n" title="<?php esc_attr_e( 'Replies', 'forumwp' ) ?>">
						{{{topic.replies}}}
					</span>
					<# if ( topic.replies > 0 ) { #>
						<div class="fmwp-topic-respondents fmwp-tip-n" title="<?php esc_attr_e( '{{{topic.respondents_count}}} people have replied', 'forumwp' ) ?>">
							<# if ( topic.respondents.length > 0 ) { #>
								<# _.each( topic.respondents, function( user, key, list ) { #>
									{{{user.avatar}}}
								<# }); #>
							<# } #>
						</div>
					<# } #>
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
						<# if ( topic.can_actions > 0 ) { #>
							<span class="fmwp-topic-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
							</span>
						<# } #>
					<?php } ?>
				</div>
			</div>
			<div class="clear"></div>
		<# }); #>
	<# } #>
</script>

<div class="fmwp-forum-head" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>">
	<span class="fmwp-forum-info">
		<span class="fmwp-forum-avatar">
			<?php the_post_thumbnail( 'thumbnail' ) ?>
		</span>
		<span class="fmwp-forum-data">
			<span class="fmwp-forum-data-line">
				<h3><?php echo $forum->post_title ?></h3>
				<?php if ( FMWP()->options()->get( 'forum_categories' ) ) {
					$forum_categories = FMWP()->forum()->get_categories( $forum->ID );
					if ( count( $forum_categories ) ) { ?>
						<span class="fmwp-forum-categories">
							<?php foreach ( $forum_categories as $category ) { ?>
								<span class="fmwp-forum-category">
									<a href="<?php echo esc_attr( get_term_link( $category->term_id, 'fmwp_forum_category' ) ) ?>">
										<?php echo $category->name ?>
									</a>
								</span>
							<?php } ?>
						</span>
					<?php }
				} ?>
			</span>
			<span class="fmwp-forum-data-line fmwp-forum-content"><?php the_content() ?></span>
		</span>
	</span>

	<span class="fmwp-forum-nav-bar">
		<?php if ( is_user_logged_in() ) { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>">
				<?php _e( 'Create a new topic', 'forumwp' ) ?>
			</a>
		<?php } else { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
				<?php _e( 'Login to create', 'forumwp' ) ?>
			</a>
		<?php } ?>
		<span class="fmwp-forum-search-bar">
			<label>
				<input type="text" value="" class="fmwp-forum-search-line" />
				<a href="javascript:void(0);" class="fmwp-button fmwp-search-topic" title="<?php esc_attr_e( 'Search in Forum', 'forumwp' ) ?>">
					<?php _e( 'Search', 'forumwp' ) ?>
				</a>
			</label>
		</span>
		<span class="fmwp-forum-sort-wrapper">
			<label>
				<select class="fmwp-forum-sort">
					<option value="date_asc" <?php selected( $fmwp_forum_args['order'], 'date_asc' ) ?>><?php _e( 'Oldest to Newest', 'forumwp' ) ?></option>
					<option value="date_desc" <?php selected( $fmwp_forum_args['order'], 'date_desc' ) ?>><?php _e( 'Newest to Oldest', 'forumwp' ) ?></option>
				</select>
			</label>
		</span>
		<?php if ( FMWP()->is_feature_enabled( 'subscriptions' ) ) { ?>
			<span class="fmwp-forum-subscribe <?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { ?>fmwp-forum-subscribed<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>" title="<?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bell"></i>
				<i class="far fmwp-fa-bell-slash"></i>
			</span>
		<?php } ?>
	</span>
</div>

<div class="fmwp-forum-content">
	<div class="fmwp-topics-wrapper" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>"
	     data-order="<?php echo esc_attr( $fmwp_forum_args['order'] ) ?>">
	</div>
</div>

<div class="fmwp-forum-footer">
	<?php if ( is_user_logged_in() ) { ?>
		<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>">
			<?php _e( 'Create a new topic', 'forumwp' ) ?>
		</a>
	<?php } else { ?>
		<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
			<?php _e( 'Login to create', 'forumwp' ) ?>
		</a>
	<?php } ?>
</div>

<div class="clear"></div>

<?php
wp_reset_postdata();