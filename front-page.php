<?php
get_header();
?>

<div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
  <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img class="w-100" src="<?php echo get_theme_mod('apex_carousel1_image', get_template_directory_uri().'/assets/img/carousel-1.jpg'); ?>" alt="Image" />
        <div class="carousel-caption">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-12 col-lg-10">
                <h5 class="text-light text-uppercase mb-3 animated slideInDown">
                  <?php echo get_theme_mod('apex_carousel1_subtitle', 'Welcome to Apex'); ?>
                </h5>
                <h1 class="display-2 text-light mb-3 animated slideInDown w-75">
                  <?php echo get_theme_mod('apex_carousel1_title', 'A Construction & Renovation Company'); ?>
                </h1>
                <ol class="breadcrumb mb-4 pb-2">
                  <?php 
                  $crumbs1 = explode(',', get_theme_mod('apex_carousel1_breadcrumb', 'Commercial,Residential,Industrial'));
                  foreach($crumbs1 as $crumb){
                      echo '<li class="breadcrumb-item fs-5 text-light">'.esc_html($crumb).'</li>';
                  }
                  ?>
                </ol>
                <a href="<?php echo get_theme_mod('apex_carousel1_button', '#'); ?>" class="coll carousel1_button btn btn-primary py-3 px-5">More Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <img class="w-100" src="<?php echo get_theme_mod('apex_carousel2_image', get_template_directory_uri().'/assets/img/carousel-2.jpg'); ?>" alt="Image" />
        <div class="carousel-caption">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-12 col-lg-10">
                <h5 class="text-light text-uppercase mb-3 animated slideInDown">
                  <?php echo get_theme_mod('apex_carousel2_subtitle', 'Welcome to Apex'); ?>
                </h5>
                <h1 class="display-2 text-light mb-3 animated slideInDown">
                  <?php echo get_theme_mod('apex_carousel2_title', 'Professional Tiling & Painting Services'); ?>
                </h1>
                <ol class="breadcrumb mb-4 pb-2">
                  <?php 
                  $crumbs2 = explode(',', get_theme_mod('apex_carousel2_breadcrumb', 'Commercial,Residential,Industrial'));
                  foreach($crumbs2 as $crumb){
                      echo '<li class="breadcrumb-item fs-5 text-light">'.esc_html($crumb).'</li>';
                  }
                  ?>
                </ol>
                <a href="<?php echo get_theme_mod('apex_carousel2_button', '#'); ?>" class="btn btn-primary py-3 px-5">More Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#header-carousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#header-carousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
    </div>

  </div>

<?php 
get_template_part('template-parts/about'); 
get_template_part('template-parts/facts');
get_template_part('template-parts/features');
get_template_part('template-parts/services');
echo do_shortcode('[apex_appointment_form]');
get_template_part('template-parts/team');
get_template_part('template-parts/testimonial');


?>



<?php get_footer();?>


