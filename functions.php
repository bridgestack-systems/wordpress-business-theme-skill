<?php
/**
 * ProBusiness Theme Functions
 *
 * @package ProBusiness
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'PROBUSINESS_VERSION', '1.0.0' );
define( 'PROBUSINESS_DIR', get_template_directory() );
define( 'PROBUSINESS_URI', get_template_directory_uri() );

/* ============================================
   THEME SETUP
   ============================================ */
function probusiness_setup() {
    // Text domain
    load_theme_textdomain( 'probusiness', PROBUSINESS_DIR . '/languages' );

    // HTML5 support
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    // Title tag
    add_theme_support( 'title-tag' );

    // Post thumbnails
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'probusiness-hero',     1920, 800,  true );
    add_image_size( 'probusiness-card',     800,  500,  true );
    add_image_size( 'probusiness-thumb',    400,  300,  true );
    add_image_size( 'probusiness-avatar',   100,  100,  true );

    // Custom logo
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Custom background
    add_theme_support( 'custom-background', [
        'default-color' => 'ffffff',
    ] );

    // Selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Gutenberg wide alignment
    add_theme_support( 'align-wide' );

    // Responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Register nav menus
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'probusiness' ),
        'footer-1' => __( 'Footer Column 1', 'probusiness' ),
        'footer-2' => __( 'Footer Column 2', 'probusiness' ),
        'footer-3' => __( 'Footer Column 3', 'probusiness' ),
    ] );
}
add_action( 'after_setup_theme', 'probusiness_setup' );

/* ============================================
   ENQUEUE SCRIPTS & STYLES
   ============================================ */
function probusiness_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'probusiness-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'probusiness-style',
        get_stylesheet_uri(),
        [ 'probusiness-fonts' ],
        PROBUSINESS_VERSION
    );

    // Main JS
    wp_enqueue_script(
        'probusiness-main',
        PROBUSINESS_URI . '/assets/js/main.js',
        [],
        PROBUSINESS_VERSION,
        true
    );

    // Contact form JS (only on pages/posts with the form)
    if ( is_front_page() || is_page_template( 'page-templates/template-contact.php' ) || is_page( 'contact' ) ) {
        wp_enqueue_script(
            'probusiness-contact',
            PROBUSINESS_URI . '/assets/js/contact-form.js',
            [ 'probusiness-main' ],
            PROBUSINESS_VERSION,
            true
        );
    }

    // Pass data to JS
    wp_localize_script( 'probusiness-main', 'ProBusinessData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'probusiness_contact_nonce' ),
        'strings' => [
            'sending'  => __( 'Sending...', 'probusiness' ),
            'success'  => __( 'Thank you! Your message has been sent.', 'probusiness' ),
            'error'    => __( 'Oops! Something went wrong. Please try again.', 'probusiness' ),
        ],
    ] );

    // Comment reply
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'probusiness_enqueue_assets' );

/* ============================================
   WIDGET AREAS
   ============================================ */
function probusiness_widgets_init() {
    $args_base = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="widget-title">',
        'after_title'   => '</h5>',
    ];

    register_sidebar( array_merge( $args_base, [
        'name'        => __( 'Sidebar', 'probusiness' ),
        'id'          => 'sidebar-1',
        'description' => __( 'Main sidebar widget area.', 'probusiness' ),
    ] ) );

    register_sidebar( array_merge( $args_base, [
        'name'        => __( 'Footer Column 1', 'probusiness' ),
        'id'          => 'footer-1',
        'description' => __( 'Footer first column.', 'probusiness' ),
    ] ) );

    register_sidebar( array_merge( $args_base, [
        'name'        => __( 'Footer Column 2', 'probusiness' ),
        'id'          => 'footer-2',
        'description' => __( 'Footer second column.', 'probusiness' ),
    ] ) );

    register_sidebar( array_merge( $args_base, [
        'name'        => __( 'Footer Column 3', 'probusiness' ),
        'id'          => 'footer-3',
        'description' => __( 'Footer third column.', 'probusiness' ),
    ] ) );
}
add_action( 'widgets_init', 'probusiness_widgets_init' );

/* ============================================
   INCLUDE MODULES
   ============================================ */
$includes = [
    '/inc/post-types.php',
    '/inc/custom-fields.php',
    '/inc/contact-form.php',
    '/inc/customizer.php',
    '/inc/admin-widget.php',
    '/inc/seo.php',
    '/inc/sample-content.php',
];
foreach ( $includes as $file ) {
    $path = PROBUSINESS_DIR . $file;
    if ( file_exists( $path ) ) {
        require_once $path;
    }
}

