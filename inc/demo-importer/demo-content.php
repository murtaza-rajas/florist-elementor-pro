<?php
    $shoplentor_options = array (
        'wishlist' => 'on',
        'compare' => 'off',
        'ajaxsearch' => 'off',
        'ajaxcart_singleproduct' => 'off',
        'postduplicator' => 'off',
        'loadproductlimit' => 20.0,
    );
    update_option('woolentor_others_tabs', $shoplentor_options);

    update_option('elementor_unfiltered_files_upload', true);

    $global_settings_arr = include __DIR__ . '/global-settings.php';

    $elementor_kit_id = FEP_Demo_Importer::get_page_id_by_title('Default Kit', 'elementor_library', 'order');

    if ( $elementor_kit_id && ! is_wp_error( $elementor_kit_id ) ) {

        update_post_meta($elementor_kit_id, '_elementor_page_settings', $global_settings_arr);
        update_post_meta($elementor_kit_id, '_elementor_edit_mode', 'builder');
        update_post_meta($elementor_kit_id, '_elementor_template_type', 'kit');
    }

    if( current_user_can('manage_options') ){
        if( class_exists('HelperProviderUC') && class_exists('HelperUC') ) {
            $webAPI = new UniteCreatorWebAPI(); // this class is in the plugin
            $data_nav_menu = [
                "name" => "nav_menu",
                "cat"  => "Menu Widgets",
                "type" => "elementor",
                "from_manager" => "true"
            ];
            $response = $webAPI->installCatalogAddonFromData($data_nav_menu);
            $data_ajax_search = [
                "name" => "woocommerce_ajax_search",
                "cat"  => "Woo Widgets",
                "type" => "elementor",
                "from_manager" => "true"
            ];
            $response = $webAPI->installCatalogAddonFromData($data_ajax_search);
        }
    }
    
    // variable data end

    $product_category = array(
        'Wedding Bouquets'	=> array(	"Classic White Rose Bridal Bouquet",
                                        "Romantic Peony And Hydrangea Bouquet",
                                        "Elegant Orchid And Lily Wedding Bouquet",
                                        "Rustic Wildflower Hand-Tied Bouquet",
                                        "Luxury Red Rose And Babys Breath Bouquet",
                                    ),
        'Event Floral'      => array(	"Grand Floral Stage Backdrop Arrangement",
                                        "Elegant Table Centerpiece Flower Decor",
                                        "Luxury Entrance Floral Archway",
                                        "Charming Aisle And Walkway Flower Setup",
                                        "Custom Theme-Based Event Floral Styling",
                                    ),
        'Ceremony floral'   => array(	"Elegant Ceremony Aisle Floral Decor",
                                        "Classic Wedding Altar Flower Arrangement",
                                        "Romantic Ceremony Floral Arch",
                                        "Luxury Pedestal And Stage Flowers",
                                        "Custom Ceremony Backdrop Floral Styling",
                                    ),
        'Indoor Plants'     => array(	"Evergreen Snake Plant in Ceramic Pot",
                                        "Air-Purifying Peace Lily Indoor Plant",
                                        "Lucky Bamboo Arrangement for Home And Office",
                                        "Fiddle Leaf Fig Tree Premium Indoor Decor",
                                        "Low-Maintenance Succulent Plant Set",
                                    ),
        'Arrangement Style' => array(   "Classic Round Bouquet Arrangement",
                                        "Modern Minimalist Floral Arrangement",
                                        "Rustic Mason Jar Flower Styling",
                                        "Elegant Cascading Bouquet Design",
                                        "Luxury Tall Vase Floral Arrangement",
                                    ),
    );

    $k = 0;

    // create Product START
    $review_text = array(
        'Nice product',
        'Good Quality Product',
        'Nice Product. Must buy It.',
        'I like this Product',
        'Nice Product',
    );

    foreach ($product_category as $product_name => $product_title) {
        $content = "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.";
        $parent_category = wp_insert_term(
            $product_name,
            'product_cat',
            array(
                'description'=> $content,
                'slug'       => 'product_cat'.$k
            )
        );

        // Insert porduct Cats END
        $image_url = get_template_directory_uri().'/assets/images/shop/'.str_replace( " ", "-", $product_name).'.png';

        $image_name= $product_name.$k.'.png';
        $upload_dir       = wp_upload_dir();
        // Set upload folder
        $image_data= file_get_contents($image_url);
        // Get image data
        $unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name );
        // Generate unique name
        $filename= basename( $unique_file_name );
        // Create image file name

        // Check folder permission and define file location
        if( wp_mkdir_p( $upload_dir['path'] ) ) {
            $file = $upload_dir['path'] . '/' . $filename;
        } else {
            $file = $upload_dir['basedir'] . '/' . $filename;
        }

        // Create the image  file on the server
        file_put_contents( $file, $image_data );

        // Check image file type
        $wp_filetype = wp_check_filetype( $filename, null );

        // Set attachment data
        $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name( $filename ),
            'post_content'   => '',
            'post_type'     => 'product',
            'post_status'    => 'inherit'
        );

        // Create the attachment
        $attach_id = wp_insert_attachment( $attachment, $file, $post_id );

        // Include image.php
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        // Define attachment metadata
        $attach_data = wp_generate_attachment_metadata( $attach_id, $file );

        // Assign metadata to attachment
        wp_update_attachment_metadata( $attach_id, $attach_data );

        update_woocommerce_term_meta( $parent_category['term_id'], 'thumbnail_id', $attach_id );

        $l = 0;
        foreach ($product_title as $pro_text) {

            $product_excerpt = "We offer a wide variety of fresh flowers, including roses, lilies, carnations, tulips, sunflowers, orchids, and seasonal blooms. If you’re looking for something specific, let us know, and we’ll do our best to source it for you!";

            $post_id = wp_insert_post(array(
                'post_title'    => wp_strip_all_tags($pro_text),
                'post_content'  => $content,
                'post_status'   => 'publish',
                'post_type'     => 'product',
                'post_excerpt'  => $product_excerpt
            ));

            // -------------- rating START -------------------------
            for ( $c=0; $c <= 4; $c++ ) {
                $comment_id = wp_insert_comment( array(
                'comment_post_ID'      => $post_id,
                'comment_author'       => get_the_author_meta( 'display_name' ),
                'comment_author_email' => get_the_author_meta( 'user_email' ),
                'comment_content'      => $review_text[$c],
                'comment_parent'       => 0,
                'user_id'              => get_current_user_id(), // <== Important
                'comment_date'         => date('Y-m-d H:i:s'),
                'comment_approved'     => 1,
                ) );

                update_comment_meta( $comment_id, 'rating', 4 );
            }

            wp_set_object_terms($post_id, $product_name, 'product_cat', true);
            wp_set_object_terms($post_id, 'variable', 'product_type');

            update_post_meta($post_id, '_price', '19.99');
            update_post_meta($post_id, '_regular_price', '29.99');

            update_post_meta($post_id, 'features_title', 'Features');
            update_post_meta($post_id, 'features_text1', 'Satisfaction Guaranteed');
            update_post_meta($post_id, 'features_text2', 'No Hassle Refunds');
            update_post_meta($post_id, 'features_text3', 'Secure Payments');

            update_post_meta($post_id, 'shipping_offer_text', 'Free shipping on orders over $50!');

            update_post_meta($post_id, 'refund_policy_text', 'No ruturn and refund policy');

            // Add Global Attributes to Product
            $attributes = array();
            $color_tax = 'pa_color';
            $size_tax  = 'pa_size';

            $color_terms = get_terms(array('taxonomy' => $color_tax, 'hide_empty' => false));
            $size_terms  = get_terms(array('taxonomy' => $size_tax, 'hide_empty' => false));

            $color_slugs = wp_list_pluck($color_terms, 'slug');
            $size_slugs  = wp_list_pluck($size_terms, 'slug');

            wp_set_object_terms($post_id, $color_slugs, $color_tax);
            wp_set_object_terms($post_id, $size_slugs, $size_tax);

            $attributes[$color_tax] = array(
                'name'         => $color_tax,
                'is_visible'   => 1,
                'is_variation' => 1,
                'is_taxonomy'  => 1
            );
            $attributes[$size_tax] = array(
                'name'         => $size_tax,
                'is_visible'   => 1,
                'is_variation' => 1,
                'is_taxonomy'  => 1
            );

            update_post_meta($post_id, '_product_attributes', $attributes);

            // Create Variations
            foreach ($color_terms as $color) {
                foreach ($size_terms as $size) {
                    $variation_id = wp_insert_post(array(
                        'post_title'  => $pro_text . ' Variation',
                        'post_status' => 'publish',
                        'post_parent' => $post_id,
                        'post_type'   => 'product_variation',
                    ));

                    update_post_meta($variation_id, 'attribute_' . $color_tax, $color->slug);
                    update_post_meta($variation_id, 'attribute_' . $size_tax, $size->slug);

                    // $variation_price = rand(20, 60);
                    // update_post_meta($variation_id, '_regular_price', $variation_price);
                    // update_post_meta($variation_id, '_price', $variation_price);
                    // update_post_meta($variation_id, '_stock_status', 'instock');


                    $variation_price = rand(20, 60);
                    $sale_price = rand(10, $variation_price - 1);

                    update_post_meta($variation_id, '_regular_price', $variation_price);
                    // update_post_meta($variation_id, '_sale_price', $sale_price);
                    // update_post_meta($variation_id, '_price', $sale_price);
                    update_post_meta($variation_id, '_stock_status', 'instock');

                    }
                }


                $image_url = get_template_directory_uri().'/assets/images/shop/'.str_replace(" ","-", $product_name).'/'.str_replace( " ", "-", $pro_text).'.png';
        
                $image_name  = $pro_text.'.png';

                $upload_dir = wp_upload_dir();
                // Set upload folder
                $image_data = file_get_contents(esc_url($image_url));

                // Get image data
                $unique_file_name = wp_unique_filename($upload_dir['path'], $image_name);
                // Generate unique name
                $filename = basename($unique_file_name);
                // Create image file name

                // Check folder permission and define file location
                if (wp_mkdir_p($upload_dir['path'])) {
                $file = $upload_dir['path'].'/'.$filename;
                } else {
                $file = $upload_dir['basedir'].'/'.$filename;
                }
                // Create the image  file on the server
                file_put_contents($file, $image_data);

                // Check image file type
                $wp_filetype = wp_check_filetype($filename, null);

                // Set attachment data
                $attachment = array(
                    'post_mime_type' => $wp_filetype['type'],
                    'post_title'     => sanitize_file_name($filename),
                    'post_type'      => 'product',
                    'post_status'    => 'inherit',
                );

                // Create the attachment
                $attach_id = wp_insert_attachment($attachment, $file, $post_id);

                // Include image.php
                require_once (ABSPATH.'wp-admin/includes/image.php');

                // Define attachment metadata
                $attach_data = wp_generate_attachment_metadata($attach_id, $file);


                // And finally assign featured image to post
                set_post_thumbnail($post_id, $attach_id);

            ++$l;
        }
        ++$k;
    }
    // Products End

    // services
    $service_title = array("Wedding Floral Arrangements","Engagement & Proposal Flowers","Birthday Floral Décor","Anniversary Bouquets","Graduation Flowers","New Baby Flowers","Get Well Sun Flowers","Sympathy Funeral Flowers");

    $service_text = array("Bridal bouquets, boutonnieres, table centerpieces, floral arches.","All Type Romantic setups and lovely bouquets.","all Customized flowers for birthday parties.","fully Elegant , Lovely and romantic arrangements.","Grand floral decorations for anniversaries and special occasions.","Elegant flower arrangements for corporate events and gatherings.","fully Elegant , Lovely and romantic arrangements.","Grand floral decorations for anniversaries and special occasions.");

    for($i=1; $i<=8;$i++){
        $content = $service_text[$i - 1];
        
        // Create post object
        $my_post = array(
            'post_title'    => wp_strip_all_tags( $service_title[$i - 1] ),
            'post_content'  => $content,
            'post_status'   => 'publish',
            'post_type'     => 'service'
        );

        // Insert the post into the database
        $post_id = wp_insert_post( $my_post );
        update_post_meta( $post_id,'service_meta_image',get_template_directory_uri().'/assets/images/services/img'.$i.'.png');
                    
        update_post_meta( $post_id,'service_meta_para_one',"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.");
        
        update_post_meta( $post_id,'service_meta_para_two',"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum");

        $image_url = get_template_directory_uri().'/assets/images/services/icon'.$i.'.png';
        $image_name= 'img'.$i.'.png';
        $upload_dir = wp_upload_dir();
        // Set upload folder
        $image_data = file_get_contents($image_url);
        // Get image data
        $unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name );
        // Generate unique name
        $filename= basename( $unique_file_name );
        // Create image file name
        // Check folder permission and define file location
        if( wp_mkdir_p( $upload_dir['path'] ) ) {
            $file = $upload_dir['path'] . '/' . $filename;
        } else {
            $file = $upload_dir['basedir'] . '/' . $filename;
        }
        // Create the image  file on the server
        file_put_contents( $file, $image_data );
        // Check image file type
        $wp_filetype = wp_check_filetype( $filename, null );
        // Set attachment data
        $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name( $filename ),
            'post_content'   => '',
            'post_type'     => 'service',
            'post_status'    => 'inherit'
        );

        // Create the attachment
        $attach_id = wp_insert_attachment( $attachment, $file, $post_id );
        // Include image.php
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        // Define attachment metadata
        $attach_data = wp_generate_attachment_metadata( $attach_id, $file );
        // Assign metadata to attachment
        wp_update_attachment_metadata( $attach_id, $attach_data );
        // And finally assign featured image to post
        set_post_thumbnail( $post_id, $attach_id );
    }

    // testimonial
    $testimonial =array ('Albert Cruise','Mickle Charles','John D Smith','Smith J. Mark','Julia Anderson');

    for($i=1;$i<=5; $i++){
        $title = $testimonial[$i-1];
        $content = "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.";
        $my_post = array(
        'post_title'    => wp_strip_all_tags( $title ),
        'post_content'  => $content,
        'post_status'   => 'publish',
        'post_type'     => 'testimonial',
        );
        // Insert the post into the database
        $post_id = wp_insert_post( $my_post );
        update_post_meta( $post_id, 'meta_testimonial_designation','Manager') ;

        update_post_meta( $post_id,'testimonial_meta_para_one',"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.");
        
        update_post_meta( $post_id,'testimonial_meta_para_two',"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum");

        update_post_meta( $post_id, 'testimonial_twitter', 'http://www.twitter.com/');
        update_post_meta( $post_id, 'testimonial_instagramn','http://www.instagram.com/');
        update_post_meta( $post_id, 'testimonial_facebook', 'http://www.facebook.com/');
        update_post_meta( $post_id, 'testimonial_youtube','http://www.youtube.com/');

        update_post_meta( $post_id, 'testimonial_twitter_icon', 'fab fa-x-twitter');
        update_post_meta( $post_id, 'testimonial_instagramn_icon','fab fa-instagram');
        update_post_meta( $post_id, 'testimonial_facebook_icon', 'fab fa-facebook-f');
        update_post_meta( $post_id, 'testimonial_youtube_icon','fab fa-youtube');
        
        $upload_dir       = wp_upload_dir();
        $image_url = get_template_directory_uri().'/assets/images/testimonial/image'.$i.'.png';
        $image_name       = 'testimg'.$i.'.png';
        $upload_dir       = wp_upload_dir(); // Set upload folder
        $image_data       = file_get_contents($image_url); // Get image data
        $unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name ); // Generate unique name
        $filename         = basename( $unique_file_name ); // Create image file name

        // Check folder permission and define file location
        if( wp_mkdir_p( $upload_dir['path'] ) ) {
            $file = $upload_dir['path'] . '/' . $filename;
        } else {
            $file = $upload_dir['basedir'] . '/' . $filename;
        }

        // Create the image  file on the server
        file_put_contents( $file, $image_data );

        // Check image file type
        $wp_filetype = wp_check_filetype( $filename, null );

        // Set attachment data
        $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name( $filename ),
            'post_content'   => '',
            'post_type'     => 'testimonial',
            'post_status'    => 'inherit'
        );

        // Create the attachment
        $attach_id = wp_insert_attachment( $attachment, $file, $post_id );

        // Include image.php
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        // Define attachment metadata
        $attach_data = wp_generate_attachment_metadata( $attach_id, $file );

        // Assign metadata to attachment
        wp_update_attachment_metadata( $attach_id, $attach_data );

        // And finally assign skilld image to post
        set_post_thumbnail( $post_id, $attach_id );

        $gallary_urls =[];
        for ($im=1; $im <= 3; $im++) {
        $upload_dir       = wp_upload_dir();
        $image_url = get_template_directory_uri().'/assets/images/testimonial/gallary/'.$i.$im.'.png';
        $image_name       = $i.$im.'.png';
        $upload_dir       = wp_upload_dir(); // Set upload folder
        $image_data       = file_get_contents($image_url); // Get image data
        $unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name ); // Generate unique name
        $filename         = basename( $unique_file_name ); // Create image file name

        // Check folder permission and define file location
        if( wp_mkdir_p( $upload_dir['path'] ) ) {
            $file = $upload_dir['path'] . '/' . $filename;
        } else {
            $file = $upload_dir['basedir'] . '/' . $filename;
        }
        // Create the image  file on the server
        file_put_contents( $file, $image_data );

        // Check image file type
        $wp_filetype = wp_check_filetype( $filename, null );

        // Set attachment data
        $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name( $filename ),
            'post_content'   => '',
            'post_type'     => 'testimonial',
            'post_status'    => 'inherit'
        );

        // Create the attachment
        $attach_id = wp_insert_attachment( $attachment, $file, $post_id );

        // Include image.php
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        // Define attachment metadata
        $attach_data = wp_generate_attachment_metadata( $attach_id, $file );

        // Assign metadata to attachment
        wp_update_attachment_metadata( $attach_id, $attach_data );

        $attach_url = wp_get_attachment_url($attach_id);

        array_push($gallary_urls, $attach_url);

        }

        update_post_meta( $post_id, 'branded_data', [
        "image_url" => $gallary_urls
        ]);
    }

    // blog posts
    set_theme_mod( 'florist_elementor_pro_recent_blog_heading', 'Related Blogs' );
    set_theme_mod( 'florist_elementor_pro_recent_blog_paragraph', 'Our Related News & Blogs' );
    set_theme_mod( 'florist_elementor_pro_recent_blog_button_text', 'Related Blogs' );
    set_theme_mod( 'florist_elementor_pro_recent_blog_button_url', get_permalink(get_page_by_title("Blogs")) );

    $post_name = array(	"Blossom Into Your Best Self Nurturing Dreams Like Spring Flowers",
                        "How to Let Your Dreams Bloom With the Seasons of Life",
                        "Spring Awakening Cultivating Goals That Flourish",
                        "Planting Seeds of Ambition Watch Your Dreams Blossom",
                        "The Garden Within Growing Dreams Like Wildflowers",
                        "From Bud to Bloom Turning Aspirations Into Reality",
                        "Seasons of Growth Why Spring is the Perfect Time to Dream",
                        "Water Your Hopes Letting Passions Blossom Naturally",
                        "The Language of Flowers and Dreams Both Meant to Bloom",
                        "Springtime for the Soul How to Blossom Into Possibility"
                    );
    $content = "There is no royal flower strewn path to success. And if there is, I have not found it, for whatever success I...";

    for($i=1; $i<=10; $i++){
        // Create post object
        $my_post = array(
            'post_title'    => wp_strip_all_tags( $post_name[$i-1] ),
            'post_content'  => $content,
            'post_status'   => 'publish',
            'post_type'     => 'post'
        );
        // Insert the post into the database
        $post_id = wp_insert_post( $my_post );

        $image_url = get_template_directory_uri().'/assets/images/blog/blog'.$i.'.png';

        $image_name       = 'blog'.$i.'.png';
        $upload_dir       = wp_upload_dir(); // Set upload folder
        $image_data       = file_get_contents($image_url); // Get image data
        $unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name ); // Generate unique name
        $filename         = basename( $unique_file_name ); // Create image file name

        update_post_meta($post_id,'post_ques','Why do we use it?' );
        update_post_meta($post_id,'post_para_one', "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.");

        update_post_meta($post_id,'post_para_two', "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.");
        
        update_post_meta($post_id,'post_image_one', get_template_directory_uri().'/assets/images/blog/meta-img1.png');
        update_post_meta($post_id,'post_image_two', get_template_directory_uri().'/assets/images/blog/meta-img2.png');
        update_post_meta($post_id,'post_image_three', get_template_directory_uri().'/assets/images/blog/meta-img3.png');

        // Check folder permission and define file location
        if( wp_mkdir_p( $upload_dir['path'] ) ) {
            $file = $upload_dir['path'] . '/' . $filename;
        } else {
            $file = $upload_dir['basedir'] . '/' . $filename;
        }

        // Create the image  file on the server
        file_put_contents( $file, $image_data );

        // Check image file type
        $wp_filetype = wp_check_filetype( $filename, null );

        // Set attachment data
        $attachment = array(
            'post_mime_type' => $wp_filetype['type'],
            'post_title'     => sanitize_file_name( $filename ),
            'post_content'   => '',
            'post_type'     => 'post',
            'post_status'    => 'inherit'
        );

        // Create the attachment
        $attach_id = wp_insert_attachment( $attachment, $file, $post_id );

        // Include image.php
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        // Define attachment metadata
        $attach_data = wp_generate_attachment_metadata( $attach_id, $file );

        // Assign metadata to attachment
        wp_update_attachment_metadata( $attach_id, $attach_data );

        // And finally assign featured image to post
        set_post_thumbnail( $post_id, $attach_id );
    }

    set_theme_mod('florist_elementor_pro_banner_bgimages', get_template_directory_uri() . '/assets/images/banner.png');

    // contact 
    $contact_form_title = array('Newsletter', 'Contact Page Form','Service');
    $contact_form_content = array(
        '[email* Email Address here placeholder "Email Address Here...."]<span class="subscribe-btn"><button type="submit" class="newsltr-btn wpcf7-submit">Subscribe Now</button></span>',
        
        '<label>Name</label>
            [text* text-257 placeholder "Enter Your Name"]
            <label> E-mail  </label>
            [email* email-315 placeholder "Enter Your E-mail"]
            <label>Phone No.</label>
            [tel* tel-411 placeholder "Enter Your Number"]	
            <label>Message</label>
            [textarea* textarea-589 placeholder "Enter Your Message"]
            <div class="submit_btn_icon submit-btn">
            [submit class:submit "Contact Now"]
        </div>',

        '<div class="row service-form-box">
            <div class="col-lg-6 col-12">
                <label>Name</label>
                [text* text-257 placeholder "Enter Your Name"]
            </div>
            <div class="col-lg-6 col-12">
                <label> E-mail  </label>
                [email* email-315 placeholder "Enter Your E-mail"]
            </div>
            <div class="col-lg-6 col-12">
                <label>Phone No.</label>
                [tel* tel-411 placeholder "Enter Your Number"]
            </div>	
            <div class="col-lg-6 col-12">
                <label>Address</label>
                [text* text placeholder "Enter Your Address"]
            </div>	
            <div class="col-lg-6 col-12">
                <label>Packages</label>
                [select* select-261 "Rose" "Sunflower" "Hydrangea"]
            </div>
            <div class="col-lg-6 col-12">
                <label>Note</label>
                [text text placeholder "Messages"]
            </div>	
            
            <div class="submit_btn_icon submit-btn pt-3">
                [submit class:submit "Submit Now"]
            </div>
        </div>',

    );

    for ($i = 0; $i < count($contact_form_title); $i++) {

        $cf7title1 = $contact_form_title[$i];
        $cf7content1 = $contact_form_content[$i] . '
            [_site_title] "[your-subject]"
            [_site_title] <support@wpelemento.com>
            From: [your-name] <[your-email]>
            Subject: [your-subject]

            Message Body:
            [your-message]

            --
            This e-mail was sent from a contact form on [_site_title] ([_site_url])
            [_site_admin_email]
            Reply-To: [your-email]

            0
            0

            [_site_title] "[your-subject]"
            [_site_title] <support@wpelemento.com>
            Message Body:
            [your-message]

            --
            This e-mail was sent from a contact form on [_site_title] ([_site_url])
            [your-email]
            Reply-To: [_site_admin_email]

            0
            0
            Thank you for your message. It has been sent.
            There was an error trying to send your message. Please try again later.
            One or more fields have an error. Please check and try again.
            There was an error trying to send your message. Please try again later.
            You must accept the terms and conditions before sending your message.
            The field is required.
            The field is too long.
            The field is too short.
            There was an unknown error uploading the file.
            You are not allowed to upload files of this type.
            The file is too big.
            There was an error uploading the file.';

        $cf7_post1 = array(
            'post_title' => wp_strip_all_tags($cf7title1),
            'post_content' => $cf7content1,
            'post_status' => 'publish',
            'post_type' => 'wpcf7_contact_form',
        );
        // Insert the post into the database
        $cf7post_id1 = wp_insert_post($cf7_post1);

        add_post_meta($cf7post_id1, "_form", $contact_form_content[$i]);

        $cf7mail_data1 = array(
            'subject' => '[_site_title] "[your-subject]"',
            'sender' => '[_site_title] <support@wpelemento.com>',
            'body' => 'From: [your-name] <[your-email]>
                    Subject: [your-subject]

                    Message Body:
                    [your-message]
            --
            This e-mail was sent from a contact form on [_site_title] ([_site_url])',
            'recipient' => '[_site_admin_email]',
            'additional_headers' => 'Reply-To: [your-email]',
            'attachments' => '',
            'use_html' => 0,
            'exclude_blank' => 0
        );

        add_post_meta($cf7post_id1, "_mail", $cf7mail_data1);
        // Gets term object from Tree in the database.

        $cf7shortcode1 = '[contact-form-7 id="' . $cf7post_id1 . '" title="' . $cf7title1 . '"]';

    }
    set_theme_mod( 'florist_elementor_pro_contact_form_shortcode','[contact-form-7 id="" title="Service"]');
    //Contact Form End