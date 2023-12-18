<?php
/**
 * Template for the topic status tags
 *
 * This template can be overridden by copying it to yourtheme/forumwp/topic-status-tags.php
 *
 * @version 2.0.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


foreach ( FMWP()->common()->topic()->status_tags() as $class => $label ) { ?>

	<span class="fmwp-topic-tag fmwp-topic-status-tag fmwp-topic-tag-<?php echo esc_attr( $class ); ?>">
		<?php echo wp_kses( $label, FMWP()->get_allowed_html( 'templates' ) ); ?>
	</span>

	<?php
}
