<?php if ( ! defined( 'ABSPATH' ) ) exit;

$item = isset( $fmwp_forum_row_js['item'] ) ? $fmwp_forum_row_js['item'] : 'forum';
$actions = isset( $fmwp_forum_row_js['actions'] ) ? $fmwp_forum_row_js['actions'] : ''; ?>

<div class="fmwp-forum-row<# if ( <?php echo $item; ?>.is_trashed ) { #> fmwp-forum-trashed<# } #><# if ( <?php echo $item; ?>.is_locked ) { #> fmwp-forum-locked<# } #>" data-forum_id="{{{<?php echo $item; ?>.forum_id}}}">
	<div class="fmwp-forum-row-lines">

		<div class="fmwp-forum-row-line fmwp-forum-primary-data">

			<# if ( <?php echo $item; ?>.thumbnail ) { #>
                <a href="{{{<?php echo $item; ?>.permalink}}}" title="{{{<?php echo $item; ?>.title}}}" class="fmwp-forum-avatar-link">
                    <span class="fmwp-forum-avatar">{{{<?php echo $item; ?>.thumbnail}}}</span>
                </a>
			<# } else if ( <?php echo $item; ?>.icon ) { #>
                <a href="{{{<?php echo $item; ?>.permalink}}}" title="{{{<?php echo $item; ?>.title}}}" class="fmwp-forum-avatar-link">
                    <span class="fmwp-forum-avatar fmwp-forum-icon" style="color: {{{<?php echo $item; ?>.icon_color}}}; background-color: {{{<?php echo $item; ?>.icon_bgcolor}}};">
					    <i class="fas fmwp-fa-{{{<?php echo $item; ?>.icon}}}"></i>
                    </span>
                </a>
			<# } #>

			<div class="fmwp-forum-data <# if ( ! <?php echo $item; ?>.thumbnail && ! <?php echo $item; ?>.icon ) { #>fmwp-forum-fullwidth-data<# } #>">

				<span class="fmwp-forum-first-line">
                    <span class="fmwp-forum-status-marker fmwp-forum-locked-marker fmwp-tip-n" title="<?php esc_attr_e( 'Locked', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-lock"></i>
					</span>
					<span class="fmwp-forum-title-line">
						<a href="{{{<?php echo $item; ?>.permalink}}}">{{{<?php echo $item; ?>.title}}}</a>
					</span>
					<span class="fmwp-forum-categories-wrapper">
						<?php if ( FMWP()->options()->get( 'forum_categories' ) ) { ?>
							<# if ( <?php echo $item; ?>.categories.length > 0 ) { #>
								<# _.each( <?php echo $item; ?>.categories, function( category, key, list ) { #>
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

				<div class="fmwp-forum-description">{{{<?php echo $item; ?>.strip_content}}}</div>

				<# if ( <?php echo $item; ?>.latest_topic ) { #>
					<div class="fmwp-forum-latest-topic">
						<strong><?php _e('Latest topic:', 'forumwp' ) ?></strong> <a href="{{{<?php echo $item; ?>.latest_topic_url}}}">{{{<?php echo $item; ?>.latest_topic}}}</a>
					</div>
				<# } #>
			</div>
		</div>

		<div class="fmwp-forum-row-line fmwp-forum-statistics-data">
			<div class="fmwp-forum-topics <!--fmwp-tip-n-->" title="{{{<?php echo $item; ?>.topics}}} <?php esc_attr_e( 'topics', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.topics}}}
			</div>
			<div class="fmwp-forum-replies-count <!--fmwp-tip-n-->" title="{{{<?php echo $item; ?>.replies}}} <?php esc_attr_e( 'people have replied', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.replies}}}
			</div>

			<div class="fmwp-forum-last-upgrade <!--fmwp-tip-n-->" title="<?php esc_attr_e( 'Last Updated', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.beauty_date}}}
			</div>
		</div>
	</div>

	<div class="fmwp-forum-actions">
		<?php if ( is_user_logged_in() ) {
			if ( $actions === 'edit' ) { ?>
				<# if ( Object.keys( <?php echo $item; ?>.dropdown_actions ).length > 0 ) { #>
					<span class="fmwp-forum-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-angle-down"></i>
						<div class="fmwp-dropdown" data-element=".fmwp-forum-actions-dropdown" data-trigger="click">
							<ul>
								<# _.each( <?php echo $item; ?>.dropdown_actions, function( title, key, list ) { #>
									<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
								<# }); #>
							</ul>
						</div>
					</span>
				<# } #>
			<?php } elseif ( FMWP()->is_feature_enabled( 'subscriptions' ) && $actions === 'subscription' ) { ?>
				<span class="fmwp-forum-action-link fmwp-forum-subscribe<# if ( <?php echo $item; ?>.is_subscribed ) { #> fmwp-forum-subscribed<# } #> fmwp-tip-n"
					  title="<# if ( <?php echo $item; ?>.is_subscribed ) { #><?php esc_attr_e( 'Turn off notifications', 'forumwp' ); ?><# } else { #><?php esc_attr_e( 'Turn on notifications', 'forumwp' ); ?><# } #>"
					  data-on_title="<?php esc_attr_e( 'Turn on notifications', 'forumwp' ) ?>"
					  data-off_title="<?php esc_attr_e( 'Turn off notifications', 'forumwp' ) ?>">
					<i class="far fmwp-fa-bell"></i>
					<i class="fas fmwp-fa-bell"></i>
				</span>
			<?php }
		} ?>
	</div>
</div>

<div class="clear"></div>