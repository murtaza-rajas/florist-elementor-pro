
<?php
/**
 * Header template
 *
 * @package Florist_Elementor_Pro
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link screen-reader-text" href="#content">Skip to content</a>
<?php wp_body_open(); ?>
<header class="site-header" role="banner">
  <div class="container">
    <div class="row">
      <div class="col-lg-2 col-md-3 col-12 align-self-center">
        <div class="site-branding">
          <?php if ( has_custom_logo() ) { the_custom_logo(); } ?>
          <div class="site-title-wrap">
            <?php if ( is_front_page() && is_home() ) : ?>
              <h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
            <?php else : ?>
              <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
            <?php endif; ?>
            <?php $desc = get_bloginfo( 'description', 'display' ); if ( $desc || is_customize_preview() ) : ?>
              <p class="site-description"><?php echo esc_html( $desc ); ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-7 col-md-6 col-12 align-self-center mt-md-0 mt-4">
        <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Main Menu', 'florist-elementor-pro' ); ?>">
            <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'menu',
                    'container'      => false,
                ) );
            ?>
        </nav>
      </div>
      <div class="col-lg-3 col-md-3 col-12 align-self-center mt-md-0 mt-4">
        <button id="menu-toggle" class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
            <span class="screen-reader-text"><?php esc_html_e( 'Menu', 'florist-elementor-pro' ); ?></span>
            ☰
        </button>
      </div>
    </div>
  </div>
</header>

