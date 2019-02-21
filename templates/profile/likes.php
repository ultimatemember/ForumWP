<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$topic_likes = FMWP()->topic()->get_likes_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get( 'topics_per_page' ),
) );

$reply_likes = FMWP()->reply()->get_likes_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get( 'replies_per_page' ),
) ); ?>

<div class="fmwp-profile-likes-wrapper">
	<span class="fmwp-profile-likes-section-title"><?php _e( 'Liked Topics', 'forumwp' ) ?></span>
	<div class="fmwp-profile-topics-likes-wrapper">
		<?php foreach ( $topic_likes as $topic ) {
			$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id ); ?>

			<div class="fmwp-profile-topic-row">
				<span class="fmwp-profile-topic-title">
					<a href="<?php echo get_permalink( $topic->ID ) ?>"><?php echo $topic->post_title ?></a>
				</span>
				<span class="fmwp-profile-topic-content">
					<span class="fmwp-topic-likes-wrapper">
						<?php echo nl2br( $topic->post_content ) ?>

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
					<span class="fmwp-topic-likes-wrapper">
						<span class="fmwp-topic-like fmwp-topic-liked fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-heart"></i>
							<i class="far fmwp-fa-heart"></i>
						</span>
					</span>
				</span>
			</div>
		<?php } ?>
	</div>
	<span class="fmwp-profile-likes-section-title"><?php _e( 'Liked Replies', 'forumwp' ) ?></span>
	<div class="fmwp-profile-replies-likes-wrapper">
		<?php foreach ( $reply_likes as $reply ) {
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

				<span class="fmwp-reply-likes-wrapper">
					<span class="fmwp-reply-like fmwp-reply-liked fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-heart"></i>
						<i class="far fmwp-fa-heart"></i>
					</span>
				</span>
			</div>
		<?php } ?>
	</div>
</div>