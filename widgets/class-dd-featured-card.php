<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Utils;

class DD_Featured_Card extends Widget_Base {

    public function get_name() { return 'dd_featured_card'; }
    public function get_title() { return esc_html__( 'Featured Card', 'dd-custom-widgets' ); }
    public function get_icon() { return 'eicon-image-rollover'; }
    public function get_categories() { return [ 'dd-widgets', 'general' ]; }
    public function get_style_depends() { return [ 'dd-featured-card-style' ]; }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__( 'Content', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'background_image',
            [
                'label' => esc_html__( 'Background Image', 'dd-custom-widgets' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [ 'url' => Utils::get_placeholder_image_src() ],
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__( 'Title', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Card Title', 'dd-custom-widgets' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'header_size',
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
            'icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'right' => esc_html__( 'Right of Title', 'dd-custom-widgets' ),
                    'left' => esc_html__( 'Left of Title', 'dd-custom-widgets' ),
                    'top' => esc_html__( 'Above Title', 'dd-custom-widgets' ),
                ],
                'default' => 'right',
                'prefix_class' => 'dd-featured-card-icon-pos-',
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__( 'Description', 'dd-custom-widgets' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => esc_html__( 'Describe this card. This text is revealed when the user hovers over the card.', 'dd-custom-widgets' ),
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__( 'Button Text', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'description' => esc_html__( 'Leave empty to hide the button.', 'dd-custom-widgets' ),
            ]
        );

        $this->add_control(
            'button_link',
            [
                'label' => esc_html__( 'Button Link', 'dd-custom-widgets' ),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'dd-custom-widgets' ),
                'default' => [ 'url' => '#' ],
                'condition' => [ 'button_text!' => '' ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_card',
            [
                'label' => esc_html__( 'Card', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'min_height',
            [
                'label' => esc_html__( 'Min Height', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh' ],
                'range' => [ 'px' => [ 'min' => 100, 'max' => 800 ] ],
                'default' => [ 'unit' => 'px', 'size' => 300 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-wrapper' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'overlay_color',
            [
                'label' => esc_html__( 'Overlay Color (Normal)', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-overlay' => 'background-color: {{VALUE}};',
                ],
                'default' => 'rgba(0,0,0,0.2)',
            ]
        );

        $this->add_control(
            'overlay_color_hover',
            [
                'label' => esc_html__( 'Overlay Color (Hover)', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-wrapper:hover .dd-featured-card-overlay' => 'background-color: {{VALUE}};',
                ],
                'default' => 'rgba(0,0,0,0.55)',
            ]
        );

        $this->add_responsive_control(
            'card_padding',
            [
                'label' => esc_html__( 'Padding', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_title',
            [
                'label' => esc_html__( 'Title Row', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_row_bg',
            [
                'label' => esc_html__( 'Background', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-title-row' => 'background-color: {{VALUE}};',
                ],
                'default' => 'rgba(0,0,0,0.75)',
            ]
        );

        $this->add_control(
            'title_justify',
            [
                'label' => esc_html__( 'Title Row Justification', 'dd-custom-widgets' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [ 'title' => esc_html__( 'Start', 'dd-custom-widgets' ), 'icon' => 'eicon-justify-start-h' ],
                    'center' => [ 'title' => esc_html__( 'Center', 'dd-custom-widgets' ), 'icon' => 'eicon-justify-center-h' ],
                    'flex-end' => [ 'title' => esc_html__( 'End', 'dd-custom-widgets' ), 'icon' => 'eicon-justify-end-h' ],
                    'space-between' => [ 'title' => esc_html__( 'Space Between', 'dd-custom-widgets' ), 'icon' => 'eicon-justify-space-between-h' ],
                ],
                'default' => 'space-between',
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-title-row' => 'justify-content: {{VALUE}}; align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_icon_gap',
            [
                'label' => esc_html__( 'Spacing Between Title and Icon', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
                'default' => [ 'unit' => 'px', 'size' => 15 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-title-row' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__( 'Title Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-title' => 'color: {{VALUE}};',
                ],
                'default' => '#ffffff',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .dd-featured-card-title',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Icon Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dd-featured-card-icon svg' => 'fill: {{VALUE}};',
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
                    '{{WRAPPER}} .dd-featured-card-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dd-featured-card-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}}:hover .dd-featured-card-icon' => 'transform: rotate({{SIZE}}deg);',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_reveal',
            [
                'label' => esc_html__( 'Reveal Panel', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'reveal_bg',
            [
                'label' => esc_html__( 'Background', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-reveal-inner' => 'background-color: {{VALUE}};',
                ],
                'default' => 'rgba(0,0,0,0.85)',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => esc_html__( 'Description Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-desc' => 'color: {{VALUE}};',
                ],
                'default' => '#cccccc',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'selector' => '{{WRAPPER}} .dd-featured-card-desc',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_button',
            [
                'label' => esc_html__( 'Button', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [ 'button_text!' => '' ],
            ]
        );

        $this->start_controls_tabs( 'tabs_button_style' );

        $this->start_controls_tab(
            'tab_button_normal',
            [ 'label' => esc_html__( 'Normal', 'dd-custom-widgets' ) ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'button_background',
                'label' => esc_html__( 'Background', 'dd-custom-widgets' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .dd-featured-card-button',
                'fields_options' => [
                    'background' => [ 'default' => 'classic' ],
                    'color' => [ 'default' => '#ffffff' ],
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [ 'label' => esc_html__( 'Hover', 'dd-custom-widgets' ) ]
        );

        $this->add_control(
            'button_text_color_hover',
            [
                'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'button_background_hover',
                'label' => esc_html__( 'Background', 'dd-custom-widgets' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .dd-featured-card-button:hover',
            ]
        );

        $this->add_control(
            'button_hover_transition',
            [
                'label' => esc_html__( 'Transition Duration (s)', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'custom' ],
                'range' => [ 'custom' => [ 'min' => 0, 'max' => 2, 'step' => 0.1 ] ],
                'default' => [ 'unit' => 'custom', 'size' => 0.3 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-button' => 'transition-duration: {{SIZE}}s;',
                ],
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .dd-featured-card-button',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'selector' => '{{WRAPPER}} .dd-featured-card-button',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => esc_html__( 'Padding', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [ 'top' => 8, 'right' => 16, 'bottom' => 8, 'left' => 16, 'isLinked' => false ],
                'selectors' => [
                    '{{WRAPPER}} .dd-featured-card-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_box_shadow',
                'selector' => '{{WRAPPER}} .dd-featured-card-button',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $this->add_render_attribute( 'wrapper', 'class', 'dd-featured-card-wrapper' );

        // If the Normal button background is a gradient but Hover is classic (or unset),
        // the browser won't clear the gradient on hover just because a different selector
        // only set background-color \u2014 CSS resolves each property independently across
        // matching rules. Elementor's control system doesn't give us a clean hook for a
        // conditional same-element override, so we compute it here in PHP (where we have
        // the real per-instance settings) and print a scoped, !important-safe reset only
        // when it's actually needed.
        $normal_is_gradient = ( 'gradient' === ( $settings['button_background_background'] ?? '' ) );
        $hover_is_gradient = ( 'gradient' === ( $settings['button_background_hover_background'] ?? '' ) );
        if ( $normal_is_gradient && ! $hover_is_gradient ) {
            printf(
                '<style>.elementor-element-%s .dd-featured-card-button:hover{background-image:none !important;}</style>',
                esc_attr( $this->get_id() )
            );
        }

        $title_tag = Utils::validate_html_tag( $settings['header_size'] );
        $bg_url = ! empty( $settings['background_image']['url'] ) ? $settings['background_image']['url'] : '';

        $has_button = ! empty( $settings['button_text'] );
        if ( $has_button && ! empty( $settings['button_link']['url'] ) ) {
            $this->add_link_attributes( 'button', $settings['button_link'] );
        }
        $this->add_render_attribute( 'button', 'class', 'dd-featured-card-button' );
        ?>
        <div <?php $this->print_render_attribute_string( 'wrapper' ); ?>>
            <div class="dd-featured-card-bg" style="background-image:url('<?php echo esc_url( $bg_url ); ?>');"></div>
            <div class="dd-featured-card-overlay"></div>
            <div class="dd-featured-card-panel">
                <div class="dd-featured-card-title-row">
                    <?php printf( '<%1$s class="dd-featured-card-title">%2$s</%1$s>', $title_tag, esc_html( $settings['title'] ) ); ?>
                    <span class="dd-featured-card-icon">
                        <?php Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                </div>
                <div class="dd-featured-card-reveal">
                    <div class="dd-featured-card-reveal-inner">
                        <div class="dd-featured-card-desc"><?php echo wp_kses_post( $settings['description'] ); ?></div>
                        <?php if ( $has_button ) : ?>
                            <a <?php $this->print_render_attribute_string( 'button' ); ?>><?php echo esc_html( $settings['button_text'] ); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var titleTag = elementor.helpers.validateHTMLTag( settings.header_size );
        var bgUrl = settings.background_image.url ? settings.background_image.url : '';
        var iconHTML = elementor.helpers.renderIcon( view, settings.icon, { 'aria-hidden': 'true' }, 'i', 'object' );
        var hasButton = '' !== settings.button_text;
        var buttonUrl = settings.button_link.url ? settings.button_link.url : '#';
        #>
        <div class="dd-featured-card-wrapper">
            <div class="dd-featured-card-bg" style="background-image:url('{{ bgUrl }}');"></div>
            <div class="dd-featured-card-overlay"></div>
            <div class="dd-featured-card-panel">
                <div class="dd-featured-card-title-row">
                    <{{{ titleTag }}} class="dd-featured-card-title">{{ settings.title }}</{{{ titleTag }}}>
                    <span class="dd-featured-card-icon">
                        <# if ( iconHTML && iconHTML.value ) { #>
                            {{{ iconHTML.value }}}
                        <# } #>
                    </span>
                </div>
                <div class="dd-featured-card-reveal">
                    <div class="dd-featured-card-reveal-inner">
                        <div class="dd-featured-card-desc">{{{ settings.description }}}</div>
                        <# if ( hasButton ) { #>
                            <a href="{{ buttonUrl }}" class="dd-featured-card-button">{{ settings.button_text }}</a>
                        <# } #>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}