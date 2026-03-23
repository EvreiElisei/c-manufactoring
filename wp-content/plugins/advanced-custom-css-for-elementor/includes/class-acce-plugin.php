<?php
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'ACCE_Plugin' ) ) {
    class ACCE_Plugin {
        /**
         * Constructor to initialize plugin hooks and default settings.
         */
        public function __construct() {
            // Set default responsive breakpoints
            $this->ACCE_breakpoints = [
                'tablet' => 1024,
                'mobile' => 767,
            ];

            // Enqueue front-end scripts
            add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'ACCE_enqueue_scripts' ], 20 );

            // Add custom CSS controls under Elementor's Advanced tab
            add_action( 'elementor/element/after_section_end', [ $this, 'ACCE_add_custom_css_controls' ], 20, 2 );

            // Inject custom CSS into Elementor's generated styles
            add_action( 'elementor/element/parse_css', [ $this, 'ACCE_add_post_css' ], 20, 2 );
        }

        /**
         * Enqueues the ACCE live preview script and passes necessary data to it.
         */
        public function ACCE_enqueue_scripts() {
            // Load only when Elementor frontend or editor mode is active.
			if ( \Elementor\Plugin::$instance->preview->is_preview_mode() || \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                // Enqueue custom JS file for live preview integration with Elementor
                wp_enqueue_script(
                    'acce-live-preview-script',
                    ACCE_PLUGIN_URL . 'assets/js/acce-live-preview-script.js',
                    array( 'elementor-frontend' ),  // Load after Elementor frontend script
                    ACCE_VERSION,
                    true  // Load in footer
                );

                // Pass dynamic data (post ID and breakpoints) to the script
                wp_localize_script(
                    'acce-live-preview-script',
                    'acceModelData',
                    [
                        'postID'      => absint( get_the_ID() ),
                        'breakpoints' => $this->ACCE_breakpoints,
                    ]
                );
            }
        }

        /**
         * Adds custom CSS input fields (per device) to Elementor widgets under the Advanced tab.
         *
         * @param \Elementor\Element_Base $element     The current Elementor element.
         * @param string                  $section_id  The current section ID.
         */
        public function ACCE_add_custom_css_controls( $element, $section_id ) {
            // Only proceed if we're in the Style section of the Advanced tab
            if ( $section_id !== '_section_style' ) {
                return;
            }

            // Start a new section for ACCE custom CSS
            $element->start_controls_section(
                'acce_custom_css_section',
                [
                    'label' => __( 'ACCE Custom CSS', 'advanced-custom-css-for-elementor' ),
                    'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
                ]
            );

            // Info message for users
            $element->add_control(
                'acce_custom_css_tabs',
                [
                    'type'            => \Elementor\Controls_Manager::RAW_HTML,
                    'raw'             => '<strong>' . __( 'Use "selector" to target this widget. CSS will be rendered per device.', 'advanced-custom-css-for-elementor' ) . '</strong>',
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                ]
            );

            // Start device tabs (desktop, tablet, mobile)
            $element->start_controls_tabs( 'acce_custom_css_device_tabs' );

            // === Desktop Tab ===
            $element->start_controls_tab(
                'acce_custom_css_tab_desktop',
                [
                    'label' => '<i class="eicon-device-desktop"></i>',
                ]
            );
            $element->add_control(
                'acce_custom_css_desktop',
                [
                    'type'     => \Elementor\Controls_Manager::CODE,
                    'language'=> 'css',
                    'label'   => 'Desktop CSS',
                    'rows'    => 10,
                ]
            );
            $element->end_controls_tab();

            // === Tablet Tab ===
            $element->start_controls_tab(
                'acce_custom_css_tab_tablet',
                [
                    'label' => '<i class="eicon-device-tablet"></i>',
                ]
            );
            $element->add_control(
                'acce_custom_css_tablet',
                [
                    'type'     => \Elementor\Controls_Manager::CODE,
                    'language'=> 'css',
                    'label'   => 'Tablet CSS',
                    'rows'    => 10,
                ]
            );
            $element->end_controls_tab();

            // === Mobile Tab ===
            $element->start_controls_tab(
                'acce_custom_css_tab_mobile',
                [
                    'label' => '<i class="eicon-device-mobile"></i>',
                ]
            );
            $element->add_control(
                'acce_custom_css_mobile',
                [
                    'type'     => \Elementor\Controls_Manager::CODE,
                    'language'=> 'css',
                    'label'   => 'Mobile CSS',
                    'rows'    => 10,
                ]
            );
            $element->end_controls_tab();

            // Close tabs and section
            $element->end_controls_tabs();
            $element->end_controls_section();
        }

        /**
         * Adds custom responsive CSS to Elementor elements based on user-defined settings.
         *
         * @param \Elementor\Core\Files\CSS\Post $post_css  The current Post CSS object.
         * @param \Elementor\Element_Base        $element    The current element being rendered.
         */
        public function ACCE_add_post_css( $post_css, $element ) {
            // Exit early if dynamic CSS is being handled elsewhere
            if ( isset( $post_css ) && $post_css instanceof \Elementor\Core\Files\CSS\Dynamic_CSS ) {
                return;
            }

            $element_settings = $element->get_settings(); // Get element settings
            $post_id = get_the_ID();
            $element_id = $element->get_id();
            $selector = ".elementor-{$post_id} .elementor-element.elementor-element-{$element_id}";
            $css = '';

            // Allow developers to override breakpoints via filter
            $this->ACCE_breakpoints = apply_filters( 'ACCE_custom_css_breakpoints', $this->ACCE_breakpoints );

            // Add desktop CSS if set
            if ( ! empty( $element_settings['acce_custom_css_desktop'] ) ) {
                $css .= str_replace( 'selector', $selector, $element_settings['acce_custom_css_desktop'] ) . "\n";
            }

            // Add tablet CSS if set
            if ( ! empty( $element_settings['acce_custom_css_tablet'] ) ) {
                $tablet_bp = (int) $this->ACCE_breakpoints['tablet'];
                $tablet_css = str_replace( 'selector', $selector, $element_settings['acce_custom_css_tablet'] );
                $css .= "@media (max-width: {$tablet_bp}px) {\n{$tablet_css}\n}\n";
            }

            // Add mobile CSS if set
            if ( ! empty( $element_settings['acce_custom_css_mobile'] ) ) {
                $mobile_bp = (int) $this->ACCE_breakpoints['mobile'];
                $mobile_css = str_replace( 'selector', $selector, $element_settings['acce_custom_css_mobile'] );
                $css .= "@media (max-width: {$mobile_bp}px) {\n{$mobile_css}\n}\n";
            }

            // Final fallback replacement for any remaining 'selector' placeholders
            $css = str_replace( 'selector', $selector, $css );

            // Add comment block to help identify in raw CSS
            $css = sprintf(
                "/* Start custom CSS for %s, class: %s */\n%s/* End custom CSS */\n",
                esc_html( $element->get_name() ),
                esc_html( $selector ),
                $css
            );

            // Append generated CSS to Elementor's stylesheet
            $post_css->get_stylesheet()->add_raw_css( $css );
        }
    }
}
?>