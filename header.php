<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package apex
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'apex' ); ?></a>

    <header id="masthead" class="site-header">

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid bg-light p-0">
            <div class="row gx-0 d-none d-lg-flex">
                <div class="col-lg-7 px-5 text-start">
                    <div class="h-100 d-inline-flex align-items-center border-start border-end px-3">
                        <small class="fa fa-phone-alt me-2"></small>
                        <small><?php echo get_theme_mod('apex_topbar_phone', '+012 345 6789'); ?></small>
                    </div>
                    <div class="h-100 d-inline-flex align-items-center border-end px-3">
                        <small class="far fa-envelope-open me-2"></small>
                        <small><?php echo get_theme_mod('apex_topbar_email', 'info@example.com'); ?></small>
                    </div>
                    <div class="h-100 d-inline-flex align-items-center border-end px-3">
                        <small class="far fa-clock me-2"></small>
                        <small><?php echo get_theme_mod('apex_topbar_hours', 'Mon - Fri : 09 AM - 09 PM'); ?></small>
                    </div>
                </div>
                <div class="col-lg-5 px-5 text-end">
                    <div class="h-100 d-inline-flex align-items-center">
                        <a class="btn btn-square border-end border-start" href="<?php echo get_theme_mod('apex_topbar_facebook','#'); ?>"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square border-end" href="<?php echo get_theme_mod('apex_topbar_twitter','#'); ?>"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-square border-end" href="<?php echo get_theme_mod('apex_topbar_linkedin','#'); ?>"><i class="fab fa-linkedin-in"></i></a>
                        <a class="btn btn-square border-end" href="<?php echo get_theme_mod('apex_topbar_instagram','#'); ?>"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5 py-lg-0">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="navbar-brand d-flex align-items-center">
                <h1 class="m-0">
                    <i class="fa fa-building text-primary me-3"></i><?php bloginfo('name'); ?>
                </h1>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <?php
                    wp_nav_menu( array(
                        'theme_location' => 'header',
                        'menu_class'     => 'navbar-nav ms-auto py-3 py-lg-0',
                        'container'      => false,
                        'walker'         => new WP_Bootstrap_Navwalker(),
                    ) );
                ?>
            </div>
        </nav>
        <!-- Navbar End -->

    </header><!-- #masthead -->
