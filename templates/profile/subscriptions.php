<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$subscribed_forums = FMWP()->user()->subscription_forums( $user->ID );
$subscribed_topic = FMWP()->user()->subscription_topics( $user->ID ); ?>

<div class="fmwp-profile-subscriptions-wrapper">
	<span class="fmwp-profile-subscriptions-section-title">
		<?php _e( 'Subscribed Forums', 'forumwp' ) ?>
	</span>
	<div class="fmwp-profile-forums-subscriptions-wrapper">
		<?php if ( ! empty( $subscribed_forums ) ) {
			foreach ( $subscribed_forums as $forum_id ) {
				$forum = get_post( $forum_id );
				if ( empty( $forum ) || is_wp_error( $forum ) ) {
					continue;
				} ?>

				<div class="fmwp-profile-subscription-forum-row">
					<span class="fmwp-profile-subscription-forum-title">
						<a href="<?php echo get_permalink( $forum->ID ) ?>"><?php echo $forum->post_title ?></a>
					</span>
					<span class="fmwp-profile-subscription-forum-content-wrapper">
						<span class="fmwp-profile-subscription-forum-content">
							<?php echo apply_filters( 'the_content', $forum->post_content, $forum->ID ) ?>
						</span>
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
						<span class="fmwp-profile-subscription-forum-bookmarks">
							<span class="fmwp-forum-subscribe fmwp-forum-subscribed fmwp-tip-n" title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
								<i class="far fmwp-fa-bell"></i>
								<i class="far fmwp-fa-bell-slash"></i>
							</span>
						</span>
					</span>
				</div>
			<?php }

			FMWP()->ajax_loader( 50 );

		} else { ?>
			<span class="fmwp-profile-forums-no-subscriptions"><?php _e( 'There is no subscribed forums', 'forumwp' ) ?></span>
		<?php } ?>
	</div>

	<span class="fmwp-profile-subscriptions-section-title">
		<?php _e( 'Subscribed Topic', 'forumwp' ) ?>
	</span>
	<div class="fmwp-profile-topics-subscriptions-wrapper">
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
			<?php }

			FMWP()->ajax_loader( 50 );

		} else { ?>
			<span class="fmwp-profile-topics-no-subscriptions"><?php _e( 'There is no subscribed topics', 'forumwp' ) ?></span>
		<?php } ?>
	</div>
</div>