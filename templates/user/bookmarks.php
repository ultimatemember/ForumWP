<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$tab = ! empty( $fmwp_user_bookmarks_args['tab'] ) ? $fmwp_user_bookmarks_args['tab'] : false;
$user_id = ! empty( $fmwp_user_bookmarks_args['user_id'] ) ? $fmwp_user_bookmarks_args['user_id'] : get_current_user_id();

$active_subtab = isset( $_GET['fmwp_bookmarks'] ) ? $_GET['fmwp_bookmarks'] : $tab;
$active_subtab = ! empty( $active_subtab ) ? $active_subtab : 'topics'; ?>

<div class="fmwp-user-bookmarks fmwp" data-user_id="<?php echo esc_attr( $user_id ) ?>" data-active_tab="<?php echo esc_attr( $active_subtab ) ?>">
	<?php if ( empty( $tab ) ) { ?>
		<ul class="fmwp-user-submenu">
			<li class="<?php if ( 'topics' == $active_subtab ) { ?>fmwp-active-tab<?php } ?>">
				<a href="<?php echo esc_attr( add_query_arg( array( 'fmwp_bookmarks' => 'topics' ), FMWP()->rewrite()->get_current_url() ) ) ?>" class="fmwp-user-load-content-link" data-tab="topics" title="<?php esc_attr_e( 'Topics', 'forumwp' ) ?>">
					<?php _e( 'Topics', 'forumwp' ) ?>
				</a>
			</li>
			<li class="<?php if ( 'replies' == $active_subtab ) { ?>fmwp-active-tab<?php } ?>">
				<a href="<?php echo esc_attr( add_query_arg( array( 'fmwp_bookmarks' => 'replies' ), FMWP()->rewrite()->get_current_url() ) ) ?>" class="fmwp-user-load-content-link" data-tab="replies" title="<?php esc_attr_e( 'Replies', 'forumwp' ) ?>">
					<?php _e( 'Replies', 'forumwp' ) ?>
				</a>
			</li>
		</ul>
	<?php } ?>

	<?php if ( empty( $tab ) || $tab == 'topics' ) { ?>
		<div class="fmwp-user-subtab-content fmwp-user-topics-bookmarks-wrapper">
			<?php $wp_query->query_vars['fmwp_topics_list_js'] = array(
				'type'          => 'bookmarks',
				'actions'       => 'bookmark',
				'show_forum'    => ! empty( FMWP()->options()->get( 'show_forum' ) ) ? true : false,
			);

			FMWP()->get_template_part( 'js/topics-list' );

			FMWP()->get_template_part( 'archive-topic-header' );

			$classes = apply_filters( 'fmwp_topics_wrapper_classes', '' ); ?>

			<div class="fmwp-topics-wrapper<?php echo esc_attr( $classes ) ?>"></div>
		</div>
	<?php } ?>

	<?php if ( empty( $tab ) || $tab == 'replies' ) { ?>
		<div class="fmwp-user-subtab-content fmwp-user-replies-bookmarks-wrapper">
			<?php $wp_query->query_vars['fmwp_replies_list_js'] = array(
				'type'              => 'bookmarks',
				'actions'           => 'bookmark',
				'show_footer'       => false,
				'show_reply_title'  => true,
			);

			FMWP()->get_template_part( 'js/replies-list' ); ?>

			<div class="fmwp-replies-wrapper"></div>
		</div>
	<?php } ?>
</div>