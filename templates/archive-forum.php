<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_forums_list_js'] = array(
	'actions'   => 'edit',
);

FMWP()->get_template_part( 'js/forums-list' );
$unlogged_class = FMWP()->frontend()->shortcodes()->unlogged_class();

$align = '';
if ( isset( $fmwp_forums_list_args['search'] ) && 'yes' === $fmwp_forums_list_args['search'] ) {
	if ( ! isset( $fmwp_forums_list_args['new_forum'] ) || 'yes' !== $fmwp_forums_list_args['new_forum'] ) {
		$align = 'fmwp-align-right';
	}
}
$order = ! empty( $fmwp_forums_list_args['order'] ) ? $fmwp_forums_list_args['order'] : 'date_desc'; ?>

<div class="fmwp fmwp-archive-forums-wrapper <?php if ( ! empty( $unlogged_class ) ) { ?>fmwp-unlogged-data<?php } ?>" data-order="<?php echo esc_attr( $order ) ?>">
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

	<?php global $wp_query;
	$wp_query->query_vars['fmwp_archive_forum_args'] = array( 'category_id' => $fmwp_forums_list_args['category'] );

	FMWP()->get_template_part( 'archive-forum-header' ); ?>

	<div class="fmwp-forums-wrapper" data-category_id="<?php if ( isset( $fmwp_forums_list_args['category'] ) ) { echo esc_attr( $fmwp_forums_list_args['category'] ); } ?>" data-with_subcategories="<?php echo isset( $fmwp_forums_list_args['with_sub'] ) ? esc_attr( $fmwp_forums_list_args['with_sub'] ) : 0 ?>" data-no-forums-text="<?php esc_attr_e( 'No forums have been created.', 'forumwp' ) ?>"></div>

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

<?php //Forums dropdown actions wrapper
FMWP()->frontend()->shortcodes()->dropdown_menu( '.fmwp-forum-actions-dropdown', 'click' );