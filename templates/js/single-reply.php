<?php if ( ! defined( 'ABSPATH' ) ) exit;

$topic_id = ! empty( $fmwp_single_reply_args['topic_id'] ) ? $fmwp_single_reply_args['topic_id'] : false;

global $wp_query;

$wp_query->query_vars['fmwp_reply_row_js'] = array(
	'item'          => 'data',
	'actions'       => 'edit',
	'show_footer'   => true,
	'topic_id'      => $topic_id,
); ?>

<script type="text/html" id="tmpl-fmwp-parent-reply">
	<?php FMWP()->get_template_part( 'js/reply-row' ); ?>
</script>