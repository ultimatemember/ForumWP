<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_reply_row_js'] = array(
	'item' => 'reply',
); ?>

<script type="text/html" id="tmpl-fmwp-replies-list">
	<# if ( data.replies.length > 0 ) { #>
		<# _.each( data.replies, function( reply, key, list ) { #>
	        <?php FMWP()->get_template_part( 'js/reply-row' ); ?>
		<# }); #>
	<# } #>
</script>