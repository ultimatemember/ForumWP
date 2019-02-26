<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$active_subtab = false;
$submenu_items = FMWP()->profile()->get_profile_subtabs( $user, 'subscriptions' );
if ( ! empty( $submenu_items ) ) {
	$slug_array = array_keys( $submenu_items );
	$active_subtab = get_query_var( 'fmwp_profilesubtab' );
	$active_subtab = empty( $active_subtab ) ? $slug_array[0] : $active_subtab;
} ?>


<div class="fmwp-profile-subscriptions-wrapper">
	<?php FMWP()->shortcodes()->get_template_part( 'profile/subscriptions/' . $active_subtab );

	FMWP()->ajax_loader( 50 ); ?>
</div>