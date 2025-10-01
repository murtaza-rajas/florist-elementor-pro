
<?php get_header(); ?>

<main class="site-content hello-elemento-box pt-5" role="main">
  <div class="container">
  <div class="row">
  <div class="col-lg-8 col-md-6 col-12 demo-side-content-box">

  <div class="row">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <div class="col-lg-6 col-md-12 col-12 demo-content-box mb-4">
      <div class="demo-post-box">

        <div class="post-thumbnail">      
          <?php if ( has_post_thumbnail() ) { ?>
            <?php the_post_thumbnail(); ?>
          <?php } else { ?>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/post-dummy.png' ); ?>" alt="<?php esc_attr_e( 'Post Image', 'florist-elementor-pro' ); ?>">
          <?php }?>
        </div>

        <article <?php post_class(); ?>>
        
        <div class="entry-meta">
          <i class="fa fa-calender"></i> <?php the_time( get_option('date_format') ); ?> 
          <i class="fa fa-user"></i> <?php the_author_posts_link(); ?></div>
        
          <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          
          <div class="entry-summary"><?php the_excerpt(); ?></div>
        </article>
      </div>
    </div>
  <?php endwhile; else : ?>
    <p><?php _e('Sorry, no posts matched your criteria.', 'florist-elementor-pro'); ?></p>
  <?php endif; ?>
  </div>
  <div class="pagination">
    <div class="prev"><?php previous_posts_link( __('&larr; Older Posts','florist-elementor-pro') ); ?></div>
    <div class="next"><?php next_posts_link( __('Newer Posts &rarr;','florist-elementor-pro') ); ?></div>
  </div>
  </div>
  <div class="col-lg-4 col-md-6 col-12 sidebar">
    <?php get_sidebar(); ?>
  </div>
</div>
<?php get_footer(); ?>
