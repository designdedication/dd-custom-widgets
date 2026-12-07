<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;

class DD_Hover_Slider_Banner extends Widget_Base {

    public function get_name() { return 'dd_hover_slider_banner'; }
    public function get_title() { return esc_html__( 'Hover Slider Banner', 'dd-custom-widgets' ); }
    public function get_icon() { return 'eicon-image-rollover'; }
    public function get_categories() { return [ 'dd-widgets', 'general' ]; }
    public function get_style_depends() { return [ 'dd-hover-slider-banner-style' ]; }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__( 'Content', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Hover Title', 'dd-custom-widgets' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'title_html_tag',
            [
                'label' => esc_html__( 'Title HTML Tag', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3',
                    'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6',
                    'div' => 'div', 'span' => 'span', 'p' => 'p',
                ],
                'default' => 'h3',
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__( 'Icon', 'dd-custom-widgets' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_control(
            'reveal_text',
            [
                'label' => esc_html__( 'Reveal Text', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'This text slides up to reveal itself when the user hovers over the widget.', 'dd-custom-widgets' ),
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => esc_html__( 'Link', 'dd-custom-widgets' ),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'dd-custom-widgets' ),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_wrapper',
            [
                'label' => esc_html__( 'Widget Area', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'min_height',
            [
                'label' => esc_html__( 'Min Height', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [
                    'px' => [ 'min' => 100, 'max' => 800 ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 300,
                ],
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_background' );

        $this->start_controls_tab(
            'tab_background_normal',
            [ 'label' => esc_html__( 'Normal', 'dd-custom-widgets' ) ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'widget_background_normal',
                'label' => esc_html__( 'Background', 'dd-custom-widgets' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .dd-hover-banner-bg',
            ]
        );

        $this->add_control(
            'bg_opacity_normal',
            [
                'label' => esc_html__( 'Background Opacity', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'custom' ],
                'range' => [ 'custom' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
                'default' => [ 'unit' => 'custom', 'size' => 1 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-bg' => 'opacity: {{SIZE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_background_hover',
            [ 'label' => esc_html__( 'Hover', 'dd-custom-widgets' ) ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'widget_background_hover',
                'label' => esc_html__( 'Background', 'dd-custom-widgets' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}}:hover .dd-hover-banner-bg',
            ]
        );

        $this->add_control(
            'bg_opacity_hover',
            [
                'label' => esc_html__( 'Background Opacity', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'custom' ],
                'range' => [ 'custom' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
                'default' => [ 'unit' => 'custom', 'size' => 1 ],
                'selectors' => [
                    '{{WRAPPER}}:hover .dd-hover-banner-bg' => 'opacity: {{SIZE}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'hover_scale',
            [
                'label' => esc_html__( 'Hover Scale Animation', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'custom' ],
                'range' => [ 'custom' => [ 'min' => 1, 'max' => 2, 'step' => 0.05 ] ],
                'default' => [ 'unit' => 'custom', 'size' => 1.05 ],
                'selectors' => [
                    '{{WRAPPER}}:hover .dd-hover-banner-bg' => 'transform: scale({{SIZE}});',
                ],
                'separator' => 'before',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'widget_border',
                'label' => esc_html__( 'Border', 'dd-custom-widgets' ),
                'selector' => '{{WRAPPER}} .dd-hover-banner-wrapper',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_banner',
            [
                'label' => esc_html__( 'Banner', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'banner_bg_color',
            [
                'label' => esc_html__( 'Banner Background', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-panel' => 'background-color: {{VALUE}};',
                ],
                'default' => 'rgba(0,0,0,0.8)',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Title Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-title' => 'color: {{VALUE}};',
                ],
                'default' => '#ffffff',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__( 'Title Typography', 'dd-custom-widgets' ),
                'selector' => '{{WRAPPER}} .dd-hover-banner-title',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-text' => 'color: {{VALUE}};',
                ],
                'default' => '#cccccc',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => esc_html__( 'Text Typography', 'dd-custom-widgets' ),
                'selector' => '{{WRAPPER}} .dd-hover-banner-text',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Icon Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dd-hover-banner-icon svg' => 'fill: {{VALUE}};',
                ],
                'default' => '#ffffff',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__( 'Icon Size', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .dd-hover-banner-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dd-hover-banner-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_rotation',
            [
                'label' => esc_html__( 'Icon Hover Rotation (deg)', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [ 'deg' => [ 'min' => -360, 'max' => 360, 'step' => 1 ] ],
                'default' => [ 'unit' => 'deg', 'size' => 45 ],
                'selectors' => [
                    '{{WRAPPER}}:hover .dd-hover-banner-icon' => 'transform: rotate({{SIZE}}deg);',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( ! empty( $settings['link']['url'] ) ) {
            $this->add_link_attributes( 'wrapper', $settings['link'] );
        }
        $this->add_render_attribute( 'wrapper', 'class', 'dd-hover-banner-wrapper' );

        $title_tag = Utils::validate_html_tag( $settings['title_html_tag'] );
        ?>
        <a <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <div class="dd-hover-banner-bg"></div>
            <div class="dd-hover-banner-panel">
                <div class="dd-hover-banner-header">
                    <?php printf( '<%1$s class="dd-hover-banner-title">%2$s</%1$s>', $title_tag, esc_html( $settings['title'] ) ); ?>
                    <span class="dd-hover-banner-icon">
                        <?php Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                </div>
                <div class="dd-hover-banner-content">
                    <div class="dd-hover-banner-content-inner">
                        <p class="dd-hover-banner-text"><?php echo wp_kses_post( $settings['reveal_text'] ); ?></p>
                    </div>
                </div>
            </div>
        </a>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var linkUrl = settings.link.url ? settings.link.url : '#';
        var iconHTML = elementor.helpers.renderIcon( view, settings.icon, { 'aria-hidden': 'true' }, 'i', 'object' );
        var titleTag = elementor.helpers.validateHTMLTag( settings.title_html_tag );
        #>
        <a href="{{ linkUrl }}" class="dd-hover-banner-wrapper">
            <div class="dd-hover-banner-bg"></div>
            <div class="dd-hover-banner-panel">
                <div class="dd-hover-banner-header">
                    <{{{ titleTag }}} class="dd-hover-banner-title">{{{ settings.title }}}</{{{ titleTag }}}>
                    <span class="dd-hover-banner-icon">
                        <# if ( iconHTML && iconHTML.value ) { #>
                            {{{ iconHTML.value }}}
                        <# } #>
                    </span>
                </div>
                <div class="dd-hover-banner-content">
                    <div class="dd-hover-banner-content-inner">
                        <p class="dd-hover-banner-text">{{{ settings.reveal_text }}}</p>
                    </div>
                </div>
            </div>
        </a>
        <?php
    }
}