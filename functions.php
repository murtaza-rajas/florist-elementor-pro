<?php
// error_reporting(E_ALL);
// ini_set('display_errors', '1');

/**
 * Theme functions and definitions
 *
 * @package Florist_Elementor_Pro
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function fep_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array( 'height' => 60, 'width' => 200, 'flex-width' => true, 'flex-height' => true ) );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
	add_theme_support( 'automatic-feed-links' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'florist-elementor-pro' ),
        'footer'  => __( 'Footer Menu', 'florist-elementor-pro' ),
    ) );

    if ( ! isset( $GLOBALS['content_width'] ) ) {
        $GLOBALS['content_width'] = 1140;
    }
}
add_action( 'after_setup_theme', 'fep_setup' );

function fep_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'florist-elementor-pro' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here.', 'florist-elementor-pro' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'fep_widgets_init' );

function fep_scripts() {
    wp_enqueue_style( 'fep-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version') );
    wp_enqueue_script( 'fep-scripts', get_template_directory_uri() . '/assets/js/theme.js', array('jquery'), wp_get_theme()->get('Version'), true );
}
add_action( 'wp_enqueue_scripts', 'fep_scripts' );

function fep_register_elementor_locations( $elementor_theme_manager ) {
    $elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'fep_register_elementor_locations' );

function fep_body_class( $classes ) {
    if ( is_page_template( 'templates/canvas.php' ) ) $classes[] = 'template-canvas';
    if ( is_page_template( 'templates/full-width.php' ) ) $classes[] = 'template-fullwidth';
    return $classes;
}
add_filter( 'body_class', 'fep_body_class' );

function fep_load_textdomain() {
    load_theme_textdomain( 'florist-elementor-pro', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'fep_load_textdomain' );


// Addiional function data start
/* Theme enqueue scripts */
function florist_elementor_pro_scripts(){
	if (!is_plugin_active('elementor/elementor.php')) {
		wp_enqueue_style('bootstrap-style', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
	}

	wp_enqueue_style('bootstrap-style', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
	wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/fontawesome-all.min.css');
	wp_enqueue_style('animate-min-css', get_template_directory_uri() . '/assets/css/animate.min.css');
	wp_enqueue_style('owl-carousel-css', get_template_directory_uri() . '/assets/css/owl.carousel.css');

	wp_enqueue_script('bootstrapjs', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), true);
	// wp_enqueue_script('font-awesome-js', get_template_directory_uri() . '/assets/js/fontawesome-all.min.js', array('jquery'), '', true);
	wp_enqueue_script('owl-carousel-js', get_template_directory_uri() . '/assets/js/owl.carousel.js', array('jquery'), true);
	// wp_enqueue_script('custom-ajax-script', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), '', true);

	// shop filter 
	wp_enqueue_script( 'jquery-ui-slider' );
	wp_enqueue_script('jquery-ui-touch-punch', get_template_directory_uri() . '/assets/js/jquery.ui.touch-punch.min.js', array('jquery-ui-slider'), '0.2.3', true);

	global $wpdb;
	$product_price_max_query = "SELECT MAX( CAST( $wpdb->postmeta.meta_value AS SIGNED ) ) AS product_max_price FROM $wpdb->postmeta WHERE meta_key='%s'";
	$product_meta_price_max = $wpdb->get_row( $wpdb->prepare( $product_price_max_query, '_price' ) );

	wp_register_script('florist-elementor-pro-customscripts', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), '', true);

	$get_woocommerce_currency_symbol = '';$is_shop = '';
	if (class_exists('WooCommerce')) {
		$get_woocommerce_currency_symbol = get_woocommerce_currency_symbol();
		$is_shop = is_shop();
	}

	$florist_elementor_pro_customscripts_obj = array(
		'is_home' =>  ( is_home() || is_front_page() ),
		'home_url' =>  home_url(),
		'is_rtl' => is_rtl(),
		'product_max_price'  =>  $product_meta_price_max->product_max_price,
		'get_woocommerce_currency_symbol' => $get_woocommerce_currency_symbol,
		'ajaxurl'				=>	admin_url('admin-ajax.php'),
		'is_shop'				=>	$is_shop,
	);

	wp_localize_script('florist-elementor-pro-customscripts', 'florist_elementor_pro_customscripts_obj' ,$florist_elementor_pro_customscripts_obj);

	wp_enqueue_script( 'florist-elementor-pro-customscripts' );

}

add_action('wp_enqueue_scripts', 'florist_elementor_pro_scripts');

require get_theme_file_path('/inc/widget-sidebar.php');
// require get_theme_file_path('tgmpa/required-plugins.php');
require get_parent_theme_file_path('custom-filter.php' );

