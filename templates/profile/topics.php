<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$topics = FMWP()->topic()->get_topics_by_author( $user->ID, array(
	'paged'             => 1,
	'posts_per_page'    => 5,
) );

//FMWP()->get_template_part( 'profile/js/topics-list' );

FMWP()->get_template_part( 'js/topics-list' ); ?>

<div class="fmwp-profile-topics-wrapper">

    <div class="fmwp-topics-wrapper">

        <?php global $post;

        if ( ! empty( $topics ) ) {

            foreach ( $topics as $topic ) {
                $forum_id = FMWP()->topic()->get_forum_id( $topic->ID );
                $forum = get_post( $forum_id );

                $post = $topic;
                setup_postdata( $post ); ?>

                <div class="fmwp-profile-topic-row">
                    <span class="fmwp-profile-topic-title"><a href="<?php echo get_permalink( $topic->ID ) ?>"><?php the_title() ?></a></span>
                    <span class="fmwp-profile-topic-content"><?php the_content() ?></span>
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
                </div>
            <?php }

            wp_reset_postdata();

            FMWP()->ajax_loader( 50 ); ?>

            <span class="fmwp-load-more"></span>

        <?php } else { ?>

            <span class="fmwp-profile-no-topics"><?php _e( 'You have no topics', 'forumwp' ) ?></span>

        <?php } ?>
    </div>
</div>