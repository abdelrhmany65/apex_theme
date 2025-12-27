<?php
function apex_customize_register_features( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_features_section', array(
        'title'    => __('Features Section', 'apex'),
        'priority' => 55,
    ));

    // Small Title
    $wp_customize->add_setting('apex_features_small_title', array(
        'default' => 'Why Choose Us!',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_features_small_title', array(
        'label'   => __('Small Title', 'apex'),
        'section' => 'apex_features_section',
        'type'    => 'text',
    ));

    // Big Title
    $wp_customize->add_setting('apex_features_big_title', array(
        'default' => 'Our Specialization And Company Features',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_features_big_title', array(
        'label'   => __('Big Title', 'apex'),
        'section' => 'apex_features_section',
        'type'    => 'text',
    ));

    // Description
    $wp_customize->add_setting('apex_features_desc', array(
        'default' => 'Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_features_desc', array(
        'label'   => __('Description', 'apex'),
        'section' => 'apex_features_section',
        'type'    => 'textarea',
    ));

    // Features (4 عناصر)
    $default_titles = [
        'Large number of services provided',
        '25+ years of professional experience',
        'A large number of grateful customers',
        'Always reliable and affordable prices'
    ];
    $default_desc = 'Magna sea eos sit dolor, ipsum amet ipsum lorem diam';

    for ($i=1; $i<=4; $i++) {
        $wp_customize->add_setting("apex_feature{$i}_title", array(
            'default' => $default_titles[$i-1],
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_feature{$i}_title", array(
            'label'   => __("Feature $i Title", 'apex'),
            'section' => 'apex_features_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_feature{$i}_desc", array(
            'default' => $default_desc,
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("apex_feature{$i}_desc", array(
            'label'   => __("Feature $i Description", 'apex'),
            'section' => 'apex_features_section',
            'type'    => 'textarea',
        ));
    }

    // Image
    $wp_customize->add_setting('apex_features_image', array(
        'default' => get_template_directory_uri() . '/assets/img/feature.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'apex_features_image', array(
        'label'   => __('Right Side Image', 'apex'),
        'section' => 'apex_features_section',
    )));

    // Years Number
    $wp_customize->add_setting('apex_features_years_number', array(
        'default' => '25',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('apex_features_years_number', array(
        'label'   => __('Years Number', 'apex'),
        'section' => 'apex_features_section',
        'type'    => 'number',
    ));

    // Years Text
    $wp_customize->add_setting('apex_features_years_text', array(
        'default' => 'Years',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_features_years_text', array(
        'label'   => __('Years Text', 'apex'),
        'section' => 'apex_features_section',
        'type'    => 'text',
    ));

    // Experience Text
    $wp_customize->add_setting('apex_features_experience_text', array(
        'default' => 'Experience',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_features_experience_text', array(
        'label'   => __('Experience Text', 'apex'),
        'section' => 'apex_features_section',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'apex_customize_register_features');
