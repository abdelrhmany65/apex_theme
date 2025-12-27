<?php

/* Template Name: Custom Contact Page */ 
get_header();


get_template_part('template-parts/pageheader');
get_template_part('template-parts/features');
echo do_shortcode('[apex_appointment_form]');
get_template_part('template-parts/testimonial');



get_footer();




?>