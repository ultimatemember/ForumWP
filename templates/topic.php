<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
} ?>

<script type="text/html" id="tmpl-fmwp-replies-list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-reply-row <# if ( reply.is_trashed ) { #>fmwp-reply-trashed<# } #> <# if ( reply.is_reported ) { #>fmwp-reply-reported<# } #>"
			     data-reply_id="{{{reply.reply_id}}}"
			     data-editable="<# if ( reply.can_edit ) { #>1<# } #>"
			     data-is_author="<# if ( reply.is_author ) { #>1<# } #>"
			     data-unreport="<# if ( reply.can_unreport ) { #>1<# } #>"
			     data-reported="<# if ( reply.is_reported_ms ) { #>1<# } #>"
			     data-trashed="<# if ( reply.is_trashed ) { #>1<# } #>">
				<div class="fmwp-reply-base">
					<div class="fmwp-reply-avatar">
						<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>" data-fmwp_tooltip="{{reply.author_card}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
							{{{reply.author_avatar}}}
						</a>
					</div>
					<div class="fmwp-reply-data">
						<div class="fmwp-reply-top">
							<span class="fmwp-reply-head">
								<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
									{{{reply.author}}}
								</a>
								<# if ( reply.author_tags.length ) { #>
									<span class="fmwp-reply-author-tags-wrapper">
										<# _.each( reply.author_tags, function( tag, key, list ) { #>
											<span class="fmwp-reply-tag <# if ( typeof tag.class !== 'undefined' ) { #>{{{tag.class}}}<# } #>">
												{{{tag.title}}}
											</span>
										<# }); #>
									</span>
								<# } #>
								<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
								<span class="fmwp-reply-tags-wrapper">
									<?php foreach ( FMWP()->reply()->status_tags() as $class => $label ) { ?>
										<span class="fmwp-reply-tag fmwp-reply-tag-<?php echo esc_attr( $class ) ?>">
											<?php echo $label ?>
										</span>
									<?php } ?>
								</span>
							</span>
							<span class="fmwp-reply-top-actions">
								<?php if ( is_user_logged_in() ) { ?>
									<# if ( Object.keys( reply.dropdown_actions ).length > 0 ) { #>
										<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
											<i class="fas fmwp-fa-angle-down"></i>
											<div class="fmwp-dropdown" data-element=".fmwp-reply-top-actions-dropdown" data-trigger="click">
												<ul>
													<# _.each( reply.dropdown_actions, function( title, key, list ) { #>
														<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
													<# }); #>
												</ul>
											</div>
										</span>
									<# } #>
								<?php } ?>
							</span>
						</div>
						<div class="fmwp-reply-content">
							{{{reply.content}}}
						</div>
						<div class="fmwp-reply-bottom">
							<div class="fmwp-reply-left-panel">
								<# if ( reply.has_children ) { #>
									<# if ( reply.answers.length > 0 ) { #>
										<span class="fmwp-reply-avatars">
											<a href="javascript:void(0);" title="<?php esc_attr_e( 'Show all replies', 'forumwp' ) ?>" class="fmwp-show-child-replies">
												<span class="fmwp-replies-count">{{{reply.total_replies}}}</span>
												<# if ( reply.total_replies == 1 ) { #>
													 <?php _e( 'reply', 'forumwp' ) ?>
												<# } else { #>
													 <?php _e( 'replies', 'forumwp' ) ?>
												<# } #>
											</a>&nbsp;&nbsp;
											<# _.each( reply.answers, function( user, key, list ) { #>
												{{{user.avatar}}}
											<# }); #>
											<# if ( reply.more_answers ) { #>
												<span class="fmwp-reply-more-answers">
													<i class="fas fmwp-fa-ellipsis-h"></i>
												</span>
											<# } #>
										</span>
									<# } #>
								<# } #>
							</div>
							<div class="fmwp-reply-right-panel">
								<# if ( ! reply.is_locked ) { #>
									<span class="fmwp-write-reply fmwp-tip-n <?php echo $unlogged_class ?>"
									      title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>"
									      data-reply_id="{{{reply.reply_id}}}"
									      data-mention="{{{reply.mention}}}"
									      data-fmwp_popup_title="<?php esc_attr_e( 'Login to reply to this topic', 'forumwp' ) ?>">
										<i class="fas fmwp-fa-reply"></i>
									</span>
								<# } #>
								<?php if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
									<span class="fmwp-reply-likes-wrapper">
										<span class="fmwp-reply-likes-counter">{{{reply.likes}}}</span>
										<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
										      title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
										      data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this reply', 'forumwp' ) ?>">
											<i class="fas fmwp-fa-heart"></i>
											<i class="far fmwp-fa-heart"></i>
										</span>
									</span>
								<?php }

								if ( FMWP()->is_feature_enabled( 'bookmarks' ) ) { ?>
									<span class="fmwp-reply-bookmark <# if ( reply.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
									      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
									      data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this reply', 'forumwp' ) ?>">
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
		<# }); #>
	<# } #>
</script>


<script type="text/html" id="tmpl-fmwp-subreplies-list">
	<# if ( data.has_children ) { #>
		<# if ( data.answers.length > 0 ) { #>
			<span class="fmwp-reply-avatars">
				<a href="javascript:void(0);" title="<?php esc_attr_e( 'Show all replies', 'forumwp' ) ?>" class="fmwp-show-child-replies fmwp-replies-loaded">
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
</script>


<script type="text/html" id="tmpl-fmwp-child-replies">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-reply-row fmwp-child-reply <# if ( reply.is_trashed ) { #>fmwp-reply-trashed<# } #> <# if ( reply.is_reported ) { #>fmwp-reply-reported<# } #>"
			     data-reply_id="{{{reply.reply_id}}}"
			     data-editable="<# if ( reply.can_edit ) { #>1<# } #>"
			     data-is_author="<# if ( reply.is_author ) { #>1<# } #>"
			     data-unreport="<# if ( reply.can_unreport ) { #>1<# } #>"
			     data-reported="<# if ( reply.is_reported_ms ) { #>1<# } #>"
			     data-trashed="<# if ( reply.is_trashed ) { #>1<# } #>">
				<div class="fmwp-reply-child-connect"></div>
				<div class="fmwp-reply-base">
					<div class="fmwp-reply-avatar">
						<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>" data-fmwp_tooltip="{{reply.author_card}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
							{{{reply.author_avatar}}}
						</a>
					</div>
					<div class="fmwp-reply-data">
						<div class="fmwp-reply-top">
							<span class="fmwp-reply-head">
								<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
									{{{reply.author}}}
								</a>
								<# if ( reply.author_tags.length ) { #>
									<span class="fmwp-reply-author-tags-wrapper">
										<# _.each( reply.author_tags, function( tag, key, list ) { #>
											<span class="fmwp-reply-tag <# if ( typeof tag.class !== 'undefined' ) { #>{{{tag.class}}}<# } #>">
												{{{tag.title}}}
											</span>
										<# }); #>
									</span>
								<# } #>
								<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
								<span class="fmwp-reply-tags-wrapper">
									<?php foreach ( FMWP()->reply()->status_tags() as $class => $label ) { ?>
										<span class="fmwp-reply-tag fmwp-reply-tag-<?php echo esc_attr( $class ) ?>">
											<?php echo $label ?>
										</span>
									<?php } ?>
								</span>
							</span>
							<span class="fmwp-reply-top-actions">
								<?php if ( is_user_logged_in() ) { ?>
									<# if ( Object.keys( reply.dropdown_actions ).length > 0 ) { #>
										<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
											<i class="fas fmwp-fa-angle-down"></i>
											<div class="fmwp-dropdown" data-element=".fmwp-reply-top-actions-dropdown" data-trigger="click">
												<ul>
													<# _.each( reply.dropdown_actions, function( title, key, list ) { #>
														<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
													<# }); #>
												</ul>
											</div>
										</span>
									<# } #>
								<?php } ?>
							</span>
						</div>
						<div class="fmwp-reply-content">
							{{{reply.content}}}
						</div>
						<div class="fmwp-reply-bottom">
							<div class="fmwp-reply-left-panel">
								<# if ( reply.has_children ) { #>
									<# if ( reply.answers.length > 0 ) { #>
										<span class="fmwp-reply-avatars">
											<a href="javascript:void(0);" title="<?php esc_attr_e( 'Show all replies', 'forumwp' ) ?>" class="fmwp-show-child-replies">
												<span class="fmwp-replies-count">{{{reply.total_replies}}}</span>
												<# if ( reply.total_replies == 1 ) { #>
													 <?php _e( 'reply', 'forumwp' ) ?>
												<# } else { #>
													 <?php _e( 'replies', 'forumwp' ) ?>
												<# } #>
											</a>&nbsp;&nbsp;
											<# _.each( reply.answers, function( user, key, list ) { #>
												{{{user.avatar}}}
											<# }); #>
											<# if ( reply.more_answers ) { #>
												<span class="fmwp-reply-more-answers">
													<i class="fas fmwp-fa-ellipsis-h"></i>
												</span>
											<# } #>
										</span>
									<# } #>
								<# } #>
							</div>
							<div class="fmwp-reply-right-panel">
								<# if ( ! reply.is_locked ) { #>
									<span class="fmwp-write-reply fmwp-tip-n <?php echo $unlogged_class ?>"
									      title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>"
									      data-reply_id="{{{reply.reply_id}}}" data-mention="{{{reply.mention}}}"
									      data-fmwp_popup_title="<?php esc_attr_e( 'Login to reply to this topic', 'forumwp' ) ?>">
										<i class="fas fmwp-fa-reply"></i>
									</span>
								<# } #>

								<?php if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
									<span class="fmwp-reply-likes-wrapper">
										<span class="fmwp-reply-likes-counter">{{{reply.likes}}}</span>
										<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
										      title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
										      data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this reply', 'forumwp' ) ?>">
											<i class="fas fmwp-fa-heart"></i>
											<i class="far fmwp-fa-heart"></i>
										</span>
									</span>
								<?php }

								if ( FMWP()->is_feature_enabled( 'bookmarks' ) ) { ?>
									<span class="fmwp-reply-bookmark <# if ( reply.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
									      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
									      data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this reply', 'forumwp' ) ?>">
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
		<# }); #>
	<# } #>
</script>


<script type="text/html" id="tmpl-fmwp-subsub-reply">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-reply-row fmwp-child-reply <# if ( reply.is_trashed ) { #>fmwp-reply-trashed<# } #> <# if ( reply.is_reported ) { #>fmwp-reply-reported<# } #>"
			     data-reply_id="{{{reply.reply_id}}}"
			     data-editable="<# if ( reply.can_edit ) { #>1<# } #>"
			     data-is_author="<# if ( reply.is_author ) { #>1<# } #>"
			     data-unreport="<# if ( reply.can_unreport ) { #>1<# } #>"
			     data-reported="<# if ( reply.is_reported_ms ) { #>1<# } #>"
			     data-trashed="<# if ( reply.is_trashed ) { #>1<# } #>">
				<div class="fmwp-reply-base">
					<div class="fmwp-reply-avatar">
						<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>" data-fmwp_tooltip="{{reply.author_card}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
							{{{reply.author_avatar}}}
						</a>
					</div>
					<div class="fmwp-reply-data">
						<div class="fmwp-reply-top">
							<span class="fmwp-reply-head">
								<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
									{{{reply.author}}}
								</a>
								<# if ( reply.author_tags.length ) { #>
									<span class="fmwp-reply-author-tags-wrapper">
										<# _.each( reply.author_tags, function( tag, key, list ) { #>
											<span class="fmwp-reply-tag <# if ( typeof tag.class !== 'undefined' ) { #>{{{tag.class}}}<# } #>">
												{{{tag.title}}}
											</span>
										<# }); #>
									</span>
								<# } #>
								<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
								<span class="fmwp-reply-tags-wrapper">
									<?php foreach ( FMWP()->reply()->status_tags() as $class => $label ) { ?>
										<span class="fmwp-reply-tag fmwp-reply-tag-<?php echo esc_attr( $class ) ?>">
											<?php echo $label ?>
										</span>
									<?php } ?>
								</span>
							</span>
							<span class="fmwp-reply-top-actions">
								<?php if ( is_user_logged_in() ) { ?>
									<# if ( Object.keys( reply.dropdown_actions ).length > 0 ) { #>
										<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
											<i class="fas fmwp-fa-angle-down"></i>
											<div class="fmwp-dropdown" data-element=".fmwp-reply-top-actions-dropdown" data-trigger="click">
												<ul>
													<# _.each( reply.dropdown_actions, function( title, key, list ) { #>
														<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
													<# }); #>
												</ul>
											</div>
										</span>
									<# } #>
								<?php } ?>
							</span>
						</div>
						<div class="fmwp-reply-content">
							{{{reply.content}}}
						</div>
						<div class="fmwp-reply-bottom">
							<div class="fmwp-reply-left-panel"></div>
							<div class="fmwp-reply-right-panel">
								<?php if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
									<span class="fmwp-reply-likes-wrapper">
										<span class="fmwp-reply-likes-counter">{{{reply.likes}}}</span>
										<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
										      title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
										      data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this reply', 'forumwp' ) ?>">
											<i class="fas fmwp-fa-heart"></i>
											<i class="far fmwp-fa-heart"></i>
										</span>
									</span>
								<?php }

								if ( FMWP()->is_feature_enabled( 'bookmarks' ) ) { ?>
									<span class="fmwp-reply-bookmark <# if ( reply.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
									      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
									      data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this reply', 'forumwp' ) ?>">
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
				<div class="clear"></div>
			</div>
		<# }); #>
	<# } #>
</script>


<!--<div class="fmwp-breadcrubms"></div>-->
<?php $forum_id = FMWP()->topic()->get_forum_id( $fmwp_topic_args['id'] );
$forum = get_post( $forum_id );
$topic = get_post( $fmwp_topic_args['id'] );

$forum_link = get_permalink( $forum_id );

$author = get_userdata( $topic->post_author );
$author_link = FMWP()->user()->get_profile_link( $topic->post_author );

$likes = FMWP()->topic()->get_likes( $fmwp_topic_args['id'] );
$likes_count = count( $likes );

setup_postdata( $fmwp_topic_args['id'] ); ?>

<div class="fmwp-topic-head">
	<?php if ( ! FMWP()->is_topic_page() ) { ?>
		<h3><?php echo $topic->post_title ?></h3>
	<?php } ?>
	<span class="fmwp-topic-info">
		<a href="<?php echo esc_attr( $forum_link ) ?>" title="<?php echo esc_attr( $forum->post_title ) ?>" class="fmwp-topic-forum-link">
			<?php echo $forum->post_title ?>
		</a>
		<span class="fmwp-topic-stats">
			<?php $replies = FMWP()->topic()->get_statistics( $fmwp_topic_args['id'], 'replies' );
			printf( _n( '<span id="fmwp-replies-total">%s</span> reply', '<span id="fmwp-replies-total">%s</span> replies', $replies, 'forumwp' ), $replies ); ?>
		</span>
		<?php if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
			<span class="fmwp-topic-stats">
				<?php $likes = FMWP()->topic()->get_statistics( $fmwp_topic_args['id'], 'likes' );
				printf( _n( '<span id="fmwp-likes-total">%s</span> like', '<span id="fmwp-likes-total">%s</span> likes', $likes, 'forumwp' ), $likes ); ?>
			</span>
		<?php } ?>
		<span class="fmwp-topic-stats">
			<?php $views = FMWP()->topic()->get_statistics( $fmwp_topic_args['id'], 'views' );
			printf( _n( '<span id="fmwp-views-total">%s</span> view', '<span id="fmwp-views-total">%s</span> views', $views, 'forumwp' ), $views ); ?>
		</span>
	</span>

	<?php if ( FMWP()->options()->get('topic_tags') ) {
		$topic_tags = FMWP()->topic()->get_tags( $topic->ID );
		if ( count( $topic_tags ) ) { ?>
			<span class="fmwp-topic-tags">
				<?php foreach ( $topic_tags as $tag ) { ?>
					<span class="fmwp-topic-tag">
						<a href="<?php echo esc_attr( get_term_link( $tag->term_id, 'fmwp_topic_tag' ) ) ?>">
							<?php echo $tag->name ?>
						</a>
					</span>
				<?php } ?>
			</span>
		<?php }
	} ?>
</div>

<?php $status_classes = '';
if ( FMWP()->topic()->is_locked( $fmwp_topic_args['id'] ) ) {
	$status_classes .= ' fmwp-topic-locked';
}

if ( FMWP()->topic()->is_pinned( $fmwp_topic_args['id'] ) ) {
	$status_classes .= ' fmwp-topic-pinned';
}

if ( FMWP()->topic()->is_announcement( $fmwp_topic_args['id'] ) ) {
	$status_classes .= ' fmwp-topic-announcement';
}

$data_reported = 0;
if ( is_user_logged_in() ) {
	if ( FMWP()->reports()->is_reported_by_user( $fmwp_topic_args['id'], get_current_user_id() ) ) {
		$status_classes .= ' fmwp-topic-reported';
		$data_reported = 1;
	} elseif ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
		if ( FMWP()->reports()->is_reported( $fmwp_topic_args['id'] ) ) {
			$status_classes .= ' fmwp-topic-reported';
		}
	}
}

//Topic dropdown actions
$topic_dropdown_items = FMWP()->topic()->actions_list( $topic );
foreach ( $topic_dropdown_items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}

/*$topic_dropdown_items = array();
if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
	if ( $topic->post_status != 'trash' ) {
		$topic_dropdown_items = array_merge( $topic_dropdown_items, array(
			'<a href="javascript:void(0);" class="fmwp-edit-topic">' . __( 'Edit Topic', 'forumwp' ) . '</a>',
		) );
	}
} elseif ( $topic->post_author == get_current_user_id() ) {
	if ( $topic->post_status != 'trash' && $topic->post_status != 'fmwp_locked' ) {
		$topic_dropdown_items = array_merge( $topic_dropdown_items, array(
			'<a href="javascript:void(0);" class="fmwp-edit-topic">' . __( 'Edit Topic', 'forumwp' ) . '</a>',
		) );
	}
}

if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
	$topic_dropdown_items = array_merge( $topic_dropdown_items, array(
		'<a href="javascript:void(0);" class="fmwp-pin-topic">' . __( 'Pin Topic', 'forumwp' ) . '</a>',
		'<a href="javascript:void(0);" class="fmwp-unpin-topic">' . __( 'Unpin Topic', 'forumwp' ) . '</a>',
		'<a href="javascript:void(0);" class="fmwp-lock-topic">' . __( 'Lock Topic', 'forumwp' ) . '</a>',
		'<a href="javascript:void(0);" class="fmwp-unlock-topic">' . __( 'Unlock Topic', 'forumwp' ) . '</a>',
	) );
}

if ( get_current_user_id() != $topic->post_author ) {
	$topic_dropdown_items = array_merge( $topic_dropdown_items, array(
		'<a href="javascript:void(0);" class="fmwp-report-topic">' . __( 'Report Topic', 'forumwp' ) . '</a>',
	) );

	if ( FMWP()->user()->can_unreport( get_current_user_id(), $topic->ID ) ) {
		$topic_dropdown_items = array_merge( $topic_dropdown_items, array(
			'<a href="javascript:void(0);" class="fmwp-unreport-topic">' . __( 'Un-report Topic', 'forumwp' ) . '</a>',
		) );
	}
}

if ( current_user_can( 'administrator' ) || current_user_can( 'fmwp_moderator' ) ) {
	$topic_dropdown_items = array_merge( $topic_dropdown_items, array(
		'<a href="javascript:void(0);" class="fmwp-trash-topic">' . __( 'Move to Trash', 'forumwp' ) . '</a>',
		'<a href="javascript:void(0);" class="fmwp-restore-topic">' . __( 'Restore Topic', 'forumwp' ) . '</a>',
		'<a href="javascript:void(0);" class="fmwp-remove-topic">' . __( 'Remove Topic', 'forumwp' ) . '</a>',
	) );

	if ( get_current_user_id() != $topic->post_author ) {
		$topic_dropdown_items[] = '<a href="javascript:void(0);" class="fmwp-mark-spam-topic">' . __( 'Mark as spam', 'forumwp' ) . '</a>';
	}
}*/ ?>

<div class="fmwp-topic-content">
	<div class="fmwp-topic-base <?php echo esc_attr( $status_classes ) ?>"
	     data-topic_id="<?php echo esc_attr( $fmwp_topic_args['id'] ) ?>"
	     data-unreport="<?php echo ( FMWP()->user()->can_unreport( get_current_user_id(), $fmwp_topic_args['id'] ) ) ? 1 : 0 ?>"
	     data-reported="<?php echo esc_attr( $data_reported ) ?>"
	     data-trashed="<?php echo ( FMWP()->topic()->is_trashed( $fmwp_topic_args['id'] ) ) ? 1 : 0 ?>"
	     data-locked="<?php echo ( FMWP()->topic()->is_locked( $fmwp_topic_args['id'] ) ) ? 1 : 0 ?>"
	     data-pinned="<?php echo ( FMWP()->topic()->is_pinned( $fmwp_topic_args['id'] ) ) ? 1 : 0 ?>">
		<div class="fmwp-topic-base-header">
			<div class="fmwp-topic-avatar">
				<a href="<?php echo FMWP()->user()->get_profile_link( $topic->post_author ) ?>" data-fmwp_tooltip="<?php echo esc_attr( FMWP()->user()->generate_card( $topic->post_author ) ) ?>" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
					<?php echo FMWP()->user()->get_avatar( $topic->post_author, 'inline', 60 ) ?>
				</a>
			</div>
			<div class="fmwp-topic-data">
				<div class="fmwp-topic-data-top">
					<span class="fmwp-topic-data-head">
						<span class="fmwp-topic-status-marker fmwp-topic-locked-marker fmwp-tip-n" title="<?php esc_attr_e( 'Locked Topic', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-lock"></i>
						</span>
						<span class="fmwp-topic-status-marker fmwp-topic-pinned-marker fmwp-tip-n" title="<?php esc_attr_e( 'Pinned Topic', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-thumbtack"></i>
						</span>
						<span class="fmwp-topic-status-marker fmwp-topic-announcement-marker fmwp-tip-n" title="<?php esc_attr_e( 'Announcement Topic', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-bullhorn"></i>
						</span>

						<a href="<?php echo esc_attr( $author_link ) ?>" title="<?php printf( esc_attr( '%s Profile', 'forumwp' ), FMWP()->user()->display_name( $author ) ) ?>">
							<?php echo FMWP()->user()->display_name( $author ) ?>
						</a>

						<?php $topic_author_tags = FMWP()->topic()->get_author_tags( $topic );
						if ( count( $topic_author_tags ) ) { ?>
							<span class="fmwp-topic-author-tags-wrapper">
								<?php foreach ( $topic_author_tags as $tag ) { ?>
									<span class="fmwp-topic-tag <?php echo ! empty( $tag['class'] ) ? esc_attr( $tag['class'] ) : '' ?>">
										<?php echo $tag['title'] ?>
									</span>
								<?php } ?>
							</span>
						<?php } ?>

						<span class="fmwp-topic-subdata">
							<?php printf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $topic->post_date ) ) ) ?>
						</span>
						<span class="fmwp-topic-tags-wrapper"></span>
					</span>
					<span class="fmwp-topic-top-actions">
						<?php if ( is_user_logged_in() && count( $topic_dropdown_items ) > 0 ) { ?>
							<span class="fmwp-topic-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
							</span>
						<?php } ?>
					</span>
				</div>
				<div class="fmwp-topic-data-content">
					<?php the_content() ?>
				</div>
			</div>
		</div>
		<div class="fmwp-topic-base-footer">
			<div class="fmwp-topic-left-panel">
				<?php if ( $topic->post_status != 'fmwp_locked' ) {

					if ( is_user_logged_in() ) { ?>
						<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-write-reply" title="<?php esc_attr_e( 'Write a reply', 'forumwp' ) ?>">
							<?php _e( 'Write a reply', 'forumwp' ) ?>
						</a>
					<?php } else { ?>
						<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>"
						   title="<?php esc_attr_e( 'Login to reply', 'forumwp' ) ?>"
						   data-fmwp_popup_title="<?php esc_attr_e( 'Login to reply to this topic', 'forumwp' ) ?>">
							<?php _e( 'Login to reply', 'forumwp' ) ?>
						</a>
					<?php }

				} else {

					 _e( 'This topic is closed to new replies', 'forumwp' );

				} ?>
			</div>
			<div class="fmwp-topic-right-panel">
				<!--<span class="fmwp-topic-share fmwp-tip-n" title="<?php /*esc_attr_e( 'Share', 'forumwp' ) */?>">
					<i class="fas fmwp-fa-share-alt"></i>
				</span>-->
				<?php if ( FMWP()->is_feature_enabled( 'bookmarks' ) ) { ?>
					<span class="fmwp-topic-action fmwp-topic-bookmark <?php if ( FMWP()->topic()->in_bookmarks( $fmwp_topic_args['id'], get_current_user_id() ) ) { ?>fmwp-topic-bookmarked<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>"
					      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
					      data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this topic', 'forumwp' ) ?>">
						<i class="far fmwp-fa-bookmark"></i>
						<i class="fas fmwp-fa-bookmark"></i>
					</span>
				<?php }

				if ( FMWP()->is_feature_enabled( 'subscriptions' ) ) { ?>
					<span class="fmwp-topic-action fmwp-topic-subscribe <?php if ( FMWP()->topic()->is_subscribed( $fmwp_topic_args['id'], get_current_user_id() ) ) { ?>fmwp-topic-subscribed<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>"
					      title="<?php if ( FMWP()->topic()->is_subscribed( $fmwp_topic_args['id'], get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>"
					      data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>"
					      data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>"
					      data-fmwp_popup_title="<?php esc_attr_e( 'Login to subscribe this topic', 'forumwp' ) ?>">
						<i class="far fmwp-fa-bell"></i>
						<i class="far fmwp-fa-bell-slash"></i>
					</span>
				<?php }

				if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
					<span class="fmwp-topic-action fmwp-topic-likes-wrapper">
						<span class="fmwp-topic-likes-counter"><?php echo $likes_count ?></span>
						<span class="fmwp-topic-like <?php if ( FMWP()->topic()->is_liked( $fmwp_topic_args['id'], get_current_user_id() ) ) { ?>fmwp-topic-liked<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>"
						      title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
						      data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this topic', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-heart"></i>
							<i class="far fmwp-fa-heart"></i>
						</span>
					</span>
				<?php } ?>
				<span>
					<label>
						<?php _e( 'Sort:', 'forumwp' ) ?>
						<select class="fmwp-topic-sort">
							<option value="date_asc" <?php selected( $fmwp_topic_args['order'], 'date_asc' ) ?>><?php _e( 'Oldest to Newest', 'forumwp' ) ?></option>
							<option value="date_desc" <?php selected( $fmwp_topic_args['order'], 'date_desc' ) ?>><?php _e( 'Newest to Oldest', 'forumwp' ) ?></option>
							<option value="likes_desc" <?php selected( $fmwp_topic_args['order'], 'likes_desc' ) ?>><?php _e( 'Most Likes', 'forumwp' ) ?></option>
						</select>
					</label>
				</span>
			</div>
		</div>
	</div>

	<div class="clear"></div>
	<div class="fmwp-topic-wrapper" data-fmwp_topic_id="<?php echo esc_attr( $fmwp_topic_args['id'] ) ?>"
	     data-order="<?php echo esc_attr( $fmwp_topic_args['order'] ) ?>">
	</div>
</div>
<div class="fmwp-topic-footer">
	<?php if ( $topic->post_status != 'fmwp_locked' ) {
		if ( is_user_logged_in() ) { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-write-reply" title="<?php esc_attr_e( 'Write a reply', 'forumwp' ) ?>">
				<?php _e( 'Write a reply', 'forumwp' ) ?>
			</a>
		<?php } else { ?>
			<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to reply', 'forumwp' ) ?>">
				<?php _e( 'Login to reply', 'forumwp' ) ?>
			</a>
		<?php }
	} ?>
</div>

<div class="clear"></div>

<?php //Topic dropdown actions
FMWP()->shortcodes()->dropdown_menu( '.fmwp-topic-top-actions-dropdown', 'click', $topic_dropdown_items );

//Reply dropdown actions
$items = FMWP()->reply()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-reply-top-actions-dropdown', 'click', $items );

wp_reset_postdata();