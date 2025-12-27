<?php
function apex_customize_register_appointment( $wp_customize ) {
    $wp_customize->add_section('apex_appointment_section', array(
        'title'    => __('Appointment Section', 'apex'),
        'priority' => 65,
    ));

    $wp_customize->add_setting('apex_appointment_small_title', array(
        'default' => 'Appointment',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_appointment_small_title', array(
        'label'   => __('Small Title', 'apex'),
        'section' => 'apex_appointment_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_appointment_big_title', array(
        'default' => 'A Company Involved In Service And Maintenance',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_appointment_big_title', array(
        'label'   => __('Big Title', 'apex'),
        'section' => 'apex_appointment_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_appointment_desc', array(
        'default' => 'Default description...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_appointment_desc', array(
        'label'   => __('Description', 'apex'),
        'section' => 'apex_appointment_section',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'apex_customize_register_appointment');
