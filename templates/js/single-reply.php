<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_reply_row_js'] = array(
	'item'          => 'data',
	'actions'       => 'edit',
	'show_footer'   => true,
); ?>

<script type="text/html" id="tmpl-fmwp-parent-reply">
	<?php FMWP()->get_template_part( 'js/reply-row' ); ?>
</script>