<?php if ( ! defined( 'ABSPATH' ) ) exit;

$unlogged_class = FMWP()->frontend()->shortcodes()->unlogged_class();

$align = '';
if ( isset( $fmwp_archive_forum['search'] ) && 'yes' === $fmwp_archive_forum['search'] ) {
	$align = ' fmwp-align-right';
}
$order = ! empty( $fmwp_archive_forum['order'] ) ? $fmwp_archive_forum['order'] : 'date_desc'; ?>

<div class="fmwp fmwp-archive-forums-wrapper<?php if ( ! empty( $unlogged_class ) ) { ?> fmwp-unlogged-data<?php } ?>"
	 data-order="<?php echo esc_attr( $order ) ?>">

	<div class="fmwp-forums-list-head<?php echo esc_attr( $align ) ?>">
		<?php if ( isset( $fmwp_archive_forum['search'] ) && 'yes' === $fmwp_archive_forum['search'] ) { ?>
			<div class="fmwp-forums-search">
				<label><input type="text" value="" class="fmwp-forums-search-line" /></label>
				<input type="button" class="fmwp-search-forum"
					   title="<?php esc_attr_e( 'Search Forums', 'forumwp' ) ?>"
					   value="<?php esc_attr_e( 'Search', 'forumwp' ) ?>" />
			</div>
		<?php } ?>
	</div>

	<?php FMWP()->get_template_part( 'archive-forum-header', [] ); ?>

	<div class="fmwp-forums-wrapper"
		 data-category_id="<?php if ( isset( $fmwp_archive_forum['category'] ) ) { echo esc_attr( $fmwp_archive_forum['category'] ); } ?>"
		 data-with_subcategories="<?php echo isset( $fmwp_archive_forum['with_sub'] ) ? esc_attr( $fmwp_archive_forum['with_sub'] ) : 0 ?>"
		 data-no-forums-text="<?php esc_attr_e( 'No forums have been created.', 'forumwp' ) ?>"></div>

	<div class="fmwp-forums-list-footer"></div>
</div>
<div class="clear"></div>

<?php //Forums dropdown actions wrapper
if ( empty( $unlogged_class ) ) {
	FMWP()->frontend()->shortcodes()->dropdown_menu( '.fmwp-forum-actions-dropdown', 'click' );
}