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

				<div class="fmwp-topic-row-lines">
					<div class="fmwp-topic-row-line fmwp-topic-primary-data">
						<div class="fmwp-topic-avatar" data-fmwp_tooltip="{{topic.avatar_tooltip}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
							{{{topic.author_avatar}}}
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
								<h3><a href="{{{topic.permalink}}}">{{{topic.title}}}</a></h3>
							</div>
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
					</div>
					<div class="fmwp-topic-row-line fmwp-topic-statistics-data">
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
					</div>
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

<?php $featured = get_the_post_thumbnail( $forum_id, 'thumbnail' );

$icon = false;
$icon_color = false;
$icon_bgcolor = false;
if ( empty( $featured ) ) {
	$icon = get_post_meta( $forum_id, 'fmwp_icon', true );
	if ( ! empty( $icon ) ) {
		$icon_bgcolor = get_post_meta( $forum_id, 'fmwp_icon_bgcolor', true );
		$icon_bgcolor = empty( $icon_bgcolor ) ? '#000' : $icon_bgcolor;

		$icon_color = get_post_meta( $forum_id, 'fmwp_icon_color', true );
		$icon_color = empty( $icon_color ) ? '#fff' : $icon_color;
	}
} ?>

<div class="fmwp fmwp-forum-wrapper">
	<div class="fmwp-forum-head" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>">
		<?php if ( ! FMWP()->is_forum_page() ) { ?>
			<span class="fmwp-forum-info">
				<?php if ( ! empty( $featured ) ) { ?>
					<span class="fmwp-forum-avatar">
						<?php echo $featured; ?>
					</span>
				<?php } elseif ( ! empty( $icon ) ) { ?>
                    <div class="fmwp-forum-avatar fmwp-forum-icon" style="color: <?php echo esc_attr( $icon_color ) ?>; background-color: <?php echo esc_attr( $icon_bgcolor ) ?>;">
                        <i class="fas fmwp-fa-<?php echo esc_attr( $icon ) ?>"></i>
                    </div>
				<?php } ?>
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
		<?php } ?>
		<span class="fmwp-forum-nav-bar">
			<span class="fmwp-forum-nav-line">
                <?php if ( is_user_logged_in() ) { ?>
                    <a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>">
                        <?php _e( 'New topic', 'forumwp' ) ?>
                    </a>
                <?php } else { ?>
                    <a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
                        <?php _e( 'Login to create', 'forumwp' ) ?>
                    </a>
                <?php } ?>
            </span>
            <span class="fmwp-forum-nav-line">
                <span class="fmwp-forum-search-bar">
                    <label>
                        <input type="text" value="" class="fmwp-forum-search-line" placeholder="<?php esc_attr_e( 'Search forum topics', 'forumwp' ) ?>" />
                    </label>
                    <a href="javascript:void(0);" class="fmwp-button fmwp-search-topic" title="<?php esc_attr_e( 'Search in Forum', 'forumwp' ) ?>">
                        <?php _e( 'Search', 'forumwp' ) ?>
                    </a>
                </span>
			</span>
            <span class="fmwp-forum-nav-line">
                <span class="fmwp-forum-sort-wrapper">
                    <label>
                        <?php _e( 'Sort:', 'forumwp' ) ?>
                        <select class="fmwp-forum-sort">
                            <option value="date_asc" <?php selected( $fmwp_forum_args['order'], 'date_asc' ) ?>><?php _e( 'Oldest to Newest', 'forumwp' ) ?></option>
                            <option value="date_desc" <?php selected( $fmwp_forum_args['order'], 'date_desc' ) ?>><?php _e( 'Newest to Oldest', 'forumwp' ) ?></option>
                            <option value="update_desc" <?php selected( $fmwp_forum_args['order'], 'update_desc' ) ?>><?php _e( 'Recently updated', 'forumwp' ) ?></option>
                            <option value="views_desc" <?php selected( $fmwp_forum_args['order'], 'views_desc' ) ?>><?php _e( 'Most views', 'forumwp' ) ?></option>
                            <option value="replies_desc" <?php selected( $fmwp_forum_args['order'], 'replies_desc' ) ?>><?php _e( 'Most replies', 'forumwp' ) ?></option>
                            <option value="likes_desc" <?php selected( $fmwp_forum_args['order'], 'likes_desc' ) ?>><?php _e( 'Most likes', 'forumwp' ) ?></option>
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
				<?php _e( 'New topic', 'forumwp' ) ?>
			</a>
		<?php } else { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
				<?php _e( 'Login to create', 'forumwp' ) ?>
			</a>
		<?php } ?>
	</div>
</div>

<div class="clear"></div>

<?php
//Topics dropdown actions
$items = FMWP()->topic()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-topic-actions-dropdown', 'click', $items );

wp_reset_postdata();