<?php
/**
 * Plugin Name: DD Custom Widgets
 * Description: Design Dedication custom Elementor widgets (in-house replacements for third-party/AI-generated widgets).
 * Version: 1.0.0
 * Author: Design Dedication
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'DD_CUSTOM_WIDGETS_VERSION', '1.0.0' );
define( 'DD_CUSTOM_WIDGETS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DD_CUSTOM_WIDGETS_URL', plugin_dir_url( __FILE__ ) );

function dd_custom_widgets_register( $widgets_manager ) {
    foreach ( glob( DD_CUSTOM_WIDGETS_DIR . 'widgets/class-dd-*.php' ) as $widget_file ) {
        require_once $widget_file;
    }
    if ( class_exists( 'DD_Dual_Color_Heading' ) ) {
        $widgets_manager->register( new DD_Dual_Color_Heading() );
    }
    if ( class_exists( 'DD_Hover_Slider_Banner' ) ) {
        $widgets_manager->register( new DD_Hover_Slider_Banner() );
    }
    if ( class_exists( 'DD_Featured_Card' ) ) {
        $widgets_manager->register( new DD_Featured_Card() );
    }
    if ( class_exists( 'DD_Marquee' ) ) {
        $widgets_manager->register( new DD_Marquee() );
    }
    if ( class_exists( 'DD_Before_After' ) ) {
        $widgets_manager->register( new DD_Before_After() );
    }
    if ( class_exists( 'DD_Dual_Style_Headline' ) ) {
        $widgets_manager->register( new DD_Dual_Style_Headline() );
    }
}
add_action( 'elementor/widgets/register', 'dd_custom_widgets_register' );

function dd_custom_widgets_register_category( $elements_manager ) {
    $elements_manager->add_category(
        'dd-widgets',
        [
            'title' => esc_html__( 'Design Dedication', 'dd-custom-widgets' ),
            'icon' => 'fa fa-plug',
        ]
    );
}
add_action( 'elementor/elements/categories_registered', 'dd_custom_widgets_register_category' );

function dd_custom_widgets_register_assets() {
    wp_register_style( 'dd-dual-color-heading-style', DD_CUSTOM_WIDGETS_URL . 'assets/css/dual-color-heading.css', [], DD_CUSTOM_WIDGETS_VERSION );
    wp_register_style( 'dd-hover-slider-banner-style', DD_CUSTOM_WIDGETS_URL . 'assets/css/hover-slider-banner.css', [], DD_CUSTOM_WIDGETS_VERSION );
    wp_register_style( 'dd-featured-card-style', DD_CUSTOM_WIDGETS_URL . 'assets/css/featured-card.css', [], DD_CUSTOM_WIDGETS_VERSION );
    wp_register_style( 'dd-marquee-style', DD_CUSTOM_WIDGETS_URL . 'assets/css/marquee.css', [], DD_CUSTOM_WIDGETS_VERSION );
    wp_register_script( 'dd-marquee-script', DD_CUSTOM_WIDGETS_URL . 'assets/js/marquee.js', [ 'jquery', 'elementor-frontend' ], DD_CUSTOM_WIDGETS_VERSION, true );
    wp_register_style( 'dd-before-after-style', DD_CUSTOM_WIDGETS_URL . 'assets/css/before-after.css', [], DD_CUSTOM_WIDGETS_VERSION );
    wp_register_script( 'dd-before-after-script', DD_CUSTOM_WIDGETS_URL . 'assets/js/before-after.js', [ 'elementor-frontend' ], DD_CUSTOM_WIDGETS_VERSION, true );
    wp_register_style( 'dd-dual-style-headline-style', DD_CUSTOM_WIDGETS_URL . 'assets/css/dual-style-headline.css', [], DD_CUSTOM_WIDGETS_VERSION );
    wp_register_script( 'dd-dual-style-headline-script', DD_CUSTOM_WIDGETS_URL . 'assets/js/dual-style-headline.js', [ 'elementor-frontend' ], DD_CUSTOM_WIDGETS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'dd_custom_widgets_register_assets' );