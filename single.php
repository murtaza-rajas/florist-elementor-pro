<?php
/**
 * The Template for displaying all single posts.
 *
 * @package florist-elementor-pro
 */
get_header();

$terms = get_the_terms( get_the_ID(), 'category' );
$posts_category_var = array();
foreach ( $terms as $term ) {
$posts_category_var[] = $term->name;
}
$posts_category_name = join( ", ", $posts_category_var );

$current_user = wp_get_current_user();

?>
<?php while ( have_posts() ) : the_post(); ?>
<section id="single-post">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="single-post-img">
					<?php if ( has_post_thumbnail() ) { ?>
					<div class="single-post-img">
						<img src="<?php the_post_thumbnail_url( 'full' ); ?>">
					</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-md-11 m-auto">
				<div class="post-meta py-3">
					<div class="d-flex align-items-center post-meta-inner">
						<div class="single-post-author">
							<?php if ( get_theme_mod('florist_elementor_pro_post_general_settings_post_author',true) == "1" ) { ?>
								<div class="entry-autho gap-2 d-flex align-items-center justify-content-lg-start justify-content-md-start justify-content-center ">
									<a class="d-flex" style="text-decoration:none;" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
										<i class="fa fa-user align-self-center"></i>
										<p class="author-name ps-2 mb-0 align-self-center">
											<?php the_author(); ?>
										</p>
									</a>
								</div>
							<?php } ?>
						</div>
						<div class="post-comments align-self-center">
							<i class="fa-solid fa-comments"></i>
							<span class="ms-2"><?php $get_comments_number = get_comments_number(get_the_ID()) != 0 ? get_comments_number(get_the_ID()) : 0;
						echo $get_comments_number . ' Comment'; ?></span>
						</div> 
						<div class="post-date-admin-box">
							<a style="text-align: center" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
								<div class="d-flex">
									<i class="fa fa-calendar align-self-center"></i>
									<span class="ms-2 news-date">
									<?php echo esc_html( get_the_date('d/m/Y') ); ?>
									</span>
								</div>
							</a>
						</div>  
						
						<div class="single-post-icons">
							<?php if ( get_theme_mod('florist_elementor_pro_post_general_settings_post_share',true) ) {
								if ( function_exists('florist_elementor_pro_social_share') ) {
									florist_elementor_pro_social_share();
								}
							} ?>
						</div>
					</div>
				</div>
				<div class="single-blog-content">
					<h2><?php the_title(); ?></h2>
					<p class="mb-3">
						<?php echo esc_html(get_post_meta($post->ID,'post_para_one',true)); ?>
					</p>
					<h6 class="mb-2 blog-que">	<?php echo esc_html(get_post_meta($post->ID,'post_ques',true)); ?></h6>
					<p class="mb-3">
						<?php echo esc_html(get_post_meta($post->ID,'post_para_two',true)); ?>
					</p>
					<div class="row mt-4  mb-4">
						<div class="col-lg-4">
							<p  class="mb-2">
								<img class="single-post-meta-img" src=" <?php echo esc_url(get_post_meta(get_the_ID(),'post_image_one',true)); ?>" alt="Image">
							</p>
						</div>
						<div class="col-lg-4">
							<p  class="mb-2 ">
								<img class="single-post-meta-img" src=" <?php echo esc_url(get_post_meta(get_the_ID(),'post_image_two',true)); ?>" alt="Image">
							</p>
						</div>
						<div class="col-lg-4">
							<p  class="mb-2 ">
								<img class="single-post-meta-img" src=" <?php echo esc_url(get_post_meta(get_the_ID(),'post_image_three',true)); ?>" alt="Image">
							</p>
						</div>
					</div>
				</div>
			
				<hr/>
				<div class="single-post-comment mt-4 mb-5">
					<?php
						if ( comments_open() || '0' != get_comments_number() ) {
								comments_template();
						}
					?>
				</div>
				<div class="row justify-content-center pt-5 mt-3 single-post-heading-box">
					<div class="col-lg-8 col-md-8 col-sm-8 text-sm-start text-center">
						<?php if(get_theme_mod('florist_elementor_pro_recent_blog_heading')!=''){ ?>
							<h3 class="main-head mb-2"><?php echo esc_html(get_theme_mod('florist_elementor_pro_recent_blog_heading')); ?></h3>
						<?php } ?>
						<?php if(get_theme_mod('florist_elementor_pro_recent_blog_paragraph')!=''){ ?>
							<p class="theme-para mb-md-0 mb-2"><?php echo esc_html(get_theme_mod('florist_elementor_pro_recent_blog_paragraph')); ?></p>
						<?php } ?>
					</div>
					<div class="col-md-4 col-sm-4 text-md-end text-center align-self-center d-sm-block d-none wow fadeInRight" style="visibility: visible; animation-duration: 3s;">
						<div class="blog-button-box">
							<a class="blog-btn button-box" href="<?php echo esc_url(get_theme_mod('florist_elementor_pro_recent_blog_button_url')); ?>">
							<?php echo esc_html(get_theme_mod('florist_elementor_pro_recent_blog_button_text')); ?>
							</a>
						</div>
					</div>


					<div class="recent-blogs row mt-3 pt-3">
						<div class="owl-carousel">
							<?php
								$args = array(
									'post_type' => 'post',
									'posts_per_page' => -1
								);
								$new = new WP_Query($args);
								$loop_index = 0; $i=1;
								while ( $new->have_posts() ){
								$new->the_post();

								$post_id = get_the_ID();

								$assigned_category = get_the_terms( $post_id, 'category' );

								$assigned_category_name = '';$category_link = '#';
								if (!empty($assigned_category)) {
									$assigned_category_name = $assigned_category[0]->name;
									$category_link = get_category_link( $assigned_category[0]->term_id );
								}

							?>
							<div class="mb-4">
								<div class="blog-image-box d-sm-flex d-block" style="position:relative;">
									<div class="col-xxl-5 col-xl-6 col-lg-6 col-sm-6 col-12 blog-img-box position-relative">
										<div class="post-img">
											<?php if (has_post_thumbnail()) { ?>
											<img src="<?php the_post_thumbnail_url(); ?>">
											<?php } ?>
										</div>
									</div>
									<div class="col-lg-6 col-sm-6 col-12 blog-contents-outer-box align-self-center ps-xl-3 ps-0 pe-xxl-0 pe-xl-3 pe-sm-4 pt-sm-0 pt-3">
										<div class="blog-contents-box text-sm-start text-center">
											<div class="blog-admin-box">
												<a style="text-align: center" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
													<div class="d-flex">
														<i class="fa fa-user"></i>
														<span class="ms-2 news-author">
														<?php the_author(); ?>
														</span>
													</div>
												</a>
											</div>
											<h4 class="wow fadeInDown m-0" data-duration="3s"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
											<p class="m-0"><?php echo get_the_content(); ?></p>
											<div class="d-flex blog-admin-content-box pt-2">
												
												<div class="blog-date-admin-box align-self-center">
													<a style="text-align: center" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
														<div class="d-flex">
															<i class="fa fa-calendar align-self-center"></i>
															<span class="ms-2 news-date">
															<?php echo esc_html( get_the_date('d/m/Y') ); ?>
															</span>
														</div>
													</a>
												</div>  
												<div class="post-comments align-self-center ps-3">
												<i class="fa-solid fa-comments"></i><span class="ms-2"><?php $get_comments_number = get_comments_number(get_the_ID()) != 0 ? get_comments_number(get_the_ID()) : 0;
												echo $get_comments_number . ' Comment'; ?></span>
												</div> 
												
											</div>              
										</div>
									</div>
								</div>	
							</div>
							<?php $i++; }
							wp_reset_query(); ?>
						</div>
					</div>

					<div class="col-md-4 col-sm-3 col-11 text-md-end text-center align-self-center d-sm-none d-block wow fadeInRight mb-5" style="visibility: visible; animation-duration: 3s;">
						<div class="blog-button-box">
							<a class="blog-btn button-box" href="<?php echo esc_url(get_theme_mod('florist_elementor_pro_recent_blog_button_url')); ?>">
							<?php echo esc_html(get_theme_mod('florist_elementor_pro_recent_blog_button_text')); ?>
							</a>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>

<?php endwhile; // end of the loop. ?>

<?php get_footer();
