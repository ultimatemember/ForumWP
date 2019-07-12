<?php if ( ! defined( 'ABSPATH' ) ) exit;

$topic_id = ! empty( $fmwp_replies_list_js['topic_id'] ) ? $fmwp_replies_list_js['topic_id'] : false;

global $wp_query;

$type = isset( $fmwp_replies_list_js['type'] ) ? $fmwp_replies_list_js['type'] : '';
$actions = isset( $fmwp_replies_list_js['actions'] ) ? $fmwp_replies_list_js['actions'] : '';
$show_footer = isset( $fmwp_replies_list_js['show_footer'] ) ? $fmwp_replies_list_js['show_footer'] : true;
$show_reply_title = isset( $fmwp_replies_list_js['show_reply_title'] ) ? $fmwp_replies_list_js['show_reply_title'] : false;

$wp_query->query_vars['fmwp_reply_row_js'] = array(
	'item'          => 'reply',
	'actions'       => $actions,
	'show_footer'   => $show_footer,
	'topic_id'      => $topic_id,
	'show_title'    => $show_reply_title,
); ?>

<script type="text/html" id="tmpl-fmwp-replies-<?php echo ! empty( $type ) ? esc_attr( $type ) . '-' : ''; ?>list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
	        <?php FMWP()->get_template_part( 'js/reply-row' ); ?>
		<# }); #>
	<# } #>
</script>