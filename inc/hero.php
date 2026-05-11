<?php
/**
 * Improved Custom Elementor Hero Widget
 * Add this code to your theme's functions.php file
 */

// Check if Elementor is active
if (did_action('elementor/loaded')) {
    
    // Register the widget
    add_action('elementor/widgets/register', function($widgets_manager) {
        
        class Improved_Hero_Section_Widget extends \Elementor\Widget_Base {

            public function get_name() {
                return 'improved_hero_section';
            }

            public function get_title() {
                return 'Awesome Hero Section';
            }

            public function get_icon() {
                return 'eicon-header';
            }

            public function get_categories() {
                return ['general', 'basic'];
            }

            public function get_keywords() {
                return ['hero', 'header', 'banner', 'hero section', 'cta'];
            }

            protected function register_controls() {

                // ==================== CONTENT TAB ====================
                
                // Hero Style Selection
                $this->start_controls_section(
                    'hero_style_section',
                    [
                        'label' => esc_html__('Hero Style', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    ]
                );

                $this->add_control(
                    'hero_style',
                    [
                        'label' => esc_html__('Select Style', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'style1',
                        'options' => [
                            'style1' => esc_html__('Style 1 - Centered Hero', 'hero-widget'),
                            'style2' => esc_html__('Style 2 - Split with Video Button', 'hero-widget'),
                            'style3' => esc_html__('Style 3 - Header with Features', 'hero-widget'),
                            'style4' => esc_html__('Style 4 - Centered with Play Button', 'hero-widget'),
                            'style5' => esc_html__('Style 5 - Split with Form', 'hero-widget'),
                            'style6' => esc_html__('Style 6 - Simple with Stats', 'hero-widget'),
                            'style7' => esc_html__('Style 7 - Image Right', 'hero-widget'),
                            'style8' => esc_html__('Style 8 - Image Left', 'hero-widget'),
                            'style9' => esc_html__('Style 9 - Minimal', 'hero-widget'),
                        ],
                    ]
                );

                $this->end_controls_section();

                // ==================== GLOBAL CONTENT SECTION ====================
                $this->start_controls_section(
                    'global_content_section',
                    [
                        'label' => esc_html__('Content', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    ]
                );

                $this->add_control(
                    'title',
                    [
                        'label' => esc_html__('Title', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXTAREA,
                        'default' => esc_html__('Transform Your Space Into A Sanctuary', 'hero-widget'),
                        'dynamic' => [
                            'active' => true,
                        ],
                    ]
                );

                $this->add_control(
                    'title_color_custom',
                    [
                        'label' => esc_html__('Title Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-hero-title' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'subtitle',
                    [
                        'label' => esc_html__('Subtitle/Description', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXTAREA,
                        'default' => esc_html__('Discover curated furniture and decor that brings comfort, style, and personality to every corner of your home.', 'hero-widget'),
                        'dynamic' => [
                            'active' => true,
                        ],
                    ]
                );

                $this->add_control(
                    'subtitle_color_custom',
                    [
                        'label' => esc_html__('Subtitle Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-hero-subtitle' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->end_controls_section();

                // ==================== BUTTON STYLES (Global) ====================
                $this->start_controls_section(
                    'button_style_section',
                    [
                        'label' => esc_html__('Button Styles', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    ]
                );

                // Primary Button Styles
                $this->add_control(
                    'primary_button_heading',
                    [
                        'label' => esc_html__('Primary Button', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::HEADING,
                        'separator' => 'before',
                    ]
                );

                $this->add_control(
                    'primary_bg_color',
                    [
                        'label' => esc_html__('Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0d6efd',
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'primary_text_color',
                    [
                        'label' => esc_html__('Text Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#ffffff',
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'primary_border_color',
                    [
                        'label' => esc_html__('Border Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary' => 'border-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'primary_border_width',
                    [
                        'label' => esc_html__('Border Width', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                        ],
                    ]
                );

                $this->add_control(
                    'primary_hover_bg_color',
                    [
                        'label' => esc_html__('Hover Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary:hover' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'primary_hover_text_color',
                    [
                        'label' => esc_html__('Hover Text Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary:hover' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'primary_hover_border_color',
                    [
                        'label' => esc_html__('Hover Border Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-primary:hover' => 'border-color: {{VALUE}};',
                        ],
                    ]
                );

                // Secondary Button Styles
                $this->add_control(
                    'secondary_button_heading',
                    [
                        'label' => esc_html__('Secondary Button', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::HEADING,
                        'separator' => 'before',
                    ]
                );

                $this->add_control(
                    'secondary_bg_color',
                    [
                        'label' => esc_html__('Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'secondary_text_color',
                    [
                        'label' => esc_html__('Text Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0d6efd',
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'secondary_border_color',
                    [
                        'label' => esc_html__('Border Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0d6efd',
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary' => 'border-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'secondary_border_width',
                    [
                        'label' => esc_html__('Border Width', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary' => 'border-width: {{SIZE}}{{UNIT}}; border-style: solid;',
                        ],
                    ]
                );

                $this->add_control(
                    'secondary_hover_bg_color',
                    [
                        'label' => esc_html__('Hover Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary:hover' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'secondary_hover_text_color',
                    [
                        'label' => esc_html__('Hover Text Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary:hover' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'secondary_hover_border_color',
                    [
                        'label' => esc_html__('Hover Border Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                            '{{WRAPPER}} .improved-btn-secondary:hover' => 'border-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 1 SPECIFIC ====================
                $this->start_controls_section(
                    'style1_section',
                    [
                        'label' => esc_html__('Style 1 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style1'],
                    ]
                );

                $this->add_control(
                    'style1_background_type',
                    [
                        'label' => esc_html__('Background Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'image',
                        'options' => [
                            'image' => 'Image',
                            'video' => 'Video',
                            'slideshow' => 'Slideshow',
                        ],
                    ]
                );

                $this->add_control(
                    'style1_background_image',
                    [
                        'label' => esc_html__('Background Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                        'condition' => ['style1_background_type' => 'image'],
                    ]
                );

                $this->add_control(
                    'style1_background_images',
                    [
                        'label' => esc_html__('Background Images (Slideshow)', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::GALLERY,
                        'condition' => ['style1_background_type' => 'slideshow'],
                    ]
                );

                $this->add_control(
                    'style1_slideshow_speed',
                    [
                        'label' => esc_html__('Slideshow Speed (ms)', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::NUMBER,
                        'default' => 3000,
                        'condition' => ['style1_background_type' => 'slideshow'],
                    ]
                );

                $this->add_control(
                    'style1_background_video',
                    [
                        'label' => esc_html__('Background Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => esc_html__('https://your-video.mp4', 'hero-widget'),
                        'condition' => ['style1_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style1_video_autoplay',
                    [
                        'label' => esc_html__('Video Autoplay', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style1_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style1_video_loop',
                    [
                        'label' => esc_html__('Video Loop', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style1_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style1_video_muted',
                    [
                        'label' => esc_html__('Video Muted', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style1_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style1_primary_button_text',
                    [
                        'label' => esc_html__('Primary Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get Started',
                    ]
                );

                $this->add_control(
                    'style1_primary_button_link',
                    [
                        'label' => esc_html__('Primary Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style1_secondary_button_text',
                    [
                        'label' => esc_html__('Secondary Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Learn More',
                    ]
                );

                $this->add_control(
                    'style1_secondary_button_link',
                    [
                        'label' => esc_html__('Secondary Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 2 SPECIFIC ====================
                $this->start_controls_section(
                    'style2_section',
                    [
                        'label' => esc_html__('Style 2 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style2'],
                    ]
                );

                $this->add_control(
                    'style2_primary_button_text',
                    [
                        'label' => esc_html__('Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get Started',
                    ]
                );

                $this->add_control(
                    'style2_primary_button_link',
                    [
                        'label' => esc_html__('Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style2_image',
                    [
                        'label' => esc_html__('Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ]
                );

                $this->add_control(
                    'style2_video_url',
                    [
                        'label' => esc_html__('Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => 'https://www.youtube.com/watch?v=...',
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 3 SPECIFIC ====================
                $this->start_controls_section(
                    'style3_section',
                    [
                        'label' => esc_html__('Style 3 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style3'],
                    ]
                );

                $this->add_control(
                    'style3_primary_button_text',
                    [
                        'label' => esc_html__('Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get Started',
                    ]
                );

                $this->add_control(
                    'style3_primary_button_link',
                    [
                        'label' => esc_html__('Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style3_media_type',
                    [
                        'label' => esc_html__('Media Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'image',
                        'options' => [
                            'image' => 'Image',
                            'video' => 'Video',
                        ],
                    ]
                );

                $this->add_control(
                    'style3_image',
                    [
                        'label' => esc_html__('Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                        'condition' => ['style3_media_type' => 'image'],
                    ]
                );

                $this->add_control(
                    'style3_video_url',
                    [
                        'label' => esc_html__('Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'condition' => ['style3_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style3_video_autoplay',
                    [
                        'label' => esc_html__('Video Autoplay', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style3_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style3_video_loop',
                    [
                        'label' => esc_html__('Video Loop', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style3_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style3_video_muted',
                    [
                        'label' => esc_html__('Video Muted', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style3_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style3_video_stretch',
                    [
                        'label' => esc_html__('Stretch Video', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style3_media_type' => 'video'],
                    ]
                );

                // Features Repeater
                $features_repeater = new \Elementor\Repeater();

                $features_repeater->add_control(
                    'feature_icon_type',
                    [
                        'label' => esc_html__('Icon Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'icon',
                        'options' => [
                            'icon' => 'Elementor Icon',
                            'svg' => 'Custom SVG',
                            'image' => 'Image',
                        ],
                    ]
                );

                $features_repeater->add_control(
                    'feature_icon',
                    [
                        'label' => esc_html__('Icon', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::ICONS,
                        'default' => ['value' => 'fas fa-star', 'library' => 'fa-solid'],
                        'condition' => ['feature_icon_type' => 'icon'],
                    ]
                );

                $features_repeater->add_control(
                    'feature_svg',
                    [
                        'label' => esc_html__('Custom SVG', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXTAREA,
                        'condition' => ['feature_icon_type' => 'svg'],
                    ]
                );

                $features_repeater->add_control(
                    'feature_image',
                    [
                        'label' => esc_html__('Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'condition' => ['feature_icon_type' => 'image'],
                    ]
                );

                $features_repeater->add_control(
                    'feature_title',
                    [
                        'label' => esc_html__('Feature Title', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Feature',
                    ]
                );

                $features_repeater->add_control(
                    'feature_description',
                    [
                        'label' => esc_html__('Feature Description', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXTAREA,
                        'default' => 'Feature description goes here',
                    ]
                );

                $this->add_control(
                    'style3_features_list',
                    [
                        'label' => esc_html__('Features', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::REPEATER,
                        'fields' => $features_repeater->get_controls(),
                        'default' => [
                            ['feature_title' => 'Satisfied', 'feature_description' => 'International clients that are satisfied'],
                            ['feature_title' => 'Experience', 'feature_description' => 'Years of expertise in website design'],
                            ['feature_title' => 'Trust', 'feature_description' => 'Users believe our code snippets'],
                            ['feature_title' => 'Strategy', 'feature_description' => 'Great efforts to take Designing Next Level'],
                        ],
                        'title_field' => '{{{ feature_title }}}',
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 4 SPECIFIC ====================
                $this->start_controls_section(
                    'style4_section',
                    [
                        'label' => esc_html__('Style 4 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style4'],
                    ]
                );

                $this->add_control(
                    'style4_background_type',
                    [
                        'label' => esc_html__('Background Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'color',
                        'options' => [
                            'color' => 'Solid Color',
                            'image' => 'Image',
                            'video' => 'Video',
                        ],
                    ]
                );

                $this->add_control(
                    'style4_background_color',
                    [
                        'label' => esc_html__('Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#f8f9fa',
                        'condition' => ['style4_background_type' => 'color'],
                        'selectors' => [
                            '{{WRAPPER}} .improved-style4' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'style4_background_image',
                    [
                        'label' => esc_html__('Background Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'condition' => ['style4_background_type' => 'image'],
                    ]
                );

                $this->add_control(
                    'style4_background_video',
                    [
                        'label' => esc_html__('Background Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'condition' => ['style4_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style4_video_url',
                    [
                        'label' => esc_html__('Play Button Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'placeholder' => 'https://www.youtube.com/watch?v=...',
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 5 SPECIFIC ====================
                $this->start_controls_section(
                    'style5_section',
                    [
                        'label' => esc_html__('Style 5 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style5'],
                    ]
                );

                $this->add_control(
                    'style5_form_title',
                    [
                        'label' => esc_html__('Form Title', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get In Touch',
                    ]
                );

                $this->add_control(
                    'style5_form_shortcode',
                    [
                        'label' => esc_html__('Form Shortcode', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => '[contact-form-7 id="123" title="Contact form 1"]',
                        'description' => esc_html__('Enter your form shortcode (Contact Form 7, Gravity Forms, WPForms, etc.)', 'hero-widget'),
                    ]
                );

                $this->add_control(
                    'style5_form_bg_color',
                    [
                        'label' => esc_html__('Form Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0d6efd',
                        'selectors' => [
                            '{{WRAPPER}} .improved-style5-form-card' => 'background-color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'style5_primary_button_text',
                    [
                        'label' => esc_html__('Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Submit',
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 6 SPECIFIC ====================
                $this->start_controls_section(
                    'style6_section',
                    [
                        'label' => esc_html__('Style 6 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style6'],
                    ]
                );

                $this->add_control(
                    'style6_background_type',
                    [
                        'label' => esc_html__('Background Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'color',
                        'options' => [
                            'color' => 'Solid Color',
                            'image' => 'Image',
                            'video' => 'Video',
                        ],
                    ]
                );

                $this->add_control(
                    'style6_background_color',
                    [
                        'label' => esc_html__('Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#f8f9fa',
                        'condition' => ['style6_background_type' => 'color'],
                    ]
                );

                $this->add_control(
                    'style6_background_image',
                    [
                        'label' => esc_html__('Background Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'condition' => ['style6_background_type' => 'image'],
                    ]
                );

                $this->add_control(
                    'style6_primary_button_text',
                    [
                        'label' => esc_html__('Primary Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get Started',
                    ]
                );

                $this->add_control(
                    'style6_primary_button_link',
                    [
                        'label' => esc_html__('Primary Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style6_secondary_button_text',
                    [
                        'label' => esc_html__('Secondary Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Learn More',
                    ]
                );

                $this->add_control(
                    'style6_secondary_button_link',
                    [
                        'label' => esc_html__('Secondary Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style6_image',
                    [
                        'label' => esc_html__('Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                    ]
                );

                // Stats Repeater
                $stats_repeater = new \Elementor\Repeater();

                $stats_repeater->add_control(
                    'stat_number',
                    [
                        'label' => esc_html__('Number', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => '50k+',
                    ]
                );

                $stats_repeater->add_control(
                    'stat_label',
                    [
                        'label' => esc_html__('Label', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Happy customers',
                    ]
                );

                $this->add_control(
                    'style6_stats_list',
                    [
                        'label' => esc_html__('Statistics', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::REPEATER,
                        'fields' => $stats_repeater->get_controls(),
                        'default' => [
                            ['stat_number' => '50k+', 'stat_label' => 'Happy customers'],
                            ['stat_number' => '10+', 'stat_label' => 'Years of experience'],
                            ['stat_number' => '20k+', 'stat_label' => 'Users trust us'],
                        ],
                        'title_field' => '{{{ stat_number }}}',
                    ]
                );

                $this->end_controls_section();

                // ==================== STATS STYLES (Style 6) ====================
                $this->start_controls_section(
                    'stats_style_section',
                    [
                        'label' => esc_html__('Statistics Styles', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                        'condition' => ['hero_style' => 'style6'],
                    ]
                );

                $this->add_control(
                    'stats_number_color',
                    [
                        'label' => esc_html__('Numbers Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0d6efd',
                        'selectors' => [
                            '{{WRAPPER}} .stats-container .display-4' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'stats_label_color',
                    [
                        'label' => esc_html__('Labels Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#6c757d',
                        'selectors' => [
                            '{{WRAPPER}} .stats-container p' => 'color: {{VALUE}};',
                        ],
                    ]
                );

                $this->add_control(
                    'stats_number_size',
                    [
                        'label' => esc_html__('Numbers Font Size', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => ['px', 'rem', 'em'],
                        'range' => [
                            'px' => ['min' => 20, 'max' => 100],
                            'rem' => ['min' => 1, 'max' => 6],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .stats-container .display-4' => 'font-size: {{SIZE}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_control(
                    'stats_label_size',
                    [
                        'label' => esc_html__('Labels Font Size', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => ['px', 'rem', 'em'],
                        'selectors' => [
                            '{{WRAPPER}} .stats-container p' => 'font-size: {{SIZE}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_responsive_control(
                    'stats_alignment',
                    [
                        'label' => esc_html__('Alignment', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::CHOOSE,
                        'options' => [
                            'left' => [
                                'title' => esc_html__('Left', 'hero-widget'),
                                'icon' => 'eicon-text-align-left',
                            ],
                            'center' => [
                                'title' => esc_html__('Center', 'hero-widget'),
                                'icon' => 'eicon-text-align-center',
                            ],
                            'right' => [
                                'title' => esc_html__('Right', 'hero-widget'),
                                'icon' => 'eicon-text-align-right',
                            ],
                        ],
                        'selectors' => [
                            '{{WRAPPER}} .stats-container .col-md-4' => 'text-align: {{VALUE}};',
                        ],
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 7 & 8 SPECIFIC ====================
                $this->start_controls_section(
                    'style78_section',
                    [
                        'label' => esc_html__('Style 7/8 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => ['style7', 'style8']],
                    ]
                );

                $this->add_control(
                    'style78_primary_button_text',
                    [
                        'label' => esc_html__('Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get Started',
                    ]
                );

                $this->add_control(
                    'style78_primary_button_link',
                    [
                        'label' => esc_html__('Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style78_media_type',
                    [
                        'label' => esc_html__('Media Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'image',
                        'options' => [
                            'image' => 'Image',
                            'video' => 'Video',
                            'multiple' => 'Multiple Images',
                        ],
                    ]
                );

                $this->add_control(
                    'style78_image',
                    [
                        'label' => esc_html__('Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
                        'condition' => ['style78_media_type' => 'image'],
                    ]
                );

                $this->add_control(
                    'style78_video_url',
                    [
                        'label' => esc_html__('Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'condition' => ['style78_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style78_multiple_images',
                    [
                        'label' => esc_html__('Multiple Images', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::GALLERY,
                        'condition' => ['style78_media_type' => 'multiple'],
                    ]
                );

                $this->add_control(
                    'style78_video_autoplay',
                    [
                        'label' => esc_html__('Video Autoplay', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style78_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style78_video_loop',
                    [
                        'label' => esc_html__('Video Loop', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style78_media_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style78_video_muted',
                    [
                        'label' => esc_html__('Video Muted', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style78_media_type' => 'video'],
                    ]
                );

                $this->end_controls_section();

                // ==================== STYLE 9 SPECIFIC ====================
                $this->start_controls_section(
                    'style9_section',
                    [
                        'label' => esc_html__('Style 9 Settings', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                        'condition' => ['hero_style' => 'style9'],
                    ]
                );

                $this->add_control(
                    'style9_background_type',
                    [
                        'label' => esc_html__('Background Type', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'default' => 'gradient',
                        'options' => [
                            'color' => 'Solid Color',
                            'gradient' => 'Gradient',
                            'image' => 'Image',
                            'video' => 'Video',
                        ],
                    ]
                );

                $this->add_control(
                    'style9_background_color',
                    [
                        'label' => esc_html__('Background Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#667eea',
                        'condition' => ['style9_background_type' => 'color'],
                    ]
                );

                $this->add_control(
                    'style9_gradient_start',
                    [
                        'label' => esc_html__('Gradient Start Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#667eea',
                        'condition' => ['style9_background_type' => 'gradient'],
                    ]
                );

                $this->add_control(
                    'style9_gradient_end',
                    [
                        'label' => esc_html__('Gradient End Color', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#764ba2',
                        'condition' => ['style9_background_type' => 'gradient'],
                    ]
                );

                $this->add_control(
                    'style9_background_image',
                    [
                        'label' => esc_html__('Background Image', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'condition' => ['style9_background_type' => 'image'],
                    ]
                );

                $this->add_control(
                    'style9_background_video',
                    [
                        'label' => esc_html__('Background Video URL', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'condition' => ['style9_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style9_video_autoplay',
                    [
                        'label' => esc_html__('Video Autoplay', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style9_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style9_video_loop',
                    [
                        'label' => esc_html__('Video Loop', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style9_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style9_video_muted',
                    [
                        'label' => esc_html__('Video Muted', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'default' => 'yes',
                        'condition' => ['style9_background_type' => 'video'],
                    ]
                );

                $this->add_control(
                    'style9_primary_button_text',
                    [
                        'label' => esc_html__('Primary Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Get Started',
                    ]
                );

                $this->add_control(
                    'style9_primary_button_link',
                    [
                        'label' => esc_html__('Primary Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->add_control(
                    'style9_secondary_button_text',
                    [
                        'label' => esc_html__('Secondary Button Text', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Learn More',
                    ]
                );

                $this->add_control(
                    'style9_secondary_button_link',
                    [
                        'label' => esc_html__('Secondary Button Link', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::URL,
                        'default' => ['url' => '#'],
                    ]
                );

                $this->end_controls_section();

                // ==================== MARGIN STYLES ====================
                $this->start_controls_section(
                    'margin_style_section',
                    [
                        'label' => esc_html__('Spacing/Margin', 'hero-widget'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    ]
                );

                $this->add_responsive_control(
                    'title_margin',
                    [
                        'label' => esc_html__('Title Margin Bottom', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => ['px', 'em', 'rem'],
                        'selectors' => [
                            '{{WRAPPER}} .improved-hero-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_responsive_control(
                    'subtitle_margin',
                    [
                        'label' => esc_html__('Subtitle Margin Bottom', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'selectors' => [
                            '{{WRAPPER}} .improved-hero-subtitle' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_responsive_control(
                    'stats_margin',
                    [
                        'label' => esc_html__('Stats Section Margin Top', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'condition' => ['hero_style' => ['style3', 'style6']],
                        'selectors' => [
                            '{{WRAPPER}} .stats-container' => 'margin-top: {{SIZE}}{{UNIT}};',
                        ],
                    ]
                );

                $this->add_responsive_control(
                    'section_padding',
                    [
                        'label' => esc_html__('Section Padding', 'hero-widget'),
                        'type' => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => ['px', 'em', '%'],
                        'selectors' => [
                            '{{WRAPPER}} .improved-hero-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                    ]
                );

                $this->end_controls_section();
            }

            protected function render() {
                $settings = $this->get_settings_for_display();
                $style = $settings['hero_style'];
                
                $this->render_global_css();
                
                switch ($style) {
                    case 'style1': $this->render_style1($settings); break;
                    case 'style2': $this->render_style2($settings); break;
                    case 'style3': $this->render_style3($settings); break;
                    case 'style4': $this->render_style4($settings); break;
                    case 'style5': $this->render_style5($settings); break;
                    case 'style6': $this->render_style6($settings); break;
                    case 'style7': $this->render_style7($settings); break;
                    case 'style8': $this->render_style8($settings); break;
                    case 'style9': $this->render_style9($settings); break;
                    default: $this->render_style1($settings);
                }
            }

            protected function render_global_css() {
                ?>
                <style>
                    .improved-hero-section { position: relative; width: 100%; overflow: hidden; }
                    .improved-hero-title { font-size: 3rem; font-weight: bold; margin-bottom: 1rem; }
                    .improved-hero-subtitle { font-size: 1.25rem; margin-bottom: 2rem; }
                    .improved-btn-primary { display: inline-block; padding: 12px 30px; border-radius: 5px; transition: all 0.3s; text-decoration: none; background: #0d6efd; color: white; border: none; cursor: pointer; border-width: 0; border-style: solid; }
                    .improved-btn-secondary { display: inline-block; padding: 12px 30px; background: transparent; border: 2px solid #0d6efd; border-radius: 5px; transition: all 0.3s; text-decoration: none; color: #0d6efd; cursor: pointer; border-width: 2px; border-style: solid; }
                    .improved-btn-primary:hover, .improved-btn-secondary:hover { transform: translateY(-2px); }
                    .button-group { display: flex; gap: 1rem; flex-wrap: wrap; }
                    
                    /* Slideshow Animation */
                    .hero-slideshow { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; }
                    .hero-slideshow .slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
                    .hero-slideshow .slide.active { opacity: 1; }
                    
                    @media (max-width: 768px) {
                        .improved-hero-title { font-size: 2rem; }
                        .improved-hero-subtitle { font-size: 1rem; }
                        .button-group { flex-direction: column; align-items: center; }
                        .improved-btn-primary, .improved-btn-secondary { width: 100%; text-align: center; }
                    }
                    @keyframes improvedFadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
                    .hero-content-animated { animation: improvedFadeInUp 1s ease-out; }
                </style>
                <?php
            }

            protected function render_style1($settings) {
                $bg_style = '';
                if ($settings['style1_background_type'] == 'image' && !empty($settings['style1_background_image']['url'])) {
                    $bg_style = 'background-image:url(' . esc_url($settings['style1_background_image']['url']) . ');background-size:cover;background-position:center;';
                }
                ?>
                <div class="improved-hero-section improved-style1" style="<?php echo $bg_style; ?> min-height:100vh; display:flex; align-items:center; position:relative;">
                    <?php if ($settings['style1_background_type'] == 'video' && !empty($settings['style1_background_video']['url'])): ?>
                        <video <?php echo $settings['style1_video_autoplay'] == 'yes' ? 'autoplay' : ''; ?> <?php echo $settings['style1_video_loop'] == 'yes' ? 'loop' : ''; ?> <?php echo $settings['style1_video_muted'] == 'yes' ? 'muted' : ''; ?> playsinline style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <source src="<?php echo esc_url($settings['style1_background_video']['url']); ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>
                    
                    <?php if ($settings['style1_background_type'] == 'slideshow' && !empty($settings['style1_background_images'])): ?>
                        <div class="hero-slideshow" id="hero-slideshow-<?php echo $this->get_id(); ?>">
                            <?php foreach ($settings['style1_background_images'] as $index => $image): ?>
                                <div class="slide" data-index="<?php echo $index; ?>" style="background-image:url(<?php echo esc_url($image['url']); ?>);"></div>
                            <?php endforeach; ?>
                        </div>
                        <script>
                            (function() {
                                var slideshow = document.getElementById('hero-slideshow-<?php echo $this->get_id(); ?>');
                                if (slideshow) {
                                    var slides = slideshow.getElementsByClassName('slide');
                                    var currentIndex = 0;
                                    var speed = <?php echo !empty($settings['style1_slideshow_speed']) ? intval($settings['style1_slideshow_speed']) : 3000; ?>;
                                    
                                    function showSlide(index) {
                                        for (var i = 0; i < slides.length; i++) {
                                            slides[i].classList.remove('active');
                                        }
                                        slides[index].classList.add('active');
                                    }
                                    
                                    if (slides.length > 0) {
                                        showSlide(0);
                                        setInterval(function() {
                                            currentIndex = (currentIndex + 1) % slides.length;
                                            showSlide(currentIndex);
                                        }, speed);
                                    }
                                }
                            })();
                        </script>
                    <?php endif; ?>
                    
                    <div class="container" style="position:relative;z-index:2;">
                        <div class="hero-content-animated text-center">
                            <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                            <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                            <div class="button-group justify-content-center">
                                <?php if (!empty($settings['style1_primary_button_text'])): ?>
                                    <a href="<?php echo esc_url($settings['style1_primary_button_link']['url']); ?>" class="improved-btn-primary" <?php echo $settings['style1_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style1_primary_button_text']); ?></a>
                                <?php endif; ?>
                                <?php if (!empty($settings['style1_secondary_button_text'])): ?>
                                    <a href="<?php echo esc_url($settings['style1_secondary_button_link']['url']); ?>" class="improved-btn-secondary" <?php echo $settings['style1_secondary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style1_secondary_button_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }

            protected function render_style2($settings) {
                ?>
                <div class="improved-hero-section improved-style2 py-5" style="min-height:100vh; display:flex; align-items:center;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content-animated">
                                    <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                                    <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                                    <?php if (!empty($settings['style2_primary_button_text'])): ?>
                                        <a href="<?php echo esc_url($settings['style2_primary_button_link']['url']); ?>" class="improved-btn-primary" <?php echo $settings['style2_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style2_primary_button_text']); ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="position-relative">
                                    <?php if (!empty($settings['style2_image']['url'])): ?>
                                        <img src="<?php echo esc_url($settings['style2_image']['url']); ?>" class="img-fluid" alt="Hero">
                                    <?php endif; ?>
                                    <?php if (!empty($settings['style2_video_url']['url'])): ?>
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <a href="<?php echo esc_url($settings['style2_video_url']['url']); ?>" class="video-play-btn" style="display:flex; align-items:center; justify-content:center; width:80px; height:80px; background:white; border-radius:50%;">
                                                <svg width="30" height="30" viewBox="0 0 16 16" fill="currentColor"><path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z"/></svg>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }

            protected function render_style3($settings) {
                ?>
                <div class="improved-hero-section improved-style3 py-5" style="background:#f8f9fa;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content-animated">
                                    <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                                    <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                                    <?php if (!empty($settings['style3_primary_button_text'])): ?>
                                        <a href="<?php echo esc_url($settings['style3_primary_button_link']['url']); ?>" class="improved-btn-primary" <?php echo $settings['style3_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style3_primary_button_text']); ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <?php if ($settings['style3_media_type'] == 'image' && !empty($settings['style3_image']['url'])): ?>
                                    <img src="<?php echo esc_url($settings['style3_image']['url']); ?>" class="img-fluid" alt="Hero">
                                <?php elseif ($settings['style3_media_type'] == 'video' && !empty($settings['style3_video_url']['url'])): ?>
                                    <video <?php echo $settings['style3_video_autoplay'] == 'yes' ? 'autoplay' : ''; ?> <?php echo $settings['style3_video_loop'] == 'yes' ? 'loop' : ''; ?> <?php echo $settings['style3_video_muted'] == 'yes' ? 'muted' : ''; ?> playsinline style="width:100%; <?php echo $settings['style3_video_stretch'] == 'yes' ? 'height:100%; object-fit:cover;' : ''; ?>">
                                        <source src="<?php echo esc_url($settings['style3_video_url']['url']); ?>" type="video/mp4">
                                    </video>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (!empty($settings['style3_features_list'])): ?>
                        <div class="row mt-5 stats-container">
                            <?php foreach ($settings['style3_features_list'] as $feature): ?>
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <div class="mb-3">
                                        <?php if ($feature['feature_icon_type'] == 'icon' && !empty($feature['feature_icon']['value'])): ?>
                                            <i class="<?php echo esc_attr($feature['feature_icon']['value']); ?>" style="font-size: 48px;"></i>
                                        <?php elseif ($feature['feature_icon_type'] == 'svg' && !empty($feature['feature_svg'])): ?>
                                            <?php echo $feature['feature_svg']; ?>
                                        <?php elseif ($feature['feature_icon_type'] == 'image' && !empty($feature['feature_image']['url'])): ?>
                                            <img src="<?php echo esc_url($feature['feature_image']['url']); ?>" style="width:48px; height:48px;" alt="">
                                        <?php endif; ?>
                                    </div>
                                    <h4><?php echo esc_html($feature['feature_title']); ?></h4>
                                    <p><?php echo esc_html($feature['feature_description']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }

            protected function render_style4($settings) {
                $bg_style = '';
                if ($settings['style4_background_type'] == 'image' && !empty($settings['style4_background_image']['url'])) {
                    $bg_style = 'background-image:url(' . esc_url($settings['style4_background_image']['url']) . ');background-size:cover;background-position:center;';
                } elseif ($settings['style4_background_type'] == 'color') {
                    $bg_style = 'background-color:' . esc_attr($settings['style4_background_color']) . ';';
                }
                ?>
                <div class="improved-hero-section improved-style4" style="<?php echo $bg_style; ?> min-height:100vh; display:flex; align-items:center; position:relative;">
                    <?php if ($settings['style4_background_type'] == 'video' && !empty($settings['style4_background_video']['url'])): ?>
                        <video autoplay loop muted playsinline style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <source src="<?php echo esc_url($settings['style4_background_video']['url']); ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>
                    <div class="container" style="position:relative;z-index:2;">
                        <div class="hero-content-animated text-center">
                            <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                            <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                            <?php if (!empty($settings['style4_video_url']['url'])): ?>
                                <a href="<?php echo esc_url($settings['style4_video_url']['url']); ?>" class="video-play-btn" style="display:inline-flex; align-items:center; justify-content:center; width:80px; height:80px; background:#0d6efd; border-radius:50%; color:white;">
                                    <svg width="30" height="30" viewBox="0 0 16 16" fill="currentColor"><path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z"/></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            }

            protected function render_style5($settings) {
                ?>
                <div class="improved-hero-section improved-style5 py-5" style="background:#f8f9fa; min-height:100vh; display:flex; align-items:center;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content-animated">
                                    <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                                    <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="improved-style5-form-card" style="background:#0d6efd; padding:30px; border-radius:10px; color:white;">
                                    <?php if (!empty($settings['style5_form_title'])): ?>
                                        <h3 class="text-center mb-4"><?php echo esc_html($settings['style5_form_title']); ?></h3>
                                    <?php endif; ?>
                                    <?php if (!empty($settings['style5_form_shortcode'])): ?>
                                        <?php echo do_shortcode($settings['style5_form_shortcode']); ?>
                                    <?php else: ?>
                                        <div style="background:#f0f0f0; padding:20px; text-align:center; color:#666; border-radius:5px;">
                                            <p>🎯 Add your form shortcode here</p>
                                            <code style="background:#fff; padding:5px 10px; display:inline-block;">[contact-form-7 id="123"]</code>
                                            <p style="margin-top:10px; font-size:12px;">Supports: Contact Form 7, Gravity Forms, WPForms</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }

            protected function render_style6($settings) {
                $bg_style = '';
                if ($settings['style6_background_type'] == 'image' && !empty($settings['style6_background_image']['url'])) {
                    $bg_style = 'background-image:url(' . esc_url($settings['style6_background_image']['url']) . ');background-size:cover;background-position:center;';
                } elseif ($settings['style6_background_type'] == 'color') {
                    $bg_style = 'background-color:' . esc_attr($settings['style6_background_color']) . ';';
                }
                ?>
                <div class="improved-hero-section improved-style6 py-5" style="<?php echo $bg_style; ?> min-height:100vh; display:flex; align-items:center;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content-animated">
                                    <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                                    <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                                    <div class="button-group">
                                        <?php if (!empty($settings['style6_primary_button_text'])): ?>
                                            <a href="<?php echo esc_url($settings['style6_primary_button_link']['url']); ?>" class="improved-btn-primary" <?php echo $settings['style6_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style6_primary_button_text']); ?></a>
                                        <?php endif; ?>
                                        <?php if (!empty($settings['style6_secondary_button_text'])): ?>
                                            <a href="<?php echo esc_url($settings['style6_secondary_button_link']['url']); ?>" class="improved-btn-secondary" <?php echo $settings['style6_secondary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style6_secondary_button_text']); ?></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <?php if (!empty($settings['style6_image']['url'])): ?>
                                    <img src="<?php echo esc_url($settings['style6_image']['url']); ?>" class="img-fluid" alt="Hero">
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (!empty($settings['style6_stats_list'])): ?>
                        <div class="row mt-5 stats-container">
                            <?php foreach ($settings['style6_stats_list'] as $stat): ?>
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <h2 class="display-4 fw-bold"><?php echo esc_html($stat['stat_number']); ?></h2>
                                    <p><?php echo esc_html($stat['stat_label']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }

            protected function render_style7($settings) {
                ?>
                <div class="improved-hero-section improved-style7 py-5" style="background:#f8f9fa; min-height:100vh; display:flex; align-items:center;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content-animated">
                                    <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                                    <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                                    <?php if (!empty($settings['style78_primary_button_text'])): ?>
                                        <a href="<?php echo esc_url($settings['style78_primary_button_link']['url']); ?>" class="improved-btn-primary" <?php echo $settings['style78_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style78_primary_button_text']); ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <?php $this->render_media_78($settings); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }

            protected function render_style8($settings) {
                ?>
                <div class="improved-hero-section improved-style8 py-5" style="background:#f8f9fa; min-height:100vh; display:flex; align-items:center;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <?php $this->render_media_78($settings); ?>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-content-animated">
                                    <h1 class="improved-hero-title"><?php echo wp_kses_post($settings['title']); ?></h1>
                                    <p class="improved-hero-subtitle"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                                    <?php if (!empty($settings['style78_primary_button_text'])): ?>
                                        <a href="<?php echo esc_url($settings['style78_primary_button_link']['url']); ?>" class="improved-btn-primary" <?php echo $settings['style78_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style78_primary_button_text']); ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }

            protected function render_media_78($settings) {
                if ($settings['style78_media_type'] == 'image' && !empty($settings['style78_image']['url'])) {
                    echo '<img src="' . esc_url($settings['style78_image']['url']) . '" class="img-fluid rounded" alt="Hero">';
                } elseif ($settings['style78_media_type'] == 'video' && !empty($settings['style78_video_url']['url'])) {
                    echo '<video ' . ($settings['style78_video_autoplay'] == 'yes' ? 'autoplay' : '') . ' ' . ($settings['style78_video_loop'] == 'yes' ? 'loop' : '') . ' ' . ($settings['style78_video_muted'] == 'yes' ? 'muted' : '') . ' playsinline style="width:100%; border-radius:10px;">
                        <source src="' . esc_url($settings['style78_video_url']['url']) . '" type="video/mp4">
                    </video>';
                } elseif ($settings['style78_media_type'] == 'multiple' && !empty($settings['style78_multiple_images'])) {
                    echo '<div class="row">';
                    foreach ($settings['style78_multiple_images'] as $image) {
                        echo '<div class="col-6 mb-3"><img src="' . esc_url($image['url']) . '" class="img-fluid rounded" alt=""></div>';
                    }
                    echo '</div>';
                }
            }

            protected function render_style9($settings) {
                $bg_style = '';
                if ($settings['style9_background_type'] == 'color') {
                    $bg_style = 'background-color:' . esc_attr($settings['style9_background_color']) . ';';
                } elseif ($settings['style9_background_type'] == 'gradient') {
                    $bg_style = 'background:linear-gradient(135deg, ' . esc_attr($settings['style9_gradient_start']) . ', ' . esc_attr($settings['style9_gradient_end']) . ');';
                } elseif ($settings['style9_background_type'] == 'image' && !empty($settings['style9_background_image']['url'])) {
                    $bg_style = 'background-image:url(' . esc_url($settings['style9_background_image']['url']) . ');background-size:cover;background-position:center;';
                }
                ?>
                <div class="improved-hero-section improved-style9" style="<?php echo $bg_style; ?> min-height:100vh; display:flex; align-items:center; position:relative;">
                    <?php if ($settings['style9_background_type'] == 'video' && !empty($settings['style9_background_video']['url'])): ?>
                        <video <?php echo $settings['style9_video_autoplay'] == 'yes' ? 'autoplay' : ''; ?> <?php echo $settings['style9_video_loop'] == 'yes' ? 'loop' : ''; ?> <?php echo $settings['style9_video_muted'] == 'yes' ? 'muted' : ''; ?> playsinline style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                            <source src="<?php echo esc_url($settings['style9_background_video']['url']); ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>
                    <div class="container" style="position:relative;z-index:2;">
                        <div class="hero-content-animated text-center">
                            <h1 class="improved-hero-title" style="color:white;"><?php echo wp_kses_post($settings['title']); ?></h1>
                            <p class="improved-hero-subtitle" style="color:rgba(255,255,255,0.9);"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                            <div class="button-group justify-content-center">
                                <?php if (!empty($settings['style9_primary_button_text'])): ?>
                                    <a href="<?php echo esc_url($settings['style9_primary_button_link']['url']); ?>" class="improved-btn-primary" style="background:white; color:#764ba2;" <?php echo $settings['style9_primary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style9_primary_button_text']); ?></a>
                                <?php endif; ?>
                                <?php if (!empty($settings['style9_secondary_button_text'])): ?>
                                    <a href="<?php echo esc_url($settings['style9_secondary_button_link']['url']); ?>" class="improved-btn-secondary" style="border-color:white; color:white;" <?php echo $settings['style9_secondary_button_link']['is_external'] ? 'target="_blank"' : ''; ?>><?php echo esc_html($settings['style9_secondary_button_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }

        $widgets_manager->register(new Improved_Hero_Section_Widget());
    });
    
    // Add compatibility CSS
    add_action('wp_enqueue_scripts', function() {
        wp_add_inline_style('elementor-frontend', '
            .improved-hero-section .container { max-width: 1140px; margin: 0 auto; padding: 0 15px; width: 100%; }
            .improved-hero-section .row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
            .improved-hero-section .col-lg-6, .improved-hero-section .col-md-6, .improved-hero-section .col-lg-7,
            .improved-hero-section .col-sm-4, .improved-hero-section .col-sm-6, .improved-hero-section .col-md-3,
            .improved-hero-section .col-md-4 { position: relative; padding: 0 15px; width: 100%; }
            @media (min-width: 768px) { .improved-hero-section .col-sm-4 { flex: 0 0 33.333%; max-width: 33.333%; } }
            @media (min-width: 768px) { .improved-hero-section .col-sm-6 { flex: 0 0 50%; max-width: 50%; } }
            @media (min-width: 992px) { .improved-hero-section .col-lg-6 { flex: 0 0 50%; max-width: 50%; } }
            @media (min-width: 992px) { .improved-hero-section .col-md-3 { flex: 0 0 25%; max-width: 25%; } }
            @media (min-width: 992px) { .improved-hero-section .col-md-4 { flex: 0 0 33.333%; max-width: 33.333%; } }
            .improved-hero-section .text-center { text-align: center; }
            .improved-hero-section .img-fluid { max-width: 100%; height: auto; }
            .improved-hero-section .position-relative { position: relative; }
            .improved-hero-section .position-absolute { position: absolute; }
            .improved-hero-section .top-50 { top: 50%; }
            .improved-hero-section .start-50 { left: 50%; }
            .improved-hero-section .translate-middle { transform: translate(-50%, -50%); }
            .improved-hero-section .mb-4 { margin-bottom: 1.5rem; }
            .improved-hero-section .mt-5 { margin-top: 3rem; }
            .improved-hero-section .py-5 { padding-top: 3rem; padding-bottom: 3rem; }
            .improved-hero-section .justify-content-center { justify-content: center; }
        ');
    });
}

?>