<?php
function apex_customize_register_services( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_services_section', array(
        'title'    => __('Services Section', 'apex'),
        'priority' => 60,
    ));

    // Small Title
    $wp_customize->add_setting('apex_services_small_title', array(
        'default' => 'Our Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_services_small_title', array(
        'label'   => __('Small Title', 'apex'),
        'section' => 'apex_services_section',
        'type'    => 'text',
    ));

    // Big Title
    $wp_customize->add_setting('apex_services_big_title', array(
        'default' => 'Construction And Renovation Solutions',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_services_big_title', array(
        'label'   => __('Big Title', 'apex'),
        'section' => 'apex_services_section',
        'type'    => 'text',
    ));

    // Button Text
    $wp_customize->add_setting('apex_services_button_text', array(
        'default' => 'More Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_services_button_text', array(
        'label'   => __('Button Text', 'apex'),
        'section' => 'apex_services_section',
        'type'    => 'text',
    ));

    // Button Link
    $wp_customize->add_setting('apex_services_button_link', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('apex_services_button_link', array(
        'label'   => __('Button Link', 'apex'),
        'section' => 'apex_services_section',
        'type'    => 'url',
    ));

    // Number of Services
    $wp_customize->add_setting('apex_services_count', array(
        'default' => 6,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('apex_services_count', array(
        'label'   => __('Number of Services', 'apex'),
        'section' => 'apex_services_section',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 12,
        ),
    ));

    // Services Items
    $default_titles = [
        'Building Construction',
        'Home Maintenance',
        'Renovation and Painting',
        'Wiring and Installation',
        'Tiling and Painting',
        'Interior Design'
    ];

    for ($i=1; $i<=12; $i++) {
        $wp_customize->add_setting("apex_service{$i}_image", array(
            'default' => get_template_directory_uri() . "/assets/img/service-$i.jpg",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "apex_service{$i}_image", array(
            'label'   => __("Service $i Image", 'apex'),
            'section' => 'apex_services_section',
        )));

        $wp_customize->add_setting("apex_service{$i}_title", array(
            'default' => $default_titles[$i-1] ?? "Service Title $i",
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_service{$i}_title", array(
            'label'   => __("Service $i Title", 'apex'),
            'section' => 'apex_services_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_service{$i}_desc", array(
            'default' => 'Tempor erat elitr rebum at clita dolor diam ipsum sit diam amet diam et eos',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("apex_service{$i}_desc", array(
            'label'   => __("Service $i Description", 'apex'),
            'section' => 'apex_services_section',
            'type'    => 'textarea',
        ));

        $wp_customize->add_setting("apex_service{$i}_link", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("apex_service{$i}_link", array(
            'label'   => __("Service $i Link", 'apex'),
            'section' => 'apex_services_section',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'apex_customize_register_services');
