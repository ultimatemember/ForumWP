<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<script type="text/html" id="tmpl-fmwp-replies-list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-reply-row" data-reply_id="{{{reply.reply_id}}}" data-flagged="<# if ( reply.is_flagged ) { #>1<# } #>" data-trashed="<# if ( reply.is_trashed ) { #>1<# } #>">
				<div class="fmwp-reply-base">
					<div class="fmwp-reply-avatar">{{{reply.author_avatar}}}</div>
					<div class="fmwp-reply-data">
						<div class="fmwp-reply-top">
							<span class="fmwp-reply-head">
								<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
									{{{reply.author}}}
								</a>
								<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
							</span>
							<span class="fmwp-reply-top-actions">
								<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-angle-down"></i>
								</span>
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
												<span class="fmwp-replies-count">{{{reply.total_replies}}}</span> <?php _e( 'replies', 'forumwp' ) ?>
											</a>&nbsp;&nbsp;
											<# _.each( reply.answers, function( user, key, list ) { #>
												{{{user.avatar}}}
											<# }); #>
											<# if ( reply.more_answers ) { #>
												<span class="fmwp-reply-more-answers">...</span>
											<# } #>
										</span>
									<# } #>
								<# } #>
							</div>
							<div class="fmwp-reply-right-panel">
								<?php if ( is_user_logged_in() ) { ?>
									<span class="fmwp-write-reply fmwp-tip-n" title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>" data-reply_id="{{{reply.reply_id}}}" data-mention="{{{reply.mention}}}">
										<i class="fas fmwp-fa-reply"></i>
									</span>
								<?php } ?>
								<span class="fmwp-reply-likes-wrapper">
									<span class="fmwp-reply-likes-counter">{{{reply.likes}}}</span>
									<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
										<i class="fas fmwp-fa-heart"></i>
										<i class="far fmwp-fa-heart"></i>
									</span>
								</span>
								<span class="fmwp-reply-bookmark <# if ( reply.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
									<i class="far fmwp-fa-bookmark"></i>
									<i class="fas fmwp-fa-bookmark"></i>
								</span>
								<!--<span class="fmwp-reply-flag <# if ( reply.is_flagged ) { #>fmwp-reply-flagged<# } #> fmwp-tip-n" title="<?php /*esc_attr_e( 'Flag', 'forumwp' ) */?>">
									<i class="far fmwp-fa-flag"></i>
									<i class="fas fmwp-fa-flag"></i>
								</span>-->
								<span class="fmwp-reply-share fmwp-tip-n" title="<?php esc_attr_e( 'Share', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-share-alt"></i>
								</span>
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


