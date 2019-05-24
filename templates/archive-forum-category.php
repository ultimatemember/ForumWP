<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = '';
if ( ! is_user_logged_in() ) {
	$unlogged_class = 'fmwp-login-to-action';
} ?>

<script type="text/html" id="tmpl-fmwp-forum-categories-list">
	<# if ( data.categories.length > 0 ) { #>
		<# _.each( data.categories, function( category, key, list ) { #>
			<div class="fmwp-forum-category-row <# if ( ! category.child && ! category.enabled ) { #>fmwp-forum-category-disabled<# } #>" data-category_id="{{{category.id}}}">
				<div class="fmwp-forum-category-row-lines">

					<div class="fmwp-forum-category-row-line fmwp-forum-category-primary-data">

						<div class="fmwp-forum-category-data">
							<span class="fmwp-forum-category-first-line">
								<h3><a href="{{{category.permalink}}}"><# if ( category.child ) { #>— <# } #>{{{category.title}}}</a></h3>
							</span>
							<div class="fmwp-forum-category-description">{{{category.content}}}</div>
						</div>

					</div>

					<div class="fmwp-forum-category-row-line fmwp-forum-category-statistics-data">

						<div class="fmwp-forum-category-forums fmwp-tip-n" title="<?php esc_attr_e( '{{{category.forums}}} forums', 'forumwp' ) ?>">
							{{{category.forums}}}
						</div>
						<div class="fmwp-forum-category-topics fmwp-tip-n" title="<?php esc_attr_e( '{{{category.topics}}} topics', 'forumwp' ) ?>">
							{{{category.topics}}}
						</div>
						<div class="fmwp-forum-category-replies fmwp-tip-n" title="<?php esc_attr_e( '{{{category.replies}}} people have replied', 'forumwp' ) ?>">
							{{{category.replies}}}
						</div>

					</div>

				</div>

				<div class="fmwp-forum-category-actions">
					<?php if ( is_user_logged_in() ) { ?>
						<# if ( Object.keys( category.dropdown_actions ).length > 0 ) { #>
							<span class="fmwp-forum-category-actions-dropdown" title="<?php esc_attr_e( 'More Actions', 'forumwp' ) ?>">
								<i class="fas fmwp-fa-angle-down"></i>
								<div class="fmwp-dropdown" data-element=".fmwp-forum-category-actions-dropdown" data-trigger="click">
									<ul>
										<# _.each( category.dropdown_actions, function( title, key, list ) { #>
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

<div class="fmwp fmwp-archive-forum-categories-wrapper">
	<div class="fmwp-forum-categories-list-head">
		<?php if ( isset( $fmwp_forum_categories_list_args['search'] ) && 'yes' === $fmwp_forum_categories_list_args['search'] ) { ?>
			<div class="fmwp-forum-categories-search">
				<label><input type="text" value="" class="fmwp-forum-categories-search-line" /></label>
				<!--<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-search-forum-category" title="<?php /*esc_attr_e( 'Search Categories', 'forumwp' ) */?>">
					<?php /*_e( 'Search', 'forumwp' ) */?>
				</a>-->
				<input type="button" class="fmwp-search-forum-category" title="<?php esc_attr_e( 'Search Categories', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
			</div>
		<?php } ?>
	</div>

	<div class="fmwp-forum-categories-wrapper"></div>

	<div class="fmwp-forum-categories-list-footer">

	</div>
</div>
<div class="clear"></div>

<?php //Topics dropdown actions
$items = FMWP()->forum()->all_actions( get_current_user_id() );
foreach ( $items as $key => &$value ) {
	$value = '<a href="javascript:void(0);" class="' . esc_attr( $key ) . '">' . $value . '</a>';
}
FMWP()->shortcodes()->dropdown_menu( '.fmwp-forum-category-actions-dropdown', 'click', $items );