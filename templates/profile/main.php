<?php if ( ! defined( 'ABSPATH' ) ) exit;

$active_tab = get_query_var( 'fmwp_profiletab' );
$active_tab = empty( $active_tab ) ? 'profile' : $active_tab;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$menu_items = array(
	'profile'       => array(
		'title' => __( 'Profile', 'forumwp' ),
		'link'  => FMWP()->user()->get_profile_link( $user->ID ),
	),
	'topics'        => array(
		'title' => __( 'Topics', 'forumwp' ),
		'link' => FMWP()->user()->get_profile_link( $user->ID, 'topics' ),
	),
	'replies'       => array(
		'title' => __( 'Replies', 'forumwp' ),
		'link' => FMWP()->user()->get_profile_link( $user->ID, 'replies' ),
	),
	'likes'         => array(
		'title' => __( 'Likes', 'forumwp' ),
		'link' => FMWP()->user()->get_profile_link( $user->ID, 'likes' ),
	),
	'bookmarks'     => array(
		'title' => __( 'Bookmarks', 'forumwp' ),
		'link' => FMWP()->user()->get_profile_link( $user->ID, 'bookmarks' ),
	),
);

if ( is_user_logged_in() && $user->ID == get_current_user_id() ) {
	$menu_items['edit'] = array(
		'title' => __( 'Edit Profile', 'forumwp' ),
		'link' => FMWP()->user()->get_profile_link( $user->ID, 'edit' ),
	);
} ?>

<div class="fmwp-profile-wrapper">
	<div class="fmwp-profile-nav">
		<div class="fmwp-profile-avatar">
			<?php echo FMWP()->user()->get_avatar( $user->ID, 'inline', 100 ) ?>
		</div>
		<ul class="fmwp-profile-menu">
			<?php foreach ( $menu_items as $tab => $item ) { ?>
				<li class="<?php if ( $tab == $active_tab ) { ?>fmwp-active-tab<?php } ?>">
					<a href="<?php echo esc_attr( $item['link'] ) ?>" data-tab="<?php echo esc_attr( $tab ) ?>" title="<?php echo esc_attr( $item['title'] ) ?>">
						<?php echo $item['title'] ?>
					</a>
				</li>
			<?php } ?>
		</ul>
	</div>
	<div class="fmwp-profile-content">
		<span class="fmwp-profile-username"><?php echo $user->user_login ?></span>
		<div id="fmwp-profile-<?php echo esc_attr( $active_tab ) ?>-content" class="fmwp-profile-tab-content">
			<?php FMWP()->shortcodes()->get_template_part( 'profile/' . $active_tab ); ?>
		</div>
		<?php /*foreach ( $menu_items as $tab => $item ) { */?><!--
			<div id="fmwp-profile-<?php /*echo esc_attr( $tab ) */?>-content" class="fmwp-profile-tab-content">
				<?php /*FMWP()->shortcodes()->get_template_part( 'profile/' . $tab ); */?>
			</div>
		--><?php /*} */?>
	</div>
	<div class="clear"></div>
</div>
