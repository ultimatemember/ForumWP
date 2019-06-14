<?php if ( ! defined( 'ABSPATH' ) ) exit;

$forums_count = wp_count_posts( 'fmwp_forum' );
$topics_count = wp_count_posts( 'fmwp_topic' );
$replies_count = wp_count_posts( 'fmwp_reply' );

$forums = array_sum( array_values( (array) $forums_count ) );
$topics = array_sum( array_values( (array) $topics_count ) );
$replies = array_sum( array_values( (array) $replies_count ) );

$forum_categories = wp_count_terms( 'fmwp_forum_category', array( 'hide_empty' => 0 ) );
$topic_tags = wp_count_terms( 'fmwp_topic_tag', array( 'hide_empty' => 0 ) );


$total_stats = array(
	array(
		'count' => $forums,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Forums', 'forumwp' ),
	),
	array(
		'count' => $topics,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Topics', 'forumwp' ),
	),
	array(
		'count' => $replies,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_reply' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Replies', 'forumwp' ),
	)
);

if ( FMWP()->options()->get( 'forum_categories' ) ) {
	$total_stats[] = array(
		'count' => $forum_categories,
		'url'   => add_query_arg( array( 'taxonomy' => 'fmwp_forum_category', 'post_type' => 'fmwp_forum' ), admin_url( 'edit-tags.php' ) ),
		'title' => __( 'Forum categories', 'forumwp' ),
	);
}

if ( FMWP()->options()->get( 'topic_tags' ) ) {
	$total_stats[] = array(
		'count' => $topic_tags,
		'url'   => add_query_arg( array( 'taxonomy' => 'fmwp_topic_tag', 'post_type' => 'fmwp_topic' ), admin_url( 'edit-tags.php' ) ),
		'title' => __( 'Topic tag', 'forumwp' ),
	);
} ?>


<div id="fmwp-total-stats" class="fmwp-widget-block">
	<div class="fmwp-widget-block-title"><?php _e( 'Total', 'forumwp' );  ?></div>
	<div class="fmwp-widget-block-content">
		<?php foreach ( $total_stats as $data ) { ?>
			<div class="fmwp-widget-block-content-section" style="width: <?php echo ceil( 100 / count( $total_stats ) ) ?>%;">
				<?php printf( __( '<span class="fmwp-widget-section-counter">%s</span><br /><a href="%s" title="%s list">%s</a>', 'forumwp' ),
					$data['count'], $data['url'], $data['title'], $data['title'] ); ?>
			</div>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<?php $forums = get_posts( array(
	'post_type'     => 'fmwp_forum',
	'post_status'   => 'publish',
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_visibility',
			'value'     => 'hidden',
			'compare'   => '!=',
		)
	),
	'numberposts'   => -1,
	'fields'        => 'ids',
) );
$open_forums = count( $forums );

$forums = get_posts( array(
	'post_type'     => 'fmwp_forum',
	'post_status'   => 'fmwp_locked',
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_visibility',
			'value'     => 'hidden',
			'compare'   => '!=',
		)
	),
	'numberposts'   => -1,
	'fields'        => 'ids',
) );
$locked_forums = count( $forums );

$forums = get_posts( array(
	'post_type'     => 'fmwp_forum',
	'post_status'   => 'any',
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_visibility',
			'value'     => 'hidden',
			'compare'   => '=',
		)
	),
	'numberposts'   => -1,
	'fields'        => 'ids',
) );
$hidden_forums = count( $forums );

$forums_stats = array(
	array(
		'count' => $open_forums,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_forum', 'post_status' => 'publish' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Open', 'forumwp' ),
	),
	array(
		'count' => $locked_forums,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_forum', 'post_status' => 'fmwp_locked' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Locked', 'forumwp' ),
	),
	array(
		'count' => $hidden_forums,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_forum', 'fmwp_visibility' => 'hidden' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Hidden', 'forumwp' ),
	)
); ?>

<div id="fmwp-forums-stats" class="fmwp-widget-block">
	<div class="fmwp-widget-block-title"><?php _e( 'Forums', 'forumwp' );  ?></div>
	<div class="fmwp-widget-block-content">
		<?php foreach ( $forums_stats as $data ) { ?>
			<div class="fmwp-widget-block-content-section" style="width: <?php echo ceil( 100 / count( $forums_stats ) ) ?>%;">
				<?php printf( __( '<span class="fmwp-widget-section-counter">%s</span><br /><a href="%s" title="%s forums">%s</a>', 'forumwp' ),
					$data['count'], $data['url'], $data['title'], $data['title'] ); ?>
			</div>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<?php $reported_topics = FMWP()->reports()->get_all_reports_count( 'fmwp_topic' );

$topics = get_posts( array(
	'post_type'     => 'fmwp_topic',
	'post_status'   => 'any',
	'numberposts'   => -1,
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_type',
			'value'     => 'normal',
			'compare'   => '=',
		)
	),
	'fields'        => 'ids',
) );
$normal_topics = count( $topics );

$topics = get_posts( array(
	'post_type'     => 'fmwp_topic',
	'post_status'   => 'any',
	'numberposts'   => -1,
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_type',
			'value'     => 'pinned',
			'compare'   => '=',
		)
	),
	'fields'        => 'ids',
) );
$pinned_topics = count( $topics );

