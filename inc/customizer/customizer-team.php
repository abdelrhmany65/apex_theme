<?php
function apex_customize_register_team( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_team_section', array(
        'title'    => __('Team Section', 'apex'),
        'priority' => 70,
    ));

    // Small Title
    $wp_customize->add_setting('apex_team_small_title', array(
        'default' => 'Our Team',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_team_small_title', array(
        'label'   => __('Small Title', 'apex'),
        'section' => 'apex_team_section',
        'type'    => 'text',
    ));

    // Big Title
    $wp_customize->add_setting('apex_team_big_title', array(
        'default' => 'Our Expert Worker',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_team_big_title', array(
        'label'   => __('Big Title', 'apex'),
        'section' => 'apex_team_section',
        'type'    => 'text',
    ));

    // Description
    $wp_customize->add_setting('apex_team_desc', array(
        'default' => 'Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_team_desc', array(
        'label'   => __('Description', 'apex'),
        'section' => 'apex_team_section',
        'type'    => 'textarea',
    ));

    // Number of Team Members
    $wp_customize->add_setting('apex_team_count', array(
        'default' => 3,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('apex_team_count', array(
        'label'   => __('Number of Team Members', 'apex'),
        'section' => 'apex_team_section',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 12,
        ),
    ));

    // Team Members
    for ($i=1; $i<=12; $i++) {
        $wp_customize->add_setting("apex_team{$i}_image", array(
            'default' => get_template_directory_uri() . "/assets/img/team-$i.jpg",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "apex_team{$i}_image", array(
            'label'   => __("Team Member $i Image", 'apex'),
            'section' => 'apex_team_section',
        )));

        $wp_customize->add_setting("apex_team{$i}_name", array(
            'default' => 'Full Name',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_team{$i}_name", array(
            'label'   => __("Team Member $i Name", 'apex'),
            'section' => 'apex_team_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_team{$i}_role", array(
            'default' => 'Engineer',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_team{$i}_role", array(
            'label'   => __("Team Member $i Role", 'apex'),
            'section' => 'apex_team_section',
            'type'    => 'text',
        ));
    }
}
add_action('customize_register', 'apex_customize_register_team');
