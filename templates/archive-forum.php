<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
} ?>

<script type="text/html" id="tmpl-fmwp-forums-list">
	<# if ( data.forums.length > 0 ) { #>
		<# _.each( data.forums, function( forum, key, list ) { #>
			<div class="fmwp-forum-row">
				<div class="fmwp-forum-avatar">{{{forum.thumbnail}}}</div>
				<div class="fmwp-forum-data">
					<h3><a href="{{{forum.permalink}}}">{{{forum.title}}}</a></h3>
					<div class="fmwp-forum-description">{{{forum.content}}}</div>
					<div class="fmwp-forum-datalist">
						<div class="fmwp-forum-subdata fmwp-forum-author">
							<a href="{{{forum.author_url}}}" title="{{{forum.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
								{{{forum.author}}}
							</a>
						</div>
						<div class="fmwp-forum-subdata fmwp-forum-last-upgrade" title="{{{forum.last_upgrade}}}">{{{forum.beauty_date}}}</div>
						<div class="fmwp-forum-subdata fmwp-forum-topics">{{{forum.topics}}} <?php _e('topics', 'forumwp' ) ?></div>
						<div class="fmwp-forum-subdata fmwp-forum-replies">{{{forum.replies}}} <?php _e('replies', 'forumwp' ) ?></div>
					</div>
				</div>
				<div class="fmwp-forum-respondents">
					<# if ( forum.respondents.length > 0 ) { #>
						<# _.each( forum.respondents, function( user, key, list ) { #>
							{{{user.avatar}}}
						<# }); #>
					<# } #>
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
			<input type="text" value="" class="fmwp-forums-search-line" />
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
<div class="clear"></div>