$topics = get_posts( array(
	'post_type'     => 'fmwp_topic',
	'post_status'   => 'any',
	'numberposts'   => -1,
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_type',
			'value'     => 'announcement',
			'compare'   => '=',
		)
	),
	'fields'        => 'ids',
) );
$announcement_topics = count( $topics );

$topics = get_posts( array(
	'post_type'     => 'fmwp_topic',
	'post_status'   => 'any',
	'numberposts'   => -1,
	'meta_query'    => array(
		array(
			'key'       => 'fmwp_type',
			'value'     => 'global',
			'compare'   => '=',
		)
	),
	'fields'        => 'ids',
) );
$global_topics = count( $topics );

$topics_stats = array(
	array(
		'count' => $topics_count->publish,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'post_status' => 'publish' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Open', 'forumwp' ),
	),
	array(
		'count' => $topics_count->fmwp_locked,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'post_status' => 'fmwp_locked' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Locked', 'forumwp' ),
	),
	array(
		'count' => $topics_count->pending,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'post_status' => 'pending' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Pending', 'forumwp' ),
	),
	array(
		'count' => $reported_topics,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Reported', 'forumwp' ),
	),
	array(
		'count' => $topics_count->fmwp_spam,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'post_status' => 'fmwp_spam' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Spam', 'forumwp' ),
	)
);

$topics_stats_second = array(
	array(
		'count' => $normal_topics,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'fmwp_type' => 'normal' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Normal', 'forumwp' ),
	),
	array(
		'count' => $pinned_topics,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'fmwp_type' => 'pinned' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Pinned', 'forumwp' ),
	),
	array(
		'count' => $announcement_topics,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'fmwp_type' => 'announcement' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Announcements', 'forumwp' ),
	),
	array(
		'count' => $global_topics,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_topic', 'fmwp_type' => 'global' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Global', 'forumwp' ),
	)
); ?>

<div id="fmwp-topics-stats" class="fmwp-widget-block">
	<div class="fmwp-widget-block-title"><?php _e( 'Topics', 'forumwp' );  ?></div>
	<div class="fmwp-widget-block-content">
		<?php foreach ( $topics_stats as $data ) { ?>
			<div class="fmwp-widget-block-content-section" style="width: <?php echo ceil( 100 / count( $topics_stats ) ) ?>%;">
				<?php printf( __( '<span class="fmwp-widget-section-counter">%s</span><br /><a href="%s" title="%s topics">%s</a>', 'forumwp' ),
					$data['count'], $data['url'], $data['title'], $data['title'] ); ?>
			</div>
		<?php } ?>
	</div>
	<div class="fmwp-widget-block-content">
		<?php foreach ( $topics_stats_second as $data ) { ?>
			<div class="fmwp-widget-block-content-section" style="width: <?php echo ceil( 100 / count( $topics_stats_second ) ) ?>%;">
				<?php printf( __( '<span class="fmwp-widget-section-counter">%s</span><br /><a href="%s" title="%s topics">%s</a>', 'forumwp' ),
					$data['count'], $data['url'], $data['title'], $data['title'] ); ?>
			</div>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<?php $replies_stats = array(
	array(
		'count' => $replies_count->publish,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_reply', 'post_status' => 'publish' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Public', 'forumwp' ),
	),
	array(
		'count' => FMWP()->reports()->get_all_reports_count( 'fmwp_reply' ),
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_reply' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Reported', 'forumwp' ),
	),
	array(
		'count' => $replies_count->fmwp_spam,
		'url'   => add_query_arg( array( 'post_type' => 'fmwp_reply', 'post_status' => 'fmwp_spam' ), admin_url( 'edit.php' ) ),
		'title' => __( 'Spam', 'forumwp' ),
	)
); ?>

<div id="fmwp-replies-stats" class="fmwp-widget-block">
	<div class="fmwp-widget-block-title"><?php _e( 'Replies', 'forumwp' );  ?></div>
	<div class="fmwp-widget-block-content">
		<?php foreach ( $replies_stats as $data ) { ?>
			<div class="fmwp-widget-block-content-section" style="width: <?php echo ceil( 100 / count( $replies_stats ) ) ?>%;">
				<?php printf( __( '<span class="fmwp-widget-section-counter">%s</span><br /><a href="%s" title="%s replies">%s</a>', 'forumwp' ),
					$data['count'], $data['url'], $data['title'], $data['title'] ); ?>
			</div>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<div id="fmwp-users-stats" class="fmwp-widget-block">
	<div class="fmwp-widget-block-title"><?php _e( 'Users', 'forumwp' );  ?></div>
	<div class="fmwp-widget-block-content">
		<?php $count_users = count_users();
		foreach ( FMWP()->config()->get( 'custom_roles' ) as $key => $title ) {
			$users = ! empty( $count_users['avail_roles'][ $key ] ) ? $count_users['avail_roles'][ $key ] : 0; ?>
			<div class="fmwp-widget-block-content-section" style="width: <?php echo ceil( 100 / count( FMWP()->config()->get( 'custom_roles' ) ) ) ?>%;">
				<?php printf( __( '<span class="fmwp-widget-section-counter">%s</span><br /><a href="%s" title="%s users list">%s</a>', 'forumwp' ),
					$users, add_query_arg( array( 'role' => $key ), admin_url( 'users.php' ) ), $title, $title ); ?>
			</div>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>
<div><?php printf( __( 'Version <strong>%s</strong>', 'forumwp' ), fmwp_version ) ?></div>
<div class="clear"></div>