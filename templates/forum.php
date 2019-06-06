<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topics_list_js'] = array(
	'actions'   => 'edit',
);

FMWP()->get_template_part( 'js/topics-list' );

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
} ?>

<?php $forum_id = $fmwp_forum_args['id'];
$forum = get_post( $forum_id );

$forum_link = get_permalink( $forum_id );

$author = get_userdata( $forum->post_author );
$author_link = FMWP()->user()->get_profile_link( $forum->post_author );

setup_postdata( $forum_id );

$featured = get_the_post_thumbnail( $forum_id, 'thumbnail' );

$icon = false;
$icon_color = false;
$icon_bgcolor = false;
if ( empty( $featured ) ) {
	$icon = get_post_meta( $forum_id, 'fmwp_icon', true );
	if ( ! empty( $icon ) ) {
		$icon_bgcolor = get_post_meta( $forum_id, 'fmwp_icon_bgcolor', true );
		$icon_bgcolor = empty( $icon_bgcolor ) ? '#000' : $icon_bgcolor;

		$icon_color = get_post_meta( $forum_id, 'fmwp_icon_color', true );
		$icon_color = empty( $icon_color ) ? '#fff' : $icon_color;
	}
} ?>

<div class="fmwp fmwp-forum-wrapper">
	<div class="fmwp-forum-head" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>">
		<?php if ( ! FMWP()->is_forum_page() ) { ?>
			<span class="fmwp-forum-info">
				<?php if ( ! empty( $featured ) ) { ?>
					<span class="fmwp-forum-avatar">
						<?php echo $featured; ?>
					</span>
				<?php } elseif ( ! empty( $icon ) ) { ?>
					<div class="fmwp-forum-avatar fmwp-forum-icon" style="color: <?php echo esc_attr( $icon_color ) ?>; background-color: <?php echo esc_attr( $icon_bgcolor ) ?>;">
						<i class="fas fmwp-fa-<?php echo esc_attr( $icon ) ?>"></i>
					</div>
				<?php } ?>
				<span class="fmwp-forum-data">
					<span class="fmwp-forum-data-line">
						<h3><?php echo $forum->post_title ?></h3>
						<?php if ( FMWP()->options()->get( 'forum_categories' ) ) {
							$forum_categories = FMWP()->forum()->get_categories( $forum->ID );
							if ( count( $forum_categories ) ) { ?>
								<span class="fmwp-forum-categories">
									<?php foreach ( $forum_categories as $category ) { ?>
										<span class="fmwp-forum-category">
											<a href="<?php echo esc_attr( get_term_link( $category->term_id, 'fmwp_forum_category' ) ) ?>">
												<?php echo $category->name ?>
											</a>
										</span>
									<?php } ?>
								</span>
							<?php }
						}

						if ( $forum->post_status != 'fmwp_locked' ) {
                            if ( is_user_logged_in() ) { ?>
                                <input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
                            <?php } else { ?>
                                <input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
                            <?php }
						} ?>
					</span>
					<span class="fmwp-forum-data-line fmwp-forum-content"><?php the_content() ?></span>
				</span>
			</span>
		<?php } ?>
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
					<?php if ( FMWP()->is_feature_enabled( 'subscriptions' ) ) { ?>
                        <span class="fmwp-forum-subscribe <?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { ?>fmwp-forum-subscribed<?php } ?> fmwp-tip-n <?php echo $unlogged_class ?>" title="<?php if ( FMWP()->forum()->is_subscribed( $forum->ID, get_current_user_id() ) ) { esc_attr_e( 'Turn off notifications', 'forumwp' ); } else { esc_attr_e( 'Turn on notifications', 'forumwp' ); } ?>" data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>" data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
							<i class="far fmwp-fa-bell"></i>
							<i class="fas fmwp-fa-bell"></i>
						</span>
					<?php } ?>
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

		<div class="fmwp-topics-wrapper" data-fmwp_forum_id="<?php echo esc_attr( $fmwp_forum_args['id'] ) ?>"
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