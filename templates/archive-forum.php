<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
} ?>

<script type="text/html" id="tmpl-fmwp-forums-list">
	<# if ( data.forums.length > 0 ) { #>
		<# _.each( data.forums, function( forum, key, list ) { #>
			<div class="fmwp-forum-row" data-forum_id="{{{forum.forum_id}}}">
                <div class="fmwp-forum-row-lines">

                    <div class="fmwp-forum-row-line fmwp-forum-primary-data">

                        <# if ( forum.thumbnail ) { #>
                            <div class="fmwp-forum-avatar">{{{forum.thumbnail}}}</div>
                        <# } else if ( forum.icon ) { #>
                            <div class="fmwp-forum-avatar fmwp-forum-icon" style="color: {{{forum.icon_color}}}; background-color: {{{forum.icon_bgcolor}}};">
                                <i class="fas fmwp-fa-{{{forum.icon}}}"></i>
                            </div>
                        <# } #>
                        <div class="fmwp-forum-data <# if ( ! forum.thumbnail && ! forum.icon ) { #>fmwp-forum-fullwidth-data<# } #>">
                            <span class="fmwp-forum-first-line">
                                <h3><a href="{{{forum.permalink}}}">{{{forum.title}}}</a></h3>
                                <span class="fmwp-forum-categories-wrapper">
                                <?php if ( FMWP()->options()->get('forum_categories') ) { ?>
                                    <# if ( forum.categories.length > 0 ) { #>
                                        <# _.each( forum.categories, function( category, key, list ) { #>
                                            <span class="fmwp-forum-category"><a href="{{{category.href}}}">{{{category.name}}}</a></span>
                                        <# }); #>
                                    <# } #>
                                <?php }

                                foreach ( FMWP()->forum()->status_tags() as $class => $label ) { ?>
                                    <span class="fmwp-forum-category fmwp-forum-category-<?php echo esc_attr( $class ) ?>">
                                        <?php echo $label ?>
                                    </span>
                                <?php } ?>
                            </span>
                            </span>
                            <div class="fmwp-forum-description">{{{forum.strip_content}}}</div>
                            <# if ( forum.latest_topic ) { #>
                                <div class="fmwp-forum-latest-topic">
                                    <strong><?php _e('Latest topic:', 'forumwp' ) ?></strong> <a href="{{{forum.latest_topic_url}}}">{{{forum.latest_topic}}}</a>
                                </div>
                            <# } #>
                        </div>

                    </div>

                    <div class="fmwp-forum-row-line fmwp-forum-statistics-data">

                        <div class="fmwp-forum-replies fmwp-tip-n" title="<?php esc_attr_e( '{{{forum.respondents_count}}} people have replied', 'forumwp' ) ?>">
                            <# if ( forum.replies > 0 ) { #>
                                <# _.each( forum.respondents, function( user, key, list ) { #>
                                    {{{user.avatar}}}
                                <# }); #>
                                <# if ( forum.more_answers ) { #>
                                    <span class="fmwp-forum-more-respondents">
                                        <i class="fas fmwp-fa-ellipsis-h"></i>
                                    </span>
                                <# } #>
                            <# } #>
                        </div>

                        <div class="fmwp-forum-topics fmwp-tip-n" title="<?php esc_attr_e( '{{{forum.topics}}} topics', 'forumwp' ) ?>">
                            {{{forum.topics}}}
                        </div>
                        <div class="fmwp-forum-replies-count fmwp-tip-n" title="<?php esc_attr_e( '{{{forum.replies}}} people have replied', 'forumwp' ) ?>">
                            {{{forum.replies}}}
                        </div>

                        <div class="fmwp-forum-last-upgrade fmwp-tip-n" title="<?php esc_attr_e( 'Last Updated', 'forumwp' ) ?>">
                            {{{forum.beauty_date}}}
                        </div>

                    </div>

                </div>

				<div class="fmwp-forum-actions">
					<?php if ( is_user_logged_in() ) { ?>
						<# if ( Object.keys( forum.dropdown_actions ).length > 0 ) { #>
							<span class="fmwp-forum-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
								<div class="fmwp-dropdown" data-element=".fmwp-forum-actions-dropdown" data-trigger="click">
									<ul>
										<# _.each( forum.dropdown_actions, function( title, key, list ) { #>
											<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
										<# }); #>
									</ul>
								</div>
							</span>
						<# } #>
					<?php } ?>
				</div>
			</div>
			<div class="clear"></div>
		<# }); #>
	<# } #>
</script>

<?php $align = '';
if ( isset( $fmwp_forums_list_args['search'] ) && 'yes' === $fmwp_forums_list_args['search'] ) {
	if ( ! isset( $fmwp_forums_list_args['new_forum'] ) || 'yes' !== $fmwp_forums_list_args['new_forum'] ) {
		$align = 'fmwp-align-right';
	}
} ?>

<div class="fmwp fmwp-archive-forums-wrapper">
	<div class="fmwp-forums-list-head <?php echo esc_attr( $align ) ?>">
		<?php if ( isset( $fmwp_forums_list_args['new_forum'] ) && 'yes' === $fmwp_forums_list_args['new_forum'] ) { ?>
			<?php if ( is_user_logged_in() ) { ?>
				<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-forum" title="<?php esc_attr_e( 'Create a new forum', 'forumwp' ) ?>">
					<?php _e( 'New Forum', 'forumwp' ) ?>
				</a>
			<?php } else { ?>
				<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
					<?php _e( 'Login to create', 'forumwp' ) ?>
				</a>
			<?php } ?>
		<?php }

		if ( isset( $fmwp_forums_list_args['search'] ) && 'yes' === $fmwp_forums_list_args['search'] ) {
			$primary = '';
			if ( ! isset( $fmwp_forums_list_args['new_forum'] ) || 'yes' !== $fmwp_forums_list_args['new_forum'] ) {
				$primary = 'fmwp-primary-button';
			} ?>
			<div class="fmwp-forums-search">
                <label><input type="text" value="" class="fmwp-forums-search-line" /></label>
				<a href="javascript:void(0);" class="fmwp-button <?php echo esc_attr( $primary ) ?> fmwp-search-forum" title="<?php esc_attr_e( 'Search Forums', 'forumwp' ) ?>">
					<?php _e( 'Search', 'forumwp' ) ?>
				</a>
			</div>
		<?php } ?>
	</div>

	<div class="fmwp-forums-wrapper" data-category_id="<?php if ( isset( $fmwp_forums_list_args['category'] ) ) { echo esc_attr( $fmwp_forums_list_args['category'] ); } ?>"></div>

	<div class="fmwp-forums-list-footer">
		<?php if ( isset( $fmwp_forums_list_args['new_forum'] ) && 'yes' === $fmwp_forums_list_args['new_forum'] ) { ?>
			<?php if ( is_user_logged_in() ) { ?>
				<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-forum" title="<?php esc_attr_e( 'Create a new forum', 'forumwp' ) ?>">
					<?php _e( 'New Forum', 'forumwp' ) ?>
				</a>
			<?php } else { ?>
				<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button <?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>">
					<?php _e( 'Login to create', 'forumwp' ) ?>
				</a>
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