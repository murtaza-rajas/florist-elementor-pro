<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package florist-elementor-pro
 */
get_header();

$background_img = get_theme_mod('florist_elementor_pro_banner_bgimages');
?>
<?php if ( class_exists( 'WooCommerce' ) && ( is_shop() || is_wishsuite() || is_cart() || is_account_page() || is_checkout() || ( function_exists( 'is_wishlist' ) && is_wishlist() ) || ( function_exists( 'yith_wcwl_is_wishlist_page' ) && yith_wcwl_is_wishlist_page() )
) ) { ?>

<div class="title-box" style="position: relative;background-size: cover; background-image:url(<?php echo esc_url( $background_img); ?>)">
	<div class="container">
		<div class="banner-heading">
			<div class="breadcrums text-center">
				<header class="woocommerce-products-header">
					<h1 class="woocommerce-products-header__title page-title"><?php the_title(); ?></h1>
				</header>
				<div class="banner-subheading"><?php florist_elementor_pro_the_breadcrumb();?></div>
			</div>
		</div>
	</div>
</div>

<div class="outer_dpage sidebar_content_page">
	<div class="container">
		<div class="middle-content">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php the_content();
				if ( comments_open() || '0' != get_comments_number() ) {
					comments_template(); }
			endwhile; ?>
		</div>
		<div class="clearfix"></div>
	</div>
</div>
<?php } else { ?>

    <?php if ( get_theme_mod('florist_elementor_pro_general_spinner_enable_disable',true) == "1" ) { ?>
		<div class="spinner-loading-box">
			<div class="demo">
				<span class="loader"></span>
			</div>
		</div>
    <?php } ?>

	<?php if ( have_posts() ) : 
		while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php endwhile; 
	endif; ?>
<?php } ?>

<?php get_footer(); ?>