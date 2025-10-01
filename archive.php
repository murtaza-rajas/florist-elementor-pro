<?php
    get_header(); 
    $background_img = get_theme_mod('florist_elementor_pro_banner_bgimages'); 
?>
<div class="title-box" style="position: relative;background-size: cover; background-image:url(<?php echo esc_url( $background_img); ?>)">
	<div class="container">
		<div class="banner-heading">
			<div class="breadcrums text-center">
				<header class="woocommerce-products-header">
					<h1 class="woocommerce-products-header__title page-title"><?php the_archive_title(); ?></h1>
				</header>
			</div>
		</div>
	</div>
</div>
<div class="container mt-5 mb-5">
	<div class="middle-align">
        <div class="row" style="justify-content:center;">				
            <div class="col-xl-8 col-lg-8 col-md-6">
                <div class="row">
                    <?php if ( have_posts() ) : ?>
                        <?php $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                            $args = array(
                            'paged' => $paged,
                            'posts_per_page' => 4,
                            );
                            $custom_query = new WP_Query( $args );
                            while($custom_query->have_posts()) :
                            $custom_query->the_post(); 
                        ?>
                        <?php 
                            get_template_part( 'templates/post/post-content' ); ?>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    <?php else :
                        get_template_part( 'no-results', 'archive' ); ?>
                    <?php endif; ?>
                </div>
                <div class="navigation text-center">
                    <?php 
                        $big = 999999999;
                        echo paginate_links( array(
                            'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                            'format' => 'paged=%#%',
                            'current' =>  (get_query_var('paged') ? get_query_var('paged') : 1),
                            'total' => $custom_query->max_num_pages
                        ) );
                    ?>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-8 col-12 pt-md-0 pt-5">
                <?php get_sidebar( 'sidebar-right' ); ?>
            </div>
            <div class="clearfix"></div>
        </div>
	</div>
</div>
<?php get_footer(); ?>