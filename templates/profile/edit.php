<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_login = get_query_var( 'fmwp_user' );
$user = get_user_by( 'login', urldecode( $user_login ) );

if ( empty( $user ) || is_wp_error( $user ) ) {
	_e( 'Wrong user in query', 'forumwp' );
} else {
	$user_login = ! empty( $_POST['user_login'] ) ? $_POST['user_login'] : $user->user_login;
	$user_email = ! empty( $_POST['user_email'] ) ? $_POST['user_email'] : $user->user_email;
	$first_name = ! empty( $_POST['first_name'] ) ? $_POST['first_name'] : $user->first_name;
	$last_name = ! empty( $_POST['last_name'] ) ? $_POST['last_name'] : $user->last_name;
	$url = ! empty( $_POST['user_url'] ) ? $_POST['user_url'] : $user->user_url;

	$user_description = ! empty( $_POST['description'] ) ? $_POST['description'] : get_user_meta( $user->ID, 'description', true );

	global $wp_query;

	$wp_query->query_vars['fmwp_edit_form'] = array(
		'user_id'       => $user->ID,
		'user_login'    => $user_login,
		'user_email'    => $user_email,
		'first_name'    => $first_name,
		'last_name'     => $last_name,
		'user_url'      => $url,
		'description'   => $user_description,
	);

	FMWP()->get_template_part( 'profile/edit-form' );
}