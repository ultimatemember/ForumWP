<?php if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main">

			<?php while ( have_posts() ) { /* Start the Loop */
				the_post(); ?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header fmwp">
						<?php if ( is_sticky() && is_home() && ! is_paged() ) {
							printf( '<span class="sticky-post">%s</span>', _x( 'Featured', 'post', 'twentynineteen' ) );
						}

						$wp_query->query_vars['fmwp_forum_info_args'] = array(
							'id' => get_the_ID(),
						);

						FMWP()->get_template_part( 'single-forum-info' ); ?>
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