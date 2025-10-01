<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$single_product_col1="";
$single_product_col2="";
if(get_theme_mod('affiliate_store_pro_products_single_page_sidebar',true)=='1')
{
	$single_product_col1="col-lg-12 col-md-12";
	$single_product_col2="col-lg-3 col-md-12";

}else
{
	$single_product_col1="col-lg-12 col-md-12";
	$single_product_col2="";
}
get_header();
$background_img = get_theme_mod('florist_elementor_pro_banner_bgimages');
global $loop;
global $post;
global $product;

 ?>
<div class="shop">
	<div class="title-box" style="position: relative;background-size: cover; background-image:url(<?php echo esc_url( $background_img); ?>)">
		<div class="container">
			<div class="banner-heading">
				<div class="breadcrums text-center">
				<header class="woocommerce-products-header">
					<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
						<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
					<?php endif; ?>
				</header>
				<div class="banner-subheading"><?php florist_elementor_pro_the_breadcrumb();?></div>
			</div>
		</div>
	</div>
</div>
<div class="container shop pt-5" id="single-product-page">
	
	<div class="row">
		<div class="<?php echo esc_html($single_product_col1); ?>">
			<?php while ( have_posts() ) : the_post(); ?>

				<?php wc_get_template_part( 'content', 'single-product' ); ?>

			<?php endwhile; // end of the loop. ?>
		</div>
	</div>
	<?php
		/**
		 * woocommerce_after_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
		 */
		do_action( 'woocommerce_after_main_content' );
	?>
</div>
</div>
<?php get_footer();
/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
