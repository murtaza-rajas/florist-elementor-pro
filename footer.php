
<?php
/**
 * Footer template
 *
 * @package Florist_Elementor_Pro
 */
?>
  </div><!-- .container -->
</main>
<footer class="site-footer hello-elemento-footer" role="contentinfo">
  <div class="container">
    <nav class="footer-nav" aria-label="<?php esc_attr_e('Footer', 'florist-elementor-pro'); ?>">
      <?php wp_nav_menu( array( 'theme_location' => 'footer', 'menu_class' => 'menu', 'container' => false ) ); ?>
    </nav>
    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.</p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
