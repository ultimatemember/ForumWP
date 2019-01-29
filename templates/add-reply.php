<?php if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! is_user_logged_in() ) { ?>

	<div class="fmwp-notice">
		<?php  _e( 'Please log in for create the replies', 'forumwp' ) ?>
	</div>

<?php } else { ?>

	<div>
		<form action="" method="post" name="fmwp-create-reply">
			<!--<input type="hidden" name="fmwp-action" value="create-reply" />
			<input type="hidden" name="nonce" value="<?php /*echo esc_attr( wp_create_nonce( 'fmwp-create-reply' ) ) */?>" />
			<label>
				<?php /*echo get_avatar( get_current_user_id() ); */?>
				<?php /*wp_editor( '', 'fmwpreplycontent', array(
					'wpautop'       => true,
					'media_buttons' => false,
					'textarea_name' => 'fmwp-reply[content]',
					'teeny'         => true,
					'dfw'           => 0,
					'tinymce'       => false,
					'quicktags'     => true,
				) ) */?>
			</label>
			<?php /*if ( current_user_can( 'edit_fmwp_topics' ) ) { */?>
				<label>
					<?php /*_e( 'Tags', 'forumwp' ) */?>
					<input type="text" id="fmwp-reply-tags" name="fmwp-reply[tags]" />
				</label>
			<?php /*} */?>
			<label>
				<input type="checkbox" id="fmwp-reply-subscribe" name="fmwp-reply[subscribe]" value="1" />
				<?php /*_e( 'Notify me of follow-up replies via email', 'forumwp' ) */?>
			</label>-->
			<input type="submit" class="fmwp-button" name="fmwp-create-reply-submit" value="<?php esc_attr_e( 'Write a Reply', 'forumwp' ) ?>" />
		</form>
	</div>
<?php }