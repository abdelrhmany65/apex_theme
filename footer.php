<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package apex
 */

?>

<div class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
  <div class="container py-5">
    <div class="row g-5">
      <div class="col-lg-3 col-md-6">
        <h1 class="text-white mb-4">
          <i class="fa fa-building text-primary me-3"></i><?php echo get_theme_mod('apex_footer_logo_text','APEX'); ?>
        </h1>
        <p><?php echo get_theme_mod('apex_footer_desc','Default description...'); ?></p>
        <div class="d-flex pt-2">
          <a class="btn btn-square btn-outline-primary me-1" href="<?php echo get_theme_mod('apex_footer_twitter_link','#'); ?>"><i class="fab fa-twitter"></i></a>
          <a class="btn btn-square btn-outline-primary me-1" href="<?php echo get_theme_mod('apex_footer_facebook_link','#'); ?>"><i class="fab fa-facebook-f"></i></a>
          <a class="btn btn-square btn-outline-primary me-1" href="<?php echo get_theme_mod('apex_footer_youtube_link','#'); ?>"><i class="fab fa-youtube"></i></a>
          <a class="btn btn-square btn-outline-primary me-0" href="<?php echo get_theme_mod('apex_footer_linkedin_link','#'); ?>"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <h4 class="text-light mb-4">Address</h4>
        <p><i class="fa fa-map-marker-alt me-3"></i><?php echo get_theme_mod('apex_footer_address','123 Street, New York, USA'); ?></p>
        <p><i class="fa fa-phone-alt me-3"></i><?php echo get_theme_mod('apex_footer_phone','+012 345 67890'); ?></p>
        <p><i class="fa fa-envelope me-3"></i><?php echo get_theme_mod('apex_footer_email','info@example.com'); ?></p>
      </div>
      <div class="col-lg-3 col-md-6">
        <h4 class="text-light mb-4">Quick Links</h4>
        <?php for($i=1;$i<=5;$i++): ?>
          <a class="btn btn-link" href="<?php echo get_theme_mod("apex_footer_link{$i}_url","#"); ?>">
            <?php echo get_theme_mod("apex_footer_link{$i}_text","Link $i"); ?>
          </a>
        <?php endfor; ?>
      </div>
      <div class="col-lg-3 col-md-6">
        <h4 class="text-light mb-4">Newsletter</h4>
        <p><?php echo get_theme_mod('apex_footer_newsletter_text','Default newsletter text...'); ?></p>
        <div class="position-relative mx-auto" style="max-width: 400px">
          <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email" />
          <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
		</div>
	</div>
</div>

<?php wp_footer(); ?>

</body>
</html>
