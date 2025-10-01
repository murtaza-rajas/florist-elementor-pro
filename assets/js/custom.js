/**
 * Exoplanet Custom JS
 *
 * @package Exoplanet
 *
 * Distributed under the MIT license - http://opensource.org/licenses/MIT
 */

    var slider_loop = jQuery('#pricing-plan-section').attr('counter-loop');
    var owl = jQuery('#pricing-plan-section .owl-carousel');
    owl.owlCarousel({
    margin: 30,
    nav:false,
    autoplay : false,
    lazyLoad: false,
    autoplayTimeout: 3500,
    loop: false,
    dots: false,
    smartSpeed: 4000,
    navText : ['<span><i class="fa-solid fa-arrow-left carousel_icon"></i></span><div class="carousel_prev_text">previous</div>','<div class="carousel_next_text">next</div><span><i class="fa-solid fa-arrow-right carousel_icon"></i></span>'],
    responsive: {
        0: {
        items: 1
        },
        481: {
        items: 2
        },
        576: {
        items: 2
        },
        768: {
        items: 2
        },
        992: {
        items: 3
        },
        1200: {
        items: 4
        }
    },
    autoplayHoverPause : false,
    mouseDrag: true
    });

    var slider_loop = jQuery('#related-products').attr('counter-loop');
    var owl = jQuery('#related-products .owl-carousel');
    owl.owlCarousel({
    margin: 20,
    nav:false,
    autoplay : true,
    lazyLoad: false,
    autoplayTimeout: 5000,
    loop: false,
    dots: false,
    smartSpeed: 4000,
    navText : ['<i class="fa-solid fa-arrow-left-long"></i>','<i class="fa-solid fa-arrow-right-long"></i>'],
    responsive: {
        0: {
        items: 1
        },
        480: {
        items: 2
        },
        768: {
        items: 2
        },
        992: {
        items: 3
        },
        1200: {
        items: 4
        }
    },
    autoplayHoverPause : false,
    mouseDrag: true
    });

    var slider_loop = jQuery('.recent-blogs').attr('counter-loop');
    var owl = jQuery('.recent-blogs .owl-carousel');
    owl.owlCarousel({
    margin: 20,
    nav:false,
    autoplay : true,
    lazyLoad: false,
    autoplayTimeout: 5000,
    loop: true,
    dots: false,
    smartSpeed: 4000,
    navText : ['<i class="fa-solid fa-arrow-left-long"></i>','<i class="fa-solid fa-arrow-right-long"></i>'],
    responsive: {
        0: {
        items: 1
        },
        480: {
        items: 1
        },
        768: {
        items: 1
        },
        992: {
        items: 2
        }
    },
    autoplayHoverPause : false,
    mouseDrag: true
    });

    // target_blank for team section start
    document.querySelectorAll('#Our-team .pp-tm-social-links-wrap li a').forEach(link => {
        link.setAttribute('target', '_blank');
    });
    // target_blank for team section end
    
    var Interval = null;
    function show_loading_box() {
        // console.log("loading");
        jQuery(".spinner-loading-box").css("display", "none");
        clearInterval(Interval);
    }
    jQuery('document').ready(function () {
        Interval = setInterval(show_loading_box, 1000);
    });
    
    jQuery(document).ready(function($){

        // team share icon
        if ($('.pp-tm-social-links').length) {

            $(".pp-tm-social-links").each(function() {
                const items = $(this).find("li");
                const middleIndex = Math.floor(items.length / 2);
                $(items[middleIndex - 1]).after('<span class="social-separator"><i class="fa-solid fa-share-nodes"></i></span>');
            });
        }

        //sticky header
        jQuery(window).scroll(function() {
        // var data_sticky = jQuery('.header-top-box').attr('data-sticky');

        // if (data_sticky == "true") {
            if (jQuery(this).scrollTop() > 1){
            jQuery('#header-section-box').addClass("stickynavbar");
            } else {
            jQuery('#header-section-box').removeClass("stickynavbar");
            }
        // }
        });
        // ------------ Scroll Top ---------------
        jQuery(window).scroll(function() {
        if (jQuery(this).scrollTop() >= 50) {        // If page is scrolled more than 50px
            jQuery('#return-to-top').fadeIn(200);    // Fade in the arrow
        } else {
            jQuery('#return-to-top').fadeOut(200);   // Else fade out the arrow
        }
        });
        jQuery('#return-to-top').click(function() {      // When arrow is clicked
        jQuery('body,html').animate({
            scrollTop : 0  // Scroll to top of body
        }, 100);
        });
    });

    function checkCategoryCheckboxFromURL() {
        const params = new URLSearchParams(window.location.search);
        const categoriesParam = params.get('products_categories');
        const search_value = params.get('search_value');
    
        jQuery(`input[name="products_search"]`).val(search_value);
    
        if (categoriesParam) {
            const categoryIds = categoriesParam.split(',');
            categoryIds.forEach(categoryId => {
                const categoryCheckbox = jQuery(`input[name="products_categories"][value="${categoryId}"]`);
                if (categoryCheckbox.length) {
                    categoryCheckbox.prop('checked', true);
                }
            });
        }
    }
    
    function florist_elementor_pro_filters(page) {
        var data_obj = {};
    
        // Slider values
        var $slider = jQuery('#product-price-slider');
        if ($slider.hasClass('ui-slider')) {
            data_obj['values'] = $slider.slider("values");
        }
    
        // Search value
        data_obj['search_value'] = jQuery('[name="products_search"]').val();
    
        // Category checkboxes
        jQuery('.shop-page-filters [type="checkbox"]:checked').each(function () {
            const name = jQuery(this).attr('name');
            if (!Array.isArray(data_obj[name])) data_obj[name] = [];
            data_obj[name].push(jQuery(this).val());
        });
    
        // Pagination
        const params = new URLSearchParams(window.location.search);
        const topage = params.get('topage');
        if (page) data_obj['paged'] = page;
        else if (topage != null) data_obj['paged'] = topage;
        else data_obj['paged'] = 1;
    
        setQueryParams(data_obj);
    
        jQuery('.products').html('<p class="loading-message">Loading products...</p>');
        jQuery('.pagination-wrapper').html('');
    
    
        jQuery.post(florist_elementor_pro_customscripts_obj.ajaxurl, {
            'action': 'get_shop_page_filter',
            'data': data_obj
        }, function (response) {
            jQuery('.products').html(response.html);
            jQuery('.pagination-wrapper').html(response.pagination);
        });
    
    }
    
    jQuery(document).ready(function ($) {
    
        // Pagination click
        jQuery(document).on('click', '.pagination-wrapper a', function (e) {
            e.preventDefault();
            let page = jQuery(this).data('page');
            florist_elementor_pro_filters(page);
        });
    
        if (florist_elementor_pro_customscripts_obj.is_shop) {
            checkCategoryCheckboxFromURL();
            florist_elementor_pro_filters();
        }
    
        // Filters events
        jQuery('.shop-page-filters [type="checkbox"]').on('change', function () {
            florist_elementor_pro_filters();
        });
        jQuery('[name="products_search"]').on('input', function () {
            florist_elementor_pro_filters();
        });
    
        // Price slider
        if ($("#product-price-slider").length) {
            const get_woocommerce_currency_symbol = florist_elementor_pro_customscripts_obj.get_woocommerce_currency_symbol;
            jQuery("#product-price-slider").slider({
                range: true,
                min: 0,
                max: parseInt(florist_elementor_pro_customscripts_obj.product_max_price),
                values: [0, parseInt(florist_elementor_pro_customscripts_obj.product_max_price)],
                change: function (event, ui) {
                    if (event.originalEvent) florist_elementor_pro_filters();
                },
                slide: function (event, ui) {
                    jQuery("#product-amount-start").text(get_woocommerce_currency_symbol + ui.values[0]);
                    jQuery("#product-amount-end").text(get_woocommerce_currency_symbol + ui.values[1]);
                }
            });
        }
    
    });
    
    function setQueryParams(data_obj) {
        let url = new URL(window.location.href)
        let params = new URLSearchParams(url.search)
    
        Object.keys(data_obj).forEach(element => {
            if ((element != 'base_url') && (element != 'values')) {
                const value = data_obj[element];
                if (Array.isArray(value)) params.set(element, value.join(','));
                else params.set(element, value);
            }
        });
    
        window.history.replaceState(null, null, `?${params.toString()}`);
    }
    
