<?php

/* Template Name: Custom services Page */ 
get_header();


get_template_part('template-parts/pageheader');
get_template_part('template-parts/services');
echo do_shortcode('[apex_appointment_form]');

get_footer();




?>