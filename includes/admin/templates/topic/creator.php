<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $post, $post_id;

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
			<a href="#" title="<?php echo esc_attr( $author->display_name ) ?>"><?php echo $author->display_name ?></a>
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

<p>
	<a href="javascript:void(0);" title="<?php esc_attr_e( 'Change the topic\'s author', 'forumwp' ) ?>">
		<?php _e( 'Change', 'forumwp' ) ?>
	</a>
</p>

<?php $users = get_users( array(
	'fields'    => array( 'ID', 'user_login' ),
	'number'    => -1,
) );

$users_options = array( ''  => __( '- No User -', 'forumwp' ) );
foreach ( $users as $user ) {
	$users_options[ $user->ID ] = $user->user_login;
} ?>
<div class="fmwp-admin-metabox">
	<?php FMWP()->admin()->forms( array(
		'class'     => 'fmwp-topic-creator fmwp-top-label',
		'prefix_id' => 'fmwp_metadata',
		'fields'    => array(
			array(
				'id'        => 'fmwp_assign_user',
				'type'      => 'select',
				'label'     => __( 'Assign User', 'forumwp' ),
				'options'   => $users_options,
				'value'     => get_post_meta( $post_id, 'fmwp_assign_user', true ),
			),
		)
	) )->display(); ?>

	<div class="clear"></div>
</div>
