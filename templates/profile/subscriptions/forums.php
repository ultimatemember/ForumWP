<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$subscribed_forums = FMWP()->user()->subscription_forums( $user->ID ); ?>

<div class="fmwp-profile-subtab-content fmwp-profile-forums-subscriptions-wrapper">
	<?php if ( ! empty( $subscribed_forums ) ) {
		foreach ( $subscribed_forums as $forum_id ) {
			$forum = get_post( $forum_id );
			if ( empty( $forum ) || is_wp_error( $forum ) ) {
				continue;
			} ?>

			<div class="fmwp-profile-subscription-forum-row" data-forum_id="<?php echo esc_attr( $forum->ID ) ?>">
				<span class="fmwp-profile-subscription-forum-title">
					<a href="<?php echo get_permalink( $forum->ID ) ?>"><?php echo $forum->post_title ?></a>
				</span>
				<span class="fmwp-profile-subscription-forum-content-wrapper">
					<span class="fmwp-profile-subscription-forum-content">
						<?php echo apply_filters( 'the_content', $forum->post_content, $forum->ID ) ?>
						<span class="fmwp-profile-forum-stats">
						<span class="fmwp-forum-stats">
							<?php $topics = FMWP()->forum()->get_statistics( $forum->ID, 'topics' );
							printf( _n( '%s topic', '%s topics', $topics, 'forumwp' ), $topics ); ?>
						</span>
						<span class="fmwp-forum-stats">
							<?php $posts = FMWP()->forum()->get_statistics( $forum->ID, 'posts' );
							printf( _n( '%s post', '%s posts', $posts, 'forumwp' ), $posts ); ?>
						</span>
						<span class="fmwp-forum-stats">
							<?php printf( __( '%s ago', 'forumwp' ), human_time_diff( strtotime( $forum->post_date ) ) ) ?>
						</span>
					</span>
					</span>
					<span class="fmwp-profile-subscription-forum-subscribed">
						<span class="fmwp-forum-subscribe fmwp-forum-subscribed fmwp-tip-n" title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bell"></i>
							<i class="far fmwp-fa-bell-slash"></i>
						</span>
					</span>
				</span>
			</div>
		<?php } ?>

		<span class="fmwp-load-more"></span>

		<?php FMWP()->ajax_loader( 50 );

	} else { ?>
		<span class="fmwp-profile-forums-no-subscriptions"><?php _e( 'You have not subscribed to any forums', 'forumwp' ) ?></span>
	<?php } ?>
</div>