<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$show_forum = isset( $fmwp_single_topic_js['show_forum'] ) ? $fmwp_single_topic_js['show_forum'] : true;

$wp_query->query_vars['fmwp_topic_row_js'] = array(
	'item'          => 'data',
	'actions'       => 'edit',
	'show_forum'    => $show_forum,
); ?>

<script type="text/html" id="tmpl-fmwp-topic">
	<?php FMWP()->get_template_part( 'js/topic-row' ); ?>
</script>