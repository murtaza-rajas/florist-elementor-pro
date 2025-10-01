<?php
	$current_term = get_queried_object();
	$post_id_url = '';
	if ($current_term) {
	$post_id_url = $current_term->ID;
	}
	/**
	 * The Template for displaying all single posts.
	 *
	 * @package florist-elementor-pro
	 */
	get_header();
	$background_img = get_theme_mod('florist_elementor_pro_banner_bgimages');
    set_theme_mod( 'florist_elementor_pro_service_page_form_shortcode','[contact-form-7 id="" title="Service"]');
?>
<div class="shop">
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
<div class="single-service">
	<div class="container">
		<div class="row pt-lg-5 pb-5" style="justify-content:center;">
			<div class="col-xl-4 col-lg-4 single-service-sidebar-box pe-xl-5 pe-lg-2 pe-sm-0 pt-lg-0 pt-5">
				<ul class="nav nav-pills mb-3 d-block" id="pills-tab" role="tablist">
					<div class="single-service-title text-start align-self-center">
						<p>Services</p>
					</div>
					<?php
						$i =1;
							$args = array(
							'order' => 'ASC',
							'post_type' => 'service',
						);
						$new = new WP_Query( $args ); ?>
					<?php
						while ( $new->have_posts() ){
						$new->the_post();  ?>
						<li class="nav-item" role="presentation">
						<button class="nav-link <?php if($post_id_url==get_the_ID()) {echo "active"; }; ?>" id="pills-<?php echo $i;?>-tab"
							data-bs-toggle="pill" data-bs-target="#pills-<?php echo $i;?>" type="button"
							role="tab" aria-controls="pills-<?php echo $i;?>"
							aria-selected="<?php if($post_id_url==get_the_ID()) { echo "true";}; ?>">
							<div class="service-single-body text-center">
							<?php the_title(); ?>
							</div>
						</button>
						</li>
					<?php $i++; }
					wp_reset_query(); ?>
				</ul>
				<div class="<?php ( is_active_sidebar('sidebar-4') == '' ) ?> sidebar4">
					<?php  dynamic_sidebar('sidebar-4'); ?>
				</div>
			</div>
			<div class="col-xl-7 col-lg-8 single-service-content pt-sm-0 pt-5">
				<div class="tab-content" id="pills-tabContent">
					<?php
					$i = 1;
					$args = array(
						'order' => 'ASC',
						'post_type' => 'service',
					);
					$new = new WP_Query( $args ); ?>
					<?php
					while ( $new->have_posts() ){
					$new->the_post(); ?>
						<div class="tab-pane fade <?php if ($post_id_url==get_the_ID()) { echo 'show active'; } ?> " id="pills-<?php echo $i; ?>" role="tabpanel" aria-labelledby="pills-<?php echo $i; ?>-tab">
							<img class="serv-img" src=" <?php echo esc_url(get_post_meta(get_the_ID(),'service_meta_image',true)); ?>" alt="Image">
							<div class="service-icon-title-box d-flex pt-3">
								<div class="service-image">
									<?php the_post_thumbnail(); ?>
								</div>
								<div class="single-srevice-title text-start align-self-center ms-md-4 ms-3">
									<a class="align-items-center">
										<?php the_title(); ?>
									</a>
								</div>
							</div>
							<div class="service-para pb-2 pt-4">
								<p><?php echo esc_html(get_post_meta($post->ID,'service_meta_para_one',true)); ?></p>
								<p><?php echo esc_html(get_post_meta($post->ID,'service_meta_para_two',true)); ?></p>
							</div>					
						</div>
					<?php $i++; }
					wp_reset_query(); ?>
				</div>


				<div class="Services-form-main-box mt-4">
					<h3 class="service-form-title text-center pb-4">Book a Services </h3>
					<?php if(get_theme_mod('florist_elementor_pro_service_page_form_shortcode')!=""){ ?>
						<?php echo do_shortcode(get_theme_mod('florist_elementor_pro_service_page_form_shortcode')); ?>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>
<?php get_footer(); ?>