<script type="text/html" id="tmpl-fmwp-child-replies">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
			<div class="fmwp-reply-row fmwp-child-reply" data-reply_id="{{{reply.reply_id}}}" data-flagged="<# if ( reply.is_flagged ) { #>1<# } #>" data-trashed="<# if ( reply.is_trashed ) { #>1<# } #>">
				<div class="fmwp-reply-child-connect"></div>
				<div class="fmwp-reply-base">
					<div class="fmwp-reply-avatar">{{{reply.author_avatar}}}</div>
					<div class="fmwp-reply-data">
						<div class="fmwp-reply-top">
							<span class="fmwp-reply-head">
								<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
									{{{reply.author}}}
								</a>
								<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
							</span>
							<span class="fmwp-reply-top-actions">
								<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-angle-down"></i>
								</span>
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
												<span class="fmwp-replies-count">{{{reply.total_replies}}}</span> <?php _e( 'replies', 'forumwp' ) ?>
											</a>&nbsp;&nbsp;
											<# _.each( reply.answers, function( user, key, list ) { #>
												{{{user.avatar}}}
											<# }); #>
											<# if ( reply.more_answers ) { #>
												<span class="fmwp-reply-more-answers">...</span>
											<# } #>
										</span>
									<# } #>
								<# } #>
							</div>
							<div class="fmwp-reply-right-panel">
								<?php if ( is_user_logged_in() ) { ?>
									<span class="fmwp-write-reply fmwp-tip-n" title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>" data-reply_id="{{{reply.reply_id}}}" data-mention="{{{reply.mention}}}">
										<i class="fas fmwp-fa-reply"></i>
									</span>
								<?php } ?>
								<span class="fmwp-reply-likes-wrapper">
									<span class="fmwp-reply-likes-counter">{{{reply.likes}}}</span>
									<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
										<i class="fas fmwp-fa-heart"></i>
										<i class="far fmwp-fa-heart"></i>
									</span>
								</span>
								<span class="fmwp-reply-bookmark <# if ( reply.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
									<i class="far fmwp-fa-bookmark"></i>
									<i class="fas fmwp-fa-bookmark"></i>
								</span>
								<!--<span class="fmwp-reply-flag <# if ( reply.is_flagged ) { #>fmwp-reply-flagged<# } #> fmwp-tip-n" title="<?php /*esc_attr_e( 'Flag', 'forumwp' ) */?>">
									<i class="far fmwp-fa-flag"></i>
									<i class="fas fmwp-fa-flag"></i>
								</span>-->
								<span class="fmwp-reply-share fmwp-tip-n" title="<?php esc_attr_e( 'Share', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-share-alt"></i>
								</span>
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
			<div class="fmwp-reply-row fmwp-child-reply" data-reply_id="{{{reply.reply_id}}}" data-flagged="<# if ( reply.is_flagged ) { #>1<# } #>" data-trashed="<# if ( reply.is_trashed ) { #>1<# } #>">
				<div class="fmwp-reply-base">
					<div class="fmwp-reply-avatar">{{{reply.author_avatar}}}</div>
					<div class="fmwp-reply-data">
						<div class="fmwp-reply-top">
							<span class="fmwp-reply-head">
								<a href="{{{reply.author_url}}}" title="{{{reply.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
									{{{reply.author}}}
								</a>
								<span class="fmwp-reply-subdata fmwp-reply-date">{{{reply.beauty_date}}}</span>
							</span>
							<span class="fmwp-reply-top-actions">
								<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-angle-down"></i>
								</span>
							</span>
						</div>
						<div class="fmwp-reply-content">
							{{{reply.content}}}
						</div>
						<div class="fmwp-reply-bottom">
							<div class="fmwp-reply-left-panel"></div>
							<div class="fmwp-reply-right-panel">
								<span class="fmwp-reply-likes-wrapper">
									<span class="fmwp-reply-likes-counter">{{{reply.likes}}}</span>
									<span class="fmwp-reply-like <# if ( reply.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
										<i class="fas fmwp-fa-heart"></i>
										<i class="far fmwp-fa-heart"></i>
									</span>
								</span>
								<span class="fmwp-reply-bookmark <# if ( reply.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n" title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
									<i class="far fmwp-fa-bookmark"></i>
									<i class="fas fmwp-fa-bookmark"></i>
								</span>
								<!--<span class="fmwp-reply-flag <# if ( reply.is_flagged ) { #>fmwp-reply-flagged<# } #> fmwp-tip-n" title="<?php /*esc_attr_e( 'Flag', 'forumwp' ) */?>">
									<i class="far fmwp-fa-flag"></i>
									<i class="fas fmwp-fa-flag"></i>
								</span>-->
								<span class="fmwp-reply-share fmwp-tip-n" title="<?php esc_attr_e( 'Share', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-share-alt"></i>
								</span>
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
			printf( _n( '%s reply', '<span id="fmwp-replies-total">%s</span> replies', $replies, 'forumwp' ), $replies ); ?>
		</span>
		<span class="fmwp-topic-stats">
			<?php $likes = FMWP()->topic()->get_statistics( $fmwp_topic_args['id'], 'likes' );
			printf( _n( '%s like', '<span id="fmwp-likes-total">%s</span> likes', $likes, 'forumwp' ), $likes ); ?>
		</span>
		<span class="fmwp-topic-stats">
			<?php $views = FMWP()->topic()->get_statistics( $fmwp_topic_args['id'], 'views' );
			printf( _n( '%s view', '%s views', $views, 'forumwp' ), $views ); ?>
		</span>
	</span>
