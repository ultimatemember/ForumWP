<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$subscribed_topic = FMWP()->user()->subscription_topics( $user->ID ); ?>

<div class="fmwp-profile-subtab-content fmwp-profile-topics-subscriptions-wrapper">
	<?php if ( ! empty( $subscribed_topic ) ) {
		foreach ( $subscribed_topic as $topic_id ) {
			$topic = get_post( $topic_id );
			if ( empty( $topic ) || is_wp_error( $topic ) ) {
				continue;
			}

			$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id ); ?>

			<div class="fmwp-profile-subscription-topic-row" data-topic_id="<?php echo esc_attr( $topic->ID ) ?>">
				<span class="fmwp-profile-subscription-topic-title">
					<a href="<?php echo get_permalink( $topic->ID ) ?>"><?php echo $topic->post_title ?></a>
				</span>
				<span class="fmwp-profile-subscription-topic-content-wrapper">
					<span class="fmwp-profile-subscription-topic-content">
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
					<span class="fmwp-profile-subscription-topic-subscribed">
						<span class="fmwp-topic-subscribe fmwp-topic-subscribed fmwp-tip-n" title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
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
		<span class="fmwp-profile-topics-no-subscriptions"><?php _e( 'You have not subscribed to any topics', 'forumwp' ) ?></span>
	<?php } ?>
</div>