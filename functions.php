<?php
/**
 * apex functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package apex
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function apex_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on apex, use a find and replace
		* to change 'apex' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'apex', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'header' => esc_html__( 'Header Menu', 'apex' ),
			'footer' => esc_html__( 'Footer Menu', 'apex' ),

		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'apex_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'apex_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function apex_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'apex_content_width', 640 );
}
add_action( 'after_setup_theme', 'apex_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function apex_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'apex' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'apex' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'apex_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function apex_scripts() {
    // Main theme stylesheet
    wp_enqueue_style( 'apex-style', get_stylesheet_uri(), array(), _S_VERSION );
    wp_style_add_data( 'apex-style', 'rtl', 'replace' );

    // Google Fonts
    wp_enqueue_style( 'apex-google-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600;700&display=swap', array(), null );

    // Icon Fonts
    wp_enqueue_style( 'apex-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css', array(), '5.10.0' );
    wp_enqueue_style( 'apex-bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css', array(), '1.4.1' );

    // Libraries Stylesheets (from assets)
    wp_enqueue_style( 'apex-animate', get_template_directory_uri() . '/assets/lib/animate/animate.min.css', array(), null );
    wp_enqueue_style( 'apex-owlcarousel', get_template_directory_uri() . '/assets/lib/owlcarousel/assets/owl.carousel.min.css', array(), null );

    // Bootstrap & Template Stylesheets
    wp_enqueue_style( 'apex-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.0.0' );
    wp_enqueue_style( 'apex-main-style', get_template_directory_uri() . '/assets/css/style.css', array(), _S_VERSION );

    // Navigation script (default from _s)
    wp_enqueue_script( 'apex-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

    // JavaScript Libraries (from assets)
    wp_enqueue_script( 'apex-bootstrap-bundle', 'https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js', array(), '5.0.0', true );
    wp_enqueue_script( 'apex-wow', get_template_directory_uri() . '/assets/lib/wow/wow.min.js', array(), null, true );
    wp_enqueue_script( 'apex-easing', get_template_directory_uri() . '/assets/lib/easing/easing.min.js', array(), null, true );
    wp_enqueue_script( 'apex-waypoints', get_template_directory_uri() . '/assets/lib/waypoints/waypoints.min.js', array(), null, true );
    wp_enqueue_script( 'apex-owlcarousel', get_template_directory_uri() . '/assets/lib/owlcarousel/owl.carousel.min.js', array(), null, true );
	wp_enqueue_script( 'apex-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery','apex-wow','apex-easing','apex-waypoints','apex-owlcarousel'), _S_VERSION, true );

	wp_localize_script( 'apex-main', 'ajax_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' )
    ));
    // Keep WordPress default jQuery (no need to enqueue external one)
    wp_enqueue_script( 'jquery' );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'apex_scripts' );


/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/customizer/custom-header.php';
require get_template_directory() . '/inc/customizer/customizer-topbar.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';
/**
 * Walker للـ Bootstrap.
 */
require get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';
require get_template_directory() . '/inc/customizer/customizer-carousel.php';
require get_template_directory() . '/inc/customizer/customizer-about.php';
require get_template_directory() . '/inc/customizer/customizer-facts.php';
require get_template_directory() . '/inc/customizer/customizer-features.php';
require get_template_directory() . '/inc/customizer/customizer-services.php';
require get_template_directory() . '/inc/customizer/customizer-team.php';
require get_template_directory() . '/inc/customizer/customizer-testimonial.php';
require get_template_directory() . '/inc/customizer/customizer-footer.php';


// appointment 
require get_template_directory() . '/inc/appointment/appointment-db.php';
require get_template_directory() . '/inc/appointment/appointment-shortcode.php';
require get_template_directory() . '/inc/appointment/appointment-admin.php';
require get_template_directory() . '/inc/appointment/customizer-appointment.php';



/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

