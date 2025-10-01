<?php
  /*
  * Template part for the custom filters
  *
  */
?>
  

<div class="accordion shop-page-filters" id="accordionExample1">

  <div class="accordion-item" class="nav-menu">
    <div class="accordion-item-box d-flex justify-content-between">
      <div class="sidebar-heading">Filter</div>
    </div>
  </div>
  
  <div class="accordion-item" class="nav-menu">
    <div class="accordion-item-box d-flex justify-content-between pb-2 pt-3">
      <h6 class="accordion-header" id="headingTwo">
        <?php echo esc_html('Price Filter ', 'florist-elementor-pro'); ?>
      </h6>
      <div class="d-flex justify-content-end range-div">
        <span id="product-amount-start">$0</span>
        <span id="product-amount-end"></span>
        <span id="product-amount-final"></span>
      </div>
    </div>
    <div id="collapseTwo">
      <label>
        <div class="shop-filter">
          <div class="product-filter-parent-container">
            
            <div id="product-price-slider"></div>
          </div>
        </div>
      </label>
    </div>
  </div>

  <!-- categories start  --> 
  <div class="accordion-item" class="nav-menu">
    <h6 class="accordion-header pb-4 pt-2" id="headingOne1">
      <?php echo esc_html('Categories', 'florist-elementor-pro'); ?>
    </h6>
    <ul class="shop-page-produts-category list-unstyled">
      <?php
        $terms = get_terms( array(
          'post_type' => 'product',
          'taxonomy' => 'product_cat',
          'hide_empty' => true,
        ));
      ?>
      <?php
      foreach ($terms as $term_value) {
        //remove uncategorized from loop
        if( $term_value->slug == 'uncategorized' ){
          continue;
        } ?>

        <li class="">
          <label class="filter-checkbox-label d-flex gap-3 mb-2">
            <span>
              <input class="category-filter-checkbox" type="checkbox" name="products_categories" value="<?php echo $term_value->term_id; ?>" />
              <span class="align-self-center"><?php echo $term_value->name; ?></span>
            </span>
            <span>0<?php echo '' . $term_value->count . ''; ?></span>
          </label>
        </li>
      <?php } ?>
    </ul>
  </div>


  <!-- size Start -->
  <div class="accordion-item" class="nav-menu">
    <p class="accordion-header pb-4 pt-2" class="price-header" id="headingThree1">
     <?php echo esc_html('Size', 'product-comparison-woocommerce-pro'); ?>
    </p>
    <ul class="navbar__items shop-page-produts-category brand-category p-0" style="list-style-type:none;">
      <?php
      $term_brand = get_terms( array(
        'post_type' => 'product',
        'taxonomy' => 'pa_size',
        'hide_empty' => false
      ));
      foreach ($term_brand as $term_brand_key => $term_brand_value) { ?>
      <li>
        <a href="#">
          <label class="filter-checkbox-label d-flex gap-3 mb-2">
            <input class="category-filter-checkbox gender-filter-checkbox" type="checkbox" name="product_size" value="<?php echo $term_brand_value->term_id; ?>" />
            <span class="align-self-center"><?php echo $term_brand_value->name; ?></span>
          </label>
        </a>
      </li>
      <?php } ?>
    </ul>
  </div>
  <!-- size end -->

</div>
