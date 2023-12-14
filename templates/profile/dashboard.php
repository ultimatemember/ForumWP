<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
if ( empty( $user_login ) && current_user_can( 'manage_options' ) ) {
	$user_id = get_current_user_id();
} else {
	$user_id = FMWP()->user()->get_user_by_permalink( $user_login );
}

$user = get_user_by( 'ID', $user_id );
$dashboad_data = [
	'joined' => [
		'label' => __('Joined', 'forumwp'),
		'value' => date_i18n( FMWP()->datetime_format( 'date' ), strtotime( $user->user_registered ) )
	],
	'topics' => [
		'label' => __('Topics', 'forumwp'),
		'value' => FMWP()->user()->get_topics_count( $user->ID )
	],
	'replies' => [
		'label' => __('Replies', 'forumwp'),
		'value' => FMWP()->user()->get_replies_count( $user->ID )
	]
];
$dashboard_data = apply_filters( 'forumwp_profile_dashboard_table_data',$dashboad_data, $user_id );
do_action( 'forumwp_before_profile_dashboard_table', $user_id );
if( is_array( $dashboad_data) && ! empty( $dashboad_data ) ):
?>
<table style="border:none;">
	<?php foreach( $dashboard_data as $k => $v ): ?>
	<tr class="forumwp-profile-dashboard-<?php echo $k; ?>" style="border:none;">
		<td style="border:none;"><strong><?php echo $v['label']; ?></strong> </td>
		<td style="border:none;"><?php echo $v['value']; ?></td>
	</tr>
	<?php endforeach; ?>
</table>
<?php 
endif;
do_action( 'forumwp_after_profile_dashboard_table', $user_id ); 
?>
