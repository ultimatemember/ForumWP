<?php if ( ! defined( 'ABSPATH' ) ) exit;

$user_slug = get_query_var( 'fmwp_user' );

$user_id = FMWP()->user()->get_user_by_permalink( urldecode( $user_slug ) );
if ( empty( $user_id ) ) {

	_e( 'Wrong user in query', 'forumwp' );

} else {
	$user = get_userdata( $user_id );

	if ( empty( $user ) || is_wp_error( $user ) ) {

		_e( 'Wrong user in query', 'forumwp' );

	} else {
		$user_login = ! empty( $_POST['user_login'] ) ? $_POST['user_login'] : $user->user_login;
		$user_email = ! empty( $_POST['user_email'] ) ? $_POST['user_email'] : $user->user_email;
		$first_name = ! empty( $_POST['first_name'] ) ? $_POST['first_name'] : $user->first_name;
		$last_name = ! empty( $_POST['last_name'] ) ? $_POST['last_name'] : $user->last_name;
		$url = ! empty( $_POST['user_url'] ) ? $_POST['user_url'] : $user->user_url;

		$user_description = ! empty( $_POST['description'] ) ? $_POST['description'] : $user->description;

		FMWP()->get_template_part( 'profile/edit-form', [
			'user_id'       => $user->ID,
			'user_login'    => $user_login,
			'user_email'    => $user_email,
			'first_name'    => $first_name,
			'last_name'     => $last_name,
			'user_url'      => $url,
			'description'   => $user_description,
		] );
	}
}