<?php
function apex_customize_register_testimonial( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_testimonial_section', array(
        'title'    => __('Testimonial Section', 'apex'),
        'priority' => 75,
    ));

    // Small Title
    $wp_customize->add_setting('apex_testimonial_small_title', array(
        'default' => 'Testimonial',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_testimonial_small_title', array(
        'label'   => __('Small Title', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'text',
    ));

    // Big Title
    $wp_customize->add_setting('apex_testimonial_big_title', array(
        'default' => 'What Our Happy Clients Say!',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_testimonial_big_title', array(
        'label'   => __('Big Title', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'text',
    ));

    // Description
    $wp_customize->add_setting('apex_testimonial_desc', array(
        'default' => 'Diam dolor diam ipsum sit. Aliqu diam amet diam et eos...',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('apex_testimonial_desc', array(
        'label'   => __('Description', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'textarea',
    ));

    // Stats
    $wp_customize->add_setting('apex_testimonial_clients_number', array(
        'default' => '123+',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_testimonial_clients_number', array(
        'label'   => __('Happy Clients Number', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_testimonial_clients_text', array(
        'default' => 'Happy Clients',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_testimonial_clients_text', array(
        'label'   => __('Happy Clients Text', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_testimonial_projects_number', array(
        'default' => '123+',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_testimonial_projects_number', array(
        'label'   => __('Projects Done Number', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('apex_testimonial_projects_text', array(
        'default' => 'Projects Done',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('apex_testimonial_projects_text', array(
        'label'   => __('Projects Done Text', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'text',
    ));

    // Number of Testimonials
    $wp_customize->add_setting('apex_testimonial_count', array(
        'default' => 2,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('apex_testimonial_count', array(
        'label'   => __('Number of Testimonials', 'apex'),
        'section' => 'apex_testimonial_section',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 10,
        ),
    ));

    // Testimonials Items
    for ($i=1; $i<=10; $i++) {
        $wp_customize->add_setting("apex_testimonial{$i}_image", array(
            'default' => get_template_directory_uri() . "/assets/img/testimonial-$i.jpg",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "apex_testimonial{$i}_image", array(
            'label'   => __("Testimonial $i Image", 'apex'),
            'section' => 'apex_testimonial_section',
        )));

        $wp_customize->add_setting("apex_testimonial{$i}_text", array(
            'default' => 'Default testimonial text...',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("apex_testimonial{$i}_text", array(
            'label'   => __("Testimonial $i Text", 'apex'),
            'section' => 'apex_testimonial_section',
            'type'    => 'textarea',
        ));

        $wp_customize->add_setting("apex_testimonial{$i}_name", array(
            'default' => 'Client Name',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_testimonial{$i}_name", array(
            'label'   => __("Testimonial $i Name", 'apex'),
            'section' => 'apex_testimonial_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_testimonial{$i}_role", array(
            'default' => 'Profession',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_testimonial{$i}_role", array(
            'label'   => __("Testimonial $i Role", 'apex'),
            'section' => 'apex_testimonial_section',
            'type'    => 'text',
        ));
    }
}
add_action('customize_register', 'apex_customize_register_testimonial');
