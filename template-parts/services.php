<div class="container-xxl py-5">
  <div class="container">
    <div class="row g-5 align-items-end mb-5">
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="border-start border-5 border-primary ps-4">
          <h6 class="text-body text-uppercase mb-2">
            <?php echo get_theme_mod('apex_services_small_title', 'Our Services'); ?>
          </h6>
          <h1 class="display-6 mb-0">
            <?php echo get_theme_mod('apex_services_big_title', 'Construction And Renovation Solutions'); ?>
          </h1>
        </div>
      </div>
      <div class="col-lg-6 text-lg-end wow fadeInUp" data-wow-delay="0.3s">
        <a class="btn btn-primary py-3 px-5" href="<?php echo get_theme_mod('apex_services_button_link', '#'); ?>">
          <?php echo get_theme_mod('apex_services_button_text', 'More Services'); ?>
        </a>
      </div>
    </div>
    <div class="row g-4 justify-content-center">
      <?php 
      $services_count = get_theme_mod('apex_services_count', 6);
      for ($i=1; $i<=$services_count; $i++): ?>
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo $i*0.2; ?>s">
          <div class="service-item bg-light overflow-hidden h-100">
            <img class="img-fluid"
                 src="<?php echo get_theme_mod("apex_service{$i}_image", get_template_directory_uri()."/assets/img/service-$i.jpg"); ?>"
                 alt="" />
            <div class="service-text position-relative text-center h-100 p-4">
              <h5 class="mb-3"><?php echo get_theme_mod("apex_service{$i}_title", "Service Title $i"); ?></h5>
              <p><?php echo get_theme_mod("apex_service{$i}_desc", 'Default description...'); ?></p>
              <a class="small" href="<?php echo get_theme_mod("apex_service{$i}_link", '#'); ?>">
                READ MORE<i class="fa fa-arrow-right ms-3"></i>
              </a>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</div>
