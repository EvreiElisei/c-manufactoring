<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) exit;

// === ОСНОВНИЙ КЛАС ВІДЖЕТА ===
// === MAIN WIDGET CLASS ===

class Psukcssfe_Elementor_Custom_Swiper_Slider extends Widget_Base {


// Назва віджета / Widget name (internal)
    public function get_name() {
        return 'psukcssfe_custom_swiper_slider_template';
    }

 // Заголовок віджета / Widget title (displayed in Elementor)
    public function get_title() {
        return esc_html__( 'Custom Swiper Slider for Elementor', 'psukcssfe-custom-swiper-slider-for-elementor' );
    }

// Іконка в Elementor / Icon in Elementor panel
    public function get_icon() {
        return 'eicon-slider-push';
    }

// Категорія віджета / Widget category
    public function get_categories() {
        return [ 'general' ];
    }

// Підключення залежних скриптів / Dependent scripts (like Swiper)
   public function get_script_depends() {
    // ці хендли ти реєструєш у головному файлі плагіна
    return [ 'psukcssfe-swiper', 'psukcssfe-frontend' ];
}

public function get_style_depends() {
    return [ 'psukcssfe-swiper', 'psukcssfe-slider' ];
}


// === РЕЄСТРАЦІЯ КОНТРОЛІВ ВІДЖЕТА ===
    // === REGISTER WIDGET CONTROLS ===
    protected function register_controls() {


/**
         * --- СЕКЦІЯ СЛАЙДІВ ---
         * --- SLIDES SECTION ---
         */
        $this->start_controls_section(
    'section_slides',
    [
        'label' => esc_html__( 'Slides', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'tab'   => Controls_Manager::TAB_CONTENT,
    ]
);

$psukcssfe_repeater = new Repeater();

// Тип контенту: шаблон або власний текст
        // Content type: Elementor template or custom content
$psukcssfe_repeater->add_control(
    'content_type',
    [
        'label'   => esc_html__('Content Type', 'psukcssfe-custom-swiper-slider-for-elementor'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'template',
        'options' => [
            'template' => esc_html__('Elementor Template', 'psukcssfe-custom-swiper-slider-for-elementor'),
            'editor'   => esc_html__('Custom Editor Content', 'psukcssfe-custom-swiper-slider-for-elementor'),
        ],
    ]
);

// Вибір шаблону / Select Elementor template
$psukcssfe_repeater->add_control(
    'template_id',
    [
        'label'       => esc_html__('Select Template', 'psukcssfe-custom-swiper-slider-for-elementor'),
        'type'        => Controls_Manager::SELECT2,
        'label_block' => true,
        'options'     => $this->psukcssfe_get_elementor_templates(),
        'condition'   => [
            'content_type' => 'template',
        ],
    ]
);


// Власний текстовий контент / Custom WYSIWYG content
$psukcssfe_repeater->add_control(
    'editor_content',
    [
        'label'     => esc_html__('Editor Content', 'psukcssfe-custom-swiper-slider-for-elementor'),
        'type'      => Controls_Manager::WYSIWYG,
        'default'   => '',
        'condition' => [
            'content_type' => 'editor',
        ],
    ]
);


// Додаємо повторюваний список слайдів / Add repeater to the widget
$this->add_control(
    'slides',
    [
        'label'       => esc_html__('Slides', 'psukcssfe-custom-swiper-slider-for-elementor'),
        'type'        => Controls_Manager::REPEATER,
        'fields'      => $psukcssfe_repeater->get_controls(),
        'title_field' => '{{ content_type === "template" ? "Template #" + template_id : "Editor Content" }}',
    ]
);

$this->end_controls_section();


 /**
         * --- НАЛАШТУВАННЯ SWIPER ---
         * --- SWIPER SETTINGS SECTION ---
         */
$this->start_controls_section(
    'swiper_settings',
    [
        'label' => esc_html__( 'Swiper Settings', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'tab' => Controls_Manager::TAB_CONTENT,
    ]
);

// Slides Per View (адаптивний)
$this->add_responsive_control(
    'slides_per_view',
    [
        'label' => esc_html__( 'Slides Per View', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::SELECT,
        'options' => [
            'auto' => esc_html__( 'Auto', 'psukcssfe-custom-swiper-slider-for-elementor' ),
            '1'    => '1',
            '2'    => '2',
            '3'    => '3',
            '4'    => '4',
            '5'    => '5',
            '6'    => '6',
            '7'    => '7',
            '8'    => '8',
            '9'    => '9',
            '10'   => '10',
        ],
        'default'        => '3', // desktop
        'tablet_default' => '2',
        'mobile_default' => '1',
        'frontend_available' => true,
        'description' => esc_html__(
            'If Loop is enabled, make sure you have at least (Slides Per View × Rows) + 1 slides per breakpoint. Example: 3 × 1 = 4 slides. Otherwise navigation/pagination may be hidden.',
            'psukcssfe-custom-swiper-slider-for-elementor'
        ),
    ]
);
// Проміжок між слайдами / Space between slides
$this->add_responsive_control(
    'space_between',
    [
        'label' => esc_html__( 'Space Between Slides', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => [ 'px' ],
        'range' => [
            'px' => [
                'min' => 0,
                'max' => 100,
                'step' => 1,
            ],
        ],
        'default' => [
            'unit' => 'px',
            'size' => 20,
        ],
        'tablet_default' => [
            'unit' => 'px',
            'size' => 15,
        ],
        'mobile_default' => [
            'unit' => 'px',
            'size' => 10,
        ],
        'frontend_available' => true,
    ]
);

// Авто-висота / Auto Height
    $this->add_control(
        'auto_height',
        [
            'label' => esc_html__('Auto Height', 'psukcssfe-custom-swiper-slider-for-elementor'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
            'label_on' => esc_html__( 'Yes', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'label_off' => esc_html__( 'No', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'return_value' => 'yes',
        'condition' => [
            'effect' => [ 'slide', 'fade' ], // показувати тільки при цих ефектах
        ],
            'description' => esc_html__( 'Automatically adjusts slider height to match the active slide. Useful for slides with different heights. Not compatible with grid, cube/flip/coverflow effects, or loop.', 'psukcssfe-custom-swiper-slider-for-elementor' ),

        ]
    );

// Центрувати активний слайд
    $this->add_control(
        'centered_slides',
        [
            'label' => esc_html__('Centered Slides', 'psukcssfe-custom-swiper-slider-for-elementor'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ]
    );

    // Кнопки навігації / Navigation next/prev arrows
$this->add_control(
    'show_nav',
    [
        'label'   => esc_html__( 'Show Next/Prev', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'    => Controls_Manager::SWITCHER,
        'default' => 'yes',
    ]
);

// Показувати пагінацію / Show pagination bullets
$this->add_control(
    'show_pagination',
    [
        'label' => esc_html__( 'Show Pagination', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'default' => 'yes',
    ]
);
// Тип пагінації / Pagination type (bullets, fraction, progressbar)
$this->add_control(
    'pagination_type',
    [
        'label' => esc_html__( 'Pagination Type', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'bullets',
        'options' => [
            'bullets'     => 'Bullets',
            'fraction'    => 'Fraction',
            'progressbar' => 'Progress Bar',
        ],
        'condition' => [
            'show_pagination' => 'yes',
        ],
    ]
);




// Автовідтворення / Autoplay settings
$this->add_control(
    'autoplay',
    [
        'label' => esc_html__( 'Autoplay', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => Controls_Manager::SWITCHER,
        'default' => 'no',
    ]
);

$this->add_control(
    'autoplay_delay',
    [
        'label' => esc_html__( 'Autoplay Delay (ms)', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => Controls_Manager::NUMBER,
        'default' => 3000,
        'condition' => [
            'autoplay' => 'yes',
        ],
    ]
);
// Циклічність / Loop slides
$this->add_control(
    'loop',
    [
        'label' => esc_html__( 'Loop Slides', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => Controls_Manager::SWITCHER,
        'default' => 'yes',
    ]
);
// Візуальний ефект зміни слайдів / Slide effect (fade, cube, etc.)
$this->add_control(
    'effect',
    [
        'label' => esc_html__( 'Effect', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => Controls_Manager::SELECT,
        'options' => [
            'slide' => 'Slide',
            'fade' => 'Fade',
            'cube' => 'Cube',
            'coverflow' => 'Coverflow',
            'flip' => 'Flip',
        ],
        'default' => 'slide',
        'description' => esc_html__( 'Choose the visual transition effect between slides. Some effects like "fade", "cube", and "flip" do not support multiple slides at once — set Slides Per View = 1 for best results.', 'psukcssfe-custom-swiper-slider-for-elementor' ),

    ]
);
// Кількість рядків у слайдері / Number of rows in grid mode
$this->add_responsive_control(
    'rows',
    [
        'label' => esc_html__( 'Rows (Grid Mode)', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'min' => 1,
        'max' => 5,
        'default' => 1,
        'tablet_default' => 1,
        'mobile_default' => 1,
        'frontend_available' => true,
        'description' => esc_html__( 'Number of rows in grid layout. Total slides should be a multiple of (Slides Per View × Rows) for proper rendering. Example: 3 slides per view and 2 rows = minimum 6 slides.', 'psukcssfe-custom-swiper-slider-for-elementor' ),

    ]
);
// Скільки слайдів переходити за раз / Slides per group
$this->add_responsive_control(
    'slides_per_group',
    [
        'label' => esc_html__( 'Slides Per Group', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => Controls_Manager::NUMBER,
        'default' => 1,
        'min' => 1,
        'max' => 10,
         'default' => 1,
        'tablet_default' => 1,
        'mobile_default' => 1,
        'frontend_available' => true,
       'description' => esc_html__( 'How many slides move per swipe. For grid layout, it’s recommended to match (Slides Per View × Rows). Example: 3 × 2 = 6.', 'psukcssfe-custom-swiper-slider-for-elementor' ),

    ]
);




$this->end_controls_section();




/**
         * --- СТИЛІ КНОПОК НАВІГАЦІЇ ---
         * --- STYLES: Navigation Buttons ---
         */
$this->start_controls_section(
    'section_nav_style',
    [
        'label' => esc_html__( 'Navigation Buttons', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'tab'   => Controls_Manager::TAB_STYLE,
        'condition' => [
            'show_nav' => 'yes',
        ],
    ]
);
// Позиція навігації / Navigation position
$this->add_control(
    'navigation_position',
    [
        'label'   => esc_html__('Navigation Position', 'psukcssfe-custom-swiper-slider-for-elementor'),
        'type'    => \Elementor\Controls_Manager::SELECT,
        'default' => 'inside',
        'options' => [
            'inside'  => esc_html__('Inside', 'psukcssfe-custom-swiper-slider-for-elementor'),
            'outside' => esc_html__('Outside', 'psukcssfe-custom-swiper-slider-for-elementor'),
           // 'below'   => esc_html__('Below', 'psukcssfe-custom-swiper-slider-for-elementor'),
        ],
        'condition' => [
            'show_nav' => 'yes',
        ],
    ]
);
 // Тип іконок навігації: іконка чи зображення / Arrow type: icon or image
$this->add_control(
    'arrow_icon_type',
    [
        'label' => esc_html__( 'Arrow Icon Type', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::CHOOSE,
        'options' => [
            'icon' => [
                'title' => 'Icon',
                'icon' => 'eicon-star',
            ],
            'image' => [
                'title' => 'Image',
                'icon' => 'eicon-image',
            ],
        ],
        'default' => 'icon',
        'toggle' => false,
    ]
);

// Іконка "Назад" / Previous icon
$this->add_control(
    'nav_prev_icon',
    [
        'label' => esc_html__( 'Previous Icon', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'fas fa-chevron-left',
            'library' => 'fa-solid',
        ],
        'condition' => [
            'arrow_icon_type' => 'icon',
        ],
    ]
);
// Іконка "Вперед" / Next icon
$this->add_control(
    'nav_next_icon',
    [
        'label' => esc_html__( 'Next Icon', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
            'value' => 'fas fa-chevron-right',
            'library' => 'fa-solid',
        ],
        'condition' => [
            'arrow_icon_type' => 'icon',
        ],
    ]
);

 // Зображення для кнопок якщо вибрано / Arrows as images
$this->add_control(
    'nav_prev_image',
    [
        'label' => esc_html__( 'Previous Arrow Image', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
        'condition' => [
            'arrow_icon_type' => 'image',
        ],
    ]
);

$this->add_control(
    'nav_next_image',
    [
        'label' => esc_html__( 'Next Arrow Image', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::MEDIA,
        'default' => [
            'url' => \Elementor\Utils::get_placeholder_image_src(),
        ],
        'condition' => [
            'arrow_icon_type' => 'image',
        ],
    ]
);


// Колір, фон, розмір, бордер / Color, background, size, border of arrows
$this->add_control(
    'nav_color',
    [
        'label'     => esc_html__( 'Icon Color', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'color: {{VALUE}};',
        ],
    ]
);

// Фон кнопок /  background
$this->add_control(
    'nav_bg',
    [
        'label'     => esc_html__( 'Background', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Розмір іконки / size
$this->add_control(
    'nav_size',
    [
        'label' => esc_html__( 'Icon Size', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'  => Controls_Manager::SLIDER,
        'range' => [
            'px' => [ 'min' => 12, 'max' => 64 ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-button-prev,
             {{WRAPPER}} .swiper-button-next' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
    ]
);

// Border & Shadow групою
$this->add_group_control(
    \Elementor\Group_Control_Border::get_type(),
    [
        'name'     => 'nav_border',
        'selector' => '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next',
    ]
);

$this->add_group_control(
    \Elementor\Group_Control_Box_Shadow::get_type(),
    [
        'name'     => 'nav_shadow',
        'selector' => '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next',
    ]
);

$this->end_controls_section();



/*
|--------------------------------------------------------------------------
|  STYLES: Pagination
|--------------------------------------------------------------------------
*/
$this->start_controls_section(
    'section_pagination_style',
    [
        'label' => esc_html__( 'Pagination: Bullets', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'tab'   => Controls_Manager::TAB_STYLE,
       'condition' => [
            'pagination_type' => 'bullets',
        ],
    ]
);

 /**
         * --- СТИЛІ ПАГІНАЦІЇ ---
         * --- STYLES: Pagination ---
         */
        // Bullets
$this->add_control(
    'pagination_color',
    [
        'label'     => esc_html__( 'Bullet Color', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Колір активного булету
$this->add_control(
    'pagination_active_color',
    [
        'label'     => esc_html__( 'Active Bullet Color', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Розмір булетів
$this->add_control(
    'pagination_size',
    [
        'label'     => esc_html__( 'Bullet Size', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type'      => Controls_Manager::SLIDER,
        'range'     => [
            'px' => [ 'min' => 4, 'max' => 32 ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
        ],
    ]
);

$this->add_responsive_control(
    'pagination_bottom',
    [
        'label' => esc_html__('Pagination Bottom Offset', 'psukcssfe-custom-swiper-slider-for-elementor'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['px', '%'],
        'range' => [
            'px' => ['min' => -100, 'max' => 300],
            '%' => ['min' => -100, 'max' => 100],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}};',
        ],
    ]
);


$this->end_controls_section();



// Fraction
$this->start_controls_section(
    'section_fraction_style',
    [
        'label' => esc_html__( 'Pagination: Fraction', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        'condition' => [
            'pagination_type' => 'fraction', // якщо у тебе є тип пагінації
        ],
    ]
);

$this->add_control(
    'fraction_color',
    [
        'label' => esc_html__( 'Text Color', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-fraction' => 'color: {{VALUE}};',
        ],
    ]
);

$this->add_control(
    'fraction_typography',
    [
        'label' => esc_html__( 'Typography', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Group_Control_Typography::get_type(),
        'selector' => '{{WRAPPER}} .swiper-pagination-fraction',
    ]
);

$this->end_controls_section();

// Progressbar

$this->start_controls_section(
    'section_progressbar_style',
    [
        'label' => esc_html__( 'Pagination: Progress Bar', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        'condition' => [
            'pagination_type' => 'progressbar',
        ],
    ]
);

// Колір фону прогресбару (сірий фон)
$this->add_control(
    'progressbar_bg',
    [
        'label' => esc_html__( 'Track Background', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-progressbar' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Колір активної лінії прогресбару
$this->add_control(
    'progressbar_fill',
    [
        'label' => esc_html__( 'Progress Color', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-progressbar .swiper-pagination-progressbar-fill' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Висота прогресбару
$this->add_control(
    'progressbar_height',
    [
        'label' => esc_html__( 'Bar Height', 'psukcssfe-custom-swiper-slider-for-elementor' ),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'range' => [
            'px' => [
                'min' => 1,
                'max' => 20,
            ],
        ],
        'selectors' => [
            '{{WRAPPER}} .swiper-pagination-progressbar' => 'height: {{SIZE}}{{UNIT}};',
        ],
    ]
);

$this->end_controls_section();


    }


// Метод для отримання всіх шаблонів Elementor
    // Method to retrieve Elementor templates
    private function psukcssfe_get_elementor_templates() {
        $psukcssfe_options = [];

        $psukcssfe_templates = get_posts([
            'post_type' => 'elementor_library',
            'posts_per_page' => -1,
        ]);

        foreach ( $psukcssfe_templates as $psukcssfe_template ) {
            $psukcssfe_options[ $psukcssfe_template->ID ] = $psukcssfe_template->post_title;
        }

        return $psukcssfe_options;
    }




 /**
     * --- РЕНДЕР КОНТЕНТУ ВІДЖЕТА ---
     * --- RENDER WIDGET CONTENT ---
     */
public function render() {
    $settings = $this->get_settings_for_display();

if ( empty( $settings['slides'] ) ) return;

$psukcssfe_slider_id = 'psukcssfe_custom-swiper-slider-' . $this->get_id();
$psukcssfe_navigation_position = $settings['navigation_position'] ?? 'inside';



 // === Swiper SETTINGS === //

$psukcssfe_autoplay = $settings['autoplay'] === 'yes'
    ? [
        'delay' => (int) $settings['autoplay_delay'],
        'disableOnInteraction' => false,
    ]
    : false;

$psukcssfe_loop = $settings['loop'] === 'yes' ? 'true' : 'false';
$psukcssfe_centered = $settings['centered_slides'] === 'yes';
$psukcssfe_auto_height = $settings['auto_height'] === 'yes';

$psukcssfe_space_between = ! empty( $settings['space_between']['size'] ) ? (int) $settings['space_between']['size'] : 0;
$psukcssfe_slides_per_group = (int) ( $settings['slides_per_group'] ?? 1 );
$psukcssfe_slides_per_group_tablet = (int) ( $settings['slides_per_group_tablet'] ?? $psukcssfe_slides_per_group );
$psukcssfe_slides_per_group_mobile = (int) ( $settings['slides_per_group_mobile'] ?? $psukcssfe_slides_per_group_tablet );

$psukcssfe_rows = (int) ( $settings['rows'] ?? 1 );
$psukcssfe_rows_tablet = (int) ( $settings['rows_tablet'] ?? $psukcssfe_rows );
$psukcssfe_rows_mobile = (int) ( $settings['rows_mobile'] ?? $psukcssfe_rows_tablet );

$psukcssfe_space_between = isset( $settings['space_between']['size'] ) ? (int) $settings['space_between']['size'] : 0;
$psukcssfe_space_between_tablet = isset( $settings['space_between_tablet']['size'] ) ? (int) $settings['space_between_tablet']['size'] : $psukcssfe_space_between;
$psukcssfe_space_between_mobile = isset( $settings['space_between_mobile']['size'] ) ? (int) $settings['space_between_mobile']['size'] : $psukcssfe_space_between_tablet;

$psukcssfe_grid_fill = $settings['grid_fill'] ?? 'row';
$psukcssfe_effect = esc_js( $settings['effect'] );

$psukcssfe_pagination = ( $settings['show_pagination'] === 'yes' )
    ? [
        'el'        => "#$psukcssfe_slider_id .swiper-pagination",
        'clickable' => true,
        'type'      => $settings['pagination_type'] ?? 'bullets',
    ]
    : false;

$psukcssfe_navigation = ( $settings['show_nav'] === 'yes' )
    ? [
        'nextEl' => "#$psukcssfe_slider_id .swiper-button-next",
        'prevEl' => "#$psukcssfe_slider_id .swiper-button-prev",
    ]
    : false;


$psukcssfe_slides_pc = isset( $settings['slides_per_view'] ) ? ( $settings['slides_per_view'] === 'auto' ? 'auto' : (int) $settings['slides_per_view'] ) : 1;


$psukcssfe_slides_tablet = isset( $settings['slides_per_view_tablet'] ) ? ( $settings['slides_per_view_tablet'] === 'auto' ? 'auto' : (int) $settings['slides_per_view_tablet'] ) : $psukcssfe_slides_pc;

$psukcssfe_slides_mobile = isset( $settings['slides_per_view_mobile'] ) ? ( $settings['slides_per_view_mobile'] === 'auto' ? 'auto' : (int) $settings['slides_per_view_mobile'] ) : $psukcssfe_slides_tablet;

// === AUTO WIDTH CSS IF NEEDED === //
$psukcssfe_has_auto = (
    $psukcssfe_slides_pc === 'auto' ||
    $psukcssfe_slides_tablet === 'auto' ||
    $psukcssfe_slides_mobile === 'auto'
);






$psukcssfe_wrapper_classes = 'psukcssfe_custom-swiper-slider';
if ( $settings['show_nav'] === 'yes' ) {
    $psukcssfe_wrapper_classes .= ' has-navigation nav-' . $psukcssfe_navigation_position;
}
if ( $psukcssfe_has_auto ) {
    $psukcssfe_wrapper_classes .= ' psukcssfe-auto-width';
}

    // === START HTML OUTPUT === //
   echo '<div id="' . esc_attr($psukcssfe_slider_id) . '" class="' . esc_attr($psukcssfe_wrapper_classes) . '">';


if ( 'yes' === $settings['show_nav'] ) {
    echo '<div class="swiper-button-prev">';

    if ( $settings['arrow_icon_type'] === 'icon' ) {
        echo wp_kses_post( \Elementor\Icons_Manager::render_icon( $settings['nav_prev_icon'], [ 'aria-hidden' => 'true' ] ) );
    } elseif ( ! empty( $settings['nav_prev_image']['id'] ) ) {
        echo wp_get_attachment_image(
            absint( $settings['nav_prev_image']['id'] ),
            'full',
            false,
            [ 'alt' => esc_attr__( 'Prev', 'psukcssfe-custom-swiper-slider-for-elementor' ) ]
        );
    }

    echo '</div>';
}


   echo '<div class="swiper"><div class="swiper-wrapper">';

foreach ( $settings['slides'] as $psukcssfe_slide ) {
    echo '<div class="swiper-slide">';

   if ( $psukcssfe_slide['content_type'] === 'template' && ! empty( $psukcssfe_slide['template_id'] ) ) {
    if ( \Elementor\Plugin::instance()->editor->is_edit_mode() ) {
        // In editor mode, safe because it's for preview only
        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $psukcssfe_slide['template_id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    } else {
        // Safe rendering of admin-created Elementor template content.
        // Escaped via wp_kses with an allowed HTML tag list to prevent XSS.
        echo wp_kses(
            \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $psukcssfe_slide['template_id'] ),
            [
                'div' => [
                    'class' => true,
                    'id'    => true,
                    'style' => true,
                ],
                'span' => [
                    'class' => true,
                    'style' => true,
                ],
                'section' => [
                    'class' => true,
                    'id'    => true,
                    'style' => true,
                ],
                'h1' => [ 'class' => true ],
                'h2' => [ 'class' => true ],
                'h3' => [ 'class' => true ],
                'p'  => [ 'class' => true ],
                'a'  => [ 'href' => true, 'class' => true, 'target' => true, 'rel' => true ],
                'img' => [
                    'src'    => true,
                    'alt'    => true,
                    'width'  => true,
                    'height' => true,
                    'class'  => true,
                ],
                'br' => [],
                'ul' => [ 'class' => true ],
                'ol' => [ 'class' => true ],
                'li' => [ 'class' => true ],
                'strong' => [],
                'em'     => [],
                'b'      => [],
                'i'      => [],
            ]
        );
    }
}
 elseif ( $psukcssfe_slide['content_type'] === 'editor' && ! empty( $psukcssfe_slide['editor_content'] ) ) {
        echo wp_kses_post( $psukcssfe_slide['editor_content'] );

    }

    echo '</div>';
}

echo '</div></div>'; // .psukcssfe-swiper-wrapper, .psukcssfe-swiper


    // Пагінація
    if ( $settings['show_pagination'] === 'yes' ) {
        echo '<div class="swiper-pagination"></div>';

    }

 
 if ( 'yes' === $settings['show_nav'] ) {
    echo '<div class="swiper-button-next">';

    if ( $settings['arrow_icon_type'] === 'icon' ) {
        echo wp_kses_post(\Elementor\Icons_Manager::render_icon( $settings['nav_next_icon'], [ 'aria-hidden' => 'true' ]));
    } elseif ( ! empty( $settings['nav_next_image']['id'] ) ) {
        echo wp_get_attachment_image(
            $settings['nav_next_image']['id'],
            'full',
            false,
            ['alt' => esc_attr__( 'Next', 'psukcssfe-custom-swiper-slider-for-elementor' )]
        );
    }

    echo '</div>';
}



    echo '</div>'; // end #slider_id
    // === END HTML OUTPUT === //

 





// --- передаємо налаштування у JS (без inline <script>) --- //
$psukcssfe_cfg = [
    'sliderId'              => $psukcssfe_slider_id,
    'loop'                  => ( $psukcssfe_loop === 'true' ),
    'centeredSlides'        => (bool) $psukcssfe_centered,
    'autoHeight'            => (bool) $psukcssfe_auto_height,
    'autoplay'              => $psukcssfe_autoplay, // масив або false
    'slidesPerGroup'        => (int) $psukcssfe_slides_per_group,
    'spaceBetween'          => (int) $psukcssfe_space_between,
    'effect'                => (string) $psukcssfe_effect,
    'rows'                  => (int) $psukcssfe_rows,
    'gridFill'              => (string) $psukcssfe_grid_fill,

    'slidesPc'              =>  $psukcssfe_slides_pc,
    'slidesTablet'          =>  $psukcssfe_slides_tablet,
    'slidesMobile'          =>  $psukcssfe_slides_mobile,

    'slidesPerGroupTablet'  => (int) $psukcssfe_slides_per_group_tablet,
    'slidesPerGroupMobile'  => (int) $psukcssfe_slides_per_group_mobile,

    'spaceBetweenTablet'    => (int) $psukcssfe_space_between_tablet,
    'spaceBetweenMobile'    => (int) $psukcssfe_space_between_mobile,

    'rowsTablet'            => (int) $psukcssfe_rows_tablet,
    'rowsMobile'            => (int) $psukcssfe_rows_mobile,

    'pagination'            => $psukcssfe_pagination, // масив або false
    'navigation'            => $psukcssfe_navigation, // масив або false
];

// гарантовано підключимо ассети
wp_enqueue_style( 'psukcssfe-swiper' );
wp_enqueue_style( 'psukcssfe-slider' );
wp_enqueue_script( 'psukcssfe-swiper' );
wp_enqueue_script( 'psukcssfe-frontend' );

// покладемо конфіг прямо в DOM, щоб редактор завжди бачив налаштування
// Безпечне кодування JSON (щоб не розірвати <script>)
$json = wp_json_encode(
    $psukcssfe_cfg,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);

// ДРУК як data-скрипт через API WP 6.3+; ідентифікуємо за ID
$psukcssfe_cfg_id = 'psukcssfe-cfg-' . sanitize_html_class( $psukcssfe_slider_id );

if ( function_exists( 'wp_print_inline_script_tag' ) ) {
    wp_print_inline_script_tag(
        $json,
        [
            'type' => 'application/json',
            'id'   => $psukcssfe_cfg_id,
        ]
    );
} else {
    // 3) Фолбек для старих WP: пояснюємо PHPCS, чому тут без esc_*
    /* phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 
     * Safe JSON output inside <script type="application/json">. 
     * Data is encoded with wp_json_encode + JSON_HEX_* to prevent tag breaking and XSS. 
     * Escaping would corrupt JSON and break parsing.
     */
    printf(
        '<script type="application/json" id="%s">%s</script>',
        esc_attr( $psukcssfe_cfg_id ),
        $json // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    );
}

}


    protected function content_template() {}
}
