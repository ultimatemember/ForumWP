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
							if ( ! empty( $featured ) ) { ?>
								<span class="fmwp-forum-avatar">
									<?php echo $featured; ?>
								</span>
							<?php } ?>
							<span class="fmwp-forum-data">
								<span class="fmwp-forum-data-line">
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