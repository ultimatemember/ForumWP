<?php if ( ! defined( 'ABSPATH' ) ) exit;

$stats_cols = array(
	'topics'    => __( 'Topics', 'forumwp' ),
	'replies'   => __( 'Replies', 'forumwp' ),
	'updated'   => __( 'Updated', 'forumwp' ),
);
$stats_cols = apply_filters( 'fmwp_forums_header_columns', $stats_cols ); ?>

<div class="fmwp-forums-wrapper-heading">
	<span class="fmwp-forum-head-line fmwp-forum-col-forum">
		<?php _e( 'Forum', 'forumwp' ) ?>
	</span>
	<span class="fmwp-forum-head-line">
		<?php foreach ( $stats_cols as $key => $title ) { ?>
			<span class="fmwp-forum-col-<?php echo esc_attr( $key ) ?>"><?php echo $title ?></span>
		<?php } ?>
	</span>
</div>
