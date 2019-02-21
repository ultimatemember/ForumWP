<?php if ( ! defined( 'ABSPATH' ) ) exit;

$active_tab = get_query_var( 'fmwp_profiletab' );
$active_tab = empty( $active_tab ) ? 'profile' : $active_tab;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$menu_items = FMWP()->profile()->get_profile_tabs( $user );
foreach ( $menu_items as $tab => $item ) {
	if ( $tab == $active_tab ) {
		continue;
	}

	FMWP()->shortcodes()->get_template_part( 'profile/js/' . $tab );
} ?>

<div class="fmwp-profile-wrapper" data-user_id="<?php echo esc_attr( $user->ID ) ?>">
	<div class="fmwp-profile-nav">
		<div class="fmwp-profile-avatar">
			<a href="<?php echo FMWP()->user()->get_profile_link( $user->ID ) ?>"><?php echo FMWP()->user()->get_avatar( $user->ID, 'inline', 100 ) ?></a>
		</div>
		<ul class="fmwp-profile-menu">
			<?php foreach ( $menu_items as $tab => $item ) { ?>
				<li class="<?php if ( $tab == $active_tab ) { ?>fmwp-active-tab<?php } ?>">
					<a href="<?php echo esc_attr( $item['link'] ) ?>" class="fmwp-profile-tab-link" data-tab="<?php echo esc_attr( $tab ) ?>" title="<?php echo esc_attr( $item['title'] ) ?>">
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
		<?php FMWP()->ajax_loader( 50 ); ?>
	</div>
	<div class="clear"></div>
</div>
