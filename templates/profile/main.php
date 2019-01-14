<?php if ( ! defined( 'ABSPATH' ) ) exit;


$menu_items = array(
	'profile'       => __( 'Profile', 'forumwp' ),
	'topics'        => __( 'Topics', 'forumwp' ),
	'replies'       => __( 'Replies', 'forumwp' ),
	'likes'         => __( 'Likes', 'forumwp' ),
	'bookmarks'     => __( 'Bookmarks', 'forumwp' ),
	'edit_profile'  => __( 'Edit Profile', 'forumwp' ),
);


$user_id = get_query_var( 'fmwp-user' );
if ( empty( $user_id ) ) {
	$user_id = get_current_user_id();
}

$user = get_userdata( $user_id ); ?>

<div>
	<div class="">
		<div>
			<?php echo get_avatar( $user_id ) ?>
		</div>
		<div>
			<ul>
				<?php foreach ( $menu_items as $tab => $item ) { ?>
					<li>
						<a href="javascript:void(0);" data-tab="<?php echo esc_attr( $tab ) ?>" title="<?php echo esc_attr( $item ) ?>">
							<?php echo $item ?>
						</a>
					</li>
				<?php } ?>
			</ul>
		</div>
	</div>
	<div class="">
		<h2><?php echo $user->display_name ?></h2>
		<div>Main Content</div>
	</div>
</div>
