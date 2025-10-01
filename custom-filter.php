<?php
function get_shop_page_filter()
{
    $paged = isset($_POST['data']['paged']) ? intval($_POST['data']['paged']) : 1;
    $data = isset($_POST['data']) ? $_POST['data'] : [];

    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 9,
        'paged' => $paged,
        // 'orderby' => 'meta_value_num',
        // 'meta_key' => 'total_sales',
    );

    // Tax query
    if (!empty($data['products_categories'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'term_id',
                'terms' => array_map('intval', $data['products_categories']),
            ),
        );
    }

    // Meta query (price)
    if (!empty($data['values'])) {
        $args['meta_query'] = array(
            array(
                'key' => '_price',
                'value' => array(intval($data['values'][0]), intval($data['values'][1])),
                'compare' => 'BETWEEN',
                'type' => 'NUMERIC'
            )
        );
    }

    // Search
    if (!empty($data['search_value'])) {
        $args['s'] = sanitize_text_field($data['search_value']);
    }

    $loop = new WP_Query($args);

    // Products HTML
    ob_start();
    if ($loop->have_posts()):
        echo '<div class="row">';
        while ($loop->have_posts()):
            $loop->the_post();
            global $product;
            ?>
            <div class="col-xl-4 col-lg-6 col-md-12 col-sm-6 col-12 shop-product-box mb-3">
                <div class="product-inner-content-box">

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

                        <div class="product-price text-center align-items-center">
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
        <?php endwhile;
        echo '</div>';
        wp_reset_postdata();
    else:
        echo '<p class="no-products-found">No products found.</p>';
    endif;
    $html = ob_get_clean();

    // Pagination HTML
    $total_pages = $loop->max_num_pages;
    $pagination = '';

    if ($total_pages > 1) {

        if ($paged > 1) {
            $prev_page = $paged - 1;
            $pagination .= '<a href="#" class="ajax-page prev" data-page="' . $prev_page . '"><i class="fa-solid fa-arrow-left"></i></a>';
        }

        for ($i = 1; $i <= $total_pages; $i++) {
            $active = ($i == $paged) ? 'active' : '';
            $pagination .= '<a href="#" class="ajax-page ' . $active . '" data-page="' . $i . '">' . $i . '</a>';
        }

        if ($paged < $total_pages) {
            $next_page = $paged + 1;
            $pagination .= '<a href="#" class="ajax-page next" data-page="' . $next_page . '"><i class="fa-solid fa-arrow-right"></i></a>';
        }
    }


    // end
    wp_send_json(array(
        'html' => $html,
        'pagination' => $pagination
    ));
    exit;
}

add_action('wp_ajax_get_shop_page_filter', 'get_shop_page_filter');
add_action('wp_ajax_nopriv_get_shop_page_filter', 'get_shop_page_filter');
