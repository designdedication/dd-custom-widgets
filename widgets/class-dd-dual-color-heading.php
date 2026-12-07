<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Utils;

class DD_Dual_Color_Heading extends Widget_Base {
    public function get_name() { return 'dd_dual_color_heading'; }
    public function get_title() { return esc_html__( 'Dual Color Heading', 'dd-custom-widgets' ); }
    public function get_icon() { return 'eicon-heading'; }
    public function get_categories() { return [ 'dd-widgets', 'general' ]; }
    public function get_style_depends() { return [ 'dd-dual-color-heading-style' ]; }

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
                'type' => Controls_Manager::TEXTAREA,
                'dynamic' => [ 'active' => true ],
                'placeholder' => esc_html__( 'Enter your title', 'dd-custom-widgets' ),
                'default' => esc_html__( 'This {title} is cool.', 'dd-custom-widgets' ),
                'description' => esc_html__( 'Wrap the word(s) in { } to apply the accent color.', 'dd-custom-widgets' ),
            ]
        );

        $this->add_control(
            'header_size',
            [
                'label' => esc_html__( 'HTML Tag', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3',
                    'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6',
                    'div' => 'div', 'span' => 'span', 'p' => 'p',
                ],
                'default' => 'h2',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_heading',
            [
                'label' => esc_html__( 'Heading', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-dual-heading' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'accent_color',
            [
                'label' => esc_html__( 'Accent Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-dual-heading .dd-dual-accent' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .dd-dual-heading',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'accent_typography',
                'label' => esc_html__( 'Accent Typography', 'dd-custom-widgets' ),
                'selector' => '{{WRAPPER}} .dd-dual-heading .dd-dual-accent',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $title = $settings['title'];

        if ( empty( $title ) ) {
            return;
        }

        $tag = Utils::validate_html_tag( $settings['header_size'] );
        $escaped_title = esc_html( $title );
        $parsed_title = preg_replace( '/\{([^}]+)\}/', '<span class="dd-dual-accent">$1</span>', $escaped_title );

        $this->add_render_attribute( 'heading', 'class', 'dd-dual-heading' );

        echo sprintf( '<%1$s %2$s>%3$s</%1$s>', $tag, $this->get_render_attribute_string( 'heading' ), wp_kses_post( $parsed_title ) );
    }

    protected function content_template() {
        ?>
        <#
        var title = settings.title;
        if ( '' !== title ) {
            var tag = elementor.helpers.validateHTMLTag( settings.header_size );
            var escaped_title = _.escape( title );
            var parsed_title = escaped_title.replace( /\{([^}]+)\}/g, '<span class="dd-dual-accent">$1</span>' );

            view.addRenderAttribute( 'heading', 'class', 'dd-dual-heading' );

            print( '<' + tag + ' ' + view.getRenderAttributeString( 'heading' ) + '>' + parsed_title + '</' + tag + '>' );
        }
        #>
        <?php
    }
}