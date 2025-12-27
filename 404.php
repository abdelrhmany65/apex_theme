<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package apex
 */

get_header();
?>

    <main id="primary" class="site-main">

        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                        <h1 class="display-1">404</h1>
                        <h1 class="mb-4"><?php esc_html_e( 'Page Not Found', 'apex' ); ?></h1>
                        <p class="mb-4">
                            <?php esc_html_e( 'We’re sorry, the page you have looked for does not exist in our website! Maybe go to our home page or try to use a search?', 'apex' ); ?>
                        </p>
                        <a class="btn btn-primary py-3 px-5 mt-4" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php esc_html_e( 'Go Back To Home', 'apex' ); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </main>

<?php
get_footer();