<?php if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

	<section id="primary" class="content-area">
		<main id="main" class="site-main">

			<header class="page-header">
				<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
			</header><!-- .page-header -->

			<article class="fmwp_topic type-fmwp_topic status-publish format-standard hentry category-uncategorized entry">
				<div class="entry-content">
					<?php $term_id = get_queried_object_id();
					echo do_shortcode( '[fmwp_topics tag="' . $term_id . '" new_topic="no" /]' ); ?>
				</div>
			</article>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();