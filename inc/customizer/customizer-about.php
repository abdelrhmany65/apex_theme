<?php
function apex_customize_register_about( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_about_section', array(
        'title'    => __('About Section', 'apex'),
        'priority' => 45,
    ));

    // Image
    $wp_customize->add_setting('apex_about_image', array(
        'default' => get_template_directory_uri() . '/assets/img/about.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'apex_about_image', array(
        'label'   => __('About Image', 'apex'),
        'section' => 'apex_about_section',
    )));

    // Years Number
    $wp_customize->add_setting('apex_about_years_number', array(
        'default' => '25',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('apex_about_years_number', array(
        'label'   => __('Years Number', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'number',
    ));

    // Years Text
    $wp_customize->add_setting('apex_about_years_text', array(
        'default' => 'Years',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_about_years_text', array(
        'label'   => __('Years Text', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'text',
    ));

    // Experience Text
    $wp_customize->add_setting('apex_about_experience_text', array(
        'default' => 'Experience',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_about_experience_text', array(
        'label'   => __('Experience Text', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'text',
    ));

    // Small Title
    $wp_customize->add_setting('apex_about_small_title', array(
        'default' => 'About Us',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_about_small_title', array(
        'label'   => __('Small Title', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'text',
    ));

    // Big Title
    $wp_customize->add_setting('apex_about_big_title', array(
        'default' => 'Unique Solutions For Residentials & Industries!',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_about_big_title', array(
        'label'   => __('Big Title', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'text',
    ));

    // Paragraph 1
    $wp_customize->add_setting('apex_about_paragraph1', array(
        'default' => 'Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_about_paragraph1', array(
        'label'   => __('Paragraph 1', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'textarea',
    ));

    // Paragraph 2
    $wp_customize->add_setting('apex_about_paragraph2', array(
        'default' => 'Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_about_paragraph2', array(
        'label'   => __('Paragraph 2', 'apex'),
        'section' => 'apex_about_section',
        'type'    => 'textarea',
    ));

    // Features (3 نقاط)
    for ($i=1; $i<=3; $i++) {
        $wp_customize->add_setting("apex_about_feature_$i", array(
            'default' => $i==1 ? 'Ontime at services' : ($i==2 ? '24/7 hours services' : 'Verified professionals'),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_about_feature_$i", array(
            'label'   => __("Feature $i", 'apex'),
            'section' => 'apex_about_section',
            'type'    => 'text',
        ));
    }
}
add_action('customize_register', 'apex_customize_register_about');
