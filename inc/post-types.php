<?php
/**
 * Custom Post Types: Services & Testimonials
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

/* ============================================
   SERVICES CPT
   ============================================ */
function probusiness_register_services_cpt() {
    $labels = [
        'name'               => _x( 'Services', 'post type general name', 'probusiness' ),
        'singular_name'      => _x( 'Service', 'post type singular name', 'probusiness' ),
        'menu_name'          => _x( 'Services', 'admin menu', 'probusiness' ),
        'name_admin_bar'     => _x( 'Service', 'add new on toolbar', 'probusiness' ),
        'add_new'            => __( 'Add New', 'probusiness' ),
        'add_new_item'       => __( 'Add New Service', 'probusiness' ),
        'new_item'           => __( 'New Service', 'probusiness' ),
        'edit_item'          => __( 'Edit Service', 'probusiness' ),
        'view_item'          => __( 'View Service', 'probusiness' ),
        'all_items'          => __( 'All Services', 'probusiness' ),
        'search_items'       => __( 'Search Services', 'probusiness' ),
        'not_found'          => __( 'No services found.', 'probusiness' ),
        'not_found_in_trash' => __( 'No services found in Trash.', 'probusiness' ),
        'featured_image'     => __( 'Service Image', 'probusiness' ),
        'set_featured_image' => __( 'Set service image', 'probusiness' ),
    ];

    $args = [
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-portfolio',
        'menu_position'       => 5,
        'query_var'           => true,
        'rewrite'             => [ 'slug' => 'services', 'with_front' => false ],
        'capability_type'     => 'post',
        'has_archive'         => true,
        'hierarchical'        => false,
        'supports'            => [ 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ],
        'show_in_rest'        => true,    // Gutenberg support
        'rest_base'           => 'services',
        'taxonomies'          => [ 'service_category' ],
    ];

    register_post_type( 'services', $args );
}
add_action( 'init', 'probusiness_register_services_cpt' );


/* ============================================
   SERVICE CATEGORY TAXONOMY
   ============================================ */
function probusiness_register_service_category() {
    $labels = [
        'name'              => _x( 'Service Categories', 'taxonomy general name', 'probusiness' ),
        'singular_name'     => _x( 'Service Category', 'taxonomy singular name', 'probusiness' ),
        'search_items'      => __( 'Search Service Categories', 'probusiness' ),
        'all_items'         => __( 'All Service Categories', 'probusiness' ),
        'parent_item'       => __( 'Parent Service Category', 'probusiness' ),
        'parent_item_colon' => __( 'Parent Service Category:', 'probusiness' ),
        'edit_item'         => __( 'Edit Service Category', 'probusiness' ),
        'update_item'       => __( 'Update Service Category', 'probusiness' ),
        'add_new_item'      => __( 'Add New Service Category', 'probusiness' ),
        'new_item_name'     => __( 'New Service Category Name', 'probusiness' ),
        'menu_name'         => __( 'Categories', 'probusiness' ),
    ];

    register_taxonomy( 'service_category', [ 'services' ], [
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => [ 'slug' => 'service-category' ],
        'show_in_rest'      => true,
    ] );
}
add_action( 'init', 'probusiness_register_service_category' );


/* ============================================
   TESTIMONIALS CPT
   ============================================ */
function probusiness_register_testimonials_cpt() {
    $labels = [
        'name'               => _x( 'Testimonials', 'post type general name', 'probusiness' ),
        'singular_name'      => _x( 'Testimonial', 'post type singular name', 'probusiness' ),
        'menu_name'          => _x( 'Testimonials', 'admin menu', 'probusiness' ),
        'name_admin_bar'     => _x( 'Testimonial', 'add new on toolbar', 'probusiness' ),
        'add_new'            => __( 'Add New', 'probusiness' ),
        'add_new_item'       => __( 'Add New Testimonial', 'probusiness' ),
        'new_item'           => __( 'New Testimonial', 'probusiness' ),
        'edit_item'          => __( 'Edit Testimonial', 'probusiness' ),
        'view_item'          => __( 'View Testimonial', 'probusiness' ),
        'all_items'          => __( 'All Testimonials', 'probusiness' ),
        'search_items'       => __( 'Search Testimonials', 'probusiness' ),
        'not_found'          => __( 'No testimonials found.', 'probusiness' ),
        'not_found_in_trash' => __( 'No testimonials found in Trash.', 'probusiness' ),
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false,    // Not publicly accessible
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-format-quote',
        'menu_position'      => 6,
        'query_var'          => false,
        'rewrite'            => false,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'supports'           => [ 'title', 'editor', 'thumbnail', 'page-attributes', 'custom-fields' ],
        'show_in_rest'       => true,
    ];

    register_post_type( 'testimonials', $args );
}
add_action( 'init', 'probusiness_register_testimonials_cpt' );


/* ============================================
   FLUSH REWRITE RULES ON ACTIVATION
   ============================================ */
function probusiness_flush_rewrite_rules() {
    probusiness_register_services_cpt();
    probusiness_register_testimonials_cpt();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'probusiness_flush_rewrite_rules' );


/* ============================================
   ADMIN COLUMNS FOR SERVICES
   ============================================ */
function probusiness_services_columns( array $cols ): array {
    return [
        'cb'           => $cols['cb'],
        'title'        => __( 'Service Name', 'probusiness' ),
        'service_icon' => __( 'Icon', 'probusiness' ),
        'service_price'=> __( 'Price', 'probusiness' ),
        'taxonomy-service_category' => __( 'Category', 'probusiness' ),
        'date'         => __( 'Date', 'probusiness' ),
    ];
}
add_filter( 'manage_services_posts_columns', 'probusiness_services_columns' );

function probusiness_services_column_content( string $col, int $post_id ): void {
    switch ( $col ) {
        case 'service_icon':
            echo esc_html( get_post_meta( $post_id, '_service_icon', true ) ?: '💼' );
            break;
        case 'service_price':
            $price = get_post_meta( $post_id, '_service_price', true );
            echo $price ? esc_html( $price ) : '<em>—</em>';
            break;
    }
}
add_action( 'manage_services_posts_custom_column', 'probusiness_services_column_content', 10, 2 );


/* ============================================
   ADMIN COLUMNS FOR TESTIMONIALS
   ============================================ */
function probusiness_testimonials_columns( array $cols ): array {
    return [
        'cb'           => $cols['cb'],
        'title'        => __( 'Label', 'probusiness' ),
        'author_name'  => __( 'Author', 'probusiness' ),
        'author_role'  => __( 'Role / Company', 'probusiness' ),
        'rating'       => __( 'Rating', 'probusiness' ),
        'date'         => __( 'Date', 'probusiness' ),
    ];
}
add_filter( 'manage_testimonials_posts_columns', 'probusiness_testimonials_columns' );

function probusiness_testimonials_column_content( string $col, int $post_id ): void {
    switch ( $col ) {
        case 'author_name':
            echo esc_html( get_post_meta( $post_id, '_testimonial_author_name', true ) ?: '—' );
            break;
        case 'author_role':
            $role    = get_post_meta( $post_id, '_testimonial_author_role', true );
            $company = get_post_meta( $post_id, '_testimonial_author_company', true );
            $parts   = array_filter( [ $role, $company ] );
            echo esc_html( implode( ', ', $parts ) ?: '—' );
            break;
        case 'rating':
            $rating = (int) ( get_post_meta( $post_id, '_testimonial_rating', true ) ?: 5 );
            echo str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ); // phpcs:ignore
            break;
    }
}
add_action( 'manage_testimonials_posts_custom_column', 'probusiness_testimonials_column_content', 10, 2 );
