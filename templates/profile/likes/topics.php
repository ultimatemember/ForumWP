<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$topic_likes = FMWP()->topic()->get_likes_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => FMWP()->options()->get_variable( 'topics_per_page' ),
) ); ?>

<div id="fmwp-profile-topics-likes-wrapper" class="fmwp-profile-subtab-content">
	<?php if ( ! empty( $topic_likes ) ) {
		foreach ( $topic_likes as $topic ) {
			$forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
			$forum = get_post( $forum_id ); ?>

			<div class="fmwp-profile-liked-topic-row" data-topic_id="<?php echo esc_attr( $topic->ID ) ?>">
				<span class="fmwp-profile-liked-topic-title">
					<a href="<?php echo get_permalink( $topic->ID ) ?>"><?php echo $topic->post_title ?></a>
				</span>
				<span class="fmwp-profile-liked-topic-content-wrapper">
					<span class="fmwp-profile-liked-topic-content">
						<?php echo apply_filters( 'the_content', $topic->post_content, $topic->ID ); ?>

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
					<span class="fmwp-profile-liked-topic-likes">
						<span class="fmwp-topic-like fmwp-topic-liked fmwp-tip-n" title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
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
		<span class="fmwp-profile-topics-no-likes"><?php _e( 'There is no liked topics', 'forumwp' ) ?></span>
	<?php } ?>
</div>