<?php
function apex_customize_register_topbar( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_topbar_section', array(
        'title'    => __('Topbar Settings', 'apex'),
        'priority' => 30,
    ));

    // Phone
    $wp_customize->add_setting('apex_topbar_phone', array(
        'default' => '+012 345 6789',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_topbar_phone', array(
        'label'   => __('Phone Number', 'apex'),
        'section' => 'apex_topbar_section',
        'type'    => 'text',
    ));

    // Email
    $wp_customize->add_setting('apex_topbar_email', array(
        'default' => 'info@example.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('apex_topbar_email', array(
        'label'   => __('Email Address', 'apex'),
        'section' => 'apex_topbar_section',
        'type'    => 'text',
    ));

    // Hours
    $wp_customize->add_setting('apex_topbar_hours', array(
        'default' => 'Mon - Fri : 09 AM - 09 PM',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_topbar_hours', array(
        'label'   => __('Working Hours', 'apex'),
        'section' => 'apex_topbar_section',
        'type'    => 'text',
    ));

    // Social Links
    $socials = ['facebook','twitter','linkedin','instagram'];
    foreach($socials as $social){
        $wp_customize->add_setting("apex_topbar_$social", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("apex_topbar_$social", array(
            'label'   => ucfirst($social) . ' URL',
            'section' => 'apex_topbar_section',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'apex_customize_register_topbar');
