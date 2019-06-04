<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', urldecode( $user_login ) );

$active_tab = get_query_var( 'fmwp_profiletab' );
$active_tab = empty( $active_tab ) ? 'topics' : $active_tab;

$active_subtab = false;
$submenu_items = FMWP()->profile()->get_profile_subtabs( $user, $active_tab );
if ( ! empty( $submenu_items ) ) {
	$slug_array = array_keys( $submenu_items );
	$active_subtab = get_query_var( 'fmwp_profilesubtab' );
	$active_subtab = empty( $active_subtab ) ? $slug_array[0] : $active_subtab;
}

$menu_items = FMWP()->profile()->get_profile_tabs( $user );
foreach ( $menu_items as $tab => $item ) {
	$submenus = FMWP()->profile()->get_profile_subtabs( $user, $tab );

	if ( ! $item['ajax'] || $tab == $active_tab ) {
		if ( ! empty( $submenus ) ) {
			foreach ( $submenus as $subtab => $subitem ) {
				FMWP()->get_template_part( 'profile/js/' . $tab . '/' . $subtab );
			}
		}

		continue;
	}

	if ( empty( $submenus ) ) {
		FMWP()->get_template_part( 'profile/js/' . $tab );
	} else {
		foreach ( $submenus as $subtab => $subitem ) {
			FMWP()->get_template_part( 'profile/js/' . $tab . '/' . $subtab );
		}
	}
} ?>

<div class="fmwp fmwp-profile-wrapper" data-user_id="<?php echo esc_attr( $user->ID ) ?>">

	<!-- Mobile -->
	<?php FMWP()->get_template_part( 'profile/main-mobile' ); ?>

	<!-- Desktop -->
	<div class="fmwp-profile-nav fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
		<div class="fmwp-profile-avatar">
			<a href="<?php echo FMWP()->user()->get_profile_link( $user->ID ) ?>">
				<?php echo FMWP()->user()->get_avatar( $user->ID, 'inline', 300 ) ?>
			</a>
		</div>
		<ul class="fmwp-profile-menu">
			<?php foreach ( $menu_items as $tab => $item ) { ?>
				<li class="<?php if ( $tab == $active_tab ) { ?>fmwp-active-tab<?php } ?>">
					<a href="<?php echo esc_attr( $item['link'] ) ?>" class="fmwp-profile-load-content-link fmwp-profile-tab-link" data-tab="<?php echo esc_attr( $tab ) ?>" data-ajax="<?php echo (int) $item['ajax'] ?>" title="<?php echo esc_attr( $item['title'] ) ?>">
						<?php echo $item['title'] ?>
					</a>
				</li>
			<?php } ?>
		</ul>
	</div>


	<div class="fmwp-profile-content fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl" data-active_tab="<?php echo esc_attr( $active_tab ) ?>">
		<span class="fmwp-profile-top-content">
			<span class="fmwp-profile-username"><?php echo $user->user_login ?></span>
			<span class="fmwp-profile-user-stats fmwp-profile-user-top-info">
				<span>
					<?php $topics = FMWP()->user()->get_topics_count( $user->ID );
					printf( _n( '%s topic', '%s topics', $topics, 'forumwp' ), $topics ); ?>
				</span>
				<span>
					<?php $replies = FMWP()->user()->get_replies_count( $user->ID );
					printf( _n( '%s reply', '%s replies', $replies, 'forumwp' ), $replies ); ?>
				</span>
			</span>

			<span class="fmwp-profile-user-top-info">
				<?php printf( __( 'Joined: %s', 'forumwp' ), date_i18n( FMWP()->datetime_format( 'date' ), strtotime( $user->user_registered ) ) ) ?>
			</span>

			<?php if ( ! empty( $user->user_url ) ) { ?>
				<span class="fmwp-profile-user-top-info">
					<?php _e( 'Website:', 'forumwp' ) ?> <a href="<?php echo esc_attr( $user->user_url ) ?>"><?php echo $user->user_url ?></a>
				</span>
			<?php }

			$user_description = get_user_meta( $user->ID, 'description', true ); ?>

			<span class="fmwp-profile-user-description fmwp-profile-user-top-info"><?php echo nl2br( $user_description ) ?></span>
		</span>

		<?php foreach ( $menu_items as $tab => $item ) {

			if ( $item['ajax'] && $tab != $active_tab ) {
				continue;
			}

			$active_subtab = false;
			$submenu_items = FMWP()->profile()->get_profile_subtabs( $user, $tab );

            if ( ! empty( $submenu_items ) ) {
                $slug_array = array_keys( $submenu_items );
                $active_subtab = get_query_var( 'fmwp_profilesubtab' );
                $active_subtab = empty( $active_subtab ) ? $slug_array[0] : $active_subtab;
            } ?>

			<div class="fmwp-profile-tab-content fmwp-profile-<?php echo esc_attr( $tab ) ?>-content" data-tab="<?php echo esc_attr( $tab ) ?>" data-ajax="<?php echo (int) $item['ajax'] ?>" <?php if ( ! empty( $active_subtab ) ) { ?>data-active_subtab="<?php echo esc_attr( $active_subtab ) ?>"<?php } ?>>

				<?php if ( ! empty( $submenu_items ) ) { ?>

					<ul class="fmwp-profile-submenu">
						<?php foreach ( $submenu_items as $subtab => $sub_item ) { ?>
							<li class="<?php if ( $subtab == $active_subtab ) { ?>fmwp-active-tab<?php } ?>">
								<a href="<?php echo esc_attr( $sub_item['link'] ) ?>" class="fmwp-profile-load-content-link fmwp-profile-subtab-link" data-tab="<?php echo esc_attr( $subtab ) ?>" title="<?php echo esc_attr( $sub_item['title'] ) ?>">
									<?php echo $sub_item['title'] ?>
								</a>
							</li>
						<?php } ?>
					</ul>

					<?php foreach ( $submenu_items as $subtab => $sub_item ) {
						FMWP()->get_template_part( 'profile/' . $tab . '/' . $subtab );
					}
				} else {
					FMWP()->get_template_part( 'profile/' . $tab );
				}

				FMWP()->ajax_loader( 50 ); ?>
			</div>

		<?php }

		FMWP()->ajax_loader( 50 ); ?>
	</div>

	<div class="clear"></div>
</div>