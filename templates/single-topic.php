<?php if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main">

			<?php while ( have_posts() ) { /* Start the Loop */
				the_post(); ?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<?php
						if ( is_sticky() && is_home() && ! is_paged() ) {
							printf( '<span class="sticky-post">%s</span>', _x( 'Featured', 'post', 'twentynineteen' ) );
						}
						if ( is_singular() ) :
							the_title( '<h1 class="entry-title">', '</h1>' );
						else :
							the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
						endif;
						?>
					</header><!-- .entry-header -->

					<?php twentynineteen_post_thumbnail(); ?>

					<div class="entry-content">
						<?php the_content(
							sprintf(
								wp_kses(
								/* translators: %s: Name of current post. Only visible to screen readers */
									__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'twentynineteen' ),
									array(
										'span' => array(
											'class' => array(),
										),
									)
								),
								get_the_title()
							)
						);

						/*FMWP()->reply()->create(array(
							'post_parent'   => 184,
							'topic_id'   => 168,
							'forum_id'   => 148,
							'content'   => 'hjhjhjhjhjhjhjhjhjh',
						));*/

						echo do_shortcode( '[fmwp_topic id="' . get_the_ID() . '" /]' ); ?>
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