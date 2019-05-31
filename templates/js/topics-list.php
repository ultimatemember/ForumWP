<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_topic_row_js'] = array(
	'item' => 'topic',
); ?>

<script type="text/html" id="tmpl-fmwp-topics-list">
	<# if ( data.topics.length > 0 ) { #>
		<# _.each( data.topics, function( topic, key, list ) { #>
			<?php FMWP()->get_template_part( 'js/topic-row' ); ?>
		<# }); #>
	<# } #>
</script>