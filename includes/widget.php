<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once __DIR__ . '/class-cdn-nav-presets.php';
class Calico_Drilldown_Navigation_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'calico-drilldown-navigation'; }
    public function get_title() { return esc_html__( 'Calico Drill Down Menu for Elementor', 'calico-drilldown-navigation' ); }
    public function get_icon() { return 'eicon-nav-menu'; }
    public function get_categories() { return array( 'general' ); }
    public function get_keywords() { return array( 'menu', 'navigation', 'drilldown', 'dropdown', 'calico' ); }
    public function get_script_depends() { return array( 'calico-drilldown-navigation' ); }
    public function get_style_depends() { return array( 'calico-drilldown-navigation' ); }
    protected function register_controls() {
        $this->start_controls_section( 'design_presets', array( 'label' => 'Design presets' ) );
        $this->add_control( 'design_preset', array( 'label' => 'Preset design', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '', 'options' => array( '' => 'Custom / keep current', 'transparent' => 'Transparent header', 'normal' => 'Normal header', 'vertical' => 'Vertical mobile menu' ), 'render_type' => 'template', 'description' => 'Applies layout and styling once. Your menu, logos, button links and contact details stay unchanged. Continue editing any style afterwards. Vertical mobile menu is designed for an Elementor full-screen popup; set the popup background and entrance animation in Elementor.' ) );
        $this->add_control( 'preset_layout', array( 'type' => \Elementor\Controls_Manager::HIDDEN, 'default' => '' ) );
        $this->end_controls_section();
        $menus = array(); $items = array();
        foreach ( wp_get_nav_menus() as $menu ) {
            $menus[ $menu->term_id ] = $menu->name;
            foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
                $items[ $item->ID ] = $menu->name . ' — ' . $item->title . ' (#' . $item->ID . ')';
            }
        }
        $this->start_controls_section( 'content', array( 'label' => 'Menu & behavior' ) );
        $this->add_control( 'menu', array( 'label' => 'WordPress menu', 'type' => \Elementor\Controls_Manager::SELECT, 'options' => $menus, 'default' => key( $menus ) ) );
        $this->add_control( 'label', array( 'label' => 'Accessible navigation label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Main navigation' ) );
        $this->add_responsive_control( 'menu_layout', array( 'label' => 'Menu layout', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'row', 'options' => array( 'row' => 'Horizontal', 'column' => 'Stacked vertical' ), 'render_type' => 'template', 'selectors' => array( '{{WRAPPER}} .cdn-nav' => '--cdn-direction: {{VALUE}};' ), 'description' => 'Vertical menus stack the main links and expand the dropdown beneath its parent. Deeper levels keep sliding within that panel.' ) );
        $this->add_control( 'open_on', array( 'label' => 'Desktop dropdown trigger', 'type' => \Elementor\Controls_Manager::SELECT, 'options' => array( 'click' => 'Click', 'hover' => 'Hover and click' ), 'default' => 'click' ) );
        $this->add_control( 'show_top_arrows', array( 'label' => 'Show top-level arrows', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'description' => 'Hide arrows beside top-level labels while retaining full-row submenu buttons and deeper navigation arrows.' ) );
        $this->add_control( 'collapse', array( 'label' => 'Collapse to mobile menu', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'custom', 'options' => array( 'phone' => 'Phone only (767px and below)', 'tablet' => 'Tablet and phone (1024px and below)', 'custom' => 'Custom breakpoint', 'never' => 'Never — keep full menu on all devices' ), 'description' => 'Never keeps the full navigation visible on tablets and phones.' ) );
        $this->add_control( 'breakpoint', array( 'label' => 'Custom mobile breakpoint (px)', 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 320, 'max' => 1600, 'default' => 767, 'condition' => array( 'collapse' => 'custom' ) ) );
        $this->add_control( 'mobile_label', array( 'label' => 'Mobile toggle label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Menu' ) );
        $this->add_control( 'back_label', array( 'label' => 'Back label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Back' ) );
        $this->add_control( 'show_back_parent_name', array(
            'label' => 'Show parent menu name', 'type' => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes', 'default' => '',
            'description' => 'Turn on to add the parent menu name after the Back label at every submenu level.',
        ) );
        $this->add_control( 'duration', array( 'label' => 'Slide duration (ms)', 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 0, 'max' => 1000, 'default' => 260, 'selectors' => array( '{{WRAPPER}} .cdn-nav' => '--cdn-duration: {{VALUE}}ms;' ) ) );
        foreach ( array( 'forward' => 'Forward arrow', 'back' => 'Back arrow', 'toggle' => 'Mobile toggle icon' ) as $key => $label ) {
            $this->add_control( $key . '_icon', array( 'label' => $label, 'type' => \Elementor\Controls_Manager::ICONS ) );
        }
        $this->end_controls_section();
        $this->start_controls_section( 'header_content', array( 'label' => 'Header & logos' ) );
        $this->add_control( 'header_enabled', array( 'label' => 'Enable header controls', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'render_type' => 'template', 'description' => 'Add a logo and coordinate header backgrounds, shrinking and sticky behavior. Uses the shared Switch after threshold under Style > Scroll colors.' ) );
        $header_condition = array( 'header_enabled' => 'yes' );
        $this->add_control( 'header_when_hidden', array( 'label' => 'Run header effects when menu is hidden', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => $header_condition, 'description' => 'Keep header effects active when Elementor hides this menu on tablet or mobile. Select a visible header container and use an external logo by CSS ID. The menu stays hidden; your separate mobile icon and popup remain separate. Turn off to stop effects while this menu is hidden.' ) );
        $this->add_control( 'header_scope', array( 'label' => 'Header to control', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'widget', 'options' => array( 'widget' => 'This widget (logo + menu)', 'container' => 'Elementor header container', 'selector' => 'Ancestor CSS selector' ), 'condition' => $header_condition, 'description' => 'Container mode controls the outer header container in Theme Builder, or the nearest container elsewhere. Enable this on one menu per container.' ) );
        $this->add_control( 'header_selector', array( 'label' => 'Header container selector', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'placeholder' => '#site-header', 'condition' => array( 'header_enabled' => 'yes', 'header_scope' => 'selector' ), 'description' => 'Select a container that surrounds this widget. Invalid or unrelated selectors fall back to this widget.' ) );
        $this->add_control( 'header_sticky', array( 'label' => 'Sticky header', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => $header_condition, 'description' => 'Disable Elementor Sticky on the same container. This controller yields to an existing Elementor sticky setting.' ) );
        $this->add_control( 'header_sticky_start', array( 'label' => 'Start sticking', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'top', 'options' => array( 'top' => 'When header reaches the top', 'threshold' => 'After shared scroll threshold' ), 'condition' => array( 'header_enabled' => 'yes', 'header_sticky' => 'yes' ) ) );
        $this->add_control( 'header_offset', array( 'label' => 'Sticky top offset (px)', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0, 'min' => 0, 'max' => 500, 'condition' => array( 'header_enabled' => 'yes', 'header_sticky' => 'yes' ), 'description' => 'The WordPress admin bar offset is added automatically when it is visible.' ) );
        $this->add_control( 'header_z_index', array( 'label' => 'Header z-index', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 1000, 'min' => 1, 'max' => 2147483647, 'condition' => $header_condition ) );
        $this->add_control( 'header_overlay', array( 'label' => 'Overlay page content', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'condition' => $header_condition, 'description' => 'Place the header over the page content instead of reserving a strip above it. Use Elementor header container for the full Theme Builder header. Disabled in the editor; preview the page to see the overlay.' ) );
        $this->add_control( 'header_transparent', array( 'label' => 'Transparent before scroll', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => $header_condition ) );
        $this->add_control( 'header_shrink', array( 'label' => 'Shrink logo and header after scroll', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => $header_condition ) );
        $this->add_control( 'logo_location', array( 'label' => 'Logo location', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'internal', 'options' => array( 'internal' => 'Inside this widget', 'external' => 'Existing logo by CSS ID' ), 'condition' => $header_condition ) );
        $this->add_control( 'logo_external_id', array( 'label' => 'Existing logo CSS ID', 'type' => \Elementor\Controls_Manager::TEXT, 'placeholder' => 'header-logo', 'condition' => array( 'header_enabled' => 'yes', 'logo_location' => 'external' ), 'description' => 'In the existing Elementor Image or Site Logo widget, set Advanced > CSS ID to header-logo. Enter the same ID here, with or without #. Keep the logo and this menu in the same header container. Its link and accessible text stay unchanged.' ) );
        $this->add_control( 'logo_before', array( 'label' => 'Logo before scroll', 'type' => \Elementor\Controls_Manager::MEDIA, 'condition' => $header_condition ) );
        $this->add_control( 'logo_after', array( 'label' => 'Logo after scroll', 'type' => \Elementor\Controls_Manager::MEDIA, 'condition' => $header_condition, 'description' => 'Optional light/dark variant. Inside the widget, one supplied logo serves both states. For an existing logo, an empty Before field preserves its original image; an empty After field keeps the Before image.' ) );
        $this->add_control( 'logo_url', array( 'label' => 'Logo link (inside widget only)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'placeholder' => 'https://example.com/', 'condition' => $header_condition, 'description' => 'Leave blank to link to the site homepage.' ) );
        $this->add_control( 'logo_label', array( 'label' => 'Logo accessible label (inside widget only)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Home', 'condition' => $header_condition ) );
        $this->end_controls_section();
        $this->start_controls_section( 'header_actions', array( 'label' => 'Button, popup & contact' ) );
        $this->add_control( 'cta_enabled', array( 'label' => 'Show button', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '' ) );
        $this->add_control( 'cta_label', array( 'label' => 'Button text', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Order online' ) );
        $this->add_control( 'cta_link', array( 'label' => 'Button link', 'type' => \Elementor\Controls_Manager::URL, 'dynamic' => array( 'active' => true ) ) );
        $this->add_control( 'cta_mobile', array( 'label' => 'Show button on mobile', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
        $this->add_control( 'popup_link_enabled', array( 'label' => 'Show separate popup icon', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'description' => 'Choose an Elementor Popup dynamic link below. The icon replaces the built-in mobile toggle when a popup link is supplied.' ) );
        $this->add_control( 'popup_link', array( 'label' => 'Popup link', 'type' => \Elementor\Controls_Manager::URL, 'dynamic' => array( 'active' => true ) ) );
        $this->add_control( 'popup_label', array( 'label' => 'Popup icon accessible label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Open menu' ) );
        $this->add_control( 'phone_text', array( 'label' => 'Phone / contact text', 'type' => \Elementor\Controls_Manager::TEXT ) );
        $this->add_control( 'phone_link', array( 'label' => 'Phone / contact link', 'type' => \Elementor\Controls_Manager::URL ) );
        $socials = new \Elementor\Repeater();
        $socials->add_control( 'label', array( 'label' => 'Accessible label', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Social profile' ) );
        $socials->add_control( 'icon', array( 'label' => 'Icon', 'type' => \Elementor\Controls_Manager::ICONS ) );
        $socials->add_control( 'link', array( 'label' => 'Link', 'type' => \Elementor\Controls_Manager::URL ) );
        $this->add_control( 'social_links', array( 'label' => 'Social links', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $socials->get_controls(), 'title_field' => '{{{ label }}}' ) );
        $this->end_controls_section();
        $this->start_controls_section( 'icons', array( 'label' => 'Link icons & images' ) );
        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'item', array( 'label' => 'Menu item', 'type' => \Elementor\Controls_Manager::SELECT2, 'options' => $items, 'label_block' => true ) );
        $repeater->add_control( 'icon', array( 'label' => 'Icon', 'type' => \Elementor\Controls_Manager::ICONS ) );
        $repeater->add_control( 'image', array( 'label' => 'Image (optional, with or without icon)', 'type' => \Elementor\Controls_Manager::MEDIA ) );
        $this->add_control( 'item_icons', array( 'label' => 'Assign icons to links', 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'title_field' => 'Menu item {{{ item }}}' ) );
        $this->add_control( 'icon_position', array( 'label' => 'Icon position', 'type' => \Elementor\Controls_Manager::SELECT, 'options' => array( 'before' => 'Before label', 'after' => 'After label' ), 'default' => 'before', 'selectors_dictionary' => array( 'before' => 'row', 'after' => 'row-reverse' ), 'selectors' => array( '{{WRAPPER}} .cdn-link-content' => 'flex-direction: {{VALUE}};' ) ) );
        $this->end_controls_section();
        $this->start_controls_section( 'layout', array( 'label' => 'Layout & panel', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_responsive_control( 'alignment', array( 'label' => 'Menu alignment', 'type' => \Elementor\Controls_Manager::SELECT, 'options' => array( 'flex-start' => 'Start', 'center' => 'Center', 'flex-end' => 'End', 'space-between' => 'Space between' ), 'selectors' => array( '{{WRAPPER}} .cdn-root' => 'justify-content: {{VALUE}};' ) ) );
        $this->slider( 'gap', 'Top-level gap', '--cdn-gap', 0, 100, 8 );
        $this->slider( 'width', 'Dropdown width', '--cdn-width', 160, 900, 300 );
        $this->slider( 'offset', 'Dropdown offset', '--cdn-offset', 0, 80, 8 );
        $this->slider( 'max_height', 'Maximum panel height', '--cdn-max-height', 100, 1000, 480 );
        $this->add_control( 'panel_align', array( 'label' => 'Dropdown alignment', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'start', 'options' => array( 'start' => 'Start', 'end' => 'End' ) ) );
        $this->add_control( 'panel_bg', array( 'label' => 'Panel background', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .cdn-dropdown' => 'background: {{VALUE}};' ) ) );
        $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array( 'name' => 'panel_border', 'selector' => '{{WRAPPER}} .cdn-dropdown' ) );
        $this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), array( 'name' => 'panel_shadow', 'selector' => '{{WRAPPER}} .cdn-dropdown' ) );
        $this->slider( 'radius', 'Panel corner radius', '--cdn-radius', 0, 80, 12 );
        $this->dimensions( 'panel_padding', 'Panel padding', '{{WRAPPER}} .cdn-panel', 'padding' );
        $this->end_controls_section();
        foreach ( array( 'top' => array( 'Top-level links', '.cdn-root > li > .cdn-row' ), 'sub' => array( 'Dropdown links', '.cdn-panel .cdn-row' ), 'back' => array( 'Back navigation', '.cdn-back' ), 'mobile' => array( 'Mobile toggle', '.cdn-mobile-toggle' ) ) as $key => $group ) {
            $selector = '{{WRAPPER}} ' . $group[1];
            $this->start_controls_section( 'style_' . $key, array( 'label' => $group[0], 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => $key . '_type', 'selector' => $selector ) );
            $this->dimensions( $key . '_padding', 'Padding', $selector . ' .cdn-link, ' . $selector . ' .cdn-next, ' . $selector . ':is(button)', 'padding' );
            $this->add_group_control( \Elementor\Group_Control_Border::get_type(), array( 'name' => $key . '_border', 'selector' => $selector ) );
            $this->add_responsive_control( $key . '_radius', array( 'label' => 'Corner radius', 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'max' => 80 ) ), 'selectors' => array( $selector => 'border-radius: {{SIZE}}px;' ) ) );
            $this->start_controls_tabs( $key . '_states' );
            foreach ( array( 'normal' => '', 'hover' => ':is(:hover,:focus-within)', 'active' => '.cdn-current' ) as $state => $suffix ) {
                $this->start_controls_tab( $key . '_' . $state, array( 'label' => ucfirst( $state ) ) );
                foreach ( array( 'color' => 'Text color', 'background-color' => 'Background', 'border-color' => 'Border color' ) as $property => $label ) {
                    $this->add_control( $key . '_' . $state . '_' . $property, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( $selector . $suffix => $property . ': {{VALUE}};' ) ) );
                }
                $this->end_controls_tab();
            }
            $this->end_controls_tabs(); $this->end_controls_section();
            if ( 'top' === $key ) {
                $this->underline_controls();
                $this->focus_controls();
            }
        }
        $this->start_controls_section( 'scroll_style', array( 'label' => 'Scroll colors', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_control( 'scroll_colors', array( 'label' => 'Change colors on scroll', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'render_type' => 'template', 'description' => 'Change top-level link, icon, arrow and mobile-toggle colors for transparent headers. Dropdown panels retain their own styling.' ) );
        $this->add_control( 'scroll_color_duration', array( 'label' => 'Color transition (ms)', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 250, 'min' => 0, 'max' => 1500, 'condition' => array( 'scroll_colors' => 'yes' ), 'selectors' => array( '{{WRAPPER}} .cdn-nav' => '--cdn-color-duration: {{VALUE}}ms;' ) ) );
        $this->add_control( 'scroll_threshold', array( 'label' => 'Switch after (px)', 'type' => \Elementor\Controls_Manager::NUMBER, 'min' => 0, 'max' => 100000, 'default' => 80, 'render_type' => 'template', 'description' => 'Shared by menu colors, header backgrounds, logo changes and shrinking.', 'conditions' => array( 'relation' => 'or', 'terms' => array( array( 'name' => 'scroll_colors', 'operator' => '===', 'value' => 'yes' ), array( 'name' => 'header_enabled', 'operator' => '===', 'value' => 'yes' ) ) ) ) );
        $this->start_controls_tabs( 'scroll_color_states' );
        foreach ( array( 'top' => array( 'At top', ':not(.cdn-scrolled)', '#FFFFFF', '#E5E7EB' ), 'scrolled' => array( 'After scrolling', '.cdn-scrolled', '#202632', '#174BBB' ) ) as $phase => $config ) {
            $this->start_controls_tab( 'scroll_phase_' . $phase, array( 'label' => $config[0], 'condition' => array( 'scroll_colors' => 'yes' ) ) );
            foreach ( array( 'normal' => '', 'hover' => ':is(:hover,:focus-within)' ) as $state => $suffix ) {
                $base = '{{WRAPPER}} .cdn-nav[data-scroll-colors="yes"]' . $config[1];
                foreach ( array( 'color' => 'text color', 'background-color' => 'background' ) as $property => $label ) {
                    $args = array( 'label' => ucfirst( $state ) . ' ' . $label, 'type' => \Elementor\Controls_Manager::COLOR, 'condition' => array( 'scroll_colors' => 'yes' ), 'selectors' => array( $base . ' .cdn-root > li > .cdn-row' . $suffix => $property . ': {{VALUE}} !important;', $base . ' .cdn-mobile-toggle' . ( 'hover' === $state ? ':is(:hover,:focus-visible)' : '' ) => $property . ': {{VALUE}} !important;' ) );
                    if ( 'color' === $property ) { $args['default'] = $config[ 'hover' === $state ? 3 : 2 ]; }
                    $this->add_control( 'scroll_' . $phase . '_' . $state . '_' . str_replace( '-', '_', $property ), $args );
                }
            }
            $this->end_controls_tab();
        }
        $this->end_controls_tabs();
        $this->end_controls_section();
        $this->start_controls_section( 'header_style', array( 'label' => 'Header bar & logo sizes', 'tab' => \Elementor\Controls_Manager::TAB_STYLE, 'condition' => $header_condition ) );
        $this->add_control( 'header_fill_viewport', array( 'label' => 'Fill screen height', 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'description' => 'For a full-screen popup layout. Content can grow taller and scroll normally.' ) );
        $this->add_responsive_control( 'header_max_width', array( 'label' => 'Header content maximum width', 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 300, 'max' => 2400 ) ), 'selectors' => array( '{{WRAPPER}} .cdn-header-bar' => 'max-width: {{SIZE}}px; margin-inline: auto;' ) ) );
        $background_help = 'Leave blank to use the Elementor container background. The built-in widget bar defaults to white.';
        $this->add_control( 'header_bg_before', array( 'label' => 'Background before scroll', 'type' => \Elementor\Controls_Manager::COLOR, 'description' => $background_help, 'condition' => array( 'header_transparent' => '' ), 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-header-bg-before: {{VALUE}};' ) ) );
        $this->add_control( 'header_bg_after', array( 'label' => 'Background after scroll', 'type' => \Elementor\Controls_Manager::COLOR, 'description' => $background_help, 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-header-bg-after: {{VALUE}};' ) ) );
        foreach ( array( 'before' => array( 'Before scroll', 96, 16, 180, 80 ), 'after' => array( 'After scroll', 64, 8, 120, 48 ) ) as $phase => $values ) {
            $this->add_responsive_control( 'header_height_' . $phase, array( 'label' => $values[0] . ' minimum bar height', 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 400 ) ), 'default' => array( 'size' => $values[1], 'unit' => 'px' ), 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-header-height-' . $phase . ': {{SIZE}}px;' ) ) );
            $this->add_responsive_control( 'header_padding_' . $phase, array( 'label' => $values[0] . ' bar padding', 'type' => \Elementor\Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'default' => array( 'top' => $values[2], 'right' => 24, 'bottom' => $values[2], 'left' => 24, 'unit' => 'px', 'isLinked' => false ), 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-header-padding-' . $phase . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
            $this->add_responsive_control( 'logo_width_' . $phase, array( 'label' => $values[0] . ' logo width', 'description' => 'For an external logo, leave blank to keep the Elementor image width. Clear an entered value to restore its original width.', 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 20, 'max' => 600 ) ), 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-logo-width-' . $phase . ': {{SIZE}}px; --cdn-external-logo-width-' . $phase . ': {{SIZE}}px;' ) ) );
            $this->add_responsive_control( 'logo_height_' . $phase, array( 'label' => $values[0] . ' logo maximum height', 'description' => 'For an external logo, leave blank to keep the Elementor image maximum height. Width and maximum height work independently.', 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 10, 'max' => 300 ) ), 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-logo-height-' . $phase . ': {{SIZE}}px; --cdn-external-logo-height-' . $phase . ': {{SIZE}}px;' ) ) );
        }
        $this->add_control( 'header_duration', array( 'label' => 'Header transition (ms)', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 250, 'min' => 0, 'max' => 1500, 'selectors' => array( '{{WRAPPER}} .cdn-header-shell' => '--cdn-header-duration: {{VALUE}}ms;' ) ) );
        $this->end_controls_section();
        $this->start_controls_section( 'action_style', array( 'label' => 'Button & contact styles', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array( 'name' => 'cta_type', 'selector' => '{{WRAPPER}} .cdn-cta' ) );
        $this->dimensions( 'cta_padding', 'Button padding', '{{WRAPPER}} .cdn-cta', 'padding' );
        $this->add_responsive_control( 'cta_radius', array( 'label' => 'Button corner radius', 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'max' => 100 ) ), 'selectors' => array( '{{WRAPPER}} .cdn-cta' => 'border-radius: {{SIZE}}px;' ) ) );
        foreach ( array( 'cta_text_color' => array( 'Button text', '.cdn-cta', 'color' ), 'cta_background' => array( 'Button background', '.cdn-cta', 'background-color' ), 'cta_hover_text_color' => array( 'Button hover text', '.cdn-cta:is(:hover,:focus-visible)', 'color' ), 'cta_hover_background' => array( 'Button hover background', '.cdn-cta:is(:hover,:focus-visible)', 'background-color' ), 'popup_icon_color' => array( 'Popup icon color', '.cdn-popup-link', 'color' ), 'phone_color' => array( 'Phone color', '.cdn-phone', 'color' ), 'social_color' => array( 'Social icon color', '.cdn-socials a', 'color' ) ) as $key => $config ) {
            $this->add_control( $key, array( 'label' => $config[0], 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} ' . $config[1] => $config[2] . ': {{VALUE}};' ) ) );
        }
        $this->end_controls_section();
        $this->start_controls_section( 'icon_style', array( 'label' => 'Icons & arrows', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
        $this->slider( 'icon_size', 'Link icon size', '--cdn-icon-size', 8, 100, 18 );
        $this->slider( 'icon_gap', 'Icon spacing', '--cdn-icon-gap', 0, 60, 10 );
        $this->slider( 'arrow_size', 'Arrow size', '--cdn-arrow-size', 8, 60, 18 );
        $this->slider( 'image_width', 'Image width', '--cdn-image-width', 12, 200, 32 );
        $this->slider( 'image_height', 'Image height', '--cdn-image-height', 12, 200, 32 );
        $this->slider( 'image_radius', 'Image corner radius', '--cdn-image-radius', 0, 100, 4 );
        $this->add_control( 'image_fit', array( 'label' => 'Image fit', 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'contain', 'options' => array( 'contain' => 'Contain', 'cover' => 'Cover' ), 'selectors' => array( '{{WRAPPER}} .cdn-image' => 'object-fit: {{VALUE}};' ) ) );
        foreach ( array( 'normal' => '', 'hover' => ':is(:hover,:focus-within)', 'active' => '.cdn-current' ) as $state => $suffix ) {
            $this->add_control( 'icon_color_' . $state, array( 'label' => ucfirst( $state ) . ' icon color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .cdn-row' . $suffix . ' .cdn-icon' => 'color: {{VALUE}};' ) ) );
        }
        $this->add_control( 'arrow_color', array( 'label' => 'Arrow color', 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .cdn-arrow' => 'color: {{VALUE}};' ) ) );
        $this->end_controls_section();
    }
    private function focus_controls() {
        $nav = '{{WRAPPER}} .cdn-nav';
        $this->start_controls_section( 'style_focus', array(
            'label' => 'Focus outline', 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'focus_style', array(
            'label' => 'Keyboard outline style', 'type' => \Elementor\Controls_Manager::SELECT,
            'description' => 'Applies to all menu levels, Back and the mobile toggle. Clicks and taps hide the outline automatically.',
            'options' => array( 'solid' => 'Solid', 'dashed' => 'Dashed', 'dotted' => 'Dotted', 'double' => 'Double' ),
            'default' => 'solid', 'selectors' => array( $nav => '--cdn-focus-style: {{VALUE}};' ),
        ) );
        $this->add_control( 'focus_color', array(
            'label' => 'Color', 'type' => \Elementor\Controls_Manager::COLOR,
            'description' => 'Leave blank to follow the menu text color.',
            'selectors' => array( $nav => '--cdn-focus-color: {{VALUE}};' ),
        ) );
        foreach ( array( 'width' => array( 'Width (px)', 1, 12, 2 ), 'offset' => array( 'Offset (px)', -15, 15, -3 ) ) as $key => $field ) {
            $this->add_control( 'focus_' . $key, array(
                'label' => $field[0], 'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => $field[1], 'max' => $field[2], 'default' => $field[3],
                'selectors' => array( $nav => '--cdn-focus-' . $key . ': {{VALUE}}px;' ),
            ) );
        }
        $this->end_controls_section();
    }
    private function underline_controls() {
        $this->start_controls_section( 'style_underline', array(
            'label' => 'Top-level underline', 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'underline_enabled', array(
            'label' => 'Underline', 'type' => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes', 'default' => '',
        ) );
        $enabled = array( 'underline_enabled' => 'yes' );
        $nav = '{{WRAPPER}} .cdn-nav';
        foreach ( array( 'open' => 'Open dropdown', 'current' => 'Current page', 'hover' => 'Hover or keyboard focus' ) as $state => $label ) {
            $this->add_control( 'underline_' . $state, array(
                'label' => $label, 'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes', 'default' => 'open' === $state ? 'yes' : '',
                'condition' => $enabled,
            ) );
        }
        $this->add_control( 'underline_color', array(
            'label' => 'Line color', 'type' => \Elementor\Controls_Manager::COLOR,
            'description' => 'Leave blank to follow the link text color.',
            'condition' => $enabled, 'selectors' => array( $nav => '--cdn-line-color: {{VALUE}};' ),
        ) );
        foreach ( array( 'thickness' => array( 'Thickness', 1, 12, 2 ), 'offset' => array( 'Gap below label', 0, 30, 2 ) ) as $key => $field ) {
            $this->add_responsive_control( 'underline_' . $key, array(
                'label' => $field[0], 'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => array( 'px' => array( 'min' => $field[1], 'max' => $field[2] ) ),
                'default' => array( 'unit' => 'px', 'size' => $field[3] ),
                'condition' => $enabled, 'selectors' => array( $nav => '--cdn-line-' . $key . ': {{SIZE}}px;' ),
            ) );
        }
        $this->add_control( 'underline_direction', array(
            'label' => 'Draw animation', 'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( 'left' => 'Left to right', 'right' => 'Right to left', 'none' => 'None' ),
            'default' => 'left', 'condition' => $enabled,
        ) );
        $animated = $enabled + array( 'underline_direction!' => 'none' );
        $this->add_control( 'underline_duration', array(
            'label' => 'Duration (ms)', 'type' => \Elementor\Controls_Manager::NUMBER,
            'min' => 0, 'max' => 3000, 'step' => 10, 'default' => 300,
            'condition' => $animated, 'selectors' => array( $nav => '--cdn-line-duration: {{VALUE}}ms;' ),
        ) );
        $this->add_control( 'underline_easing', array(
            'label' => 'Easing', 'type' => \Elementor\Controls_Manager::SELECT,
            'options' => array( 'ease' => 'Ease', 'ease-in' => 'Ease in', 'ease-out' => 'Ease out', 'ease-in-out' => 'Ease in and out', 'linear' => 'Linear' ),
            'default' => 'ease-in-out', 'condition' => $animated,
            'selectors' => array( $nav => '--cdn-line-easing: {{VALUE}};' ),
        ) );
        $this->end_controls_section();
    }
    private function slider( $id, $label, $var, $min, $max, $default ) {
        $this->add_responsive_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::SLIDER, 'default' => array( 'size' => $default, 'unit' => 'px' ), 'range' => array( 'px' => array( 'min' => $min, 'max' => $max ) ), 'selectors' => array( '{{WRAPPER}} .cdn-nav' => $var . ': {{SIZE}}px;' ) ) );
    }
    private function dimensions( $id, $label, $selector, $property ) {
        $this->add_responsive_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', 'em', '%' ), 'selectors' => array( $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
    }
    private function icon( $icon, $fallback = '', $class = 'cdn-arrow' ) {
        echo '<span class="' . esc_attr( $class ) . '" aria-hidden="true">';
        if ( ! empty( $icon['value'] ) ) { \Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) ); }
        else { echo esc_html( $fallback ); }
        echo '</span>';
    }
    private function header_logo( $image, $class ) {
        if ( ! empty( $image['id'] ) ) { echo wp_get_attachment_image( absint( $image['id'] ), 'full', false, array( 'class' => $class, 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'eager' ) ); }
        elseif ( ! empty( $image['url'] ) ) { echo '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $image['url'] ) . '" alt="" aria-hidden="true" loading="eager" />'; }
    }
    private function action_attributes( $link ) {
        $url = esc_url( $link['url'] ?? '' );
        if ( ! $url ) { return ''; }
        $attrs = ' href="' . $url . '"';
        if ( ! empty( $link['is_external'] ) ) { $attrs .= ' target="_blank"'; }
        $rel = ! empty( $link['is_external'] ) ? 'noopener noreferrer' : '';
        if ( ! empty( $link['nofollow'] ) ) { $rel .= ' nofollow'; }
        if ( $rel ) { $attrs .= ' rel="' . esc_attr( trim( $rel ) ) . '"'; }
        return $attrs;
    }
    private function header_actions( $s ) {
        echo '<div class="cdn-header-actions">';
        $cta = $this->action_attributes( $s['cta_link'] ?? array() );
        if ( 'yes' === ( $s['cta_enabled'] ?? '' ) && $cta && ! empty( $s['cta_label'] ) ) {
            echo '<a class="cdn-cta" data-mobile="' . ( 'yes' === ( $s['cta_mobile'] ?? 'yes' ) ? 'yes' : 'no' ) . '"' . $cta . '>' . esc_html( $s['cta_label'] ) . '</a>';
        }
        $popup = $this->action_attributes( $s['popup_link'] ?? array() );
        if ( 'yes' === ( $s['popup_link_enabled'] ?? '' ) && $popup ) {
            echo '<a class="cdn-popup-link"' . $popup . ' aria-label="' . esc_attr( $s['popup_label'] ?: 'Open menu' ) . '"><svg width="40" height="40" viewBox="0 0 40 40" aria-hidden="true"><path d="M4 9H36M4 20H36M4 31H36" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg></a>';
        }
        echo '</div>';
        if ( ! empty( $s['phone_text'] ) || ! empty( $s['social_links'] ) ) {
            echo '<div class="cdn-header-contact">';
            if ( ! empty( $s['phone_text'] ) ) {
                $phone = $this->action_attributes( $s['phone_link'] ?? array() );
                echo $phone ? '<a class="cdn-phone"' . $phone . '>' : '<span class="cdn-phone">';
                echo esc_html( $s['phone_text'] ) . ( $phone ? '</a>' : '</span>' );
            }
            echo '<div class="cdn-socials">';
            foreach ( (array) ( $s['social_links'] ?? array() ) as $social ) {
                $link = $this->action_attributes( $social['link'] ?? array() );
                if ( ! $link || empty( $social['label'] ) || empty( $social['icon']['value'] ) ) { continue; }
                echo '<a' . $link . ' aria-label="' . esc_attr( $social['label'] ) . '">';
                $this->icon( $social['icon'], '', 'cdn-social-icon' );
                echo '</a>';
            }
            echo '</div></div>';
        }
    }
    private function row( $item, $has_children, $s, $icons, $prefix, $top = false, $view = false ) {
        $current = ! empty( $item->current );
        echo '<div class="cdn-row' . ( $current ? ' cdn-current' : '' ) . '">';
        if ( $has_children ) {
            echo '<button class="cdn-link cdn-next cdn-parent" type="button" data-target="' . esc_attr( $prefix . $item->ID ) . '" aria-controls="' . esc_attr( $prefix . $item->ID ) . '" aria-expanded="false"' . ( $top ? ' data-root-toggle' : '' );
        } else {
            echo '<a class="cdn-link' . ( $view ? ' cdn-view-parent' : '' ) . '" href="' . esc_url( $item->url ) . '"';
            if ( $current ) { echo ' aria-current="page"'; }
            if ( $item->target ) { echo ' target="' . esc_attr( $item->target ) . '"'; }
            $rel = trim( $item->xfn . ( '_blank' === $item->target ? ' noopener noreferrer' : '' ) );
            if ( $rel ) { echo ' rel="' . esc_attr( $rel ) . '"'; }
            if ( $item->attr_title ) { echo ' title="' . esc_attr( $item->attr_title ) . '"'; }
        }
        echo '><span class="cdn-link-content">';
        if ( ! empty( $icons[ $item->ID ]['icon']['value'] ) ) { $this->icon( $icons[ $item->ID ]['icon'], '', 'cdn-icon' ); }
        $image = $icons[ $item->ID ]['image'] ?? array();
        if ( ! empty( $image['id'] ) ) {
            echo wp_get_attachment_image( absint( $image['id'] ), 'thumbnail', false, array( 'class' => 'cdn-image', 'alt' => '', 'aria-hidden' => 'true' ) );
        } elseif ( ! empty( $image['url'] ) ) {
            echo '<img class="cdn-image" src="' . esc_url( $image['url'] ) . '" alt="" aria-hidden="true" loading="lazy" />';
        }
        echo '<span class="cdn-label">' . esc_html( $view ? sprintf( __( 'View %s', 'calico-drilldown-navigation' ), $item->title ) : $item->title ) . '</span></span>';
        if ( $has_children ) {
            if ( ! $top || 'yes' === ( $s['show_top_arrows'] ?? 'yes' ) ) { $this->icon( $s['forward_icon'] ?? array(), $top ? '⌄' : '›' ); }
            echo '</button>';
        } else { echo '</a>'; }
        echo '</div>';
    }
    protected function render() {
        $s = $this->get_settings_for_display();
        $items = wp_get_nav_menu_items( absint( $s['menu'] ?? 0 ) );
        if ( ! $items ) { if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) { echo '<p>Select a WordPress menu under Menu &amp; behavior.</p>'; } return; }
        if ( function_exists( '_wp_menu_item_classes_by_context' ) ) { _wp_menu_item_classes_by_context( $items ); }
        $children = array(); $icons = array();
        foreach ( $items as $item ) { $children[ (int) $item->menu_item_parent ][] = $item; }
        foreach ( (array) ( $s['item_icons'] ?? array() ) as $entry ) { $icons[ absint( $entry['item'] ?? 0 ) ] = $entry; }
        $prefix = wp_unique_id( 'cdn-' . $this->get_id() . '-' ) . '-';
        $collapse = $s['collapse'] ?? 'custom';
        $breakpoint = 'phone' === $collapse ? 767 : ( 'tablet' === $collapse ? 1024 : max( 320, min( 1600, absint( $s['breakpoint'] ?? 767 ) ) ) );
        $layout = 'column' === ( $s['menu_layout'] ?? 'row' ) ? 'column' : 'row';
        $scroll_colors = 'yes' === ( $s['scroll_colors'] ?? '' ) ? 'yes' : 'no';
        $scroll_threshold = max( 0, min( 100000, (int) ( $s['scroll_threshold'] ?? 80 ) ) );
        $header = 'yes' === ( $s['header_enabled'] ?? '' );
        $preset = in_array( $s['design_preset'] ?? '', array( 'transparent', 'normal', 'vertical' ), true ) ? $s['design_preset'] : '';
        if ( ! $preset && ! empty( $s['preset_layout'] ) ) { $preset = 'vertical' === $s['preset_layout'] ? 'vertical' : 'normal'; }
        $composed = $header && $preset;
        $has_popup = 'yes' === ( $s['popup_link_enabled'] ?? '' ) && ! empty( $s['popup_link']['url'] ) && esc_url( $s['popup_link']['url'] );
        if ( $header ) {
            $scope = in_array( $s['header_scope'] ?? 'widget', array( 'widget', 'container', 'selector' ), true ) ? ( $s['header_scope'] ?? 'widget' ) : 'widget';
            $external = 'external' === ( $s['logo_location'] ?? '' );
            $external_data = '';
            if ( $external ) {
                foreach ( array( 'before', 'after' ) as $phase ) {
                    $image = $s[ 'logo_' . $phase ] ?? array();
                    $url = ! empty( $image['id'] ) ? wp_get_attachment_image_url( absint( $image['id'] ), 'full' ) : ( $image['url'] ?? '' );
                    $external_data .= ' data-logo-' . $phase . '="' . esc_url( $url ) . '"';
                }
            }
            echo '<div class="cdn-header-shell" data-preset="' . esc_attr( $preset ) . '" data-fill-viewport="' . esc_attr( $s['header_fill_viewport'] ?? '' ) . '" data-popup-link="' . ( $has_popup ? 'yes' : 'no' ) . '" data-header-when-hidden="' . ( 'yes' === ( $s['header_when_hidden'] ?? 'yes' ) ? 'yes' : 'no' ) . '" data-header-scope="' . esc_attr( $scope ) . '" data-header-selector="' . esc_attr( $s['header_selector'] ?? '' ) . '" data-header-sticky="' . esc_attr( $s['header_sticky'] ?? 'yes' ) . '" data-sticky-start="' . esc_attr( $s['header_sticky_start'] ?? 'top' ) . '" data-header-offset="' . max( 0, min( 500, (int) ( $s['header_offset'] ?? 0 ) ) ) . '" data-header-z="' . max( 1, min( 2147483647, (int) ( $s['header_z_index'] ?? 1000 ) ) ) . '" data-overlay="' . esc_attr( $s['header_overlay'] ?? '' ) . '" data-transparent="' . esc_attr( $s['header_transparent'] ?? 'yes' ) . '" data-shrink="' . esc_attr( $s['header_shrink'] ?? 'yes' ) . '" data-logo-location="' . ( $external ? 'external' : 'internal' ) . '" data-logo-id="' . esc_attr( ltrim( trim( $s['logo_external_id'] ?? '' ), '#' ) ) . '"' . $external_data . '><div class="cdn-header-bar">';
            $before = $s['logo_before'] ?? array(); $after = $s['logo_after'] ?? array();
            $has_before = ! empty( $before['id'] ) || ! empty( $before['url'] ); $has_after = ! empty( $after['id'] ) || ! empty( $after['url'] );
            if ( ! $external && ( $has_before || $has_after ) ) {
                echo '<a class="cdn-header-logo" href="' . esc_url( ! empty( $s['logo_url'] ) ? $s['logo_url'] : home_url( '/' ) ) . '" aria-label="' . esc_attr( ! empty( $s['logo_label'] ) ? $s['logo_label'] : 'Home' ) . '">';
                if ( $has_before && $has_after ) { $this->header_logo( $before, 'cdn-logo-before' ); $this->header_logo( $after, 'cdn-logo-after' ); }
                else { $this->header_logo( $has_before ? $before : $after, 'cdn-logo-single' ); }
                echo '</a>';
            }
        }
        if ( $composed ) { echo '<div class="cdn-menu-column">'; }
        echo '<nav class="cdn-nav" data-layout="' . esc_attr( $layout ) . '" aria-label="' . esc_attr( $s['label'] ?: 'Main navigation' ) . '" data-collapse="' . esc_attr( $collapse ) . '" data-breakpoint="' . $breakpoint . '" data-trigger="' . esc_attr( $s['open_on'] ) . '" data-align="' . esc_attr( $s['panel_align'] ) . '" data-scroll-colors="' . $scroll_colors . '" data-scroll-threshold="' . $scroll_threshold . '">';
        echo '<button class="cdn-mobile-toggle" type="button" aria-expanded="false" aria-controls="' . esc_attr( $prefix . 'root' ) . '">';
        $this->icon( $s['toggle_icon'] ?? array(), '☰' ); echo '<span>' . esc_html( $s['mobile_label'] ?: 'Menu' ) . '</span></button>';
        $line = '';
        if ( 'yes' === ( $s['underline_enabled'] ?? '' ) ) {
            $states = array();
            foreach ( array( 'open', 'current', 'hover' ) as $state ) {
                if ( 'yes' === ( $s[ 'underline_' . $state ] ?? '' ) ) {
                    $states[] = $state;
                }
            }
            if ( $states ) {
                $line = ' data-underline="' . implode( ' ', $states ) . '" data-draw="' . esc_attr( $s['underline_direction'] ?? 'left' ) . '"';
            }
        }
        echo '<ul class="cdn-root" id="' . esc_attr( $prefix . 'root' ) . '"' . $line . '>';
        foreach ( $children[0] ?? array() as $item ) {
            echo '<li>'; $this->row( $item, ! empty( $children[ $item->ID ] ), $s, $icons, $prefix, true );
            if ( ! empty( $children[ $item->ID ] ) ) {
                echo '<div class="cdn-dropdown"><div class="cdn-viewport">';
                $queue = array( $item ); $seen = array();
                while ( $queue ) {
                    $parent = array_shift( $queue ); if ( isset( $seen[ $parent->ID ] ) ) { continue; } $seen[ $parent->ID ] = true;
                    echo '<div class="cdn-panel" id="' . esc_attr( $prefix . $parent->ID ) . '" aria-label="' . esc_attr( $parent->title ) . '">';
                    if ( $parent->ID !== $item->ID ) {
                        echo '<button class="cdn-back" type="button">'; $this->icon( $s['back_icon'] ?? array(), '‹' );
                        $back_text = $s['back_label'] ?: 'Back';
                        if ( 'yes' === ( $s['show_back_parent_name'] ?? '' ) ) {
                            $back_text .= ' — ' . $parent->title;
                        }
                        echo '<span>' . esc_html( $back_text ) . '</span></button>';
                    }
                    echo '<ul>';
                    if ( ! empty( $parent->url ) && '#' !== trim( $parent->url ) ) {
                        echo '<li>'; $this->row( $parent, false, $s, $icons, $prefix, false, true ); echo '</li>';
                    }
                    foreach ( $children[ $parent->ID ] ?? array() as $child ) {
                        echo '<li>'; $this->row( $child, ! empty( $children[ $child->ID ] ), $s, $icons, $prefix ); echo '</li>';
                        if ( ! empty( $children[ $child->ID ] ) ) { $queue[] = $child; }
                    }
                    echo '</ul></div>';
                }
                echo '</div></div>';
            }
            echo '</li>';
        }
        echo '</ul></nav>';
        if ( $header ) { $this->header_actions( $s ); }
        if ( $composed ) { echo '</div>'; }
        if ( $header ) { echo '</div></div>'; }
    }
}
