<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$reply_bookmarks = FMWP()->reply()->get_bookmarks_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
) ); ?>

<div class="fmwp-profile-subtab-content fmwp-profile-replies-bookmarks-wrapper">
	<?php if ( ! empty( $reply_bookmarks ) ) {
		foreach ( $reply_bookmarks as $reply ) {
			$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
			$topic = get_post( $topic_id );
			$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id ); ?>

			<div class="fmwp-profile-bookmark-reply-row" data-reply_id="<?php echo esc_attr( $reply->ID ) ?>">
				<span class="fmwp-profile-bookmark-reply-title">
					<a href="<?php echo get_permalink( $topic_id ) ?>"><?php echo $topic->post_title ?></a>
				</span>
				<span class="fmwp-profile-bookmark-reply-forum-title">
					<a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a>
				</span>
				<span class="fmwp-profile-bookmark-reply-content-wrapper">
					<span class="fmwp-profile-bookmark-reply-content">
						<?php echo apply_filters( 'the_content', $reply->post_content, $reply->ID ) ?>
					</span>
					<span class="fmwp-profile-bookmark-reply-bookmarks">
						<span class="fmwp-reply-bookmark fmwp-reply-bookmarked fmwp-tip-n"
						      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bookmark"></i>
							<i class="fas fmwp-fa-bookmark"></i>
						</span>
					</span>
				</span>
			</div>
		<?php } ?>

		<span class="fmwp-load-more"></span>

		<?php FMWP()->ajax_loader( 50 );

	} else { ?>
		<span class="fmwp-profile-replies-no-bookmarks"><?php _e( 'You have not bookmarked any replies', 'forumwp' ) ?></span>
	<?php } ?>
</div>