<?php
function apex_customize_register_carousel( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_carousel_section', array(
        'title'    => __('Homepage Carousel', 'apex'),
        'priority' => 40,
    ));

    // نعمل إعدادات لسلايد 1
    $wp_customize->add_setting('apex_carousel1_image', array(
        'default' => get_template_directory_uri() . '/assets/img/carousel-1.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'apex_carousel1_image', array(
        'label'   => __('Slide 1 Image', 'apex'),
        'section' => 'apex_carousel_section',
    )));

    $wp_customize->add_setting('apex_carousel1_subtitle', array(
        'default' => 'Welcome to Apex',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_carousel1_subtitle', array(
        'label'   => __('Slide 1 Subtitle', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_carousel1_title', array(
        'default' => 'A Construction & Renovation Company',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_carousel1_title', array(
        'label'   => __('Slide 1 Title', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_carousel1_breadcrumb', array(
        'default' => 'Commercial,Residential,Industrial',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_carousel1_breadcrumb', array(
        'label'   => __('Slide 1 Breadcrumb (comma separated)', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_carousel1_button', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('apex_carousel1_button', array(
        'label'   => __('Slide 1 Button URL', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'url',
    ));

    // نكرر نفس الإعدادات لسلايد 2
    $wp_customize->add_setting('apex_carousel2_image', array(
        'default' => get_template_directory_uri() . '/assets/img/carousel-2.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'apex_carousel2_image', array(
        'label'   => __('Slide 2 Image', 'apex'),
        'section' => 'apex_carousel_section',
    )));

    $wp_customize->add_setting('apex_carousel2_subtitle', array(
        'default' => 'Welcome to Apex',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_carousel2_subtitle', array(
        'label'   => __('Slide 2 Subtitle', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_carousel2_title', array(
        'default' => 'Professional Tiling & Painting Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_carousel2_title', array(
        'label'   => __('Slide 2 Title', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_carousel2_breadcrumb', array(
        'default' => 'Commercial,Residential,Industrial',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_carousel2_breadcrumb', array(
        'label'   => __('Slide 2 Breadcrumb (comma separated)', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_carousel2_button', array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('apex_carousel2_button', array(
        'label'   => __('Slide 2 Button URL', 'apex'),
        'section' => 'apex_carousel_section',
        'type'    => 'url',
    ));
}
add_action('customize_register', 'apex_customize_register_carousel');
