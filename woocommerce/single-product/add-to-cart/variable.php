<?php
/**
 * Variable product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/variable.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
global $post;

$attribute_keys  = array_keys( $attributes );
$variations_json = wp_json_encode( $available_variations );
$variations_attr = function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : _wp_specialchars( $variations_json, ENT_QUOTES, 'UTF-8', true );

do_action( 'woocommerce_before_add_to_cart_form' ); ?>
<form class="variations_form cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint( $product->get_id() ); ?>" data-product_variations="<?php echo $variations_attr; // WPCS: XSS ok. ?>">
	<?php do_action( 'woocommerce_before_variations_form' ); ?>

	<?php if ( empty( $available_variations ) && false !== $available_variations ) : ?>
		<p class="stock out-of-stock"><?php echo esc_html( apply_filters( 'woocommerce_out_of_stock_message', __( 'This product is currently out of stock and unavailable.', 'florist-elementor-pro' ) ) ); ?></p>
	<?php else : ?>
	<div class="variation-box d-sm-flex d-block" style="flex-direction: row-reverse;">
		<table class="variations size-selector w-lg-50 w-sm-50 m-0" cellspacing="0" role="presentation">
			<tbody>
				<?php foreach ( $attributes as $attribute_name => $options ) : ?>
					<tr style="display:grid;">
						<th class="label p-0">
							<label class="singe-pro-feature-title" for="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>">
								<?php echo wc_attribute_label( $attribute_name ); ?>
							</label>
						</th>
						<td class="value">
							<div class="hidden-original-dropdown" style="display:none;">
								<?php
								wc_dropdown_variation_attribute_options([
									'options'   => $options,
									'attribute' => $attribute_name,
									'product'   => $product,
								]);
								?>
							</div>

							<div class="custom-variation-wrapper" style="display:grid;" data-attribute="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>">
								<?php foreach ( $options as $option ) :
									$id = sanitize_title( $attribute_name . '_' . $option );
									?>
									<label class="custom-variation-label" for="<?php echo esc_attr( $id ); ?>">
										<input type="checkbox"
											class="custom-variation-input"
											id="<?php echo esc_attr( $id ); ?>"
											name="attribute_<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>"
											data-attribute="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>"
											value="<?php echo esc_attr( $option ); ?>">
										<span><?php echo esc_html( $option ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>

							<?php
							echo end( $attribute_keys ) === $attribute_name
								? wp_kses_post(
									apply_filters(
										'woocommerce_reset_variations_link',
										'<div class="mt-2 mb-2"><a class="reset_variations" href="#">' . esc_html__( 'Clear', 'florist-elementor-pro' ) . '</a></div>'
									)
								)
								: '';
							?>
						</td>
					</tr>

					<div class="singe-pro-feature-box w-lg-50 w-sm-50">
						<div class="singe-pro-feature-title">
							<h4>features</h4>
						</div>
						<div class="singe-pro-feature-para">
							<p><span class="d-flex"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/check-icon.png');?>" alt=""><?php echo esc_html(get_post_meta($post->ID,'features_text1',true)); ?></span></p>
							<p><span class="d-flex"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/check-icon.png');?>" alt=""><?php echo esc_html(get_post_meta($post->ID,'features_text2',true)); ?></span></p>
							<p><span class="d-flex"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/check-icon.png');?>" alt=""><?php echo esc_html(get_post_meta($post->ID,'features_text3',true)); ?></span></p>
						</div>	
					</div>
				<?php endforeach; ?>
				
			</tbody>
		</table>
	</div>

	<p class="product-shipping-text">Free shipping on orders over $50!</p>

	
	<?php do_action( 'woocommerce_after_variations_table' ); ?>
		<div class="single_variation_wrap">
			<?php
				/**
				 * Hook: woocommerce_before_single_variation.
				 */
				// do_action( 'woocommerce_before_single_variation' );

				/**
				 * Hook: woocommerce_single_variation. Used to output the cart button and placeholder for variation data.
				 *
				 * @since 2.4.0
				 * @hooked woocommerce_single_variation - 10 Empty div for variation data.
				 * @hooked woocommerce_single_variation_add_to_cart_button - 20 Qty and cart button.
				 */
				do_action( 'woocommerce_single_variation' );

				/**
				 * Hook: woocommerce_after_single_variation.
				 */
				// do_action( 'woocommerce_after_single_variation' );
			?>
			<div class="single-product-action-buttons">
				<div class="product-action-button d-flex align-self-center justify-content-start pt-xl-0 pt-2" style="gap:0 10px;">
					<div class="add-to-cart-btn position-relative align-self-center">
						<div class="cart-btn">
							<?php
							if ( $product->is_type( 'simple' ) ) {
								woocommerce_template_loop_add_to_cart( array( 'product' => $product ) );
							} elseif ( $product->is_type( 'variable' ) ) {
								$available_variations = $product->get_available_variations();
								if ( ! empty( $available_variations ) ) {
									$default_variation = reset( $available_variations );
									$variation_id = $default_variation['variation_id'];
									$add_to_cart_url = '?add-to-cart=' . $product->get_id() . '&variation_id=' . $variation_id;

									// Append variation attributes to URL
									foreach ( $default_variation['attributes'] as $attr_name => $attr_value ) {
										$add_to_cart_url .= '&' . urlencode( $attr_name ) . '=' . urlencode( $attr_value );
									}

									echo '<a href="' . esc_url( $add_to_cart_url ) . '" class="button add_to_cart_button ajax_add_to_cart" data-product_id="' . esc_attr( $product->get_id() ) . '" data-quantity="1">Add to cart</a>';
								}
							}
							?>
							<i class="fa-solid fa-cart-shopping"></i>
						</div>
					</div>
					
					<div class="wishlist_text align-self-center">
						<?php echo do_shortcode(get_theme_mod('florist_elementor_pro_recommended_add_to_wishlist', '[wishsuite_button]')); ?>
					</div>

					<div class="share_icon position-relative align-self-center">
						<i class="fa-solid fa-share-nodes"></i>
						<div class="socila_share position-relative">
							
							<div class="social-share-icon-main">
								<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo the_permalink(); ?>" target="_blank"><i class="fab fa-facebook-f"></i><span class="screen-reader-text"><?php echo esc_html('facebook.com', 'florist-elementor-pro' ) ; ?></span></a>
								<a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>&title=<?php the_title(); ?>&source=<?php the_title(); ?>" target="_blank"><i class="fab fa-linkedin-in"></i><span class="screen-reader-text"><?php echo esc_html('linkedin.com', 'florist-elementor-pro' ) ; ?></span></a>
								<a href="https://twitter.com/share?url=<?php the_permalink(); ?>&amp;text=<?php echo the_title(); ?>" target="_blank"><i class="fab fa-x-twitter"></i><span class="screen-reader-text"><?php echo esc_html('twitter.com', 'florist-elementor-pro' ) ; ?></span></a>
							</div>
						</div>
					</div>
					
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_variations_form' ); ?>
</form>

<?php
do_action( 'woocommerce_after_add_to_cart_form' );

?>
<style>

	 .hidden-original-dropdown {
    display: none;
} 



</style>


<script>
jQuery(function($) {
	console.log('its load');
    $('.custom-variation-input').on('change', function() {
		console.log('its change');
        const attributeName = $(this).data('attribute');
        const value = $(this).val();
        const $select = $('select[name="attribute_' + attributeName + '"]');
        $select.val(value).trigger('change');
        $('input[name="attribute_' + attributeName + '"]').each(function() {
            $(this).closest('label').removeClass('selected');
        });

        $(this).closest('label').addClass('selected');
    });

    // Reset variations
    $('.reset_variations').on('click', function() {
        $('.custom-variation-input').prop('checked', false).closest('label').removeClass('selected');
    });
});
</script>
