<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Text_Shadow;

class MLB_Widget extends Widget_Base {

    public function get_name()  { return 'mlb_modal_button'; }
    public function get_title() { return esc_html__( 'Modal Launch Button', 'modal-launch-button' ); }
    public function get_icon()  { return 'eicon-button'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords() { return [ 'modal', 'button', 'popup', 'lightbox' ]; }

    protected function register_controls() {

        /* ─────────────────────────────────────────
           SECTION: Button Content
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_button_content', [
            'label' => esc_html__( 'Button', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'button_text', [
            'label'       => esc_html__( 'Button Text', 'modal-launch-button' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => esc_html__( 'Open Modal', 'modal-launch-button' ),
            'placeholder' => esc_html__( 'Click Me', 'modal-launch-button' ),
            'dynamic'     => [ 'active' => true ],
        ]);

        $this->add_control( 'button_icon', [
            'label' => esc_html__( 'Icon', 'modal-launch-button' ),
            'type'  => Controls_Manager::ICONS,
        ]);

        $this->add_control( 'icon_position', [
            'label'   => esc_html__( 'Icon Position', 'modal-launch-button' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'before',
            'options' => [
                'before' => esc_html__( 'Before Text', 'modal-launch-button' ),
                'after'  => esc_html__( 'After Text', 'modal-launch-button' ),
            ],
            'condition' => [ 'button_icon[value]!' => '' ],
        ]);

        $this->add_responsive_control( 'button_align', [
            'label'     => esc_html__( 'Alignment', 'modal-launch-button' ),
            'type'      => Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => esc_html__( 'Left', 'modal-launch-button' ),   'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => esc_html__( 'Center', 'modal-launch-button' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => esc_html__( 'Right', 'modal-launch-button' ),  'icon' => 'eicon-text-align-right' ],
            ],
            'default'   => 'center',
            'selectors' => [ '{{WRAPPER}} .mlb-button-wrap' => 'text-align: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Modal Content
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_modal_content', [
            'label' => esc_html__( 'Modal Content', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'modal_image', [
            'label'   => esc_html__( 'Banner Image', 'modal-launch-button' ),
            'type'    => Controls_Manager::MEDIA,
            'default' => [ 'url' => 'https://via.placeholder.com/800x300' ],
            'dynamic' => [ 'active' => true ],
        ]);

        $this->add_control( 'modal_heading', [
            'label'       => esc_html__( 'Heading', 'modal-launch-button' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => esc_html__( 'Welcome to Our Modal', 'modal-launch-button' ),
            'label_block' => true,
            'dynamic'     => [ 'active' => true ],
        ]);

        $this->add_control( 'modal_paragraph', [
            'label'   => esc_html__( 'Paragraph', 'modal-launch-button' ),
            'type'    => Controls_Manager::WYSIWYG,
            'default' => esc_html__( 'This is a beautiful modal popup. You can customize this text, the heading above, and the banner image to match your brand perfectly.', 'modal-launch-button' ),
            'dynamic' => [ 'active' => true ],
        ]);

        $this->add_control( 'heading_tag', [
            'label'   => esc_html__( 'Heading HTML Tag', 'modal-launch-button' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'h2',
            'options' => [
                'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3',
                'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6',
            ],
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Button Style
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_button_style', [
            'label' => esc_html__( 'Button Style', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'button_typography',
            'selector' => '{{WRAPPER}} .mlb-button',
        ]);

        $this->start_controls_tabs( 'tabs_button_style' );

        /* Normal */
        $this->start_controls_tab( 'tab_button_normal', [
            'label' => esc_html__( 'Normal', 'modal-launch-button' ),
        ]);

        $this->add_control( 'button_text_color', [
            'label'     => esc_html__( 'Text Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .mlb-button' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
        ]);

        $this->add_control( 'button_bg_color', [
            'label'     => esc_html__( 'Background Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#C7A24D',
            'selectors' => [ '{{WRAPPER}} .mlb-button' => 'background-color: {{VALUE}};' ],
        ]);

        $this->end_controls_tab();

        /* Hover */
        $this->start_controls_tab( 'tab_button_hover', [
            'label' => esc_html__( 'Hover', 'modal-launch-button' ),
        ]);

        $this->add_control( 'button_text_color_hover', [
            'label'     => esc_html__( 'Text Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .mlb-button:hover' => 'color: {{VALUE}}; fill: {{VALUE}};' ],
        ]);

        $this->add_control( 'button_bg_color_hover', [
            'label'     => esc_html__( 'Background Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#a5862f',
            'selectors' => [ '{{WRAPPER}} .mlb-button:hover' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'button_hover_animation', [
            'label' => esc_html__( 'Hover Animation', 'modal-launch-button' ),
            'type'  => Controls_Manager::HOVER_ANIMATION,
        ]);

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control( 'button_padding', [
            'label'      => esc_html__( 'Padding', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'default'    => [ 'top' => '14', 'right' => '32', 'bottom' => '14', 'left' => '32', 'unit' => 'px', 'isLinked' => false ],
            'selectors'  => [ '{{WRAPPER}} .mlb-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'separator'  => 'before',
        ]);

        $this->add_control( 'button_border_radius', [
            'label'      => esc_html__( 'Border Radius', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'default'    => [ 'top' => '6', 'right' => '6', 'bottom' => '6', 'left' => '6', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '{{WRAPPER}} .mlb-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_group_control( Group_Control_Border::get_type(), [
            'name'     => 'button_border',
            'selector' => '{{WRAPPER}} .mlb-button',
        ]);

        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [
            'name'     => 'button_box_shadow',
            'selector' => '{{WRAPPER}} .mlb-button',
        ]);

        $this->add_group_control( Group_Control_Text_Shadow::get_type(), [
            'name'     => 'button_text_shadow',
            'selector' => '{{WRAPPER}} .mlb-button',
        ]);

        $this->add_responsive_control( 'button_width', [
            'label'      => esc_html__( 'Button Width', 'modal-launch-button' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'vw' ],
            'range'      => [ 'px' => [ 'min' => 80, 'max' => 600 ] ],
            'selectors'  => [ '{{WRAPPER}} .mlb-button' => 'width: {{SIZE}}{{UNIT}};' ],
            'separator'  => 'before',
        ]);

        $this->add_responsive_control( 'icon_size', [
            'label'      => esc_html__( 'Icon Size', 'modal-launch-button' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'em' ],
            'range'      => [ 'px' => [ 'min' => 6, 'max' => 60 ] ],
            'selectors'  => [ '{{WRAPPER}} .mlb-button .mlb-btn-icon' => 'font-size: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_responsive_control( 'icon_gap', [
            'label'      => esc_html__( 'Icon Gap', 'modal-launch-button' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
            'default'    => [ 'size' => 8, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .mlb-button' => 'gap: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Modal Style
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_modal_style', [
            'label' => esc_html__( 'Modal Style', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'modal_bg_color', [
            'label'     => esc_html__( 'Modal Background', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-inner' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'overlay_color', [
            'label'     => esc_html__( 'Overlay Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.7)',
            'selectors' => [ '#mlb-modal-{{ID}}' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'modal_border_radius', [
            'label'      => esc_html__( 'Modal Border Radius', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'default'    => [ 'top' => '12', 'right' => '12', 'bottom' => '12', 'left' => '12', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-inner' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_control( 'modal_padding', [
            'label'      => esc_html__( 'Content Padding', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'default'    => [ 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'unit' => 'px', 'isLinked' => true ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_responsive_control( 'modal_max_width', [
            'label'      => esc_html__( 'Modal Max Width', 'modal-launch-button' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%', 'vw' ],
            'range'      => [ 'px' => [ 'min' => 300, 'max' => 1200 ] ],
            'default'    => [ 'size' => 680, 'unit' => 'px' ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-inner' => 'max-width: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [
            'name'     => 'modal_box_shadow',
            'selector' => '#mlb-modal-{{ID}} .mlb-modal-inner',
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Modal Image Style
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_image_style', [
            'label' => esc_html__( 'Banner Image', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control( 'image_height', [
            'label'      => esc_html__( 'Image Height', 'modal-launch-button' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'range'      => [ 'px' => [ 'min' => 60, 'max' => 500 ] ],
            'default'    => [ 'size' => 220, 'unit' => 'px' ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-image img' => 'height: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_control( 'image_fit', [
            'label'     => esc_html__( 'Image Fit', 'modal-launch-button' ),
            'type'      => Controls_Manager::SELECT,
            'default'   => 'cover',
            'options'   => [
                'cover'   => 'Cover',
                'contain' => 'Contain',
                'fill'    => 'Fill',
                'none'    => 'None',
            ],
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-image img' => 'object-fit: {{VALUE}};' ],
        ]);

        $this->add_control( 'image_border_radius', [
            'label'      => esc_html__( 'Image Border Radius', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%' ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Modal Heading Style
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_heading_style', [
            'label' => esc_html__( 'Modal Heading', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'heading_typography',
            'selector' => '#mlb-modal-{{ID}} .mlb-modal-heading',
        ]);

        $this->add_control( 'heading_color', [
            'label'     => esc_html__( 'Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1a1a1a',
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-heading' => 'color: {{VALUE}};' ],
        ]);

        $this->add_responsive_control( 'heading_margin', [
            'label'      => esc_html__( 'Margin', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em' ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_control( 'heading_align', [
            'label'     => esc_html__( 'Alignment', 'modal-launch-button' ),
            'type'      => Controls_Manager::CHOOSE,
            'options'   => [
                'left'   => [ 'title' => esc_html__( 'Left', 'modal-launch-button' ),   'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => esc_html__( 'Center', 'modal-launch-button' ), 'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => esc_html__( 'Right', 'modal-launch-button' ),  'icon' => 'eicon-text-align-right' ],
            ],
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-heading' => 'text-align: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Modal Paragraph Style
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_paragraph_style', [
            'label' => esc_html__( 'Modal Paragraph', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'paragraph_typography',
            'selector' => '#mlb-modal-{{ID}} .mlb-modal-paragraph',
        ]);

        $this->add_control( 'paragraph_color', [
            'label'     => esc_html__( 'Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#555555',
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-paragraph' => 'color: {{VALUE}};' ],
        ]);

        $this->add_responsive_control( 'paragraph_margin', [
            'label'      => esc_html__( 'Margin', 'modal-launch-button' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em' ],
            'selectors'  => [ '#mlb-modal-{{ID}} .mlb-modal-paragraph' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_control( 'paragraph_align', [
            'label'     => esc_html__( 'Alignment', 'modal-launch-button' ),
            'type'      => Controls_Manager::CHOOSE,
            'options'   => [
                'left'    => [ 'title' => esc_html__( 'Left', 'modal-launch-button' ),    'icon' => 'eicon-text-align-left' ],
                'center'  => [ 'title' => esc_html__( 'Center', 'modal-launch-button' ),  'icon' => 'eicon-text-align-center' ],
                'right'   => [ 'title' => esc_html__( 'Right', 'modal-launch-button' ),   'icon' => 'eicon-text-align-right' ],
                'justify' => [ 'title' => esc_html__( 'Justify', 'modal-launch-button' ), 'icon' => 'eicon-text-align-justify' ],
            ],
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-paragraph' => 'text-align: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        /* ─────────────────────────────────────────
           SECTION: Close Button Style
        ───────────────────────────────────────── */
        $this->start_controls_section( 'section_close_style', [
            'label' => esc_html__( 'Close Button', 'modal-launch-button' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'close_color', [
            'label'     => esc_html__( 'Icon Color', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#666666',
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-close' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control( 'close_bg', [
            'label'     => esc_html__( 'Background', 'modal-launch-button' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#f0f0f0',
            'selectors' => [ '#mlb-modal-{{ID}} .mlb-modal-close' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'close_size', [
            'label'      => esc_html__( 'Size', 'modal-launch-button' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 24, 'max' => 60 ] ],
            'default'    => [ 'size' => 36, 'unit' => 'px' ],
            'selectors'  => [
                '#mlb-modal-{{ID}} .mlb-modal-close' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: calc({{SIZE}}{{UNIT}} * 0.5);',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings  = $this->get_settings_for_display();
        $widget_id = $this->get_id();

        $btn_classes  = 'mlb-button elementor-button';
        if ( ! empty( $settings['button_hover_animation'] ) ) {
            $btn_classes .= ' elementor-animation-' . $settings['button_hover_animation'];
        }

        $image_url = ! empty( $settings['modal_image']['url'] ) ? esc_url( $settings['modal_image']['url'] ) : '';
        $image_alt = ! empty( $settings['modal_image']['alt'] ) ? esc_attr( $settings['modal_image']['alt'] ) : esc_attr( $settings['modal_heading'] );
        $tag       = ! empty( $settings['heading_tag'] ) ? $settings['heading_tag'] : 'h2';
        ?>

        <div class="mlb-button-wrap">
            <button class="<?php echo esc_attr( $btn_classes ); ?>"
                    data-modal-id="mlb-modal-<?php echo esc_attr( $widget_id ); ?>"
                    aria-haspopup="dialog"
                    aria-expanded="false">
                <?php if ( ! empty( $settings['button_icon']['value'] ) && $settings['icon_position'] === 'before' ) : ?>
                    <span class="mlb-btn-icon mlb-btn-icon--before">
                        <?php \Elementor\Icons_Manager::render_icon( $settings['button_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                <?php endif; ?>
                <span class="mlb-btn-text"><?php echo esc_html( $settings['button_text'] ); ?></span>
                <?php if ( ! empty( $settings['button_icon']['value'] ) && $settings['icon_position'] === 'after' ) : ?>
                    <span class="mlb-btn-icon mlb-btn-icon--after">
                        <?php \Elementor\Icons_Manager::render_icon( $settings['button_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                    </span>
                <?php endif; ?>
            </button>
        </div>

        <!-- Modal -->
        <div id="mlb-modal-<?php echo esc_attr( $widget_id ); ?>"
             class="mlb-modal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="mlb-heading-<?php echo esc_attr( $widget_id ); ?>"
             aria-hidden="true">
            <div class="mlb-modal-inner">
                <!-- Close Button -->
                <button class="mlb-modal-close" aria-label="<?php esc_attr_e( 'Close modal', 'modal-launch-button' ); ?>">
                    <span aria-hidden="true">&times;</span>
                </button>

                <!-- Banner Image -->
                <?php if ( $image_url ) : ?>
                <div class="mlb-modal-image">
                    <img src="<?php echo $image_url; ?>" alt="<?php echo $image_alt; ?>" loading="lazy">
                </div>
                <?php endif; ?>

                <!-- Body -->
                <div class="mlb-modal-body">
                    <?php if ( ! empty( $settings['modal_heading'] ) ) : ?>
                    <<?php echo esc_html( $tag ); ?>
                        id="mlb-heading-<?php echo esc_attr( $widget_id ); ?>"
                        class="mlb-modal-heading">
                        <?php echo esc_html( $settings['modal_heading'] ); ?>
                    </<?php echo esc_html( $tag ); ?>>
                    <?php endif; ?>

                    <?php if ( ! empty( $settings['modal_paragraph'] ) ) : ?>
                    <div class="mlb-modal-paragraph">
                        <?php echo wp_kses_post( $settings['modal_paragraph'] ); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
