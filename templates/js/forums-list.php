<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$wp_query->query_vars['fmwp_forum_row_js'] = array(
	'item' => 'forum',
); ?>

<script type="text/html" id="tmpl-fmwp-forums-list">
	<# if ( data.forums.length > 0 ) { #>
		<# _.each( data.forums, function( forum, key, list ) { #>
			<?php FMWP()->get_template_part( 'js/forum-row' ); ?>
		<# }); #>
	<# } #>
</script>