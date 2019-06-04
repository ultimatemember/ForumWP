<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$type = isset( $fmwp_topics_list_js['type'] ) ? $fmwp_topics_list_js['type'] : '';
$actions = isset( $fmwp_topics_list_js['actions'] ) ? $fmwp_topics_list_js['actions'] : '';

$wp_query->query_vars['fmwp_topic_row_js'] = array(
	'item'      => 'topic',
	'actions'   => $actions,
); ?>

<script type="text/html" id="tmpl-fmwp-topics-<?php echo ! empty( $type ) ? esc_attr( $type ) . '-' : ''; ?>list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<?php FMWP()->get_template_part( 'js/topic-row' ); ?>
		<# }); #>
	<# } #>
</script>