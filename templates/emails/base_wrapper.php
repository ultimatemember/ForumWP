<?php
/**
 * Template for the email base wrapper
 *
 * @version 2.0.3
 *
 * @var array $fmwp_emails_base_wrapper
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
} ?>

<?php
	echo wp_kses( FMWP()->common()->mail()->get_email_template( $fmwp_emails_base_wrapper['slug'], $fmwp_emails_base_wrapper ), FMWP()->get_allowed_html( 'templates' ) );