/* ============================================
   HELPER FUNCTIONS
   ============================================ */

/**
 * Get customizer option with fallback.
 */
function probusiness_get_option( string $key, $default = '' ) {
    return get_theme_mod( $key, $default );
}

/**
 * Output customizer color as CSS var override.
 */
function probusiness_dynamic_css() {
    $primary   = probusiness_get_option( 'primary_color', '#2563eb' );
    $secondary = probusiness_get_option( 'secondary_color', '#1e293b' );
    $accent    = probusiness_get_option( 'accent_color', '#f59e0b' );

    $css  = "<style id='probusiness-dynamic-css'>";
    $css .= ":root {";
    $css .= "--primary-color: {$primary};";
    $css .= "--primary-dark: " . probusiness_darken_hex( $primary, 15 ) . ";";
    $css .= "--secondary-color: {$secondary};";
    $css .= "--accent-color: {$accent};";
    $css .= "}";
    $css .= "</style>";

    echo $css; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'wp_head', 'probusiness_dynamic_css' );

/**
 * Darken a hex colour by a percentage.
 */
function probusiness_darken_hex( string $hex, int $percent ): string {
    $hex = ltrim( $hex, '#' );
    if ( strlen( $hex ) === 3 ) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    $r = hexdec( substr( $hex, 0, 2 ) );
    $g = hexdec( substr( $hex, 2, 2 ) );
    $b = hexdec( substr( $hex, 4, 2 ) );
    $factor = ( 100 - $percent ) / 100;
    return '#' . sprintf( '%02x%02x%02x',
        (int) round( $r * $factor ),
        (int) round( $g * $factor ),
        (int) round( $b * $factor )
    );
}

/**
 * Truncate a string with ellipsis.
 */
function probusiness_excerpt( string $str, int $words = 20 ): string {
    return wp_trim_words( $str, $words, '...' );
}

/**
 * Render star rating HTML.
 */
function probusiness_stars( int $rating = 5 ): string {
    $out = '<div class="testimonial-stars" aria-label="' . esc_attr( sprintf( __( '%d out of 5 stars', 'probusiness' ), $rating ) ) . '">';
    for ( $i = 1; $i <= 5; $i++ ) {
        $out .= '<span class="star" aria-hidden="true">' . ( $i <= $rating ? '★' : '☆' ) . '</span>';
    }
    $out .= '</div>';
    return $out;
}

/**
 * Get contact form submissions count.
 */
function probusiness_submission_count(): int {
    global $wpdb;
    $table = $wpdb->prefix . 'probusiness_contact';
    if ( $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table ) ) !== $table ) {
        return 0;
    }
    return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore
}

/* ============================================
   SCHEMA / STRUCTURED DATA
   ============================================ */
function probusiness_organization_schema() {
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'ProfessionalService',
        'name'        => get_bloginfo( 'name' ),
        'description' => get_bloginfo( 'description' ),
        'url'         => home_url(),
        'telephone'   => probusiness_get_option( 'contact_phone', '' ),
        'email'       => probusiness_get_option( 'contact_email', '' ),
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => probusiness_get_option( 'contact_address', '' ),
            'addressLocality' => probusiness_get_option( 'contact_city', '' ),
            'addressCountry'  => probusiness_get_option( 'contact_country', 'US' ),
        ],
        'sameAs' => array_filter( [
            probusiness_get_option( 'social_twitter', '' ),
            probusiness_get_option( 'social_linkedin', '' ),
            probusiness_get_option( 'social_facebook', '' ),
        ] ),
    ];

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore
}
add_action( 'wp_head', 'probusiness_organization_schema' );

/* ============================================
   BODY CLASS ADDITIONS
   ============================================ */
function probusiness_body_classes( array $classes ): array {
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    if ( is_singular( 'services' ) ) {
        $classes[] = 'single-service-page';
    }
    return $classes;
}
add_filter( 'body_class', 'probusiness_body_classes' );

/* ============================================
   EXCERPT LENGTH
   ============================================ */
add_filter( 'excerpt_length', fn() => 25 );
add_filter( 'excerpt_more', fn() => '...' );

/* ============================================
   CUSTOM ADMIN STYLES
   ============================================ */
function probusiness_admin_styles() {
    echo '<style>
        .probusiness-badge {
            display:inline-block; padding:3px 8px; border-radius:4px;
            font-size:11px; font-weight:600;
        }
        .badge-new { background:#dbeafe; color:#1d4ed8; }
        .badge-read { background:#f0fdf4; color:#16a34a; }
    </style>';
}
add_action( 'admin_head', 'probusiness_admin_styles' );
