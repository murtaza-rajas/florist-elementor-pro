<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined('ABSPATH') || exit;

get_header();
$background_img = get_theme_mod('florist_elementor_pro_banner_bgimages');
?>

<div class="title-box"
     style="position: relative;background-size: cover; background-image:url(<?php echo esc_url($background_img); ?>)">
    <div class="container">
        <div class="banner-heading">
            <div class="breadcrums text-center">
                <header class="woocommerce-products-header">
                    <?php if (apply_filters('woocommerce_show_page_title', true)): ?>
                        <h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
                    <?php endif; ?>
                </header>
                <div class="banner-subheading"><?php florist_elementor_pro_the_breadcrumb(); ?> Shop</div>
            </div>
        </div>
    </div>
</div>

<div class="shop-page pt-lg-5 pt-0 mt-lg-5 mt-0">
    <div class="container">
        <div class="row justify-content-center pt-5">

            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                <div id="sidebar">
                    <?php get_template_part('templates/filters/filters'); ?>
                </div>
            </div>

            <!-- Product Content -->
            <div class="col-xl-9 col-lg-8 col-md-6 col-sm-12 pt-md-0 pt-sm-5">

                <!-- AJAX container -->
                <div class="products"></div>
                <div class="pagination-wrapper"></div>
            </div>
        </div>
    </div>
</div>

<?php
do_action('woocommerce_after_main_content');
get_footer('shop');
