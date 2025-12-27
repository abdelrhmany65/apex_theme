<?php
function apex_customize_register_pageheader( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_pageheader_section', array(
        'title'    => __('Page Header Settings', 'apex'),
        'priority' => 35,
    ));

    // Title
    $wp_customize->add_setting('apex_pageheader_title', array(
        'default'           => 'Page',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_pageheader_title', array(
        'label'   => __('Default Header Title', 'apex'),
        'description' => __('This title appears if the page title is not found.', 'apex'),
        'section' => 'apex_pageheader_section',
        'type'    => 'text',
    ));

    // Breadcrumb Home
    $wp_customize->add_setting('apex_pageheader_breadcrumb_home', array(
        'default'           => 'Home',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_pageheader_breadcrumb_home', array(
        'label'   => __('Breadcrumb Home Text', 'apex'),
        'section' => 'apex_pageheader_section',
        'type'    => 'text',
    ));

    // Breadcrumb Pages
    $wp_customize->add_setting('apex_pageheader_breadcrumb_pages', array(
        'default'           => 'Pages',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_pageheader_breadcrumb_pages', array(
        'label'   => __('Breadcrumb Pages Text', 'apex'),
        'section' => 'apex_pageheader_section',
        'type'    => 'text',
    ));

    // Breadcrumb Current
    $wp_customize->add_setting('apex_pageheader_breadcrumb_current', array(
        'default'           => 'Testimonial',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_pageheader_breadcrumb_current', array(
        'label'   => __('Breadcrumb Current Page Text', 'apex'),
        'section' => 'apex_pageheader_section',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'apex_customize_register_pageheader');
