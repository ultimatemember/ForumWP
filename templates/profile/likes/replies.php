<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$reply_likes = FMWP()->reply()->get_likes_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
) ); ?>

<div id="fmwp-profile-replies-likes-wrapper" class="fmwp-profile-subtab-content">
	<?php if ( ! empty( $reply_likes ) ) {
		foreach ( $reply_likes as $reply ) {
			$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
			$topic = get_post( $topic_id );
			$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id ); ?>

			<div class="fmwp-profile-liked-reply-row" data-reply_id="<?php echo esc_attr( $reply->ID ) ?>">
				<span class="fmwp-profile-liked-reply-title">
					<a href="<?php echo get_permalink( $topic_id ) ?>"><?php echo $topic->post_title ?></a>
				</span>
				<span class="fmwp-profile-liked-reply-forum-title">
					<a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a>
				</span>

				<span class="fmwp-profile-liked-reply-content-wrapper">
					<span class="fmwp-profile-liked-reply-content">
						<?php echo apply_filters( 'the_content', $reply->post_content, $reply->ID ) ?>
					</span>

					<span class="fmwp-profile-liked-replies-likes">
						<span class="fmwp-reply-like fmwp-reply-liked fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
							<i class="fas fmwp-fa-heart"></i>
							<i class="far fmwp-fa-heart"></i>
						</span>
					</span>
				</span>
			</div>
		<?php } ?>

		<span class="fmwp-load-more"></span>

		<?php FMWP()->ajax_loader( 50 );

	} else { ?>
		<span class="fmwp-profile-replies-no-likes"><?php _e( 'There is no liked replies', 'forumwp' ) ?></span>
	<?php } ?>
</div>