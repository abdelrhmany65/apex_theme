<?php
function apex_customize_register_facts( $wp_customize ) {

    // Section
    $wp_customize->add_section('apex_facts_section', array(
        'title'    => __('Facts Section', 'apex'),
        'priority' => 50,
    ));

    // عدد العناصر
    $wp_customize->add_setting('apex_facts_count', array(
        'default' => 4,
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('apex_facts_count', array(
        'label'   => __('Number of Facts', 'apex'),
        'section' => 'apex_facts_section',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 10,
        ),
    ));

    // إعدادات العناصر
    $default_titles = ['Construction','Mechanical','Architecture','Interior Design'];
    for ($i=1; $i<=10; $i++) {
        $wp_customize->add_setting("apex_fact{$i}_image", array(
            'default' => get_template_directory_uri() . "/assets/img/fact-$i.jpg",
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "apex_fact{$i}_image", array(
            'label'   => __("Fact $i Image", 'apex'),
            'section' => 'apex_facts_section',
        )));

        $wp_customize->add_setting("apex_fact{$i}_number", array(
            'default' => sprintf("%02d", $i),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_fact{$i}_number", array(
            'label'   => __("Fact $i Number", 'apex'),
            'section' => 'apex_facts_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_fact{$i}_title", array(
            'default' => $default_titles[$i-1] ?? "Fact Title $i",
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("apex_fact{$i}_title", array(
            'label'   => __("Fact $i Title", 'apex'),
            'section' => 'apex_facts_section',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("apex_fact{$i}_desc", array(
            'default' => 'Aliqu diam amet diam et eos erat ipsum lorem stet lorem sit clita duo justo erat amet',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("apex_fact{$i}_desc", array(
            'label'   => __("Fact $i Description", 'apex'),
            'section' => 'apex_facts_section',
            'type'    => 'textarea',
        ));

        $wp_customize->add_setting("apex_fact{$i}_link", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("apex_fact{$i}_link", array(
            'label'   => __("Fact $i Link", 'apex'),
            'section' => 'apex_facts_section',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'apex_customize_register_facts');
