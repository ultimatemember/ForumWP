<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topic_row_js'] = array(
	'item'      => 'data',
	'actions'   => 'edit',
); ?>

<script type="text/html" id="tmpl-fmwp-topic">
	<?php FMWP()->get_template_part( 'js/topic-row' ); ?>
</script>