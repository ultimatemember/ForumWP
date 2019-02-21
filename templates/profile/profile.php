<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', $user_login );

$user_description = get_user_meta( $user->ID, 'description', true ); ?>

<span class="fmwp-profile-user-stats fmwp-profile-user-top-info">
	<span>
		<?php $topics = FMWP()->user()->get_topics_count( $user->ID );
		printf( _n( '%s topic', '%s topics', $topics, 'forumwp' ), $topics ); ?>
	</span>
	<span>
		<?php $replies = FMWP()->user()->get_replies_count( $user->ID );
		printf( _n( '%s reply', '%s replies', $replies, 'forumwp' ), $replies ); ?>
	</span>
</span>

<span class="fmwp-profile-user-top-info">
	<?php printf( __( 'Joined: %s', 'forumwp' ), date_i18n( FMWP()->datetime_format( 'date' ), strtotime( $user->user_registered ) ) ) ?>
</span>

<?php if ( ! empty( $user->user_url ) ) { ?>
	<span class="fmwp-profile-user-top-info">
		<?php _e( 'Website:', 'forumwp' ) ?> <a href="<?php echo esc_attr( $user->user_url ) ?>"><?php echo $user->user_url ?></a>
	</span>
<?php } ?>

<span class="fmwp-profile-user-description"><?php echo $user_description ?></span>