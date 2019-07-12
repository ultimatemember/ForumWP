<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$show_forum = ( ! isset( $fmwp_topics_list_args['show_forum'] ) || 'yes' === $fmwp_topics_list_args['show_forum'] ) ? true : false;

$wp_query->query_vars['fmwp_topics_list_js'] = array(
	'actions'       => 'edit',
	'show_forum'    => $show_forum
);

FMWP()->get_template_part( 'js/topics-list' );


$unlogged_class = FMWP()->shortcodes()->unlogged_class();

$align = '';
if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) {
	if ( ! isset( $fmwp_topics_list_args['new_topic'] ) || 'yes' !== $fmwp_topics_list_args['new_topic'] ) {
		$align = 'fmwp-align-right';
	}
} ?>

<div class="fmwp fmwp-archive-topics-wrapper">
	<div class="fmwp-topics-list-head fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl <?php echo esc_attr( $align ) ?>">
		<?php if ( isset( $fmwp_topics_list_args['new_topic'] ) && 'yes' === $fmwp_topics_list_args['new_topic'] ) { ?>
			<?php if ( is_user_logged_in() ) {
				if ( FMWP()->user()->can_create_topic( $fmwp_topics_list_args['default_forum'] ) ) { ?>
					<input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
				<?php } else {
					echo apply_filters( 'fmwp_create_topic_disabled_text', "&nbsp;", $fmwp_topics_list_args['default_forum'] );
				}
			} else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
			<?php } ?>
		<?php } ?>

		<div class="fmwp-topics-list-head-line">
			<span class="fmwp-sort-wrapper">
				<label>
					<span><?php _e( 'Sort:', 'forumwp' ) ?>&nbsp;</span>
					<select class="fmwp-forum-sort">
						<option value="date_asc" <?php selected( $fmwp_topics_list_args['order'], 'date_asc' ) ?>><?php _e( 'Oldest to Newest', 'forumwp' ) ?></option>
						<option value="date_desc" <?php selected( $fmwp_topics_list_args['order'], 'date_desc' ) ?>><?php _e( 'Newest to Oldest', 'forumwp' ) ?></option>
						<option value="update_desc" <?php selected( $fmwp_topics_list_args['order'], 'update_desc' ) ?>><?php _e( 'Recently updated', 'forumwp' ) ?></option>
						<option value="views_desc" <?php selected( $fmwp_topics_list_args['order'], 'views_desc' ) ?>><?php _e( 'Most views', 'forumwp' ) ?></option>
						<option value="replies_desc" <?php selected( $fmwp_topics_list_args['order'], 'replies_desc' ) ?>><?php _e( 'Most replies', 'forumwp' ) ?></option>
						<option value="likes_desc" <?php selected( $fmwp_topics_list_args['order'], 'likes_desc' ) ?>><?php _e( 'Most likes', 'forumwp' ) ?></option>
					</select>
				</label>
			</span>

			<?php if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) { ?>
				<div class="fmwp-topics-search">
					<label><input type="text" value="" class="fmwp-topics-search-line" placeholder="<?php esc_attr_e( 'Search Topics', 'forumwp' ) ?>" /></label>
					<input type="button" class="fmwp-search-topic" title="<?php esc_attr_e( 'Search Topics', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
				</div>
			<?php } ?>
		</div>
	</div>

	<div class="fmwp-topics-list-head-mobile fmwp-responsive fmwp-ui-xs">
		<div class="fmwp-topics-list-head-line-mobile">
			<?php if ( isset( $fmwp_topics_list_args['new_topic'] ) && 'yes' === $fmwp_topics_list_args['new_topic'] ) { ?>
				<?php if ( is_user_logged_in() ) {
					if ( FMWP()->user()->can_create_topic( $fmwp_topics_list_args['default_forum'] ) ) { ?>
						<input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
					<?php } else {
						echo apply_filters( 'fmwp_create_topic_disabled_text', "&nbsp;", $fmwp_topics_list_args['default_forum'] );
					}
				} else { ?>
					<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
				<?php } ?>
			<?php } ?>

			<div class="fmwp-topics-list-head-subline-mobile">
				<span class="fmwp-sort-wrapper">
					<label>
						<span><?php _e( 'Sort:', 'forumwp' ) ?>&nbsp;</span>
						<select class="fmwp-topics-sort">
							<option value="date_asc" <?php selected( $fmwp_topics_list_args['order'], 'date_asc' ) ?>><?php _e( 'Oldest to Newest', 'forumwp' ) ?></option>
							<option value="date_desc" <?php selected( $fmwp_topics_list_args['order'], 'date_desc' ) ?>><?php _e( 'Newest to Oldest', 'forumwp' ) ?></option>
							<option value="update_desc" <?php selected( $fmwp_topics_list_args['order'], 'update_desc' ) ?>><?php _e( 'Recently updated', 'forumwp' ) ?></option>
							<option value="views_desc" <?php selected( $fmwp_topics_list_args['order'], 'views_desc' ) ?>><?php _e( 'Most views', 'forumwp' ) ?></option>
							<option value="replies_desc" <?php selected( $fmwp_topics_list_args['order'], 'replies_desc' ) ?>><?php _e( 'Most replies', 'forumwp' ) ?></option>
							<option value="likes_desc" <?php selected( $fmwp_topics_list_args['order'], 'likes_desc' ) ?>><?php _e( 'Most likes', 'forumwp' ) ?></option>
						</select>
					</label>
				</span>

				<?php if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) { ?>
					<span class="fmwp-search-toggle" title="<?php esc_attr_e( 'Search', 'forumwp' ); ?>">
						<i class="fas fmwp-fa-search"></i>
					</span>
				<?php } ?>
			</div>
		</div>

		<?php if ( isset( $fmwp_topics_list_args['search'] ) && 'yes' === $fmwp_topics_list_args['search'] ) { ?>
			<div class="fmwp-topics-list-head-line-mobile fmwp-search-wrapper">
				<div class="fmwp-topics-search">
					<label><input type="text" value="" class="fmwp-topics-search-line" placeholder="<?php esc_attr_e( 'Search Topics', 'forumwp' ) ?>"/></label>
					<input type="button" class="fmwp-search-topic" title="<?php esc_attr_e( 'Search Topics', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
				</div>
			</div>
		<?php } ?>
	</div>

	<?php FMWP()->get_template_part( 'archive-topic-header' );

	$classes = apply_filters( 'fmwp_topics_wrapper_classes', '' ); ?>

	<div class="fmwp-topics-wrapper<?php echo esc_attr( $classes ) ?>" data-fmwp_forum_id="<?php echo ( ! empty( $fmwp_topics_list_args['forum_id'] ) ) ? esc_attr( $fmwp_topics_list_args['forum_id'] ) : '' ?>" data-order="<?php echo ( ! empty( $fmwp_topics_list_args['order'] ) ) ? esc_attr( $fmwp_topics_list_args['order'] ) : '' ?>"
		 data-topic_tag_id="<?php if ( isset( $fmwp_topics_list_args['tag'] ) ) { echo esc_attr( $fmwp_topics_list_args['tag'] ); } ?>"
		 data-status="<?php if ( isset( $fmwp_topics_list_args['status'] ) ) { echo esc_attr( $fmwp_topics_list_args['status'] ); } ?>"
		 data-type="<?php if ( isset( $fmwp_topics_list_args['type'] ) ) { echo esc_attr( $fmwp_topics_list_args['type'] ); } ?>">
	</div>

	<div class="fmwp-topics-list-footer">
		<?php if ( isset( $fmwp_topics_list_args['new_topic'] ) && 'yes' === $fmwp_topics_list_args['new_topic'] ) { ?>
			<?php if ( is_user_logged_in() ) {
				if ( FMWP()->user()->can_create_topic( $fmwp_topics_list_args['default_forum'] ) ) { ?>
					<input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
				<?php } else {
					echo apply_filters( 'fmwp_create_topic_disabled_text', '', $fmwp_topics_list_args['default_forum'] );
				}
			} else { ?>
				<input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
			<?php } ?>
		<?php } ?>
	</div>
</div>
<div class="clear"></div>

<?php //Topics dropdown actions
FMWP()->shortcodes()->dropdown_menu( '.fmwp-topic-actions-dropdown', 'click' );