function aw_include_script() {
	if ( ! did_action( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
	}
	wp_enqueue_script( 'awscript', get_stylesheet_directory_uri() . '/assets/js/admin_script.js', array('jquery'), null, false );
}
add_action( 'admin_enqueue_scripts', 'aw_include_script' );

/* Breadcrumb Begin */
function florist_elementor_pro_shop_breadcrumbs() {
	if (!is_home()) {
		echo '<a href="' . esc_url(home_url()) . '"> Home </a> / ';
		if (is_shop()) {
			echo "<span>Shop</span>";
		} elseif (is_product_category()) {
			$category = get_queried_object();
	echo "<span> ";
			echo esc_html($category->name);
	echo "</span> ";
		}
	}
}

function florist_elementor_pro_the_breadcrumb() {
	if (!is_home()) {
		echo '<a href="';
		echo esc_url(home_url());
		echo '">';
		echo ' Home /';
		echo "</a> ";
		if (is_category() || is_single()) {
		the_category(', ');
		if (is_single()) {
			echo "<span> ";
			the_title();
			echo "</span> ";
		}
		} elseif (is_page()) {
		echo "<span> ";
			the_title();
		echo "</span> ";
		} elseif (is_tax()) {
		echo '<span>';
		single_term_title();
		echo '</span>';
		}
	}
}

/* Excerpt Limit Begin */
function florist_elementor_pro_string_limit_words($string, $word_limit) {
	$words = explode(' ', $string, ($word_limit + 1));
	if(count($words) > $word_limit)
	array_pop($words);
	return implode(' ', $words);
}

// Include Demo Importer
require_once get_template_directory() . '/inc/demo-importer/class-demo-importer.php';

// single service
function florist_elementor_pro_single_service($single_template) {
global $post;
if ($post->post_type == 'service') {
	$single_template = dirname( __FILE__ ) . '/single-services.php';
}
return $single_template;
}
add_filter( 'single_template', 'florist_elementor_pro_single_service' );

// single-testimonial
function florist_elementor_pro_single_testimonial($single_template) {
global $post;
if ($post->post_type == 'testimonial') {
	$single_template = dirname( __FILE__ ) . '/testimonial.php';
}
return $single_template;
}
add_filter( 'single_template', 'florist_elementor_pro_single_testimonial' );

// shop posts per page (shop page)
add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );

function new_loop_shop_per_page( $cols ) {
	$cols = 9;
	return $cols;
}

// Recent post widget with thumbnails
Class My_Recent_Posts_Widget extends WP_Widget_Recent_Posts {
	function widget($args, $instance) {
		if ( ! isset( $args['widget_id'] ) ) {
		$args['widget_id'] = $this->id;
		}
		$title = ( ! empty( $instance['title'] ) ) ? $instance['title'] : __( 'Recent Posts', 'florist-elementor-pro' );
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );
		$number = ( ! empty( $instance['number'] ) ) ? absint( $instance['number'] ) : 5;
		if ( ! $number )
			$number = 5;
		$show_date = isset( $instance['show_date'] ) ? $instance['show_date'] : false;
		/**
		 * Filter the arguments for the Recent Posts widget.
		 *
		 * @since 3.4.0
		 *
		 * @see WP_Query::get_posts()
		 *
		 * @param array $args An array of arguments used to retrieve the recent posts.
		 */
		$r = new WP_Query( apply_filters( 'widget_posts_args', array(
			'posts_per_page'      => $number,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true
		) ) );
		if ($r->have_posts()) :
		?>
		<?php echo $args['before_widget']; ?>
		<?php if ( $title ) {
			echo $args['before_title'] . esc_html($title) . $args['after_title'];
		} ?>
		<ul>
		<?php while ( $r->have_posts() ) : $r->the_post(); ?>
			<li>
				<div class="row recent-post-box">
					<div class="post-thumb <?php if(has_post_thumbnail()) { echo 'col-md-4 col-sm-4 col-5'; } ?> ">
						<?php the_post_thumbnail(); ?>
					</div>
					<div class="post-content <?php if(has_post_thumbnail()) { echo 'col-md-8 col-sm-8 col-7'; } else { echo 'col-md-12 col-sm-12 col-12'; }?>">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						<?php if ( $show_date ) : ?>
							<p class="post-date m-0"><?php the_time(get_option('date_format')); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</li>
		<?php endwhile;
		wp_reset_postdata(); ?>
		</ul>

		<?php echo $args['after_widget'];

		endif;
	}
}
function my_recent_widget_registration() {
	unregister_widget('WP_Widget_Recent_Posts');
	register_widget('My_Recent_Posts_Widget');
}
add_action('widgets_init', 'my_recent_widget_registration');



add_action( 'activated_plugin', function( $plugins ) {
    if ( $plugins === 'header-footer-elementor/header-footer-elementor.php' ) {
        delete_option( 'hfe_start_onboarding' );
        update_option( 'hfe_onboarding_triggered', 'yes' );
    }
    if ( $plugin === 'instagram-feed/instagram-feed.php' ) {
        $sbi_statuses = get_option( 'sbi_statuses', array() );
        $sbi_statuses['wizard_dismissed'] = true;
        update_option( 'sbi_statuses', $sbi_statuses );
        delete_option( 'sbi_plugin_do_activation_redirect' );
    }
} );
add_action( 'admin_init', function() {
    delete_option( 'hfe_start_onboarding' );
    update_option( 'hfe_onboarding_triggered', 'yes' );
    $sbi_statuses = get_option( 'sbi_statuses', array() );
    $sbi_statuses['wizard_dismissed'] = true;
    update_option( 'sbi_statuses', $sbi_statuses );
    delete_option( 'sbi_plugin_do_activation_redirect' );
}, 1 );
add_action('admin_menu', function() {
  remove_submenu_page('sb-instagram-feed', 'sbi-setup');
}, 1);




if ( ! function_exists( 'is_wishsuite' ) ) {
    function is_wishsuite() {
        global $post;

        // 1. Check if WishSuite plugin has a page ID function
        if ( function_exists( 'wishsuite_get_page_id' ) ) {
            $wishlist_page_id = wishsuite_get_page_id();
            if ( $wishlist_page_id && is_page( $wishlist_page_id ) ) {
                return true;
            }
        }

        // 2. Fallback: check for [wishsuite] shortcode inside the page
        if ( $post && has_shortcode( $post->post_content, 'wishsuite' ) ) {
            return true;
        }

        return false;
    }
}