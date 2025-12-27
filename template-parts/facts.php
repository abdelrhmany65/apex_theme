<div class="container-fluid my-5 px-0">
  <div class="row g-0">
    <?php 
    $facts_count = get_theme_mod('apex_facts_count', 4);

    for ($i = 1; $i <= $facts_count; $i++): ?>
      
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 wow fadeIn"
           data-wow-delay="<?php echo esc_attr($i * 0.2); ?>s">

        <div class="position-relative h-100">
          <img class="img-fluid w-100"
               src="<?php echo esc_url(
                   get_theme_mod("apex_fact{$i}_image", get_template_directory_uri()."/assets/img/fact-$i.jpg")
               ); ?>"
               alt="" />

          <div class="facts-overlay">
            <h1 class="display-1">
              <?php echo esc_html(
                  get_theme_mod("apex_fact{$i}_number", sprintf("%02d", $i))
              ); ?>
            </h1>

            <h4 class="text-white mb-3">
              <?php echo esc_html(
                  get_theme_mod("apex_fact{$i}_title", "Fact Title $i")
              ); ?>
            </h4>

            <p class="text-white">
              <?php echo esc_html(
                  get_theme_mod("apex_fact{$i}_desc", 'Default description...')
              ); ?>
            </p>

            <a class="text-white small"
               href="<?php echo esc_url(
                   get_theme_mod("apex_fact{$i}_link", '#')
               ); ?>">
              READ MORE <i class="fa fa-arrow-right ms-2"></i>
            </a>
          </div>
        </div>

      </div>

    <?php endfor; ?>
  </div>
</div>
