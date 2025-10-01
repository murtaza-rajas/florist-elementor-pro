<?php
/**
 * Demo Importer Class
 *
 * @package Florist_Elementor_Pro
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class FEP_Demo_Importer {

    // Where to find the widget.wie file
	protected $widget_file_url = '';

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action( 'wp_ajax_fep_plugin_action', array($this, 'handle_plugin_action') );
        add_action( 'wp_ajax_fep_content_import', array($this, 'handle_content_import') );
        add_action( 'wp_ajax_fep_page_import', array($this, 'handle_page_import') );
        add_action( 'wp_ajax_fep_create_menus', array($this, 'handle_import_menus') );
        add_action( 'wp_ajax_fep_setup_edit_links', array($this, 'setup_edit_links') );

        $this->widget_file_url = get_template_directory() . '/inc/demo-importer/florist-elementor-pro-widgets.wie';
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_theme_page(
            __( 'Theme Setup', 'florist-elementor-pro' ),
            __( 'Theme Setup', 'florist-elementor-pro' ),
            'manage_options',
            'fep-theme-setup',
            array( $this, 'admin_page' )
        );
    }

    /**
     * Setup Edit Links
     */
    public function setup_edit_links() {
        check_ajax_referer('fep_demo_importer_nonce', 'nonce');
        $home_id = $this->get_page_id_by_title( 'Home', 'page' );

        // Elementor edit URL
        $edit_url = $home_id ? add_query_arg([
            'post' => $home_id,
            'action' => 'elementor'
        ], admin_url('post.php')) : '';

        wp_send_json_success(['edit_url' => $edit_url]);
    }

    /**
     * Enqueue scripts
     */
    public function enqueue_scripts( $hook ) {
        if ( 'appearance_page_fep-theme-setup' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            'fep-demo-importer',
            get_template_directory_uri() . '/inc/demo-importer/assets/css/bootstrap.min.css',
            array(),
            wp_get_theme()->get( 'Version' )
        );

        wp_enqueue_script(
            'fep-demo-importer',
            get_template_directory_uri() . '/inc/demo-importer/assets/js/bootstrap.bundle.min.js',
            array( 'jquery' ),
            wp_get_theme()->get( 'Version' ),
            true
        );

        wp_enqueue_style(
            'fep-demo-importer-css',
            get_template_directory_uri() . '/inc/demo-importer/assets/css/demo-importer.css',
            array(),
            wp_get_theme()->get( 'Version' )
        );

        wp_enqueue_script(
            'fep-demo-importer-js',
            get_template_directory_uri() . '/inc/demo-importer/assets/js/demo-importer.js',
            array( 'jquery' ),
            wp_get_theme()->get( 'Version' ),
            true
        );

        wp_localize_script(
            'fep-demo-importer-js',
            'fep_demo_importer',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('fep_demo_importer_nonce'),
            )
        );
    }

    /**
     * Function to get the page id by title
     */
    public function get_page_id_by_title($pagename, $posttype, $order_by = null){
        $args = array(
            'post_type' => $posttype,
            'posts_per_page' => 1,
            'title' => $pagename
        );

        if ($order_by != null) {
            $args['order'] = 'ASC';
            $args['orderby'] = 'ID';
        }

        $query = new WP_Query( $args );

        $page_id = '';
        if (isset($query->post->ID)) {
            $page_id = $query->post->ID;
        }

        return $page_id;
    }

    /**
     * Function to handle content import
     */
    public function handle_content_import() {

        check_ajax_referer('fep_demo_importer_nonce', 'nonce');
        if ( ! current_user_can('edit_theme_options') ) {
            wp_send_json_error('Permission denied');
        }

        $file = get_template_directory() . '/inc/demo-importer/demo-content.php';
        if ( ! file_exists( $file ) ) {
            wp_send_json_error('Demo content file not found.');
        }

        include $file;

        require_once get_template_directory() . '/inc/demo-importer/class-widget-importer.php';

        $fep_widget_importer = new FEP_Widget_Importer;
        $fep_widget_importer->import_widgets( $this->widget_file_url );

        wp_send_json_success(['message' => 'Content imported successfully!']);
    }

    /**
     * Function to handle import menus
     */
    public function handle_import_menus() {
        check_ajax_referer('fep_demo_importer_nonce', 'nonce');
        if ( ! current_user_can('edit_theme_options') ) {
            wp_send_json_error('Permission denied');
        }

        $file = get_template_directory() . '/inc/demo-importer/setup-menu.php';
        if ( ! file_exists( $file ) ) {
            wp_send_json_error('Demo content file not found.');
        }

        include $file;

        wp_send_json_success(['message' => 'Menus imported successfully!']);
    }

    /**
     * Function to handle page import
     */
    public function handle_page_import() {
    
        check_ajax_referer( 'fep_demo_importer_nonce', 'nonce' );

        if ( ! current_user_can('edit_theme_options') ) {
            wp_send_json_error( esc_html__( 'Permission denied.', 'florist-elementor-pro' ) );
        }

        // Get and sanitize the domain parameter
        $domain = isset( $_POST['domain'] ) ? sanitize_text_field( wp_unslash( $_POST['domain'] ) ) : '';

        if ( empty( $domain ) ) {
            wp_send_json_error( esc_html__( 'Invalid request.', 'florist-elementor-pro' ) );
        }

        // Get required pages array
        $required_pages = $this->get_required_pages();
        $page_data = null;

        // Find the page data by domain_name
        foreach ( $required_pages as $page ) {
            if ( isset($page['domain_name']) && $page['domain_name'] === $domain ) {
                $page_data = $page;
                break;
            }
        }

        if ( ! $page_data ) {
            wp_send_json_error( esc_html__( 'Page data not found.', 'florist-elementor-pro' ) );
        }

        $this->handle_import_page_json($page_data);

        wp_send_json_success( array(
            'message' => esc_html__( 'Page data fetched successfully.', 'florist-elementor-pro' ),
        ) );

    }

    /**
     * Admin page
     */


    public function admin_page() { 
    $floral_view_image = get_template_directory_uri() . '/inc/demo-importer/assets/images/demo-flower.png';
        ?>
        <div class="wrap fep-theme-setup">
            <div class="fep-custom-alert-wrap">
                <div class="fep-custom-alert-close-main">
                    <div class="fep-custom-alert-message"></div>
                    <button type="button" class="fep-custom-alert-close" aria-label="Close">&times;</button>
                </div>
            </div>
            <div class="fep-theme-header">
                <div class="fep-theme-title">
                    <h1><?php _e( 'Florist WordPress Theme', 'florist-elementor-pro' ); ?></h1>
                </div>
            </div>
            <div class="fep-theme-header-box d-md-flex mb-4">
                <div class="fep-theme-title align-self-center position-relative">
                    <h1><?php echo esc_html( 'Florist WordPress Theme', 'florist-elementor-pro' ); ?></h1>
                    <img src="<?php echo esc_url($floral_view_image); ?>" alt="Florist Elementor Pro">
                </div>
                
                <div class="fep-theme-actions align-self-center">
                    <a href="#" class="fep-btn fep-btn-support"><?php _e( 'Support', 'florist-elementor-pro' ); ?></a>
                    <a href="#" class="fep-btn fep-btn-demo ps-2 ms-md-2 ms-0"><?php _e( 'View Demo', 'florist-elementor-pro' ); ?></a>
                </div>
            </div>
            <div class="d-md-flex align-items-start pt-3">
                <div class="col-lg-4 mb-md-0 mb-4">
                    <div class="nav flex-column nav-pills me-3 fep-tab-nav-box" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link row active" id="fep-plugins-tab" data-bs-toggle="pill" data-bs-target="#fep-plugins" type="button" role="tab" aria-controls="fep-plugins" aria-selected="true"><div class="col-4"><span class="fep-import-count">01</span></div><div class="col-8  align-self-center text-start"><span class="fep-import-title">Plugin Installation</span></div></button>
                        <button class="nav-link row" id="fep-contents-tab" data-bs-toggle="pill" data-bs-target="#fep-contents" type="button" role="tab" aria-controls="fep-contents" aria-selected="false"><div class="col-4"><span class="fep-import-count">02</span></div><div class="col-8  align-self-center text-start"><span class="fep-import-title">Content Import</span></div></button>
                        <button class="nav-link row" id="fep-pages-tab" data-bs-toggle="pill" data-bs-target="#fep-pages" type="button" role="tab" aria-controls="fep-pages" aria-selected="false"><div class="col-4"><span class="fep-import-count">03</span></div><div class="col-8  align-self-center text-start"><span class="fep-import-title">Pages Import</span></div></button>
                        <button class="nav-link row" id="fep-final-tab" data-bs-toggle="pill" data-bs-target="#fep-final" type="button" role="tab" aria-controls="fep-final" aria-selected="false"><div class="col-4"><span class="fep-import-count">04</span></div><div class="col-8  align-self-center text-start"><span class="fep-import-title">Set-up Successfully</span></div></button>
                        <button id="fep-run-importer" class="fep-run-importer-main">Run Importer</button>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="fep-plugins" role="tabpanel" aria-labelledby="fep-plugins-tab" tabindex="0">
                            <?php $this->plugins_tab_content(); ?>
                        </div>
                        <div class="tab-pane fade" id="fep-contents" role="tabpanel" aria-labelledby="fep-contents-tab" tabindex="0">
                            <?php $this->content_import_tab_content(); ?>
                        </div>
                        <div class="tab-pane fade" id="fep-pages" role="tabpanel" aria-labelledby="fep-pages-tab" tabindex="0">
                            <?php $this->pages_import_tab_content(); ?>
                        </div>
                        <div class="tab-pane fade" id="fep-final" role="tabpanel" aria-labelledby="fep-final-tab" tabindex="0">
                            <?php $this->final_view_tab_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php }

    /**
     * Admin page
     */
    public function plugins_tab_content() {
        
        $required_plugins = $this->get_required_plugins(); ?>

        <table class="fep-plugins-table">
            <thead>
                <tr>
                    <th class="fep-import-plugin-title" style="text-align:left;">Plugin Name</th>
                    <th class="fep-import-plugin-title" style="text-align:center;">Status</th>
                    <th class="fep-import-plugin-title" style="text-align:left;"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach( $required_plugins as $plugin ) {

                    $plugin_file = $plugin['slug'];
                    $is_installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );
                    $is_active = $is_installed && is_plugin_active( $plugin_file );

                    $is_update = $this->fep_check_plugin_update_available( $plugin_file );
                    
                    $plugin_action = 'none';
                    if ( ! $is_installed ) {
                        $plugin_action = 'install-activate';
                    } elseif ( $is_installed && ! $is_active && $is_update['update_available'] ) {
                        $plugin_action = 'update-activate';
                    } elseif ( $is_installed && ! $is_active ) {
                        $plugin_action = 'activate';
                    } elseif ( $is_update['update_available'] ) {
                        $plugin_action = 'update';
                    }
                    ?>
                    <tr class="fep-plugin-row">
                        <td>
                            <div style="display:flex;align-items:center;">
                                <div class="fep-plugin-name-text" style="width:50px;height:50px;background:#eee;border-radius:6px;margin-right:10px;"></div>
                                <strong><?php echo esc_html( $plugin['name'] ); ?></strong>
                            </div>
                        </td>
                        <td>
                            <span class="status-icon-completed <?php echo $is_active ? 'show' : 'hide'; ?>"><?php echo file_get_contents(get_template_directory_uri() . '/inc/demo-importer/assets/images/check-mark.svg'); ?></span>
                            <span class="status-icon-pending <?php echo !$is_active ? 'show' : 'hide'; ?>"><?php echo file_get_contents(get_template_directory_uri() . '/inc/demo-importer/assets/images/cross-mark.svg'); ?></span>
                            <span class="fep-loader"></span>
                        </td>
                        <td>
                            <div class="fep-plugin-dropdown">
                                <button class="fep-plugin-dropdown-btn">
                                    <?php
                                        if ( ! $is_installed ) echo 'Install';
                                        elseif ( $is_installed && ! $is_active ) echo 'Activate';
                                        else echo 'Installed';
                                    ?>
                                    <span class="dashicons dashicons-arrow-down-alt2" style="margin-left:10px;"></span>
                                </button>
                                <div class="fep-plugin-dropdown-content" data-action="<?php echo esc_attr($plugin_action); ?>" data-plugin="<?php echo esc_attr($plugin['slug']); ?>">
                                    <a href="#"><?php _e('Select', 'florist-elementor-pro'); ?></a>
                                    <a href="#" class="fep-plugin-action" data-plugin="<?php echo esc_attr($plugin['slug']); ?>" data-action="install"><?php _e('Install', 'florist-elementor-pro'); ?></a>
                                    <a href="#" class="fep-plugin-action" data-plugin="<?php echo esc_attr($plugin['slug']); ?>" data-action="uninstall"><?php _e('Uninstall', 'florist-elementor-pro'); ?></a>
                                    <a href="#" class="fep-plugin-action" data-plugin="<?php echo esc_attr($plugin['slug']); ?>" data-action="update"><?php _e('Update', 'florist-elementor-pro'); ?></a>
                                    <a href="#" class="fep-plugin-action" data-plugin="<?php echo esc_attr($plugin['slug']); ?>" data-action="activate"><?php _e('Activate', 'florist-elementor-pro'); ?></a>
                                    <a href="#" class="fep-plugin-action" data-plugin="<?php echo esc_attr($plugin['slug']); ?>" data-action="deactivate"><?php _e('Deactivate', 'florist-elementor-pro'); ?></a>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php }

    public function content_import_tab_content() { ?>
        <div class="fep-card" style="background:#f9fafb; border-radius:12px; padding:32px; margin-top:24px; border:1px solid #e5e7eb;">
            <h2 style="margin-top:0;"><?php _e('Content Import', 'florist-elementor-pro'); ?></h2>
            <p style="font-size:16px; margin-bottom:20px;">
                <?php _e('Before proceeding, please <strong>take a full backup of your website</strong>.', 'florist-elementor-pro'); ?>
            </p>
            <p style="font-size:15px; color:#b91c1c; margin-bottom:20px;">
                <?php _e('Note: For best results, use this import on a fresh WordPress installation. This process will import custom post type data, pages, and posts.', 'florist-elementor-pro'); ?>
            </p>
            <div class="d-flex fep-import-content-wrap">
                <button class="button button-primary fep-import-content-btn" style="margin-top:16px;"><?php _e('Start Import', 'florist-elementor-pro'); ?></button>
                <span class="fep-loader" style="margin-top:16px;margin-left:20px;"></span>
            </div>
        </div>
    <?php }

    /**
     * Required Plugins
     */
    private function get_required_plugins() {

        return array(
            array(
                'name' => 'Elementor',
                'slug' => 'elementor/elementor.php',
                'required' => true,
                'force_activation' => false,
                'is_custom' => false
            ), 
            array(
                'name' => 'Ultimate Addons For Elementor',
                'slug' => 'header-footer-elementor/header-footer-elementor.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'WooCommerce',
                'slug' => 'woocommerce/woocommerce.php',
                'required' => true,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'ElementsKit Lite',
                'slug' => 'elementskit-lite/elementskit-lite.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'Florist Elementor Pro Posttype',
                'slug' => 'florist-elementor-pro-posttype/index.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => true
            ),
            array(
                'name' => 'Unlimited Elements For Elementor',
                'slug' => 'unlimited-elements-for-elementor/unlimited_elements.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ), 
            array(
                'name' => 'ShopLentor',
                'slug' => 'woolentor-addons/woolentor_addons_elementor.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'PowerPack Elementor Addons',
                'slug' => 'powerpack-lite-for-elementor/powerpack-lite-elementor.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'WPC Smart Quick View for WooCommerce',
                'slug' => 'woo-smart-quick-view/wpc-smart-quick-view.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            // array(
            //     'name' => 'YITH WooCommerce Wishlist',
            //     'slug' => 'yith-woocommerce-wishlist/init.php',
            //     'required' => false,
            //     'force_activation' => false,
            //     'is_custom' => false
            // ),
            array(
                'name' => 'Prime Slider',
                'slug' => 'bdthemes-prime-slider-lite/bdthemes-prime-slider.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'Quantity Plus Minus',
                'slug' => 'wc-quantity-plus-minus-button/init.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            // array(
            //     'name'             => 'YITH WooCommerce Product Add-Ons',
            //     'slug'             => 'yith-woocommerce-product-add-ons/init.php',
            //     'required'         => true,
            //     'force_activation' => false,
            //     'is_custom' => false
            // ),
            array(
                'name'             => 'Smash Balloon Social Photo Feed',
                'slug'             => 'instagram-feed/instagram-feed.php',
                'required'         => true,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'Contact Form 7',
                'slug' => 'contact-form-7/wp-contact-form-7.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            ),
            array(
                'name' => 'Font Awesome',
                'slug' => 'font-awesome/index.php',
                'required' => false,
                'force_activation' => false,
                'is_custom' => false
            )
        );
    }

    public function fep_check_plugin_update_available( $plugin_slug ) {
        wp_update_plugins();

        // Get plugin update information
        $update_plugins = get_site_transient( 'update_plugins' );

        if ( isset( $update_plugins->response[ $plugin_slug ] ) ) {
            $update_info = $update_plugins->response[ $plugin_slug ];
            return [
                'update_available' => true,
                'new_version'      => $update_info->new_version,
                'package'          => $update_info->package,
                'url'              => $update_info->url,
            ];
        }

        return [
            'update_available' => false,
            'new_version'      => '',
            'package'          => '',
            'url'              => '',
        ];
    }

    public function handle_plugin_action() {
        check_ajax_referer('fep_demo_importer_nonce', 'nonce');

        if ( ! current_user_can('install_plugins') ) {
            wp_send_json_error('Permission denied');
        }

        $base_path = get_template_directory() . '/inc/demo-importer/plugins/';

        $plugin = sanitize_text_field($_POST['plugin']);
        $action = sanitize_text_field($_POST['plugin_action']);

        $slug = explode('/', $plugin)[0];

        $required_plugins = $this->get_required_plugins();
        $plugin_data = null;

        // Find the plugin data by domain_name
        foreach ( $required_plugins as $plugin_arr ) {

            $current_slug = explode('/', $plugin_arr['slug'])[0];
            if ( isset($current_slug) && $current_slug === $slug ) {
                $plugin_data = $plugin_arr;
                break;
            }
        }

        require_once ABSPATH . 'wp-admin/includes/plugin.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        require_once ABSPATH . 'wp-admin/includes/plugin-install.php';

        switch ($action) {
            case 'install':

                if (!$plugin_data['is_custom']) {
                    
                    $api = plugins_api('plugin_information', array('slug' => $slug, 'fields' => array('sections' => false)));
                    $download_link = $api->download_link;
                } else {
                    $source = $base_path . $slug . '.zip';
                    $download_link = $source;
                }

                $upgrader = new Plugin_Upgrader(new Automatic_Upgrader_Skin());
                $result = $upgrader->install($download_link);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                break;
            case 'activate':
                $result = activate_plugin($plugin);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                break;
            case 'deactivate':
                deactivate_plugins($plugin);
                break;
            case 'uninstall':
                delete_plugins(array($plugin));
                break;
            case 'update':
                $upgrader = new Plugin_Upgrader(new Automatic_Upgrader_Skin());
                $result = $upgrader->upgrade($plugin);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                break;
            case 'update-activate':
                $upgrader = new Plugin_Upgrader(new Automatic_Upgrader_Skin());
                $result = $upgrader->upgrade($plugin);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                $result = activate_plugin($plugin);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                break;
            case 'install-activate':
                if (!$plugin_data['is_custom']) {
                    $api = plugins_api('plugin_information', array('slug' => $slug, 'fields' => array('sections' => false)));
                    $download_link = $api->download_link;
                } else {
                    $source = $base_path . $slug . '.zip';
                    $download_link = $source;
                }
                $upgrader = new Plugin_Upgrader(new Automatic_Upgrader_Skin());
                $result = $upgrader->install($download_link);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                $result = activate_plugin($plugin);
                if (is_wp_error($result)) wp_send_json_error($result->get_error_message());
                break;
            default:
                wp_send_json_error('Unknown action');
        }

        wp_send_json_success('Done');
    }

    public function pages_import_tab_content() {

        $required_pages = $this->get_required_pages(); ?>

        <table class="fep-pages-table">
            <thead>
                <tr>
                    <th style="text-align:left;">Pages</th>
                    <th style="text-align:left;">Status</th>
                    <th style="text-align:left;"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach( $required_pages as $page ) {

                    $page_title = $page['title'];
                    $post_type  = isset($page['post_type']) ? $page['post_type'] : 'page';
                    $domain_name  = isset($page['domain_name']) ? $page['domain_name'] : '';

                    // Check if page exists
                    $page_obj = $this->get_page_id_by_title( $page_title, $post_type );
                    $is_imported = $page_obj ? true : false;
                    ?>
                    <tr class="fep-plugin-row">
                        <td>
                            <div style="display:flex;align-items:center;">
                                <strong><?php echo esc_html( $page_title ); ?></strong>
                            </div>
                        </td>
                        <td>
                            <span class="status-icon-completed <?php echo $is_imported ? 'show' : 'hide'; ?>"><?php echo file_get_contents(get_template_directory_uri() . '/inc/demo-importer/assets/images/check-mark.svg'); ?></span>
                            <span class="status-icon-pending <?php echo !$is_imported ? 'show' : 'hide'; ?>"><?php echo file_get_contents(get_template_directory_uri() . '/inc/demo-importer/assets/images/cross-mark.svg'); ?></span>
                            <span class="fep-loader"></span>
                        </td>
                        <td>
                            <div style="display:flex;align-items:center;">
                                <?php if ( ! $is_imported ) : ?>
                                    <button class="button button-primary fep-import-page fep-import-page-btn"
                                        data-domain="<?php echo esc_attr($domain_name); ?>">
                                        <?php _e('Import', 'florist-elementor-pro'); ?>
                                    </button>
                                <?php else: ?>
                                    <span class="fep-import-page"><?php _e('Imported', 'florist-elementor-pro'); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php }

    /**
     * Required Pages
     */
    private function get_required_pages() {

        $base_path = get_template_directory() . '/inc/demo-importer/templates/';

        return array(
            array(
                'title'         => 'Home',
                'file_path'     => $base_path . 'florist-elementor-pro-home.json',
                'post_type'     => 'page',
                'layout_type'   => 'home',
                'domain_name'   => 'florist-elementor-pro-home'
            ),
            array(
                'title'         => 'Header',
                'file_path'     => $base_path . 'florist-elementor-pro-header.json',
                'post_type'     => 'elementskit_template',
                'layout_type'   => 'header',
                'domain_name'   => 'florist-elementor-pro-header'
            ),
            array(
                'title'         => 'Footer',
                'file_path'     => $base_path . 'florist-elementor-pro-footer.json',
                'post_type'     => 'elementskit_template',
                'layout_type'   => 'footer',
                'domain_name'   => 'florist-elementor-pro-footer'
            ),
            array(
                'title'         => 'About Us',
                'file_path'     => $base_path . 'florist-elementor-pro-about-us.json',
                'post_type'     => 'page',
                'layout_type'   => 'about-us',
                'domain_name'   => 'florist-elementor-pro-about-us'
            ),
            array(
                'title'         => 'Contact Us',
                'file_path'     => $base_path . 'florist-elementor-pro-contact-us.json',
                'post_type'     => 'page',
                'layout_type'   => 'contact-us',
                'domain_name'   => 'florist-elementor-pro-contact-us'
            ),
            array(
                'title'         => '404',
                'file_path'     => $base_path . 'florist-elementor-pro-404.json',
                'post_type'     => 'page',
                'layout_type'   => '404',
                'domain_name'   => 'florist-elementor-pro-404'
            ),
            array(
                'title'         => 'Blog No Sidebar',
                'file_path'     => $base_path . 'florist-elementor-pro-blog-no-sidebar.json',
                'post_type'     => 'page',
                'layout_type'   => 'blog-no-sidebar',
                'domain_name'   => 'florist-elementor-pro-blog-no-sidebar'
            ),
            array(
                'title'         => 'Blog Left Sidebar',
                'file_path'     => $base_path . 'florist-elementor-pro-blog-left-sidebar.json',
                'post_type'     => 'page',
                'layout_type'   => 'blog-left-sidebar',
                'domain_name'   => 'florist-elementor-pro-blog-left-sidebar'
            ),
            array(
                'title'         => 'Blog Right Sidebar',
                'file_path'     => $base_path . 'florist-elementor-pro-blog-right-sidebar.json',
                'post_type'     => 'page',
                'layout_type'   => 'blog-right-sidebar',
                'domain_name'   => 'florist-elementor-pro-blog-right-sidebar'
            ),
            array(
                'title'         => 'Services',
                'file_path'     => $base_path . 'florist-elementor-pro-services.json',
                'post_type'     => 'page',
                'layout_type'   => 'services',
                'domain_name'   => 'florist-elementor-pro-services'
            ),
            array(
                'title'         => 'Refund & Return',
                'file_path'     => $base_path . 'florist-elementor-pro-refund-return.json',
                'post_type'     => 'page',
                'layout_type'   => 'refund-return',
                'domain_name'   => 'florist-elementor-pro-refund-return'
            ),
            array(
                'title'         => 'Page with Left Sidebar',
                'file_path'     => $base_path . 'florist-elementor-pro-page-with-left-sidebar.json',
                'post_type'     => 'page',
                'layout_type'   => 'page-with-left-sidebar',
                'domain_name'   => 'florist-elementor-pro-page-with-left-sidebar'
            ),
            array(
                'title'         => 'Page with Right Sidebar',
                'file_path'     => $base_path . 'florist-elementor-pro-page-with-right-sidebar.json',
                'post_type'     => 'page',
                'layout_type'   => 'page-with-right-sidebar',
                'domain_name'   => 'florist-elementor-pro-page-with-right-sidebar'
            )
        );
    }

    /**
     * Final View Tab Content
     */
    public function final_view_tab_content() {
        $final_view_image = get_template_directory_uri() . '/inc/demo-importer/assets/images/final-image.png';
        $home_id = $this->get_page_id_by_title( 'Home', 'page' );
        // Elementor edit URL
        $edit_url = $home_id ? add_query_arg([
            'post' => $home_id,
            'action' => 'elementor'
        ], admin_url('post.php')) : '';
        ?>
        <div class="fep-final-view-wrap">
            <img src="<?php echo esc_url($final_view_image); ?>" alt="Florist Elementor Pro">
            <div class="fep-final-view-btn-wrap">
                <a class="fep-demo-visit-site-btn" href="<?php echo esc_url(home_url()); ?>" target="_blank" rel="noopener noreferrer">Visit Site</a>
                <a class="fep-demo-edit-elementor-btn" href="<?php echo esc_url($edit_url); ?>" target="_blank" rel="noopener noreferrer">Edit With Elementor</a>
                <a class="fep-demo-dashboard-btn" href="<?php echo esc_url(admin_url()); ?>" target="_blank" rel="noopener noreferrer">Go To Dashboard</a>
            </div>
        </div>
    <?php }

    /**
     * Function to create random string
     */
    public 
    function random_string($length = 16) {
        return substr(bin2hex(random_bytes($length)), 0, $length);
    }

    /**
     * Function to handle the json import
     */
    public function handle_import_page_json($page_data) {

        $file_path = $page_data['file_path'] ?? '';

        if ( ! file_exists( $file_path ) ) {
            return;
        }

        $json       = file_get_contents( $file_path );

        $json = str_replace(
            'https://example.com/',
            get_template_directory_uri() . '/',
            $json
        );
        
        $upload_dir = wp_upload_dir();
        $filename   = $this->random_string( 25 ) . '.json';
        $file       = ( wp_mkdir_p( $upload_dir['path'] ) )
            ? $upload_dir['path'] . '/' . $filename
            : $upload_dir['basedir'] . '/' . $filename;

        file_put_contents( $file, $json );
        $json_path = $upload_dir['path'] . '/' . $filename;

        $elementor_home_data = $this->process_elementor_template_json( $page_data['title'], $json_path );
        $post_type = $page_data['post_type'];
        $layout_type = $page_data['layout_type'];

        $import_page_arr = array(
            'post_type' => $post_type, 
            'post_title' => sanitize_text_field( $page_data['title'] ),
            'post_content' => $elementor_home_data['elementor_content'],
            'post_status' => 'publish',
            'post_author' => get_current_user_id(),
            'meta_input' => $elementor_home_data['elementor_content_meta']
        );

        $home_id = wp_insert_post($import_page_arr);

        if ( $home_id && ! is_wp_error( $home_id ) ) {
            if( $post_type === 'elementskit_template' ){
                update_post_meta( $home_id, '_wp_page_template', 'elementor_canvas' );
                update_post_meta( $home_id, 'elementskit_template_activation', 'yes' );
                update_post_meta( $home_id, 'elementskit_template_type', $layout_type );
                update_post_meta( $home_id, 'elementskit_template_condition_a', 'entire_site' );
            } else {
                if ( $layout_type === 'home' ) {
                    update_option('page_on_front', $home_id);
                    update_option('show_on_front', $post_type);
                }
            }
        }

    }

    private function process_elementor_template_json( $template_name, $file_path ) {
        // Mime a supported document type.
        $elementor_plugin = \Elementor\Plugin::$instance;
        $elementor_plugin->documents->register_document_type(
            'not-supported', 
            \Elementor\Modules\Library\Documents\Page::get_class_full_name()
        );

        if ( ! class_exists( '\Elementor\TemplateLibrary\Source_Local' ) ) {
            return array(
                'elementor_content' => '',
                'elementor_content_meta' => array()
            );
        }

        $source_local = new \Elementor\TemplateLibrary\Source_Local();
        $result = $source_local->import_template( $template_name, $file_path );

        if ( is_wp_error( $result ) ) {
            return array(
                'elementor_content' => '',
                'elementor_content_meta' => array()
            );
        }
        
        @unlink( $file_path );

        $args   = array(
            'post_type'        => 'elementor_library',
            'posts_per_page'   => 1,
            'orderby'          => 'date',
            'order'            => 'DESC',
            'suppress_filters' => true,
        );
        $query  = new \WP_Query( $args );
        $latest = $query->posts[0] ?? null;

        wp_reset_postdata();

        if ( ! $latest ) {
            return array(
                'elementor_content'      => '',
                'elementor_content_meta' => array(),
            );
        }

        $template_id = $latest->ID;
        $page_content = $latest->post_content;

        $template_id = $latest->ID;
        $page_content = $latest->post_content;

        $elementor_metas = array(
            '_elementor_data'       => wp_slash( get_post_meta( $template_id, '_elementor_data', true ) ),
            '_elementor_version'    => get_post_meta( $template_id, '_elementor_version', true ),
            '_elementor_edit_mode'  => get_post_meta( $template_id, '_elementor_edit_mode', true ),
            '_elementor_css'        => get_post_meta( $template_id, '_elementor_css', true ),
        );

        return array(
            'elementor_content'      => $page_content,
            'elementor_content_meta' => $elementor_metas,
        );
    }

}

// Initialize the demo importer
new FEP_Demo_Importer();