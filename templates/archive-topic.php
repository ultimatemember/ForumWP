<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topics_list_js'] = array(
	'actions'   => 'edit',
);

FMWP()->get_template_part( 'js/topics-list' );


$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
}

$align = '';
if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) {
	if ( ! isset( $fmwp_topics_list_args['new_topic'] ) || 'yes' !== $fmwp_topics_list_args['new_topic'] ) {
		$align = 'fmwp-align-right';
	}
} ?>

<div class="fmwp fmwp-archive-topics-wrapper">
	<div class="fmwp-topics-list-head <?php echo esc_attr( $align ) ?>">
		<?php if ( isset( $fmwp_topics_list_args['new_topic'] ) && 'yes' === $fmwp_topics_list_args['new_topic'] ) { ?>
			<?php if ( is_user_logged_in() ) { ?>
				<input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
			<?php } else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
			<?php } ?>
		<?php }

		if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) { ?>
			<div class="fmwp-topics-search">
				<label><input type="text" value="" class="fmwp-topics-search-line" /></label>
				<input type="button" class="fmwp-search-topic" title="<?php esc_attr_e( 'Search Topics', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
			</div>
		<?php } ?>
	</div>

	<div class="fmwp-topics-wrapper-heading">
		<span class="fmwp-topic-head-line fmwp-topic-col-topic">
			<?php _e( 'Topic', 'forumwp' ) ?>
		</span>
		<span class="fmwp-topic-head-line">
			<span class="fmwp-topic-col-people"><?php _e( 'People', 'forumwp' ) ?></span>
			<span class="fmwp-topic-col-replies"><?php _e( 'Replies', 'forumwp' ) ?></span>
			<span class="fmwp-topic-col-likes"><?php _e( 'Likes', 'forumwp' ) ?></span>
			<span class="fmwp-topic-col-views"><?php _e( 'Views', 'forumwp' ) ?></span>
			<span class="fmwp-topic-col-updated"><?php _e( 'Updated', 'forumwp' ) ?></span>
		</span>
	</div>

	<div class="fmwp-topics-wrapper" data-fmwp_forum_id="<?php echo ( ! empty( $fmwp_topics_list_args['forum_id'] ) ) ? esc_attr( $fmwp_topics_list_args['forum_id'] ) : '' ?>" data-order="<?php echo ( ! empty( $fmwp_topics_list_args['order'] ) ) ? esc_attr( $fmwp_topics_list_args['order'] ) : '' ?>"
		 data-topic_tag_id="<?php if ( isset( $fmwp_topics_list_args['tag'] ) ) { echo esc_attr( $fmwp_topics_list_args['tag'] ); } ?>"
		 data-status="<?php if ( isset( $fmwp_topics_list_args['status'] ) ) { echo esc_attr( $fmwp_topics_list_args['status'] ); } ?>"
		 data-type="<?php if ( isset( $fmwp_topics_list_args['type'] ) ) { echo esc_attr( $fmwp_topics_list_args['type'] ); } ?>">
	</div>

	<div class="fmwp-topics-list-footer">
		<?php if ( isset( $fmwp_topics_list_args['new_topic'] ) && 'yes' === $fmwp_topics_list_args['new_topic'] ) { ?>
			<?php if ( is_user_logged_in() ) { ?>
				<input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
			<?php } else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
			<?php } ?>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<?php //Topics dropdown actions
$items = FMWP()->topic()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-topic-actions-dropdown', 'click', $items );