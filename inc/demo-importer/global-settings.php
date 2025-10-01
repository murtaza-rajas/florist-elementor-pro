<?php
if ( function_exists( 'get_current_site' ) ) {
    $site = get_current_site();
    $site = $site->site_name;
} else {
    $site = get_bloginfo('name');
}

return array(
    "colors_enable_styleguide_preview" => "yes",
    "system_colors" => array(
        array(
            "_id" => "primary",
            "title" => "Primary",
            "color" => "#AC81DA"
        ),
        array(
            "_id" => "secondary",
            "title" => "Secondary",
            "color" => "#000000"
        ),
        array(
            "_id" => "text",
            "title" => "Text",
            "color" => "#7A7A7A"
        ),
        array(
            "_id" => "accent",
            "title" => "Accent",
            "color" => "#61CE70"
        )
    ),
    "custom_colors" => array(),
    "system_typography" => array(
        array(
            "_id" => "primary",
            "title" => "Primary",
            "typography_typography" => "custom",
            "typography_font_family" => "Boogaloo",
            "typography_font_weight" => "400",
            "typography_font_size" => array (
                "unit" => "px",
                "size" => "50",
                "sizes" => array()
            ),
            "typography_line_height" => array(
                "unit" => "px",
                "size" => "70",
                "sizes" => array()
            )
        ),
        array(
            "_id" => "secondary",
            "title" => "Secondary",
            "typography_typography" => "custom",
            "typography_font_family" => "Boogaloo",
            "typography_font_weight" => "400",
            "typography_font_size" => array (
                "unit" => "px",
                "size" => "38",
                "sizes" => array()
            ),
            "typography_line_height" => array(
                "unit" => "px",
                "size" => "60",
                "sizes" => array()
            )
        ),
        array(
            "_id" => "text",
            "title" => "Text",
            "typography_typography" => "custom",
            "typography_font_family" => "Outfit",
            "typography_font_weight" => "400",
            "typography_text_transform" => "capitalize",
            "typography_font_size" => array (
                "unit" => "px",
                "size" => "16",
                "sizes" => array()
            ),
            "typography_line_height" => array(
                "unit" => "px",
                "size" => "25",
                "sizes" => array()
            )
        ),
        array(
            "_id" => "accent",
            "title" => "Accent",
            "typography_typography" => "custom",
            "typography_font_family" => "Outfit",
            "typography_font_weight" => "600",
            "typography_font_size" => array (
                "unit" => "px",
                "size" => "20",
                "sizes" => array()
            ),
            "typography_line_height" => array(
                "unit" => "px",
                "size" => "30",
                "sizes" => array()
            )
        )
    ),
    "custom_typography" => array(),
    "default_generic_fonts" => "Sans-serif",
    "site_name" => $site,
    "page_title_selector" => "h1.entry-title",
    "activeItemIndex" => 1,
    "viewport_md" => "768",
    "viewport_lg" => "1025"
);