<?php
function apex_customize_register_footer( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_footer_section', array(
        'title'    => __('Footer Section', 'apex'),
        'priority' => 80,
    ));

    // Site Name / Logo Text
    $wp_customize->add_setting('apex_footer_logo_text', array(
        'default' => 'APEX',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_footer_logo_text', array(
        'label'   => __('Footer Logo Text', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'text',
    ));

    // Description
    $wp_customize->add_setting('apex_footer_desc', array(
        'default' => 'Diam dolor diam ipsum sit. Aliqu diam amet diam et eos...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_footer_desc', array(
        'label'   => __('Footer Description', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'textarea',
    ));

    // Social Links
    $socials = ['twitter','facebook','youtube','linkedin'];
    foreach ($socials as $social) {
        $wp_customize->add_setting("apex_footer_{$social}_link", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("apex_footer_{$social}_link", array(
            'label'   => ucfirst($social).' Link',
            'section' => 'apex_footer_section',
            'type'    => 'url',
        ));
    }

    // Address
    $wp_customize->add_setting('apex_footer_address', array(
        'default' => '123 Street, New York, USA',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_footer_address', array(
        'label'   => __('Address', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'text',
    ));

    // Phone
    $wp_customize->add_setting('apex_footer_phone', array(
        'default' => '+012 345 67890',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_footer_phone', array(
        'label'   => __('Phone', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'text',
    ));

    // Email
    $wp_customize->add_setting('apex_footer_email', array(
        'default' => 'info@example.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('apex_footer_email', array(
        'label'   => __('Email', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'email',
    ));

    // Quick Links (5 روابط)
    for ($i=1; $i<=5; $i++) {
        $wp_customize->add_setting("apex_footer_link{$i}_text", array(
            'default' => $i==1?'About Us':($i==2?'Contact Us':($i==3?'Our Services':($i==4?'Terms & Condition':'Support'))),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_footer_link{$i}_text", array(
            'label'   => __("Quick Link $i Text", 'apex'),
            'section' => 'apex_footer_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_footer_link{$i}_url", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("apex_footer_link{$i}_url", array(
            'label'   => __("Quick Link $i URL", 'apex'),
            'section' => 'apex_footer_section',
            'type'    => 'url',
        ));
    }

    // Newsletter Text
    $wp_customize->add_setting('apex_footer_newsletter_text', array(
        'default' => 'Dolor amet sit justo amet elitr clita ipsum elitr est.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_footer_newsletter_text', array(
        'label'   => __('Newsletter Text', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'textarea',
    ));

    // Copyright
    $wp_customize->add_setting('apex_footer_copyright', array(
        'default' => '&copy; Your Site Name, All Right Reserved.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('apex_footer_copyright', array(
        'label'   => __('Copyright Text', 'apex'),
        'section' => 'apex_footer_section',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'apex_customize_register_footer');
