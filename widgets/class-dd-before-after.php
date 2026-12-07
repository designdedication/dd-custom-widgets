<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;
use Elementor\Utils;

class DD_Before_After extends Widget_Base {

    public function get_name() { return 'dd_before_after'; }
    public function get_title() { return esc_html__( 'Before After Image', 'dd-custom-widgets' ); }
    public function get_icon() { return 'eicon-image-before-after'; }
    public function get_categories() { return [ 'dd-widgets', 'general' ]; }
    public function get_script_depends() { return [ 'dd-before-after-script' ]; }
    public function get_style_depends() { return [ 'dd-before-after-style' ]; }

    protected function register_controls() {
        $this->start_controls_section(
            'section_images',
            [
                'label' => esc_html__( 'Images', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'before_image',
            [
                'label' => esc_html__( 'Before Image', 'dd-custom-widgets' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [ 'url' => Utils::get_placeholder_image_src() ],
            ]
        );

        $this->add_control(
            'after_image',
            [
                'label' => esc_html__( 'After Image', 'dd-custom-widgets' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [ 'url' => Utils::get_placeholder_image_src() ],
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'image_size',
                'default' => 'large',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'orientation',
            [
                'label' => esc_html__( 'Orientation', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => [
                    'horizontal' => esc_html__( 'Horizontal', 'dd-custom-widgets' ),
                    'vertical' => esc_html__( 'Vertical', 'dd-custom-widgets' ),
                ],
            ]
        );

        $this->add_control(
            'initial_offset',
            [
                'label' => esc_html__( 'Initial Slider Position (%)', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ '%' ],
                'range' => [ '%' => [ 'min' => 0, 'max' => 100 ] ],
                'default' => [ 'unit' => '%', 'size' => 50 ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_labels',
            [
                'label' => esc_html__( 'Labels', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_labels',
            [
                'label' => esc_html__( 'Show Labels', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'dd-custom-widgets' ),
                'label_off' => esc_html__( 'Hide', 'dd-custom-widgets' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'before_label',
            [
                'label' => esc_html__( 'Before Label Text', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Before', 'dd-custom-widgets' ),
                'condition' => [ 'show_labels' => 'yes' ],
            ]
        );

        $this->add_control(
            'after_label',
            [
                'label' => esc_html__( 'After Label Text', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'After', 'dd-custom-widgets' ),
                'condition' => [ 'show_labels' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_handle_content',
            [
                'label' => esc_html__( 'Slider Handle', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'handle_icon',
            [
                'label' => esc_html__( 'Handle Icon', 'dd-custom-widgets' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrows-alt-h',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_general',
            [
                'label' => esc_html__( 'Container Style', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'height',
            [
                'label' => esc_html__( 'Height', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh', 'em' ],
                'range' => [
                    'px' => [ 'min' => 100, 'max' => 1000 ],
                    'vh' => [ 'min' => 10, 'max' => 100 ],
                ],
                'default' => [ 'unit' => 'px', 'size' => 450 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-container' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'container_border',
                'selector' => '{{WRAPPER}} .dd-ba-container',
            ]
        );

        $this->add_control(
            'container_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'container_box_shadow',
                'selector' => '{{WRAPPER}} .dd-ba-container',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_handle',
            [
                'label' => esc_html__( 'Handle Bar & Trigger', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'handle_line_color',
            [
                'label' => esc_html__( 'Line Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-handle::before' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'handle_line_thickness',
            [
                'label' => esc_html__( 'Line Thickness', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
                'default' => [ 'size' => 2 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-container.dd-ba-horizontal .dd-ba-handle::before' => 'width: {{SIZE}}px; margin-left: calc(-{{SIZE}}px / 2);',
                    '{{WRAPPER}} .dd-ba-container.dd-ba-vertical .dd-ba-handle::before' => 'height: {{SIZE}}px; margin-top: calc(-{{SIZE}}px / 2);',
                ],
            ]
        );

        $this->add_control(
            'handle_button_bg',
            [
                'label' => esc_html__( 'Button Background', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-handle-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'handle_button_color',
            [
                'label' => esc_html__( 'Button Icon/Arrow Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-handle-button' => 'color: {{VALUE}}; fill: {{VALUE}};',
                    '{{WRAPPER}} .dd-ba-handle-button svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'handle_button_size',
            [
                'label' => esc_html__( 'Button Size', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 20, 'max' => 80 ] ],
                'default' => [ 'size' => 40 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-handle-button' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_labels',
            [
                'label' => esc_html__( 'Labels Style', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [ 'show_labels' => 'yes' ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'labels_typography',
                'selector' => '{{WRAPPER}} .dd-ba-label',
            ]
        );

        $this->add_control(
            'labels_color',
            [
                'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'labels_bg',
            [
                'label' => esc_html__( 'Background Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.6)',
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-label' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'labels_padding',
            [
                'label' => esc_html__( 'Padding', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [ 'top' => 6, 'right' => 12, 'bottom' => 6, 'left' => 12, 'isLinked' => false ],
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'labels_border',
                'selector' => '{{WRAPPER}} .dd-ba-label',
            ]
        );

        $this->add_control(
            'labels_radius',
            [
                'label' => esc_html__( 'Border Radius', 'dd-custom-widgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [ 'top' => 4, 'right' => 4, 'bottom' => 4, 'left' => 4, 'isLinked' => true ],
                'selectors' => [
                    '{{WRAPPER}} .dd-ba-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['before_image']['url'] ) || empty( $settings['after_image']['url'] ) ) {
            return;
        }

        $before_img_html = Group_Control_Image_Size::get_attachment_image_html( $settings, 'image_size', 'before_image' );
        $after_img_html = Group_Control_Image_Size::get_attachment_image_html( $settings, 'image_size', 'after_image' );

        $orientation = ! empty( $settings['orientation'] ) ? $settings['orientation'] : 'horizontal';
        $initial_offset = isset( $settings['initial_offset']['size'] ) ? $settings['initial_offset']['size'] : 50;

        $this->add_render_attribute( 'container', 'class', [
            'dd-ba-container',
            'dd-ba-' . esc_attr( $orientation ),
        ] );
        $this->add_render_attribute( 'container', 'data-offset', $initial_offset );
        $this->add_render_attribute( 'container', 'data-orientation', $orientation );
        ?>
        <div <?php $this->print_render_attribute_string( 'container' ); ?>>
            <div class="dd-ba-image dd-ba-before">
                <?php echo $before_img_html; ?>
                <?php if ( 'yes' === $settings['show_labels'] && ! empty( $settings['before_label'] ) ) : ?>
                    <span class="dd-ba-label dd-ba-label-before"><?php echo esc_html( $settings['before_label'] ); ?></span>
                <?php endif; ?>
            </div>

            <div class="dd-ba-image dd-ba-after">
                <?php echo $after_img_html; ?>
                <?php if ( 'yes' === $settings['show_labels'] && ! empty( $settings['after_label'] ) ) : ?>
                    <span class="dd-ba-label dd-ba-label-after"><?php echo esc_html( $settings['after_label'] ); ?></span>
                <?php endif; ?>
            </div>

            <div class="dd-ba-handle">
                <span class="dd-ba-handle-button">
                    <?php if ( ! empty( $settings['handle_icon']['value'] ) ) : ?>
                        <?php Icons_Manager::render_icon( $settings['handle_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    <?php else : ?>
                        <?php if ( 'horizontal' === $orientation ) : ?>
                            <svg class="dd-ba-arrow dd-ba-arrow-left" viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                            <svg class="dd-ba-arrow dd-ba-arrow-right" viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6"/></svg>
                        <?php else : ?>
                            <svg class="dd-ba-arrow dd-ba-arrow-up" viewBox="0 0 24 24"><path d="M7.41 15.41L6 14l6-6 6 6-1.41 1.41L12 10.83z"/></svg>
                            <svg class="dd-ba-arrow dd-ba-arrow-down" viewBox="0 0 24 24"><path d="M7.41 8.59L6 10l6 6 6-6-1.41-1.41L12 13.17z"/></svg>
                        <?php endif; ?>
                    <?php endif; ?>
                </span>
            </div>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        if ( ! settings.before_image.url || ! settings.after_image.url ) {
            return;
        }

        var before_img = {
            id: settings.before_image.id,
            url: settings.before_image.url,
            size: settings.image_size_size,
            dimension: settings.image_size_custom_dimension,
            model: view.getEditModel()
        };
        var before_img_url = elementor.imagesManager.getImageUrl( before_img );

        var after_img = {
            id: settings.after_image.id,
            url: settings.after_image.url,
            size: settings.image_size_size,
            dimension: settings.image_size_custom_dimension,
            model: view.getEditModel()
        };
        var after_img_url = elementor.imagesManager.getImageUrl( after_img );

        var orientation = settings.orientation || 'horizontal';
        var offset = settings.initial_offset.size !== undefined ? settings.initial_offset.size : 50;
        var iconHTML = elementor.helpers.renderIcon( view, settings.handle_icon, { 'aria-hidden': 'true' }, 'i', 'object' );
        #>
        <div class="dd-ba-container dd-ba-{{ orientation }}" data-offset="{{ offset }}" data-orientation="{{ orientation }}">
            <div class="dd-ba-image dd-ba-before">
                <img src="{{ before_img_url }}" alt="Before" />
                <# if ( 'yes' === settings.show_labels && settings.before_label ) { #>
                    <span class="dd-ba-label dd-ba-label-before">{{ settings.before_label }}</span>
                <# } #>
            </div>

            <div class="dd-ba-image dd-ba-after">
                <img src="{{ after_img_url }}" alt="After" />
                <# if ( 'yes' === settings.show_labels && settings.after_label ) { #>
                    <span class="dd-ba-label dd-ba-label-after">{{ settings.after_label }}</span>
                <# } #>
            </div>

            <div class="dd-ba-handle">
                <span class="dd-ba-handle-button">
                    <# if ( iconHTML && iconHTML.value ) { #>
                        {{{ iconHTML.value }}}
                    <# } else { #>
                        <# if ( 'horizontal' === orientation ) { #>
                            <svg class="dd-ba-arrow dd-ba-arrow-left" viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                            <svg class="dd-ba-arrow dd-ba-arrow-right" viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                        <# } else { #>
                            <svg class="dd-ba-arrow dd-ba-arrow-up" viewBox="0 0 24 24"><path d="M7.41 15.41L6 14l6-6 6 6-1.41 1.41L12 10.83z"/></svg>
                            <svg class="dd-ba-arrow dd-ba-arrow-down" viewBox="0 0 24 24"><path d="M7.41 8.59L6 10l6 6 6-6-1.41-1.41L12 13.17z"/></svg>
                        <# } #>
                    <# } #>
                </span>
            </div>
        </div>
        <?php
    }
}