<?php if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! is_user_logged_in() ) { ?>

	<div class="fmwp-notice">
		<?php  _e( 'Please log in for create the topics', 'forumwp' ) ?>
	</div>

<?php } else { ?>

	<div class="fmwp-topics-topnav">
		<a href="javascript:void(0);" class="fmwp-button fmwp-primary-button fmwp-create-topic" title="<?php esc_attr_e( 'Create new topic', 'forumwp' ) ?>">
			<?php _e( 'Create new topic', 'forumwp' ) ?>
		</a>
	</div>
	<div>
		<form action="" method="post" name="fmwp-create-topic">
			<input type="hidden" name="fmwp-action" value="create-topic" />
			<input type="hidden" name="fmwp-topic[forum_id]" value="<?php echo esc_attr( $fmwp_topics_list_args['forum_id'] ) ?>" />
			<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fmwp-create-topic' ) ) ?>" />
			<p>
				<label>
					<?php _e( 'Topic Title', 'forumwp' ) ?>
					<input type="text" id="fmwp-topic-title" name="fmwp-topic[title]" />
				</label>
			</p>
			<p>
				<label>
					<?php _e( 'Topic Content', 'forumwp' ) ?>
					<?php wp_editor( '', 'fmwptopiccontent', array(
						'wpautop'       => true,
						'media_buttons' => false,
						'textarea_name' => 'fmwp-topic[content]',
						'teeny'         => true,
						'dfw'           => 0,
						'tinymce'       => false,
						'quicktags'     => true,
					) ) ?>
				</label>
			</p>

			<?php if ( current_user_can( 'edit_fmwp_topics' ) ) { ?>
			<p>
				<label>
					<?php _e( 'Topic Tags', 'forumwp' ) ?>
					<input type="text" id="fmwp-topic-tags" name="fmwp-topic[tags]" />
				</label>
			</p>
			<?php } ?>
			<p>
			<label>
				<?php _e( 'Topic Type', 'forumwp' ) ?>
				<select id="fmwp-topic-type" name="fmwp-topic[type]">
					<?php foreach ( FMWP()->topic()->types as $key => $title ) { ?>
						<option value="<?php echo esc_attr( $key ) ?>">
							<?php echo $title ?>
						</option>
					<?php } ?>
				</select>
			</label>
			</p>
			<p>
			<label>
				<?php _e( 'Topic Status', 'forumwp' ) ?>
				<select id="fmwp-topic-status" name="fmwp-topic[status]">
					<?php foreach ( FMWP()->topic()->statuses as $key => $title ) { ?>
						<option value="<?php echo esc_attr( $key ) ?>">
							<?php echo $title ?>
						</option>
					<?php } ?>
				</select>
			</label>
			</p>
			<p>
			<label>
				<input type="checkbox" id="fmwp-topic-subscribe" name="fmwp-topic[subscribe]" value="1" />
				<?php _e( 'Notify me of follow-up replies via email', 'forumwp' ) ?>
			</label>
			</p>
			<input type="submit" id="fmwp-create-topic-submit" class="fmwp-button fmwp-primary-button" name="fmwp-create-topic-submit" value="<?php esc_attr_e( 'Submit', 'forumwp' ) ?>" />
		</form>
	</div>
<?php }