<?php if ( ! defined( 'ABSPATH' ) ) exit;

global $wp_query;

$user = $wp_query->fmwp_user_card ?>

<div class="fmwp-user-card-wrapper">
	<div class="fmwp-user-card-avatar">
		<a href="<?php echo FMWP()->user()->get_profile_link( $user->ID ) ?>">
			<?php echo FMWP()->user()->get_avatar( $user->ID, 'inline', 60 ); ?>
		</a>
	</div>
	<div class="fmwp-user-card-content">
		<div class="fmwp-user-card-name">
			<a href="<?php echo FMWP()->user()->get_profile_link( $user->ID ) ?>" title="<?php esc_attr_e( 'User Profile', 'forumwp' ) ?>">
				<?php echo FMWP()->user()->display_name( $user ) ?>
			</a>
            <a href="<?php echo FMWP()->user()->get_profile_link( $user->ID ) ?>" title="<?php esc_attr_e( 'User Profile', 'forumwp' ) ?>">
				<span class="fmwp-mention">@<?php echo $user->user_login ?></span>
			</a>
		</div>
		<div class="fmwp-user-card-role">
			<?php global $wp_roles;
			$user_roles = FMWP()->user()->get_roles( $user );

			$tags = array();
			if ( ! empty( $user_roles ) ) {
				foreach ( $user_roles as $role ) {
					$name = translate_user_role( $wp_roles->roles[ $role ]['name'] );
					$tags[] = array(
						'title' => $name,
					);
				}
			}
			if ( count( $tags ) ) { ?>
				<span class="fmwp-user-card-tags">
					<?php foreach ( $tags as $tag ) { ?>
						<span class="fmwp-user-card-tag <?php echo ! empty( $tag['class'] ) ? esc_attr( $tag['class'] ) : '' ?>">
							<?php echo $tag['title'] ?>
						</span>
					<?php } ?>
				</span>
			<?php } ?>
		</div>
		<div class="fmwp-user-card-description">
			<?php echo nl2br( get_user_meta( $user->ID, 'description', true ) ); ?>
		</div>

		<span class="fmwp-user-card-stats">
			<span>
                <a href="<?php echo FMWP()->user()->get_profile_link( $user->ID, 'topics' ) ?>" title="<?php esc_attr_e( 'User Topics', 'forumwp' ) ?>">
				<?php $topics = FMWP()->user()->get_topics_count( $user->ID );
				printf( _n( '%s topic', '%s topics', $topics, 'forumwp' ), $topics ); ?>
                </a>
			</span>
			<span>
                <a href="<?php echo FMWP()->user()->get_profile_link( $user->ID, 'replies' ) ?>" title="<?php esc_attr_e( 'User Replies', 'forumwp' ) ?>">
                    <?php $replies = FMWP()->user()->get_replies_count( $user->ID );
                    printf( _n( '%s reply', '%s replies', $replies, 'forumwp' ), $replies ); ?>
                </a>
			</span>
		</span>
	</div>
</div>