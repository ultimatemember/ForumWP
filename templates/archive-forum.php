<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_forums_list_js'] = array(
	'actions'   => 'edit',
);

FMWP()->get_template_part( 'js/forums-list' );

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
}

$align = '';
if ( isset( $fmwp_forums_list_args['search'] ) && 'yes' === $fmwp_forums_list_args['search'] ) {
	if ( ! isset( $fmwp_forums_list_args['new_forum'] ) || 'yes' !== $fmwp_forums_list_args['new_forum'] ) {
		$align = 'fmwp-align-right';
	}
} ?>

<div class="fmwp fmwp-archive-forums-wrapper">
	<div class="fmwp-forums-list-head <?php echo esc_attr( $align ) ?>">
		<?php if ( isset( $fmwp_forums_list_args['new_forum'] ) && 'yes' === $fmwp_forums_list_args['new_forum'] ) { ?>
			<?php if ( is_user_logged_in() ) { ?>
				<input type="button" class="fmwp-create-forum" title="<?php esc_attr_e( 'Create a new forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New forum', 'forumwp' ) ?>" />
			<?php } else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New forum', 'forumwp' ) ?>" />
			<?php } ?>
		<?php }

		if ( isset( $fmwp_forums_list_args['search'] ) && 'yes' === $fmwp_forums_list_args['search'] ) { ?>
			<div class="fmwp-forums-search">
				<label><input type="text" value="" class="fmwp-forums-search-line" /></label>
				<input type="button" class="fmwp-search-forum" title="<?php esc_attr_e( 'Search Forums', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
			</div>
		<?php } ?>
	</div>

	<div class="fmwp-forums-wrapper-heading">
		<span class="fmwp-forum-head-line fmwp-forum-col-forum">
			<?php _e( 'Forum', 'forumwp' ) ?>
		</span>
		<span class="fmwp-forum-head-line">
			<span class="fmwp-forum-col-topics"><?php _e( 'Topics', 'forumwp' ) ?></span>
			<span class="fmwp-forum-col-replies"><?php _e( 'Replies', 'forumwp' ) ?></span>
			<span class="fmwp-forum-col-updated"><?php _e( 'Updated', 'forumwp' ) ?></span>
		</span>
	</div>

	<div class="fmwp-forums-wrapper" data-category_id="<?php if ( isset( $fmwp_forums_list_args['category'] ) ) { echo esc_attr( $fmwp_forums_list_args['category'] ); } ?>"></div>

	<div class="fmwp-forums-list-footer">
		<?php if ( isset( $fmwp_forums_list_args['new_forum'] ) && 'yes' === $fmwp_forums_list_args['new_forum'] ) { ?>
			<?php if ( is_user_logged_in() ) { ?>
				<input type="button" class="fmwp-create-forum" title="<?php esc_attr_e( 'Create a new forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New forum', 'forumwp' ) ?>" />
			<?php } else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New forum', 'forumwp' ) ?>" />
			<?php } ?>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<?php //Topics dropdown actions
$items = FMWP()->forum()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-forum-actions-dropdown', 'click', $items );