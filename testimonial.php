<?php
    get_header(); 
    $background_img = get_theme_mod('florist_elementor_pro_banner_bgimages'); 
?>
<div class="title-box" style="position: relative;background-size: cover; background-image:url(<?php echo esc_url( $background_img); ?>)">
	<div class="container">
		<div class="banner-heading">
			<div class="breadcrums text-center">
                <h1 class="page-title"><?php echo esc_html(the_title());?></h1>
                <div class="banner-subheading"><?php florist_elementor_pro_the_breadcrumb();?></div>
			</div>
		</div>
	</div>
</div>
<section>
    <div class="container">
        <div class="row pt-lg-5 mt-5 mb-5">
            <div class="col-lg-3 col-md-4 col-sm-6 col-12 ">
                <div class="testimonial-single-img text-md-start text-sm-center text-center" ><?php the_post_thumbnail();?></div>
            </div>
            <div class="col-lg-9 col-md-8 col-sm-12 col-12">
                <h2 class="single-testimonial-title text-md-start text-sm-start text-center mt-md-0 mt-sm-2 mt-2"><?php echo the_title(); ?></h2>
                <h4 class="testimonial-desig text-md-start text-sm-start text-center mb-0">
                    <?php echo esc_html(get_post_meta(get_the_ID(),'meta_testimonial_designation',true)); ?>
                </h4>
                <div class="mb-3 text-md-start text-sm-start text-center pt-2">
                    <?php  the_content(); ?>                
                </div>
                <div class="testimonial-para">
                    <p class="text-md-start text-sm-start text-center"><?php echo esc_html(get_post_meta($post->ID,'testimonial_meta_para_one',true)); ?></p>
                    <p class="text-md-start text-sm-start text-center"><?php echo esc_html(get_post_meta($post->ID,'testimonial_meta_para_two',true)); ?></p>
                </div>	

                <div class="testimonial-social-icon-box">
                    <?php
                        // Get the current post ID
                        $post_id = get_the_ID();
                        // Get values for social media fields
                        $testimonial_twitter = get_post_meta($post_id, 'testimonial_twitter', true);
                        $testimonial_instagramn = get_post_meta($post_id, 'testimonial_instagramn', true);
                        $testimonial_facebook = get_post_meta($post_id, 'testimonial_facebook', true);
                        $testimonial_youtube = get_post_meta($post_id, 'testimonial_youtube', true);

                        $testimonial_twitter_icon = get_post_meta($post_id, 'testimonial_twitter_icon', true);
                        $testimonial_instagramn_icon = get_post_meta($post_id, 'testimonial_instagramn_icon', true);
                        $testimonial_facebook_icon = get_post_meta($post_id, 'testimonial_facebook_icon', true);
                        $testimonial_youtube_icon = get_post_meta($post_id, 'testimonial_youtube_icon', true);

                    ?>
                    <div class="testimonial-social-icon-box-main d-flex">
                        <?php
                        // Display social media links
                        if ($testimonial_twitter) {
                            echo '<p class=""><a href="' . esc_url($testimonial_twitter) . '" target="_blank"><i class="'. esc_html($testimonial_twitter_icon).'"></i></a></p>';
                        }
                        if ($testimonial_instagramn) {
                            echo '<p class=""><a href="' . esc_url($testimonial_instagramn) . '" target="_blank"><i class="'. esc_html($testimonial_instagramn_icon).'"></i></a></p>';
                        }
                        if ($testimonial_facebook) {
                            echo '<p class=""><a href="' . esc_url($testimonial_facebook) . '" target="_blank"><i class="'. esc_html($testimonial_facebook_icon).'"></i></a></p>';
                        }
                        if ($testimonial_youtube) {
                            echo '<p class=""><a href="' . esc_url($testimonial_youtube) . '" target="_blank"><i class="'. esc_html($testimonial_youtube_icon).'"></i></a></p>';
                        }
                        ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<?php get_footer();