<?php

    // Primary Menu start
    $menuname = 'Primary Menu';
    $bpmenulocation = 'primary-menu';
    $menu_exists = wp_get_nav_menu_object($menuname);

    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menuname);

        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Home', 'florist-elementor-pro'),
            'menu-item-classes' => 'home',
            'menu-item-url' => home_url('/'),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('About Us', 'florist-elementor-pro'),
            'menu-item-classes' => 'about-us',
            'menu-item-url' => get_permalink(get_page_by_title('About Us')),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Services', 'florist-elementor-pro'),
            'menu-item-classes' => 'services',
            'menu-item-url' => get_permalink(get_page_by_title('Services')),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Shop', 'florist-elementor-pro'),
            'menu-item-classes' => 'shop',
            'menu-item-url' => get_permalink(get_page_by_title('Shop')),
            'menu-item-status' => 'publish'
        ));
        $pageparent_item  = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Page','florist-elementor-pro'),
            'menu-item-classes' => 'page',
            'menu-item-url' => ('#'),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Page with Left Sidebar','florist-elementor-pro'),
            'menu-item-classes' => 'page-with-left-sidebar',
            'menu-item-url' => home_url( '/index.php/page-with-left-sidebar/' ),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $pageparent_item
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' =>  __('Page with Right Sidebar','florist-elementor-pro'),
            'menu-item-classes' => 'page-with-right-sidebar',
            'menu-item-url' => home_url( '/index.php/page-with-right-sidebar/' ),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $pageparent_item
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('404', 'florist-elementor-pro'),		
            'menu-item-classes' => '404',
            'menu-item-url' => get_permalink(get_page_by_title('404')),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $pageparent_item
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Contact Us', 'florist-elementor-pro'),
            'menu-item-classes' => 'contact',
            'menu-item-url' => get_permalink(get_page_by_title('Contact Us')),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $pageparent_item
        ));


        $page_parent_item = wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Blogs', 'florist-elementor-pro'),
            'menu-item-classes' => 'blog',
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Blog No Sidebar', 'florist-elementor-pro'),		
            'menu-item-classes' => 'blog-no-sidebar',
            'menu-item-url' => get_permalink(get_page_by_title('Blog No Sidebar')),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $page_parent_item
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Blog Left Sidebar', 'florist-elementor-pro'),
            'menu-item-classes' => 'Blog Left Sidebar',
            'menu-item-url' => get_permalink(get_page_by_title('Blog Left Sidebar')),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $page_parent_item
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Blog Right Sidebar', 'florist-elementor-pro'),
            'menu-item-classes' => 'Blog right Sidebar',
            'menu-item-url' => get_permalink(get_page_by_title('Blog Right Sidebar')),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $page_parent_item
        ));

        if (!has_nav_menu($bpmenulocation)) {
            $locations = get_theme_mod('nav_menu_locations');
            $locations[$bpmenulocation] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }
    // Primary Menu End

    // Footer Menu start
    $menuname = 'Footer Menu 1';
    $bpmenulocation = 'footer-menu-1';
    $menu_exists = wp_get_nav_menu_object($menuname);

    if (!$menu_exists) {
        $menu_id = wp_create_nav_menu($menuname);
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Home', 'florist-elementor-pro'),
            'menu-item-classes' => 'home',
            'menu-item-url' => home_url('/'),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('About Us', 'florist-elementor-pro'),
            'menu-item-classes' => 'about-us',
            'menu-item-url' => get_permalink(get_page_by_title('About Us')),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Services', 'florist-elementor-pro'),
            'menu-item-classes' => 'services',
            'menu-item-url' => get_permalink(get_page_by_title('Services')),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Shop', 'florist-elementor-pro'),
            'menu-item-classes' => 'shop',
            'menu-item-url' => get_permalink(get_page_by_title('Shop')),
            'menu-item-status' => 'publish'
        ));
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Blogs', 'florist-elementor-pro'),
            'menu-item-classes' => 'blog',
            'menu-item-url' => get_permalink(get_page_by_title('Blogs')),
            'menu-item-status' => 'publish'
        ));	
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => __('Contact Us', 'florist-elementor-pro'),
            'menu-item-classes' => 'contact',
            'menu-item-url' => get_permalink(get_page_by_title('Contact Us')),
            'menu-item-status' => 'publish',
            'menu-item-parent-id' => $pageparent_item
        ));	

        if (!has_nav_menu($bpmenulocation)) {
            $locations = get_theme_mod('nav_menu_locations');
            $locations[$bpmenulocation] = $menu_id;
            set_theme_mod('nav_menu_locations', $locations);
        }
    }
    // Footer Menu start