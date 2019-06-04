<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$type = isset( $fmwp_forums_list_js['type'] ) ? $fmwp_forums_list_js['type'] : '';
$actions = isset( $fmwp_forums_list_js['actions'] ) ? $fmwp_forums_list_js['actions'] : '';

$wp_query->query_vars['fmwp_forum_row_js'] = array(
	'item'      => 'forum',
	'actions'   => $actions,
); ?>

<script type="text/html" id="tmpl-fmwp-forums-<?php echo ! empty( $type ) ? esc_attr( $type ) . '-' : ''; ?>list">
	<# if ( data.forums.length > 0 ) { #>
		<# _.each( data.forums, function( forum, key, list ) { #>
			<?php FMWP()->get_template_part( 'js/forum-row' ); ?>
		<# }); #>
	<# } #>
</script>