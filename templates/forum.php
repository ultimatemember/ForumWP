<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topics_list_js'] = array(
	'actions'       => 'edit',
    'show_forum'    => false,
);

FMWP()->get_template_part( 'js/topics-list' );

$unlogged_class = FMWP()->shortcodes()->unlogged_class();

$forum_id = $fmwp_forum_args['id'];
$forum = get_post( $forum_id );

setup_postdata( $forum_id ); ?>

<div class="fmwp fmwp-forum-wrapper">
	<div class="fmwp-forum-head" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>">
		<?php if ( ! FMWP()->is_forum_page() ) {
			$wp_query->query_vars['fmwp_forum_info_args'] = array(
				'id' => $forum_id,
			);

			FMWP()->get_template_part( 'single-forum-info' );
		} ?>

		<span class="fmwp-forum-nav-bar">
			<span class="fmwp-forum-nav-line">
				<span class="fmwp-forum-nav-subline">
					<span class="fmwp-forum-sort-wrapper">
						<label>
							<?php _e( 'Sort:', 'forumwp' ) ?>
							<select class="fmwp-forum-sort">
								<option value="date_asc" <?php selected( $fmwp_forum_args['order'], 'date_asc' ) ?>><?php _e( 'Oldest to Newest', 'forumwp' ) ?></option>
								<option value="date_desc" <?php selected( $fmwp_forum_args['order'], 'date_desc' ) ?>><?php _e( 'Newest to Oldest', 'forumwp' ) ?></option>
								<option value="update_desc" <?php selected( $fmwp_forum_args['order'], 'update_desc' ) ?>><?php _e( 'Recently updated', 'forumwp' ) ?></option>
								<option value="views_desc" <?php selected( $fmwp_forum_args['order'], 'views_desc' ) ?>><?php _e( 'Most views', 'forumwp' ) ?></option>
								<option value="replies_desc" <?php selected( $fmwp_forum_args['order'], 'replies_desc' ) ?>><?php _e( 'Most replies', 'forumwp' ) ?></option>
								<option value="likes_desc" <?php selected( $fmwp_forum_args['order'], 'likes_desc' ) ?>><?php _e( 'Most likes', 'forumwp' ) ?></option>
							</select>
						</label>
					</span>

					<?php do_action( 'fmwp_single_forum_after_first_nav_line', $forum, $fmwp_forum_args ); ?>
				</span>
				<span class="fmwp-forum-nav-subline">
					<span class="fmwp-forum-search-bar">
						<label>
							<input type="text" value="" class="fmwp-forum-search-line" placeholder="<?php esc_attr_e( 'Search forum topics', 'forumwp' ) ?>" />
						</label>
						<input type="button" class="fmwp-search-topic" title="<?php esc_attr_e( 'Search in Forum', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
					</span>
				</span>
			</span>
		</span>
	</div>

	<div class="fmwp-forum-content">
		<?php FMWP()->get_template_part( 'archive-topic-header' );

		$classes = apply_filters( 'fmwp_topics_wrapper_classes', '' ); ?>

		<div class="fmwp-topics-wrapper<?php echo esc_attr( $classes ) ?>" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>"
			 data-order="<?php echo esc_attr( $fmwp_forum_args['order'] ) ?>">
		</div>
	</div>

	<div class="fmwp-forum-footer">
		<?php if ( $forum->post_status != 'fmwp_locked' ) {
			if ( is_user_logged_in() ) { ?>
				<input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
			<?php } else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
			<?php }
		} ?>
	</div>
</div>

<div class="clear"></div>

<?php
//Topics dropdown actions
$items = FMWP()->topic()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-topic-actions-dropdown', 'click', $items );

wp_reset_postdata();