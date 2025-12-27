<div class="container-xxl py-5">
  <div class="container">
    <div class="row g-5 align-items-end mb-5">
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
        <div class="border-start border-5 border-primary ps-4">
          <h6 class="text-body text-uppercase mb-2">
            <?php echo get_theme_mod('apex_team_small_title', 'Our Team'); ?>
          </h6>
          <h1 class="display-6 mb-0">
            <?php echo get_theme_mod('apex_team_big_title', 'Our Expert Worker'); ?>
          </h1>
        </div>
      </div>
      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
        <p class="mb-0">
          <?php echo get_theme_mod('apex_team_desc', 'Default description...'); ?>
        </p>
      </div>
    </div>
    <div class="row g-4">
      <?php 
      $team_count = get_theme_mod('apex_team_count', 3);
      for ($i=1; $i<=$team_count; $i++): ?>
        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo $i*0.2; ?>s">
          <div class="team-item position-relative">
            <img class="img-fluid"
                 src="<?php echo get_theme_mod("apex_team{$i}_image", get_template_directory_uri()."/assets/img/team-$i.jpg"); ?>"
                 alt="" />
            <div class="team-text bg-white p-4">
              <h5><?php echo get_theme_mod("apex_team{$i}_name", 'Full Name'); ?></h5>
              <span><?php echo get_theme_mod("apex_team{$i}_role", 'Engineer'); ?></span>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</div>
