<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query; ?>

<?php echo FMWP()->mail()->get_email_template( $wp_query->query_vars['fmwp_email_content']['slug'], $wp_query->query_vars['fmwp_email_content'] ); ?>

<!--<html>
	<body style="background: #f2f2f2;-webkit-font-smoothing: antialiased;-moz-osx-font-smoothing: grayscale;">
		<?php /*echo FMWP()->mail()->get_email_template( $wp_query->query_vars['fmwp_email_content']['slug'], $wp_query->query_vars['fmwp_email_content'] ); */?>
	</body>
</html>-->