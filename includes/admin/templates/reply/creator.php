<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post;

$author_id = $post->post_author;
$author = get_userdata( $author_id );

$topics = get_posts( array(
	'post_type'         => 'fmwp_topic',
	'post_status'       => 'publish',
	'posts_per_page'    => -1,
	'fields'            => 'ids',
	'author'            =>  $author_id,
) );
$topics_count = ( ! empty( $topics ) && ! is_wp_error( $topics ) ) ? count( $topics ) : 0;

$replies = get_posts( array(
	'post_type'         => 'fmwp_reply',
	'post_status'       => 'publish',
	'posts_per_page'    => -1,
	'fields'            => 'ids',
	'author'            =>  $author_id,
) );
$replies_count = ( ! empty( $replies ) && ! is_wp_error( $replies ) ) ? count( $replies ) : 0; ?>

	<div class="fmwp-metabox">
		<div class="fmwp-metabox-card">
			<div class="fmwp-metabox-avatar">
				<?php echo get_avatar( $author_id ); ?>
			</div>
			<div class="fmwp-metabox-label">
				<a href="#" title="<?php echo esc_attr( FMWP()->user()->display_name( $author ) ) ?>"><?php echo FMWP()->user()->display_name( $author ) ?></a>
			</div>
		</div>
	</div>

	<p>
		<strong class="label"><?php _e( 'Topics', 'forumwp' ) ?></strong>
		<label class="screen-reader-text" for="fmwp_type"><?php _e( 'Topics', 'forumwp' ) ?></label>
		<span><?php echo $topics_count ?></span>
	</p>

	<p>
		<strong class="label"><?php _e( 'Replies', 'forumwp' ) ?></strong>
		<label class="screen-reader-text" for="fmwp_type"><?php _e( 'Replies', 'forumwp' ) ?></label>
		<span><?php echo $replies_count ?></span>
	</p>