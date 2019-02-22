<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$topic_bookmarks = FMWP()->topic()->get_bookmarks_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
) );

$reply_bookmarks = FMWP()->reply()->get_bookmarks_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get( 'replies_per_page' ),
) ); ?>

<div class="fmwp-profile-bookmarks-wrapper">
	<span class="fmwp-profile-bookmarks-section-title">
		<?php _e( 'Bookmarked Topics', 'forumwp' ) ?>
	</span>
	<div class="fmwp-profile-topics-bookmarks-wrapper">
		<?php if ( ! empty( $topic_bookmarks ) ) {
			foreach ( $topic_bookmarks as $topic ) {
				$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
				$forum = get_post( $forum_id ); ?>

				<div class="fmwp-profile-bookmark-topic-row" data-topic_id="<?php echo esc_attr( $topic->ID ) ?>">
					<span class="fmwp-profile-bookmark-topic-title">
						<a href="<?php echo get_permalink( $topic->ID ) ?>"><?php echo $topic->post_title ?></a>
					</span>
					<span class="fmwp-profile-bookmark-topic-content-wrapper">
						<span class="fmwp-profile-bookmark-topic-content">
							<?php echo apply_filters( 'the_content', $topic->post_content, $topic->ID ) ?>
							<span class="fmwp-profile-topic-stats">
								<span>
									<a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a>
								</span>
								<span class="fmwp-topic-stats">
									<?php $replies = FMWP()->topic()->get_statistics( $topic->ID, 'replies' );
									printf( _n( '%s reply', '%s replies', $replies, 'forumwp' ), $replies ); ?>
								</span>
								<span class="fmwp-topic-stats">
									<?php $views = FMWP()->topic()->get_statistics( $topic->ID, 'views' );
									printf( _n( '%s view', '%s views', $views, 'forumwp' ), $views ); ?>
								</span>
								<span class="fmwp-topic-stats">
									<?php printf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $topic->post_date ) ) ) ?>
								</span>
							</span>
						</span>
						<span class="fmwp-profile-bookmark-topic-bookmarks">
							<span class="fmwp-topic-bookmark fmwp-topic-bookmarked fmwp-tip-n"
							      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
								<i class="far fmwp-fa-bookmark"></i>
								<i class="fas fmwp-fa-bookmark"></i>
							</span>
						</span>
					</span>
				</div>
			<?php }

			FMWP()->ajax_loader( 50 );

		} else { ?>
			<span class="fmwp-profile-topics-no-bookmarks"><?php _e( 'There is no bookmarked topics', 'forumwp' ) ?></span>
		<?php } ?>
	</div>


	<span class="fmwp-profile-bookmarks-section-title">
		<?php _e( 'Bookmarked Replies', 'forumwp' ) ?>
	</span>
	<div class="fmwp-profile-replies-bookmarks-wrapper">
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
			<?php }

			FMWP()->ajax_loader( 50 );

		} else { ?>
			<span class="fmwp-profile-replies-no-bookmarks"><?php _e( 'There is no bookmarked replies', 'forumwp' ) ?></span>
		<?php } ?>
	</div>
</div>