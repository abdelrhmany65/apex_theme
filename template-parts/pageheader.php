<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
  <div class="container text-center py-5">
    <h1 class="display-4 text-white animated slideInDown mb-4">
      <?php 
        if ( is_archive() ) {
            the_archive_title();
        } elseif ( is_search() ) {
            printf( esc_html__( 'Search Results for: %s', 'apex' ), '<span>' . get_search_query() . '</span>' );
        } elseif ( is_404() ) {
            echo esc_html__( 'Page Not Found', 'apex' );
        } else {
            echo single_post_title('', false) ?: get_theme_mod('apex_pageheader_title', 'Page');
        }
      ?>
    </h1>
    <nav aria-label="breadcrumb animated slideInDown">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item">
          <a class="text-white" href="<?php echo esc_url(home_url('/')); ?>">
            <?php echo get_theme_mod('apex_pageheader_breadcrumb_home', 'Home'); ?>
          </a>
        </li>
        <li class="breadcrumb-item text-primary active" aria-current="page">
          <?php 
            if ( is_archive() ) {
                echo esc_html__( 'Archives', 'apex' );
            } elseif ( is_search() ) {
                echo esc_html__( 'Search', 'apex' );
            } else {
                echo single_post_title('', false) ?: get_theme_mod('apex_pageheader_breadcrumb_current', 'Current');
            }
          ?>
        </li>
      </ol>
    </nav>
  </div>
</div>