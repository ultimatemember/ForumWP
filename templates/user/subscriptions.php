<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$tab = ! empty( $fmwp_user_subscriptions_args['tab'] ) ? $fmwp_user_subscriptions_args['tab'] : false;
$user_id = ! empty( $fmwp_user_subscriptions_args['user_id'] ) ? $fmwp_user_subscriptions_args['user_id'] : get_current_user_id();

$active_subtab = isset( $_GET['fmwp_subscriptions'] ) ? $_GET['fmwp_subscriptions'] : $tab;
$active_subtab = ! empty( $active_subtab ) ? $active_subtab : 'forums'; ?>

<div class="fmwp-user-subscriptions fmwp" data-user_id="<?php echo esc_attr( $user_id ) ?>" data-active_tab="<?php echo esc_attr( $active_subtab ) ?>">
	<?php if ( empty( $tab ) ) { ?>
		<ul class="fmwp-user-submenu">
			<li class="<?php if ( 'forums' == $active_subtab ) { ?>fmwp-active-tab<?php } ?>">
				<a href="<?php echo esc_attr( add_query_arg( array( 'fmwp_subscriptions' => 'forums' ), FMWP()->rewrite()->get_current_url() ) ) ?>" class="fmwp-user-load-content-link" data-tab="forums" title="<?php esc_attr_e( 'Forums', 'forumwp' ) ?>">
					<?php _e( 'Forums', 'forumwp' ) ?>
				</a>
			</li>
			<li class="<?php if ( 'topics' == $active_subtab ) { ?>fmwp-active-tab<?php } ?>">
				<a href="<?php echo esc_attr( add_query_arg( array( 'fmwp_subscriptions' => 'topics' ), FMWP()->rewrite()->get_current_url() ) ) ?>" class="fmwp-user-load-content-link" data-tab="topics" title="<?php esc_attr_e( 'Topics', 'forumwp' ) ?>">
					<?php _e( 'Topics', 'forumwp' ) ?>
				</a>
			</li>
		</ul>
	<?php } ?>

	<?php if ( empty( $tab ) || $tab == 'forums' ) { ?>
		<div class="fmwp-user-subtab-content fmwp-user-forums-subscriptions-wrapper">
			<?php $wp_query->query_vars['fmwp_forums_list_js'] = array(
				'type'      => 'subscriptions',
				'actions'   => 'subscription',
			);

			FMWP()->get_template_part( 'js/forums-list' );

			FMWP()->get_template_part( 'archive-forum-header' ); ?>

			<div class="fmwp-forums-wrapper"></div>
		</div>
	<?php } ?>

	<?php if ( empty( $tab ) || $tab == 'topics' ) { ?>
		<div class="fmwp-user-subtab-content fmwp-user-topics-subscriptions-wrapper">
			<?php $wp_query->query_vars['fmwp_topics_list_js'] = array(
				'type'          => 'subscriptions',
				'actions'       => 'subscription',
				'show_forum'    => ! empty( FMWP()->options()->get( 'show_forum' ) ) ? true : false,
			);

			FMWP()->get_template_part( 'js/topics-list' );

			FMWP()->get_template_part( 'archive-topic-header' );

			$classes = apply_filters( 'fmwp_topics_wrapper_classes', '' ); ?>

			<div class="fmwp-topics-wrapper<?php echo esc_attr( $classes ) ?>"></div>
		</div>
	<?php } ?>
</div>