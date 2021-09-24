<?php
$user_id = get_current_user_id();
if( isset( $_POST['forumwp_profile_settings'] ) && wp_verify_nonce( $_POST['__forumwpnonce'],'forumwp_profile_settings') ){
	update_user_meta( $user_id, 'forumwp_profile_settings',$_POST['forumwp_profile_settings']);
}

$settings_data = get_user_meta( $user_id,'forumwp_profile_settings',true );

if( ! $settings_data ){
	$settings_data = [];
}

$settings = [
	'notification' => [
		'label' => __( 'Notification', 'forumwp' ),
		'fields' => [
			'disable_mention_notification' => [
				'type' => 'checkbox',
				'label' => __( 'Disable notification for mentions.', 'forumwp' ),
			],
			
		]
		],
		'visibility' => [
			'label' => __( 'Visibility', 'forumwp' ),
			'fields' => [
				'disable_being_mentioned' => [
					'type' => 'checkbox',
					'label' => __( 'Disable being mentioned.', 'forumwp' )
				]
			]
		]
];

$settings = apply_filters( 'forumwp_profile_setting_fields', $settings );
?>
<form class="fmwp-form" id="forumwp_profile_settings" method="post" action="">
	
	<?php foreach( $settings as $key => $value ): ?>
		<div id="<?php echo 'forumwp-settings-'.$key; ?>" style="margin-bottom:10px;">
			<strong style="display:block;margin-bottom:10px;"><?php echo $value['label']; ?></strong>
			<div class="fields">
			<?php 
				foreach( $value['fields'] as $k => $v ): 
					if(isset( $settings_data[$k] )){
						$settingvalue = $settings_data[$k];
					} else{
						$settingvalue = false;
					}
				?>
					<div class="setting-field-<?php echo $k; ?>">
						<?php if($v['type'] == 'checkbox' || ! isset($v['type'])): ?>
							<label for="<?php echo $k; ?>">
								<input value="1" type="checkbox" name="<?php echo 'forumwp_profile_settings['.$k.']'; ?>" id="<?php echo $k; ?>" <?php if($settingvalue){ echo 'checked'; }  ?>/> <?php echo $v['label']; ?>
							</label>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>

	<div class="fmwp-form-buttons-section">
		<button type="submit" class=" fmwp-form-button-submit" name="update"><?php _e( 'Save','forumwp' ); ?></button>	
	</div>

	<?php wp_nonce_field( 'forumwp_profile_settings', '__forumwpnonce' ); ?>
</form>
<?php echo FMWP()->user()->get_setting( $user_id, 'disable_mention_notification' ); ?>