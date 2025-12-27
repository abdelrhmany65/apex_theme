<div class="container-xxl py-5">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="border-start border-5 border-primary ps-4 mb-5">
          <h6 class="text-body text-uppercase mb-2">
            <?php echo get_theme_mod('apex_testimonial_small_title', 'Testimonial'); ?>
          </h6>
          <h1 class="display-6 mb-0">
            <?php echo get_theme_mod('apex_testimonial_big_title', 'What Our Happy Clients Say!'); ?>
          </h1>
        </div>
        <p class="mb-4">
          <?php echo get_theme_mod('apex_testimonial_desc', 'Default description...'); ?>
        </p>
        <div class="row g-4">
          <div class="col-sm-6">
            <div class="d-flex align-items-center mb-2">
              <i class="fa fa-users fa-2x text-primary flex-shrink-0"></i>
              <h1 class="ms-3 mb-0"><?php echo get_theme_mod('apex_testimonial_clients_number', '123+'); ?></h1>
            </div>
            <h5 class="mb-0"><?php echo get_theme_mod('apex_testimonial_clients_text', 'Happy Clients'); ?></h5>
          </div>
          <div class="col-sm-6">
            <div class="d-flex align-items-center mb-2">
              <i class="fa fa-check fa-2x text-primary flex-shrink-0"></i>
              <h1 class="ms-3 mb-0"><?php echo get_theme_mod('apex_testimonial_projects_number', '123+'); ?></h1>
            </div>
            <h5 class="mb-0"><?php echo get_theme_mod('apex_testimonial_projects_text', 'Projects Done'); ?></h5>
          </div>
        </div>
      </div>
      <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.5s">
        <div class="owl-carousel testimonial-carousel">
          <?php 
          $testimonial_count = get_theme_mod('apex_testimonial_count', 2);
          for ($i=1; $i<=$testimonial_count; $i++): ?>
            <div class="testimonial-item">
              <img class="img-fluid mb-4"
                   src="<?php echo get_theme_mod("apex_testimonial{$i}_image", get_template_directory_uri()."/assets/img/testimonial-$i.jpg"); ?>"
                   alt="" />
              <p class="fs-5">
                <?php echo get_theme_mod("apex_testimonial{$i}_text", 'Default testimonial text...'); ?>
              </p>
              <div class="bg-primary mb-3" style="width: 60px; height: 5px"></div>
              <h5><?php echo get_theme_mod("apex_testimonial{$i}_name", 'Client Name'); ?></h5>
              <span><?php echo get_theme_mod("apex_testimonial{$i}_role", 'Profession'); ?></span>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  </div>
</div>
