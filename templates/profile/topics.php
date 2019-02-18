<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$topics = FMWP()->topic()->get_topics_by_author( $user->ID ); ?>

<div class="fmwp-profile-topics-wrapper">

	<?php foreach ( $topics as $topic ) {
		$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
		$forum = get_post( $forum_id ); ?>
		<div>
			<span><a href="<?php echo get_permalink( $topic->ID ) ?>"><?php echo $topic->post_title ?></a></span>
			<span><?php echo nl2br( $topic->post_content ) ?></span>
			<span>
				<span><a href="<?php echo get_permalink( $forum_id ) ?>"><?php echo $forum->post_title ?></a></span>
				<span class="fmwp-topic-stats">
					<?php $replies = FMWP()->topic()->get_statistics( $topic->ID, 'replies' );
					printf( _n( '%s reply', '%s replies', $replies, 'forumwp' ), $replies ); ?>
				</span>
				<span class="fmwp-topic-stats">
					<?php $views = FMWP()->topic()->get_statistics( $topic->ID, 'views' );
					printf( _n( '%s view', '%s views', $views, 'forumwp' ), $views ); ?>
				</span>
				<span><?php printf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $topic->post_date ) ) ) ?></span>
			</span>
		</div>
	<?php } ?>

</div>