<?php if ( ! defined( 'ABSPATH' ) ) exit;

$item = isset( $fmwp_topic_row_js['item'] ) ? $fmwp_topic_row_js['item'] : 'topic'; ?>

<div class="fmwp-topic-row<# if ( <?php echo $item; ?>.is_trashed ) { #> fmwp-topic-trashed<# } #><# if ( <?php echo $item; ?>.is_pending ) { #> fmwp-topic-pending<# } #><# if ( <?php echo $item; ?>.is_reported ) { #> fmwp-topic-reported<# } #><# if ( <?php echo $item; ?>.is_locked ) { #> fmwp-topic-locked<# } #><# if ( <?php echo $item; ?>.is_pinned ) { #> fmwp-topic-pinned<# } #><# if ( <?php echo $item; ?>.is_announcement ) { #> fmwp-topic-announcement<# } #><# if ( <?php echo $item; ?>.is_global ) { #> fmwp-topic-global<# } #><# if ( <?php echo $item; ?>.tags.length > 0 ) { #> fmwp-topic-tagged<# } #>"
	 data-topic_id="{{{<?php echo $item; ?>.topic_id}}}"
	 data-is_author="<# if ( <?php echo $item; ?>.is_author ) { #>1<# } #>"
	 data-reported="<# if ( <?php echo $item; ?>.is_reported_ms ) { #>1<# } #>"
	 data-trashed="<# if ( <?php echo $item; ?>.is_trashed ) { #>1<# } #>"
	 data-locked="<# if ( <?php echo $item; ?>.is_locked ) { #>1<# } #>"
	 data-pinned="<# if ( <?php echo $item; ?>.is_pinned ) { #>1<# } #>">

	<div class="fmwp-topic-row-lines">
		<div class="fmwp-topic-row-line fmwp-topic-primary-data">
			<div class="fmwp-topic-data">
				<div class="fmwp-topic-data-line">
					<span class="fmwp-topic-status-marker fmwp-topic-locked-marker fmwp-tip-n" title="<?php esc_attr_e( 'Locked', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-lock"></i>
					</span>
					<span class="fmwp-topic-status-marker fmwp-topic-pinned-marker fmwp-tip-n" title="<?php esc_attr_e( 'Pinned', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-thumbtack"></i>
					</span>
					<span class="fmwp-topic-status-marker fmwp-topic-announcement-marker fmwp-tip-n" title="<?php esc_attr_e( 'Announcement', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-bullhorn"></i>
					</span>
					<span class="fmwp-topic-status-marker fmwp-topic-global-marker fmwp-tip-n" title="<?php esc_attr_e( 'Global', 'forumwp' ) ?>">
						<i class="fas fmwp-fa-globe-americas"></i>
					</span>
					<span class="fmwp-topic-title-line">
						<a href="{{{<?php echo $item; ?>.permalink}}}">{{{<?php echo $item; ?>.title}}}</a>
					</span>
				</div>
				<span class="fmwp-topic-tags-wrapper">
					<?php if ( FMWP()->options()->get('topic_tags') ) { ?>
						<# if ( <?php echo $item; ?>.tags.length > 0 ) { #>
							<# _.each( <?php echo $item; ?>.tags, function( tag, key, list ) { #>
								<span class="fmwp-topic-tag"><a href="{{{tag.href}}}">{{{tag.name}}}</a></span>
							<# }); #>
						<# } #>
					<?php }

					FMWP()->get_template_part( 'topic-status-tags' ); ?>
				</span>
			</div>
		</div>

		<div class="fmwp-topic-row-line fmwp-topic-statistics-data">
			<div class="fmwp-topic-replies <!--fmwp-tip-n-->" title="{{{<?php echo $item; ?>.respondents_count}}} <?php esc_attr_e( 'people have replied', 'forumwp' ) ?>">
				<# _.each( <?php echo $item; ?>.people, function( user, key, list ) { #>
                    {{{user.avatar}}}<# if ( Object.values( list ).length > 1 ) { #>&nbsp;<# } #>
				<# }); #>
			</div>

			<div class="fmwp-topic-replies-count <!--fmwp-tip-n-->" title="<?php esc_attr_e( 'Replies', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.replies}}}
			</div>

			<div class="fmwp-topic-likes <!--fmwp-tip-n-->" title="{{{<?php echo $item; ?>.likes}}} <?php esc_attr_e( 'people like this', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.likes}}}
			</div>

			<div class="fmwp-topic-views <!--fmwp-tip-n-->" title="<?php esc_attr_e( 'Views', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.views}}}
			</div>

			<div class="fmwp-topic-last-upgrade <!--fmwp-tip-n-->" title="<?php esc_attr_e( 'Last Updated', 'forumwp' ) ?>">
				{{{<?php echo $item; ?>.last_upgrade}}}
			</div>
		</div>
	</div>

	<div class="fmwp-topic-actions">
		<?php if ( is_user_logged_in() ) { ?>
			<# if ( Object.keys( <?php echo $item; ?>.dropdown_actions ).length > 0 ) { #>
				<div class="fmwp-topic-actions-dropdown">
					<i class="fas fmwp-fa-angle-down" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>"></i>
					<div class="fmwp-dropdown" data-element=".fmwp-topic-actions-dropdown" data-trigger="click">
						<ul>
							<# _.each( <?php echo $item; ?>.dropdown_actions, function( title, key, list ) { #>
								<li><a href="javascript:void(0);" class="{{{key}}}">{{{title}}}</a></li>
							<# }); #>
						</ul>
					</div>
				</div>
			<# } #>
		<?php } ?>
	</div>
</div>

<div class="clear"></div>