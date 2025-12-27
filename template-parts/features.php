<div class="container-xxl py-5">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="border-start border-5 border-primary ps-4 mb-5">
          <h6 class="text-body text-uppercase mb-2">
            <?php echo get_theme_mod('apex_features_small_title', 'Why Choose Us!'); ?>
          </h6>
          <h1 class="display-6 mb-0">
            <?php echo get_theme_mod('apex_features_big_title', 'Our Specialization And Company Features'); ?>
          </h1>
        </div>
        <p class="mb-5">
          <?php echo get_theme_mod('apex_features_desc', 'Tempor erat elitr rebum at clita...'); ?>
        </p>
        <div class="row gy-5 gx-4">
          <?php for ($i=1; $i<=4; $i++): ?>
            <div class="col-sm-6 wow fadeIn" data-wow-delay="<?php echo $i*0.1; ?>s">
              <div class="d-flex align-items-center mb-3">
                <i class="fa fa-check fa-2x text-primary flex-shrink-0 me-3"></i>
                <h6 class="mb-0"><?php echo get_theme_mod("apex_feature{$i}_title"); ?></h6>
              </div>
              <span><?php echo get_theme_mod("apex_feature{$i}_desc"); ?></span>
            </div>
          <?php endfor; ?>
        </div>
      </div>
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
        <div class="position-relative overflow-hidden ps-5 pt-5 h-100" style="min-height: 400px">
          <img class="position-absolute w-100 h-100"
               src="<?php echo get_theme_mod('apex_features_image', get_template_directory_uri().'/assets/img/feature.jpg'); ?>"
               alt=""
               style="object-fit: cover" />
          <div class="position-absolute top-0 start-0 bg-white pe-3 pb-3" style="width: 200px; height: 200px">
            <div class="d-flex flex-column justify-content-center text-center bg-primary h-100 p-3">
              <h1 class="text-white"><?php echo get_theme_mod('apex_features_years_number', '25'); ?></h1>
              <h2 class="text-white"><?php echo get_theme_mod('apex_features_years_text', 'Years'); ?></h2>
              <h5 class="text-white mb-0"><?php echo get_theme_mod('apex_features_experience_text', 'Experience'); ?></h5>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
