<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
}

$item = isset( $fmwp_reply_row_js['item'] ) ? $fmwp_reply_row_js['item'] : 'reply';
$actions = isset( $fmwp_reply_row_js['actions'] ) ? $fmwp_reply_row_js['actions'] : '';
$show_footer = isset( $fmwp_reply_row_js['show_footer'] ) ? $fmwp_reply_row_js['show_footer'] : true; ?>

<div class="fmwp-reply-row<# if ( data.sub_template ) { #> fmwp-child-reply<# } #><# if ( <?php echo $item; ?>.is_trashed ) { #> fmwp-reply-trashed<# } #><# if ( <?php echo $item; ?>.is_reported ) { #> fmwp-reply-reported<# } #><?php do_action( 'fmwp_js_template_reply_row_classes', $item ) ?>"
	 data-reply_id="{{{<?php echo $item; ?>.reply_id}}}"
	 data-editable="<# if ( <?php echo $item; ?>.can_edit ) { #>1<# } #>"
	 data-is_author="<# if ( <?php echo $item; ?>.is_author ) { #>1<# } #>"
	 data-unreport="<# if ( <?php echo $item; ?>.can_unreport ) { #>1<# } #>"
	 data-reported="<# if ( <?php echo $item; ?>.is_reported_ms ) { #>1<# } #>"
	 data-trashed="<# if ( <?php echo $item; ?>.is_trashed ) { #>1<# } #>">

	<# if ( data.sub_template ) { #>
		<# if ( ! <?php echo $item; ?>.is_subsub ) { #>
			<div class="fmwp-reply-child-connect"></div>
		<# } #>
	<# } #>

	<div class="fmwp-reply-base">
		<div class="fmwp-reply-avatar">
			<a href="{{{<?php echo $item; ?>.author_url}}}" title="{{{<?php echo $item; ?>.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>" data-fmwp_tooltip="{{<?php echo $item; ?>.author_card}}" data-fmwp_tooltip_id="fmwp-user-card-tooltip">
				{{{<?php echo $item; ?>.author_avatar}}}
			</a>
		</div>
		<div class="fmwp-reply-data">
			<div class="fmwp-reply-top">
				<span class="fmwp-reply-head">
					<span class="fmwp-reply-data-head-line1">
						<a href="{{{<?php echo $item; ?>.author_url}}}" title="{{{<?php echo $item; ?>.author}}} <?php esc_attr_e( 'Profile', 'forumwp' ) ?>">
							{{{<?php echo $item; ?>.author}}}
						</a>
						<span class="fmwp-reply-subdata fmwp-reply-date fmwp-responsive fmwp-ui-xs">
							{{{<?php echo $item; ?>.beauty_date}}}
						</span>
					</span>
					<span class="fmwp-reply-data-head-line2">
						<# if ( <?php echo $item; ?>.author_tags.length ) { #>
							<span class="fmwp-reply-author-tags-wrapper">
								<# _.each( <?php echo $item; ?>.author_tags, function( tag, key, list ) { #>
									<span class="fmwp-reply-tag <# if ( typeof tag.class !== 'undefined' ) { #>{{{tag.class}}}<# } #>">
										{{{tag.title}}}
									</span>
								<# }); #>
							</span>
						<# } #>

						<?php FMWP()->get_template_part( 'reply-status-tags' ); ?>

						<span class="fmwp-reply-subdata fmwp-reply-date fmwp-responsive fmwp-ui-s fmwp-ui-m fmwp-ui-l fmwp-ui-xl">
							{{{<?php echo $item; ?>.beauty_date}}}
						</span>
					</span>
				</span>
				<span class="fmwp-reply-top-actions">
					<?php if ( is_user_logged_in() ) {
						if ( $actions === 'edit' ) { ?>
							<# if ( Object.keys( <?php echo $item; ?>.dropdown_actions ).length > 0 ) { #>
								<span class="fmwp-reply-top-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-angle-down"></i>
									<div class="fmwp-dropdown" data-element=".fmwp-reply-top-actions-dropdown" data-trigger="click">
										<ul>
											<# _.each( <?php echo $item; ?>.dropdown_actions, function( title, key, list ) { #>
												<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
											<# }); #>
										</ul>
									</div>
								</span>
							<# } #>
						<?php } elseif ( FMWP()->is_feature_enabled( 'likes' ) && $actions === 'like' ) { ?>
                            <span class="fmwp-reply-like fmwp-reply-action-link <# if ( <?php echo $item; ?>.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n"
                                  title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>">
                                <i class="fas fmwp-fa-heart"></i>
                                <i class="far fmwp-fa-heart"></i>
                            </span>
                        <?php } elseif ( FMWP()->is_feature_enabled( 'bookmarks' ) && $actions === 'bookmark' ) { ?>
                            <span class="fmwp-reply-bookmark fmwp-reply-action-link <# if ( <?php echo $item; ?>.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n"
                                  title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>">
								<i class="far fmwp-fa-bookmark"></i>
								<i class="fas fmwp-fa-bookmark"></i>
							</span>
                        <?php }
					} ?>
				</span>
			</div>
			<div class="fmwp-reply-content">
				{{{<?php echo $item; ?>.content}}}
			</div>
			<?php if ( $show_footer ) { ?>
				<div class="fmwp-reply-bottom">
					<div class="fmwp-reply-left-panel">
						<?php FMWP()->get_template_part( 'js/reply-row-answers' ); ?>
					</div>
					<div class="fmwp-reply-right-panel">
						<# if ( ! data.sub_template || ! <?php echo $item; ?>.is_subsub ) { #>
							<# if ( ! <?php echo $item; ?>.is_locked ) { #>
								<span class="fmwp-write-reply fmwp-reply-action-link fmwp-tip-n <?php echo $unlogged_class ?>"
									  title="<?php esc_attr_e( 'Write reply', 'forumwp' ) ?>"
									  data-reply_id="{{{<?php echo $item; ?>.reply_id}}}"
									  data-mention="{{{<?php echo $item; ?>.mention}}}"
									  data-fmwp_popup_title="<?php esc_attr_e( 'Login to reply to this topic', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-reply"></i>
								</span>
							<# } #>
						<# } #>
						<?php if ( FMWP()->is_feature_enabled( 'likes' ) ) { ?>
							<span class="fmwp-reply-likes-wrapper">
								<span class="fmwp-reply-likes-counter">{{{<?php echo $item; ?>.likes}}}</span>
								<span class="fmwp-reply-like fmwp-reply-action-link <# if ( <?php echo $item; ?>.liked ) { #>fmwp-reply-liked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
									  title="<?php esc_attr_e( 'Like', 'forumwp' ) ?>"
									  data-fmwp_popup_title="<?php esc_attr_e( 'Login to like this reply', 'forumwp' ) ?>">
									<i class="fas fmwp-fa-heart"></i>
									<i class="far fmwp-fa-heart"></i>
								</span>
							</span>
						<?php }

						if ( FMWP()->is_feature_enabled( 'bookmarks' ) ) { ?>
							<span class="fmwp-reply-bookmark fmwp-reply-action-link <# if ( <?php echo $item; ?>.in_bookmark ) { #>fmwp-reply-bookmarked<# } #> fmwp-tip-n <?php echo $unlogged_class ?>"
								  title="<?php esc_attr_e( 'Bookmark', 'forumwp' ) ?>"
								  data-fmwp_popup_title="<?php esc_attr_e( 'Login to bookmark this reply', 'forumwp' ) ?>">
								<i class="far fmwp-fa-bookmark"></i>
								<i class="fas fmwp-fa-bookmark"></i>
							</span>
						<?php }

						do_action( 'fmwp_reply_footer', $item ); ?>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
	<?php if ( $show_footer ) { ?>
		<div class="fmwp-reply-children"></div>
	<?php } ?>
	<div class="clear"></div>
</div>