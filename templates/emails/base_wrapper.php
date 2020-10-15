<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query; ?>

<?php echo FMWP()->common()->mail()->get_email_template( $wp_query->query_vars['fmwp_email_content']['slug'], $wp_query->query_vars['fmwp_email_content'] ); ?>