</div>
<div class="fmwp-topic-content">
	<div class="fmwp-topic-base" data-topic_id="<?php echo esc_attr( $fmwp_topic_args['id'] ) ?>">
		<div class="fmwp-topic-base-header">
			<div class="fmwp-topic-avatar">
				<?php echo FMWP()->user()->get_avatar( $topic->post_author, 'inline', 60 ) ?>
			</div>
			<div class="fmwp-topic-data">
				<div class="fmwp-topic-data-top">
					<a href="<?php echo esc_attr( $author_link ) ?>" title="<?php printf( esc_attr( '%s Profile', 'forumwp' ), FMWP()->user()->display_name( $author ) ) ?>">
						<?php echo FMWP()->user()->display_name( $author ) ?>
					</a>
					<span class="fmwp-topic-subdata">
						<?php printf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $topic->post_date ) ) ) ?>
					</span>
				</div>
				<div class="fmwp-topic-data-content">
					<?php the_content() ?>
				</div>
			</div>
		</div>
		<div class="fmwp-topic-base-footer">
			<div class="fmwp-topic-left-panel">
				<?php if ( is_user_logged_in() ) { ?>
					<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-write-reply" title="<?php esc_attr_e( 'Write a reply', 'forumwp' ) ?>">
						<?php _e( 'Write a reply', 'forumwp' ) ?>
					</a>
				<?php } else { ?>
					<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button" title="<?php esc_attr_e( 'Login to reply', 'forumwp' ) ?>">
						<?php _e( 'Login to reply', 'forumwp' ) ?>
					</a>
				<?php } ?>
			</div>
			<div class="fmwp-topic-right-panel">
				<span class="fmwp-topic-share fmwp-tip-n" title="<?php esc_attr_e( 'Share', 'forumwp' ) ?>">
					<i class="fas fmwp-fa-share-alt"></i>
				</span>
				<span class="fmwp-topic-bookmark <?php if ( FMWP()->topic()->in_bookmarks( $fmwp_topic_args['id'], get_current_user_id() ) ) { ?>fmwp-topic-bookmarked<?php } ?> fmwp-tip-n" title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
					<i class="far fmwp-fa-bookmark"></i>
					<i class="fas fmwp-fa-bookmark"></i>
				</span>
				<span class="fmwp-topic-subscribe <?php if ( FMWP()->topic()->is_subscribed( $fmwp_topic_args['id'], get_current_user_id() ) ) { ?>fmwp-topic-subscribed<?php } ?> fmwp-tip-n" title="<?php if ( FMWP()->topic()->is_subscribed( $fmwp_topic_args['id'], get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
					<i class="far fmwp-fa-bell"></i>
					<i class="far fmwp-fa-bell-slash"></i>
				</span>
				<span class="fmwp-topic-likes-wrapper">
					<span class="fmwp-topic-likes-counter"><?php echo $likes_count ?></span>
					<span class="fmwp-topic-like <?php if ( FMWP()->topic()->is_liked( $fmwp_topic_args['id'], get_current_user_id() ) ) { ?>fmwp-topic-liked<?php } ?> fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-heart"></i>
						<i class="far fmwp-fa-heart"></i>
					</span>
				</span>
				<span class="fmwp-topic-flag <?php if ( FMWP()->topic()->is_flagged( $fmwp_topic_args['id'] ) ) { ?>fmwp-topic-flagged<?php } ?> fmwp-tip-n" title="<?php esc_attr_e( 'Flag', 'forumwp' ) ?>">
					<i class="far fmwp-fa-flag"></i>
					<i class="fas fmwp-fa-flag"></i>
				</span>
				<span class="fmwp-topic-sort fmwp-tip-n" title="<?php esc_attr_e( 'Sort', 'forumwp' ) ?>">
					<i class="fas fmwp-fa-sort"></i>
				</span>
			</div>
		</div>
	</div>

	<div class="clear"></div>
	<div class="fmwp-topic-wrapper" data-fmwp_topic_id="<?php echo esc_attr( $fmwp_topic_args['id'] ) ?>"
	     data-order="<?php echo esc_attr( $fmwp_topic_args['order'] ) ?>"></div>
</div>
<div class="fmwp-topic-footer">
	<?php if ( is_user_logged_in() ) { ?>
		<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-write-reply" title="<?php esc_attr_e( 'Write a reply', 'forumwp' ) ?>">
			<?php _e( 'Write a reply', 'forumwp' ) ?>
		</a>
	<?php } else { ?>
		<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button" title="<?php esc_attr_e( 'Login to reply', 'forumwp' ) ?>">
			<?php _e( 'Login to reply', 'forumwp' ) ?>
		</a>
	<?php } ?>
</div>

<div class="clear"></div>

<?php $items = array(
	'<a href="javascript:void(0);" class="fmwp-edit-reply">' . __( 'Edit Reply', 'forumwp' ) . '</a>',
	'<a href="javascript:void(0);" class="fmwp-report-reply">' . __( 'Report Reply', 'forumwp' ) . '</a>',
	'<a href="javascript:void(0);" class="fmwp-unreport-reply">' . __( 'Un-report Reply', 'forumwp' ) . '</a>',
	'<a href="javascript:void(0);" class="fmwp-trash-reply">' . __( 'Move to Trash', 'forumwp' ) . '</a>',
	'<a href="javascript:void(0);" class="fmwp-restore-reply">' . __( 'Restore Reply', 'forumwp' ) . '</a>',
	'<a href="javascript:void(0);" class="fmwp-remove-reply">' . __( 'Remove Reply', 'forumwp' ) . '</a>',
);
FMWP()->shortcodes()->dropdown_menu( '.fmwp-reply-top-actions-dropdown', 'click', $items );

wp_reset_postdata();