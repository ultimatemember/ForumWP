<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$replies = FMWP()->reply()->get_replies_by_author( $user->ID ); ?>

<div class="fmwp-profile-replies-wrapper">

	<?php foreach ( $replies as $reply ) {
		$topic_id = FMWP()->reply()->get_topic_id( $reply->ID );
		$topic = get_post( $topic_id );
		$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
		$forum = get_post( $forum_id );?>
		<div>
			<span><a href="<?php echo get_permalink( $topic_id ) ?>"><?php echo $topic->post_title ?></a></span>
			<span><a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a></span>
			<span><?php echo nl2br( $reply->post_content ) ?></span>
		</div>
	<?php } ?>

</div>