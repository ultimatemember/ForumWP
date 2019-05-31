<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;
$wp_query->query_vars['fmwp_reply_row_js']['active'] = true; ?>

<script type="text/html" id="tmpl-fmwp-subreplies-list">
	<?php FMWP()->get_template_part( 'js/reply-row-answers' ); ?>
</script>