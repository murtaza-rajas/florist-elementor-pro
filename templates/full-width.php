
<?php
/**
 * Template Name: Full Width (Elementor)
 * Template Post Type: page
 */
get_header(); if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><div class="entry-content"><?php the_content(); ?></div><?php endwhile; endif; get_footer();
