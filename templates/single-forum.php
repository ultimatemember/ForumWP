<?php if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main">

			<?php while ( have_posts() ) { /* Start the Loop */
				the_post(); ?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<?php if ( is_sticky() && is_home() && ! is_paged() ) {
							printf( '<span class="sticky-post">%s</span>', _x( 'Featured', 'post', 'twentynineteen' ) );
						} ?>

						<span class="fmwp-forum-info">
							<?php $featured = get_the_post_thumbnail( get_the_ID(), 'thumbnail' );

							$no_avatar_class = '';
							$icon = false;
							$icon_color = false;
							$icon_bgcolor = false;
							if ( empty( $featured ) ) {
								$icon = get_post_meta( get_the_ID(), 'fmwp_icon', true );
								if ( ! empty( $icon ) ) {
									$icon_bgcolor = get_post_meta( get_the_ID(), 'fmwp_icon_bgcolor', true );
									$icon_bgcolor = empty( $icon_bgcolor ) ? '#000' : $icon_bgcolor;

									$icon_color = get_post_meta( get_the_ID(), 'fmwp_icon_color', true );
									$icon_color = empty( $icon_color ) ? '#fff' : $icon_color;
								}
							}

							if ( ! empty( $featured ) ) { ?>
								<span class="fmwp-forum-avatar">
									<?php echo $featured; ?>
								</span>
							<?php } elseif ( ! empty( $icon ) ) { ?>
                                <span class="fmwp-forum-avatar fmwp-forum-icon" style="color: <?php echo esc_attr( $icon_color ) ?>; background-color: <?php echo esc_attr( $icon_bgcolor ) ?>;">
                                    <i class="fas fmwp-fa-<?php echo esc_attr( $icon ) ?>"></i>
                                </span>
							<?php } else {
							    $no_avatar_class = ' fmwp-forum-no-avatar';
                            } ?>
							<span class="fmwp-forum-data<?php echo ! empty( $no_avatar_class ) ? $no_avatar_class : '' ?>">
								<span class="fmwp-forum-data-line">
                                    <span class="fmwp-forum-data-subline">
                                        <?php the_title( '<h1 class="entry-title">', '</h1>' );

                                        if ( FMWP()->options()->get( 'forum_categories' ) ) {
                                            $forum_categories = FMWP()->forum()->get_categories( get_the_ID() );

                                            if ( count( $forum_categories ) ) { ?>
                                                <span class="fmwp-forum-categories">
                                                    <?php foreach ( $forum_categories as $category ) { ?>
                                                        <span class="fmwp-forum-category">
                                                            <a href="<?php echo esc_attr( get_term_link( $category->term_id, 'fmwp_forum_category' ) ) ?>">
                                                                <?php echo $category->name ?>
                                                            </a>
                                                        </span>
                                                    <?php } ?>
                                                </span>
                                            <?php }
                                        } ?>
                                    </span>
                                    <span class="fmwp-forum-data-subline">
                                        <?php if ( get_post_status( get_the_ID() ) != 'fmwp_locked' ) {
                                            if ( is_user_logged_in() ) { ?>
                                                <input type="button" class="fmwp-create-topic" title="<?php esc_attr_e( 'Create a new topic', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" />
	                                        <?php } else { ?>
                                                <input type="button" class="<?php echo $unlogged_class ?>" title="<?php esc_attr_e( 'Login to create', 'forumwp' ) ?>" value="<?php esc_attr_e( 'New topic', 'forumwp' ) ?>" data-fmwp_popup_title="<?php esc_attr_e( 'Login to create a topic', 'forumwp' ) ?>" />
	                                        <?php }
                                        } ?>
								    </span>
								</span>
								<span class="fmwp-forum-data-line fmwp-forum-content"><?php the_content() ?></span>
							</span>
						</span>
					</header><!-- .entry-header -->

					<div class="entry-content">
						<?php echo do_shortcode( '[fmwp_forum id="' . get_the_ID() . '" /]' ); ?>
					</div><!-- .entry-content -->
				</article><!-- #post-${ID} -->

				<?php // If comments are open or we have at least one comment, load up the comment template.
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}

			} ?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php get_footer();