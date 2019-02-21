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
	<span class=""><?php _e( 'Bookmarked Topics', 'forumwp' ) ?></span>
	<?php foreach ( $topic_bookmarks as $topic ) {
		$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
		$forum = get_post( $forum_id ); ?>

		<div class="fmwp-profile-topic-row">
			<span class="fmwp-profile-topic-title"><a href="<?php echo get_permalink( $topic->ID ) ?>"><?php echo $topic->post_title ?></a></span>
			<span class="fmwp-profile-topic-content"><?php echo nl2br( $topic->post_content ) ?></span>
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

			<span class="fmwp-topic-bookmark fmwp-tip-n"
			      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bookmark"></i>
				<i class="fas fmwp-fa-bookmark"></i>
			</span>
		</div>
	<?php } ?>
	<span class=""><?php _e( 'Bookmarked Replies', 'forumwp' ) ?></span>
	<?php foreach ( $reply_bookmarks as $reply ) {
		$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
		$topic = get_post( $topic_id );
		$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
		$forum = get_post( $forum_id ); ?>

		<div class="fmwp-profile-reply-row">
			<span class="fmwp-profile-topic-title">
				<a href="<?php echo get_permalink( $topic_id ) ?>"><?php echo $topic->post_title ?></a>
			</span>
			<span class="fmwp-profile-forum-title">
				<a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a>
			</span>
			<span class="fmwp-profile-reply-content">
				<?php echo nl2br( $reply->post_content ) ?>
			</span>

			<span class="fmwp-reply-bookmark fmwp-tip-n"
			      title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bookmark"></i>
				<i class="fas fmwp-fa-bookmark"></i>
			</span>
		</div>
	<?php } ?>
</div>