<?php
/**
 * Related Products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/related.php
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woo.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $product;
global $post;

if ( $related_products ) : ?>

	<section id="related-products" class="related products pt-lg-5 mt-lg-5 text-center">

		<?php
		$heading = apply_filters( 'woocommerce_product_related_products_heading', __( 'Related products', 'florist-elementor-pro' ) );

		if ( $heading ) :
			?>
			<p class="reletd-sib-head"><?php echo esc_html( $heading ); ?></p>
		<?php endif; ?>
		<?php
		$sub_heading = apply_filters( 'woocommerce_product_related_products_sub_heading', __( 'Our Related Products Here', 'florist-elementor-pro' ) );

		if ( $sub_heading ) :
			?>
			<h2><?php echo esc_html( $sub_heading ); ?></h2>
		<?php endif; ?>

		<?php woocommerce_product_loop_start(); ?>
		<div class="row pt-5">
			<div class="owl-carousel ">
				<?php foreach ( $related_products as $related_product ) : ?>

					<?php
					$post_object = get_post( $related_product->get_id() );

					setup_postdata( $GLOBALS['post'] =& $post_object );
					?>

					<div class="shop-product-box mb-3">
						<div class="product-inner-content-box wow fadeInUp delay-3000" data-wow-duration="2s">
	
							<div class="product-image" style="position:relative;">
								<div class="product-image-box">
									<img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php echo get_the_title(); ?>">
								</div>       
							</div>

							<div class="product-details">
								<div class="product-rating-trade-content-box"> 
									<h5 class="product-name text-center">
										<a href="<?php the_permalink(); ?>">
										<?php echo get_the_title(); ?>
										</a>
									</h5>
								</div>

								<div class="product-price text-center align-items-center" >
									<?php echo $product->get_price_html(); ?>
								</div>
							</div>

							<div class="product-cart-icons position-relative" style="z-index: 2;">
								<div class="product-action-buttons d-flex align-self-center justify-content-center" style="gap:0 10px;">
									<div class="quick-view-btn position-relative align-self-center">
										<?php echo do_shortcode('[woosq id="{". $post->ID ."}"]'); ?>
										<i class="fa-solid fa-eye"></i>
									</div>
									<div class="add-to-cart-btn position-relative align-self-center">
										<?php woocommerce_template_loop_add_to_cart(); ?>
										<i class="fa-solid fa-cart-shopping"></i>
									</div>

									<div class="wishlist_text align-self-center">
										<?php echo do_shortcode(get_theme_mod('florist_elementor_pro_recommended_add_to_wishlist', '[wishsuite_button]')); ?>
									</div>
									
								</div>                                    
							</div>
							
						</div>
					</div>

				<?php endforeach; ?>
			</div>
		</div>
		<?php woocommerce_product_loop_end(); ?>

	</section>
	<?php
endif;

wp_reset_postdata();
