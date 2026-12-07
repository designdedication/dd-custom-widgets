<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;

class DD_Marquee extends Widget_Base {

    public function get_name() { return 'dd_marquee'; }
    public function get_title() { return esc_html__( 'Marquee', 'dd-custom-widgets' ); }
    public function get_icon() { return 'eicon-slider-push'; }
    public function get_categories() { return [ 'dd-widgets', 'general' ]; }
    public function get_style_depends() { return [ 'dd-marquee-style' ]; }
    public function get_script_depends() { return [ 'dd-marquee-script' ]; }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__( 'Items', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'text',
            [
                'label' => esc_html__( 'Text', 'dd-custom-widgets' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Marquee Item', 'dd-custom-widgets' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'icon',
            [
                'label' => esc_html__( 'Icon', 'dd-custom-widgets' ),
                'type' => Controls_Manager::ICONS,
                'default' => [],
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__( 'Link', 'dd-custom-widgets' ),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'dd-custom-widgets' ),
            ]
        );

        $this->add_control(
            'items',
            [
                'label' => esc_html__( 'Items', 'dd-custom-widgets' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'text' => esc_html__( 'Real People.', 'dd-custom-widgets' ) ],
                    [ 'text' => esc_html__( 'Real Support.', 'dd-custom-widgets' ) ],
                    [ 'text' => esc_html__( 'Real Progress.', 'dd-custom-widgets' ) ],
                ],
                'title_field' => '{{{ text }}}',
            ]
        );

        $this->add_control(
            'html_tag',
            [
                'label' => esc_html__( 'Item HTML Tag', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'div' => 'div', 'span' => 'span', 'p' => 'p',
                    'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4',
                ],
                'default' => 'div',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_behavior',
            [
                'label' => esc_html__( 'Marquee Behavior', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'vertical',
            [
                'label' => esc_html__( 'Vertical Orientation', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );

        $this->add_control(
            'reverse',
            [
                'label' => esc_html__( 'Reverse Direction', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => '',
            ]
        );

        $this->add_control(
            'pause_on_hover',
            [
                'label' => esc_html__( 'Pause on Hover', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'speed',
            [
                'label' => esc_html__( 'Speed', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'custom' ],
                'range' => [ 'custom' => [ 'min' => 1, 'max' => 20, 'step' => 1 ] ],
                'default' => [ 'unit' => 'custom', 'size' => 5 ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__( 'Style', 'dd-custom-widgets' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_gap',
            [
                'label' => esc_html__( 'Item Gap', 'dd-custom-widgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
                'default' => [ 'unit' => 'px', 'size' => 32 ],
                'selectors' => [
                    '{{WRAPPER}} .dd-marquee-container' => '--dd-marquee-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-marquee-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'selector' => '{{WRAPPER}} .dd-marquee-text',
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__( 'Icon Color', 'dd-custom-widgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dd-marquee-icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .dd-marquee-icon svg' => 'fill: {{VALUE}};',
                ],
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
                    '{{WRAPPER}} .dd-marquee-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .dd-marquee-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render_track( $items, $tag, $track_num ) {
        foreach ( $items as $index => $item ) {
            $link = $item['link'] ?? [];
            $link_key = 'dd_marquee_link_' . $track_num . '_' . $index;
            $has_link = ! empty( $link['url'] );
            if ( $has_link ) {
                $this->add_link_attributes( $link_key, $link );
            }
            $has_icon = ! empty( $item['icon']['value'] );
            ?>
            <div class="dd-marquee-item" aria-hidden="<?php echo $track_num === 2 ? 'true' : 'false'; ?>">
                <?php if ( $has_icon ) : ?>
                    <span class="dd-marquee-icon">
                        <?php Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                <?php endif; ?>
                <?php if ( $has_link ) : ?>
                    <<?php echo esc_html( $tag ); ?> class="dd-marquee-text">
                        <a <?php $this->print_render_attribute_string( $link_key ); ?>><?php echo esc_html( $item['text'] ); ?></a>
                    </<?php echo esc_html( $tag ); ?>>
                <?php else : ?>
                    <<?php echo esc_html( $tag ); ?> class="dd-marquee-text"><?php echo esc_html( $item['text'] ); ?></<?php echo esc_html( $tag ); ?>>
                <?php endif; ?>
            </div>
            <?php
        }
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $items = $settings['items'];
        $tag = Utils::validate_html_tag( $settings['html_tag'] );
        $is_vertical = $settings['vertical'] === 'yes';
        $is_reverse = $settings['reverse'] === 'yes';
        $is_pause = $settings['pause_on_hover'] === 'yes';
        $speed = $settings['speed']['size'] ?? 5;

        $classes = [ 'dd-marquee-container' ];
        if ( $is_vertical ) { $classes[] = 'dd-marquee-vertical'; }
        if ( $is_reverse ) { $classes[] = 'dd-marquee-reverse'; }
        if ( $is_pause ) { $classes[] = 'dd-marquee-pause-on-hover'; }
        ?>
        <div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-dd-marquee-speed="<?php echo esc_attr( $speed ); ?>">
            <div class="dd-marquee-track-wrapper">
                <div class="dd-marquee-track">
                    <?php $this->render_track( $items, $tag, 1 ); ?>
                </div>
                <div class="dd-marquee-track" aria-hidden="true">
                    <?php $this->render_track( $items, $tag, 2 ); ?>
                </div>
            </div>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var tag = elementor.helpers.validateHTMLTag( settings.html_tag );
        #>
        <div class="dd-marquee-container">
            <div class="dd-marquee-track-wrapper">
                <div class="dd-marquee-track">
                    <# _.each( settings.items, function( item ) { #>
                        <div class="dd-marquee-item">
                            <{{{ tag }}} class="dd-marquee-text">{{{ item.text }}}</{{{ tag }}}>
                        </div>
                    <# } ); #>
                </div>
            </div>
        </div>
        <?php
    }
}