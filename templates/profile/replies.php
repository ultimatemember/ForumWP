<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$replies = FMWP()->reply()->get_replies_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get_variable( 'replies_per_page' ),
) );

FMWP()->shortcodes()->get_template_part( 'profile/js/replies-list' ); ?>

<div class="fmwp-profile-replies-wrapper">
	<?php global $post;

    if ( ! empty( $replies ) ) {

		foreach ( $replies as $reply ) {
			$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
			$topic = get_post( $topic_id );
			$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id );

			$post = $reply;
			setup_postdata( $reply ); ?>

			<div class="fmwp-profile-reply-row">
				<span class="fmwp-profile-topic-title">
					<a href="<?php echo get_permalink( $topic_id ) ?>"><?php echo $topic->post_title ?></a>
				</span>
				<span class="fmwp-profile-forum-title">
					<a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a>
				</span>
				<span class="fmwp-profile-reply-content"><?php the_content() ?></span>
			</div>
		<?php }

	    wp_reset_postdata();

		FMWP()->ajax_loader( 50 ); ?>

		<span class="fmwp-load-more"></span>

	<?php } else { ?>

		<span class="fmwp-profile-no-replies"><?php _e( 'You have no replies', 'forumwp' ) ?></span>

	<?php } ?>
</div>