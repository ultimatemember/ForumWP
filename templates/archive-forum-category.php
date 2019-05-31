<?php if ( ! defined( 'ABSPATH' ) ) exit;

FMWP()->get_template_part( 'js/forum-category-list' ); ?>

<div class="fmwp fmwp-archive-forum-categories-wrapper">
	<div class="fmwp-forum-categories-list-head">
		<?php if ( isset( $fmwp_forum_categories_list_args['search'] ) && 'yes' === $fmwp_forum_categories_list_args['search'] ) { ?>
			<div class="fmwp-forum-categories-search">
				<label><input type="text" value="" class="fmwp-forum-categories-search-line" /></label>
				<input type="button" class="fmwp-search-forum-category" title="<?php esc_attr_e( 'Search Categories', 'forumwp' ) ?>" value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
			</div>
		<?php } ?>
	</div>

	<div class="fmwp-forum-categories-wrapper"></div>

	<div class="fmwp-forum-categories-list-footer"></div>
</div>
<div class="clear"></div>