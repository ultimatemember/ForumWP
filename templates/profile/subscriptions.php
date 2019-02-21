<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$subscribed_forums = FMWP()->user()->subscription_forums( $user->ID );
$subscribed_topic = FMWP()->user()->subscription_topics( $user->ID ); ?>

<div class="fmwp-profile-likes-wrapper">
	<span class=""><?php _e( 'Subscribed Forums', 'forumwp' ) ?></span>
	<?php foreach ( $subscribed_forums as $forum_id ) {
		$forum = get_post( $forum_id );
		if ( empty( $forum ) || is_wp_error( $forum ) ) {
			continue;
		} ?>
		<div class="fmwp-profile-forum-row">
			<span class="fmwp-profile-forum-title">
				<a href="<?php echo get_permalink( $forum->ID ) ?>"><?php echo $forum->post_title ?></a>
			</span>
			<span class="fmwp-profile-forum-content"><?php echo nl2br( $forum->post_content ) ?></span>
			<span class="fmwp-profile-forum-stats">
				<span class="fmwp-forum-stats">
					<?php $replies = FMWP()->forum()->get_statistics( $forum->ID, 'topics' );
					printf( _n( '%s topic', '%s topics', $replies, 'forumwp' ), $replies ); ?>
				</span>
				<span class="fmwp-forum-stats">
					<?php $views = FMWP()->forum()->get_statistics( $forum->ID, 'posts' );
					printf( _n( '%s post', '%s posts', $views, 'forumwp' ), $views ); ?>
				</span>
				<span class="fmwp-forum-stats">
					<?php printf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $forum->post_date ) ) ) ?>
				</span>
			</span>

			<span class="fmwp-forum-action fmwp-forum-subscribe <?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { ?>fmwp-forum-subscribed<?php } ?> fmwp-tip-n" title="<?php if ( FMWP()->forum()->is_subscribed( $forum->ID , get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bell"></i>
				<i class="far fmwp-fa-bell-slash"></i>
			</span>
		</div>
	<?php } ?>
	<span class=""><?php _e( 'Subscribed Topic', 'forumwp' ) ?></span>
	<?php foreach ( $subscribed_topic as $topic_id ) {
		$topic = get_post( $topic_id );
		if ( empty( $topic ) || is_wp_error( $topic ) ) {
			continue;
		}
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

			<span class="fmwp-topic-action fmwp-topic-subscribe <?php if ( FMWP()->topic()->is_subscribed(  $topic->ID, get_current_user_id() ) ) { ?>fmwp-topic-subscribed<?php } ?> fmwp-tip-n" title="<?php if ( FMWP()->topic()->is_subscribed( $topic->ID , get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
				<i class="far fmwp-fa-bell"></i>
				<i class="far fmwp-fa-bell-slash"></i>
			</span>
		</div>
	<?php } ?>
</div>