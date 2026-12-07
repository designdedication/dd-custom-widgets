<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Text_Stroke;

class DD_Dual_Style_Headline extends Widget_Base {
    public function get_name() { return 'dd_dual_style_headline'; }
    public function get_title() { return esc_html__( 'Dual-Style Headline', 'dd-custom-widgets' ); }
    public function get_icon() { return 'eicon-animated-headline'; }
    public function get_categories() { return [ 'dd-widgets', 'general' ]; }
    public function get_script_depends() { return [ 'dd-dual-style-headline-script' ]; }
    public function get_style_depends() { return [ 'dd-dual-style-headline-style' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'section_content', [
            'label' => esc_html__( 'Headline Content', 'dd-custom-widgets' ),
        ] );

        $this->add_control( 'headline_text', [
            'label' => esc_html__( 'Text', 'dd-custom-widgets' ),
            'type' => Controls_Manager::TEXTAREA,
            'dynamic' => [ 'active' => true ],
            'default' => esc_html__( 'Elevate your digital experience today', 'dd-custom-widgets' ),
        ] );

        $this->add_control( 'html_tag', [
            'label' => esc_html__( 'HTML Tag', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3',
                'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6',
                'p' => 'p', 'div' => 'div', 'span' => 'span',
            ],
            'default' => 'h2',
        ] );

        $this->add_control( 'highlight_method', [
            'label' => esc_html__( 'Highlight Method', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'end' => esc_html__( 'Count From End', 'dd-custom-widgets' ),
                'words' => esc_html__( 'Specific Words', 'dd-custom-widgets' ),
            ],
            'default' => 'end',
        ] );

        $this->add_control( 'word_count', [
            'label' => esc_html__( 'Word Count', 'dd-custom-widgets' ),
            'type' => Controls_Manager::NUMBER,
            'min' => 1,
            'default' => 1,
            'condition' => [ 'highlight_method' => 'end' ],
        ] );

        $this->add_control( 'target_words', [
            'label' => esc_html__( 'Target Words', 'dd-custom-widgets' ),
            'description' => esc_html__( 'Comma-separated list of words or phrases to highlight.', 'dd-custom-widgets' ),
            'type' => Controls_Manager::TEXT,
            'dynamic' => [ 'active' => true ],
            'default' => 'experience today',
            'condition' => [ 'highlight_method' => 'words' ],
        ] );

        $this->add_control( 'enable_animations', [
            'label' => esc_html__( 'Enable Animations', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
            'separator' => 'before',
        ] );

        $this->add_control( 'animation_style', [
            'label' => esc_html__( 'Animation Style', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'fade' => esc_html__( 'Fade', 'dd-custom-widgets' ),
                'slide-up' => esc_html__( 'Slide Up', 'dd-custom-widgets' ),
                'slide-down' => esc_html__( 'Slide Down', 'dd-custom-widgets' ),
            ],
            'default' => 'slide-up',
            'condition' => [ 'enable_animations' => 'yes' ],
        ] );

        $this->add_control( 'animation_sequence', [
            'label' => esc_html__( 'Animation Sequence', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'entire' => esc_html__( 'Entire Text', 'dd-custom-widgets' ),
                'word' => esc_html__( 'Word by Word', 'dd-custom-widgets' ),
            ],
            'default' => 'word',
            'condition' => [ 'enable_animations' => 'yes' ],
        ] );

        $this->add_control( 'stagger_timing', [
            'label' => esc_html__( 'Stagger Timing (ms)', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 1000, 'step' => 50 ] ],
            'default' => [ 'size' => 100 ],
            'condition' => [
                'enable_animations' => 'yes',
                'animation_sequence' => 'word',
            ],
            'selectors' => [
                '{{WRAPPER}}' => '--dsh-stagger-delay: {{SIZE}}ms;',
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_general', [
            'label' => esc_html__( 'General Layout', 'dd-custom-widgets' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_responsive_control( 'text_align', [
            'label' => esc_html__( 'Alignment', 'dd-custom-widgets' ),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => esc_html__( 'Left', 'dd-custom-widgets' ), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => esc_html__( 'Center', 'dd-custom-widgets' ), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => esc_html__( 'Right', 'dd-custom-widgets' ), 'icon' => 'eicon-text-align-right' ],
                'justify' => [ 'title' => esc_html__( 'Justified', 'dd-custom-widgets' ), 'icon' => 'eicon-text-align-justify' ],
            ],
            'selectors' => [
                '{{WRAPPER}} .dd-dsh-container' => 'text-align: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'text_transform', [
            'label' => esc_html__( 'Text Transform', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SELECT,
            'options' => [
                '' => esc_html__( 'None', 'dd-custom-widgets' ),
                'uppercase' => esc_html__( 'Uppercase', 'dd-custom-widgets' ),
                'lowercase' => esc_html__( 'Lowercase', 'dd-custom-widgets' ),
                'capitalize' => esc_html__( 'Capitalize', 'dd-custom-widgets' ),
            ],
            'selectors' => [
                '{{WRAPPER}} .dd-dsh-container' => 'text-transform: {{VALUE}};',
            ],
        ] );

        $this->add_responsive_control( 'word_spacing', [
            'label' => esc_html__( 'Word Spacing', 'dd-custom-widgets' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'em', 'rem', 'custom' ],
            'selectors' => [
                '{{WRAPPER}} .dd-dsh-container' => 'word-spacing: {{SIZE}}{{UNIT}};',
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_primary', [
            'label' => esc_html__( 'Primary Text', 'dd-custom-widgets' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'primary_color', [
            'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
            'type' => Controls_Manager::COLOR,
            'global' => [ 'default' => Global_Colors::COLOR_PRIMARY ],
            'selectors' => [
                '{{WRAPPER}} .dd-dsh-container' => 'color: {{VALUE}};',
            ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'primary_typography',
            'global' => [ 'default' => Global_Typography::TYPOGRAPHY_PRIMARY ],
            'selector' => '{{WRAPPER}} .dd-dsh-container',
        ] );

        $this->add_group_control( Group_Control_Text_Shadow::get_type(), [
            'name' => 'primary_text_shadow',
            'selector' => '{{WRAPPER}} .dd-dsh-container',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style_accent', [
            'label' => esc_html__( 'Accent Text', 'dd-custom-widgets' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'accent_color', [
            'label' => esc_html__( 'Text Color', 'dd-custom-widgets' ),
            'type' => Controls_Manager::COLOR,
            'global' => [ 'default' => Global_Colors::COLOR_ACCENT ],
            'selectors' => [
                '{{WRAPPER}} .dd-dsh-accent' => 'color: {{VALUE}};',
            ],
        ] );

        $this->add_control( 'accent_hover_color', [
            'label' => esc_html__( 'Hover Color', 'dd-custom-widgets' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .dd-dsh-accent:hover' => 'color: {{VALUE}};',
            ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'accent_typography',
            'global' => [ 'default' => Global_Typography::TYPOGRAPHY_ACCENT ],
            'selector' => '{{WRAPPER}} .dd-dsh-accent',
        ] );

        $this->add_group_control( Group_Control_Text_Stroke::get_type(), [
            'name' => 'accent_text_stroke',
            'selector' => '{{WRAPPER}} .dd-dsh-accent',
        ] );

        $this->add_group_control( Group_Control_Text_Shadow::get_type(), [
            'name' => 'accent_text_shadow',
            'selector' => '{{WRAPPER}} .dd-dsh-accent',
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['headline_text'] ) ) {
            return;
        }

        $tag = esc_html( $settings['html_tag'] );
        $text = $settings['headline_text'];
        $method = $settings['highlight_method'];
        $enable_anim = $settings['enable_animations'] === 'yes';
        $anim_style = $settings['animation_style'];
        $anim_seq = $settings['animation_sequence'];

        $classes = 'dd-dsh-container';
        if ( $enable_anim ) {
            $classes .= ' dd-dsh-anim-' . esc_attr( $anim_style );
            $classes .= $anim_seq === 'entire' ? ' dd-dsh-anim-entire' : ' dd-dsh-anim-word';
        }

        $this->add_render_attribute( 'wrapper', 'class', $classes );

        $words = preg_split( '/(\s+)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE );
        $processed_words = [];

        if ( $method === 'end' ) {
            $count = max( 1, intval( $settings['word_count'] ) );
            $non_space_words = [];
            foreach ( $words as $w ) {
                if ( trim( $w ) !== '' ) { $non_space_words[] = $w; }
            }
            $total_words = count( $non_space_words );
            $highlight_start_idx = max( 0, $total_words - $count );

            $current_word_idx = 0;
            foreach ( $words as $w ) {
                if ( trim( $w ) === '' ) {
                    $processed_words[] = $w;
                    continue;
                }
                $is_highlighted = $current_word_idx >= $highlight_start_idx;
                $processed_words[] = $this->wrap_word( $w, $is_highlighted, $enable_anim, $anim_seq, $current_word_idx );
                $current_word_idx++;
            }
        } else {
            $targets = array_map( 'trim', explode( ',', $settings['target_words'] ) );
            $targets = array_filter( $targets, function( $t ) { return ! empty( $t ); } );

            $highlighted_text = $text;
            if ( ! empty( $targets ) ) {
                foreach ( $targets as $target ) {
                    $escaped_target = preg_quote( $target, '/' );
                    $highlighted_text = preg_replace( '/(' . $escaped_target . ')/i', '##START##$1##END##', $highlighted_text );
                }
            }

            if ( $enable_anim && $anim_seq === 'word' ) {
                $word_idx = 0;
                $parts = preg_split( '/(\s+)/', $highlighted_text, -1, PREG_SPLIT_DELIM_CAPTURE );
                $in_highlight = false;
                $final_html = '';
                foreach ( $parts as $p ) {
                    if ( trim( $p ) === '' ) {
                        $final_html .= $p;
                        continue;
                    }
                    $is_hl = false;
                    $clean_p = $p;
                    if ( strpos( $clean_p, '##START##' ) !== false ) {
                        $in_highlight = true;
                        $clean_p = str_replace( '##START##', '', $clean_p );
                    }
                    if ( $in_highlight ) { $is_hl = true; }
                    if ( strpos( $clean_p, '##END##' ) !== false ) {
                        $clean_p = str_replace( '##END##', '', $clean_p );
                        $in_highlight = false;
                    }
                    $final_html .= $this->wrap_word( $clean_p, $is_hl, true, 'word', $word_idx );
                    $word_idx++;
                }
                echo sprintf( '<%1$s %2$s>%3$s</%1$s>', $tag, $this->get_render_attribute_string( 'wrapper' ), $final_html );
                return;
            } else {
                $highlighted_text = str_replace( '##START##', '<span class="dd-dsh-accent">', $highlighted_text );
                $highlighted_text = str_replace( '##END##', '</span>', $highlighted_text );

                if ( $enable_anim && $anim_seq === 'entire' ) {
                    $highlighted_text = '<span class="dd-dsh-word">' . $highlighted_text . '</span>';
                }

                echo sprintf( '<%1$s %2$s>%3$s</%1$s>', $tag, $this->get_render_attribute_string( 'wrapper' ), wp_kses_post( $highlighted_text ) );
                return;
            }
        }

        $output_html = implode( '', $processed_words );
        echo sprintf( '<%1$s %2$s>%3$s</%1$s>', $tag, $this->get_render_attribute_string( 'wrapper' ), wp_kses_post( $output_html ) );
    }

    private function wrap_word( $word, $is_highlighted, $enable_anim, $anim_seq, $index ) {
        $classes = [];
        if ( $enable_anim && $anim_seq === 'word' ) { $classes[] = 'dd-dsh-word'; }
        if ( $is_highlighted ) { $classes[] = 'dd-dsh-accent'; }

        if ( empty( $classes ) ) { return $word; }

        $class_str = implode( ' ', $classes );
        $style = '';
        if ( $enable_anim && $anim_seq === 'word' ) {
            $style = sprintf( 'style="--dsh-index: %d;"', $index );
        }

        return sprintf( '<span class="%s" %s>%s</span>', esc_attr( $class_str ), $style, esc_html( $word ) );
    }

    protected function content_template() {
        ?>
        <#
        if ( ! settings.headline_text ) {
            return;
        }

        var tag = settings.html_tag;
        var text = settings.headline_text;
        var method = settings.highlight_method;
        var enable_anim = settings.enable_animations === 'yes';
        var anim_style = settings.animation_style;
        var anim_seq = settings.animation_sequence;

        var classes = 'dd-dsh-container';
        if ( enable_anim ) {
            classes += ' dd-dsh-anim-' + anim_style;
            classes += anim_seq === 'entire' ? ' dd-dsh-anim-entire' : ' dd-dsh-anim-word';
        }

        view.addRenderAttribute( 'wrapper', 'class', classes );

        var output_html = '';

        if ( method === 'end' ) {
            var words = text.split(/(\s+)/);
            var count = Math.max( 1, parseInt( settings.word_count ) || 1 );
            var non_space_words = [];
            for ( var i = 0; i < words.length; i++ ) {
                if ( words[i].trim() !== '' ) { non_space_words.push( words[i] ); }
            }
            var total_words = non_space_words.length;
            var highlight_start_idx = Math.max( 0, total_words - count );

            var current_word_idx = 0;
            for ( var i = 0; i < words.length; i++ ) {
                var w = words[i];
                if ( w.trim() === '' ) {
                    output_html += w;
                    continue;
                }
                var is_highlighted = current_word_idx >= highlight_start_idx;

                var spanClasses = [];
                if ( enable_anim && anim_seq === 'word' ) spanClasses.push('dd-dsh-word');
                if ( is_highlighted ) spanClasses.push('dd-dsh-accent');

                if ( spanClasses.length > 0 ) {
                    var style = (enable_anim && anim_seq === 'word') ? 'style="--dsh-index: ' + current_word_idx + ';"' : '';
                    output_html += '<span class="' + spanClasses.join(' ') + '" ' + style + '>' + w + '</span>';
                } else {
                    output_html += w;
                }
                current_word_idx++;
            }
        } else {
            var targets = settings.target_words.split(',');
            var highlighted_text = text;

            for ( var i=0; i<targets.length; i++ ) {
                var target = targets[i].trim();
                if ( target ) {
                    var regex = new RegExp('(' + target.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&') + ')', 'gi');
                    highlighted_text = highlighted_text.replace(regex, '##START##$1##END##');
                }
            }

            if ( enable_anim && anim_seq === 'word' ) {
                var word_idx = 0;
                var parts = highlighted_text.split(/(\s+)/);
                var in_highlight = false;
                for (var j = 0; j < parts.length; j++) {
                    var p = parts[j];
                    if ( p.trim() === '' ) {
                        output_html += p;
                        continue;
                    }

                    var is_hl = false;
                    var clean_p = p;
                    if ( clean_p.indexOf('##START##') !== -1 ) {
                        in_highlight = true;
                        clean_p = clean_p.replace('##START##', '');
                    }
                    if ( in_highlight ) { is_hl = true; }
                    if ( clean_p.indexOf('##END##') !== -1 ) {
                        clean_p = clean_p.replace('##END##', '');
                        in_highlight = false;
                    }

                    var spanClasses = ['dd-dsh-word'];
                    if ( is_hl ) spanClasses.push('dd-dsh-accent');

                    var style = 'style="--dsh-index: ' + word_idx + ';"';
                    output_html += '<span class="' + spanClasses.join(' ') + '" ' + style + '>' + clean_p + '</span>';
                    word_idx++;
                }
            } else {
                highlighted_text = highlighted_text.replace(/##START##/g, '<span class="dd-dsh-accent">');
                highlighted_text = highlighted_text.replace(/##END##/g, '</span>');

                if ( enable_anim && anim_seq === 'entire' ) {
                    text = '<span class="dd-dsh-word">' + highlighted_text + '</span>';
                }
                output_html = highlighted_text;
            }
        }
        #>
        <{{{ tag }}} {{{ view.getRenderAttributeString( 'wrapper' ) }}}>
            {{{ output_html }}}
        </{{{ tag }}}>
        <?php
    }
}