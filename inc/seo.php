<?php
/**
 * SEO Optimization: Meta Tags & Schema.org Structured Data
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

/* ============================================
   META TAGS
   ============================================ */
function probusiness_seo_meta_tags(): void {
    global $post;

    // Don't duplicate if a popular SEO plugin is active
    if (
        defined( 'WPSEO_VERSION' ) ||       // Yoast SEO
        defined( 'RANK_MATH_VERSION' ) ||    // Rank Math
        defined( 'AIOSEO_VERSION' )          // All in One SEO
    ) {
        return;
    }

    $title       = '';
    $description = '';
    $image_url   = '';
    $url         = '';
    $type        = 'website';

    if ( is_singular() && isset( $post ) ) {
        $title       = get_post_meta( $post->ID, '_seo_title', true ) ?: get_the_title( $post );
        $description = get_post_meta( $post->ID, '_seo_description', true ) ?: wp_trim_words( wp_strip_all_tags( $post->post_excerpt ?: $post->post_content ), 30 );
        $url         = get_permalink( $post );
        $type        = is_singular( 'services' ) ? 'article' : 'article';

        if ( has_post_thumbnail( $post ) ) {
            $img       = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'probusiness-card' );
            $image_url = $img ? $img[0] : '';
        }
    } elseif ( is_home() || is_front_page() ) {
        $title       = get_bloginfo( 'name' ) . ' — ' . get_bloginfo( 'description' );
        $description = get_bloginfo( 'description' );
        $url         = home_url( '/' );
    } elseif ( is_archive() ) {
        $title       = get_the_archive_title();
        $description = get_the_archive_description() ?: get_bloginfo( 'description' );
        $url         = get_permalink();
    } elseif ( is_search() ) {
        $title       = sprintf( __( 'Search Results for: %s', 'probusiness' ), get_search_query() );
        $description = get_bloginfo( 'description' );
        $url         = get_search_link();
    }

    // Fallback image: custom logo or site icon
    if ( ! $image_url ) {
        $logo_id   = get_theme_mod( 'custom_logo' );
        if ( $logo_id ) {
            $logo_src  = wp_get_attachment_image_src( $logo_id, 'full' );
            $image_url = $logo_src ? $logo_src[0] : '';
        }
    }

    $title       = $title ?: ( get_bloginfo( 'name' ) . ' — ' . get_bloginfo( 'description' ) );
    $description = $description ?: get_bloginfo( 'description' );
    $url         = $url ?: home_url( '/' );

    // Canonical URL
    echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";

    // Basic meta
    echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";

    // Open Graph
    echo '<meta property="og:type"        content="' . esc_attr( $type ) . '">' . "\n";
    echo '<meta property="og:url"         content="' . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:title"       content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
    echo '<meta property="og:site_name"   content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
    echo '<meta property="og:locale"      content="' . esc_attr( str_replace( '-', '_', get_locale() ) ) . '">' . "\n";
    if ( $image_url ) {
        echo '<meta property="og:image"       content="' . esc_url( $image_url ) . '">' . "\n";
        echo '<meta property="og:image:width"  content="800">' . "\n";
        echo '<meta property="og:image:height" content="500">' . "\n";
    }

    // Twitter Card
    echo '<meta name="twitter:card"        content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title"       content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
    if ( $image_url ) {
        echo '<meta name="twitter:image"   content="' . esc_url( $image_url ) . '">' . "\n";
    }
    $twitter = probusiness_get_option( 'social_twitter', '' );
    if ( $twitter ) {
        // Extract @handle from URL
        preg_match( '/twitter\.com\/([^\/\?#]+)/', $twitter, $m );
        if ( ! empty( $m[1] ) ) {
            echo '<meta name="twitter:site" content="@' . esc_attr( $m[1] ) . '">' . "\n";
        }
    }
}
add_action( 'wp_head', 'probusiness_seo_meta_tags', 1 );


/* ============================================
   TITLE TAG FILTER
   ============================================ */
function probusiness_document_title_parts( array $parts ): array {
    // Append site name
    if ( ! is_front_page() && ! isset( $parts['site'] ) ) {
        $parts['site'] = get_bloginfo( 'name' );
    }
    return $parts;
}
add_filter( 'document_title_parts', 'probusiness_document_title_parts' );


/* ============================================
   SCHEMA.ORG: SERVICE POST TYPE
   ============================================ */
function probusiness_service_schema(): void {
    if ( ! is_singular( 'services' ) ) {
        return;
    }

    $post_id     = get_the_ID();
    $price       = get_post_meta( $post_id, '_service_price', true );
    $duration    = get_post_meta( $post_id, '_service_duration', true );
    $features    = (array) get_post_meta( $post_id, '_service_features', true );
    $description = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ?: get_the_content() ), 50 );

    $img_url = '';
    if ( has_post_thumbnail() ) {
        $img     = wp_get_attachment_image_src( get_post_thumbnail_id(), 'probusiness-card' );
        $img_url = $img ? $img[0] : '';
    }

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'name'        => get_the_title(),
        'description' => $description,
        'url'         => get_permalink(),
        'provider'    => [
            '@type' => 'ProfessionalService',
            'name'  => get_bloginfo( 'name' ),
            'url'   => home_url(),
        ],
    ];

    if ( $img_url ) {
        $schema['image'] = $img_url;
    }

    if ( $price ) {
        $schema['offers'] = [
            '@type'         => 'Offer',
            'price'         => preg_replace( '/[^0-9.]/', '', $price ) ?: '0',
            'priceCurrency' => 'USD',
            'description'   => $price,
        ];
    }

    if ( $duration ) {
        $schema['serviceType'] = $duration;
    }

    if ( ! empty( array_filter( $features ) ) ) {
        $schema['hasOfferCatalog'] = [
            '@type'           => 'OfferCatalog',
            'name'            => get_the_title() . ' ' . __( 'Features', 'probusiness' ),
            'itemListElement' => array_map( fn( $f ) => [
                '@type'       => 'Offer',
                'itemOffered' => [ '@type' => 'Service', 'name' => $f ],
            ], array_filter( $features ) ),
        ];
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "</script>\n"; // phpcs:ignore
}
add_action( 'wp_head', 'probusiness_service_schema' );


/* ============================================
   SCHEMA.ORG: BLOG POST
   ============================================ */
function probusiness_article_schema(): void {
    if ( ! is_singular( 'post' ) ) {
        return;
    }

    global $post;

    $author  = get_the_author_meta( 'display_name', $post->post_author );
    $img_url = '';
    if ( has_post_thumbnail() ) {
        $img     = wp_get_attachment_image_src( get_post_thumbnail_id(), 'probusiness-card' );
        $img_url = $img ? $img[0] : '';
    }

    $schema = [
        '@context'         => 'https://schema.org',
        '@type'            => 'Article',
        'headline'         => get_the_title(),
        'datePublished'    => get_the_date( 'c' ),
        'dateModified'     => get_the_modified_date( 'c' ),
        'author'           => [ '@type' => 'Person', 'name' => $author ],
        'publisher'        => [
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
            'url'   => home_url(),
        ],
        'url'              => get_permalink(),
        'description'      => wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 30 ),
    ];

    if ( $img_url ) {
        $schema['image'] = $img_url;
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "</script>\n"; // phpcs:ignore
}
add_action( 'wp_head', 'probusiness_article_schema' );


/* ============================================
   BREADCRUMB SCHEMA (on pages/services)
   ============================================ */
function probusiness_breadcrumb_schema(): void {
    if ( is_front_page() || is_home() ) {
        return;
    }

    $items = [
        [
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => __( 'Home', 'probusiness' ),
            'item'     => home_url(),
        ],
    ];

    if ( is_singular( 'services' ) ) {
        $items[] = [
            '@type'    => 'ListItem',
            'position' => 2,
            'name'     => __( 'Services', 'probusiness' ),
            'item'     => home_url( '/services/' ),
        ];
        $items[] = [
            '@type'    => 'ListItem',
            'position' => 3,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        ];
    } elseif ( is_singular( 'post' ) ) {
        $items[] = [
            '@type'    => 'ListItem',
            'position' => 2,
            'name'     => __( 'Blog', 'probusiness' ),
            'item'     => home_url( '/blog/' ),
        ];
        $items[] = [
            '@type'    => 'ListItem',
            'position' => 3,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        ];
    } elseif ( is_singular( 'page' ) ) {
        $items[] = [
            '@type'    => 'ListItem',
            'position' => 2,
            'name'     => get_the_title(),
            'item'     => get_permalink(),
        ];
    }

    if ( count( $items ) <= 1 ) {
        return;
    }

    $schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ];

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "</script>\n"; // phpcs:ignore
}
add_action( 'wp_head', 'probusiness_breadcrumb_schema' );


/* ============================================
   SEO META BOX FOR POSTS/PAGES/SERVICES
   ============================================ */
function probusiness_seo_meta_box(): void {
    // Skip if major SEO plugin active
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
        return;
    }

    $screens = [ 'post', 'page', 'services' ];
    foreach ( $screens as $screen ) {
        add_meta_box(
            'probusiness_seo_meta',
            __( 'SEO Settings', 'probusiness' ),
            'probusiness_seo_meta_box_callback',
            $screen,
            'normal',
            'default'
        );
    }
}
add_action( 'add_meta_boxes', 'probusiness_seo_meta_box' );

function probusiness_seo_meta_box_callback( WP_Post $post ): void {
    wp_nonce_field( 'probusiness_save_seo_meta', 'probusiness_seo_nonce' );

    $seo_title = get_post_meta( $post->ID, '_seo_title', true );
    $seo_desc  = get_post_meta( $post->ID, '_seo_description', true );
    ?>
    <table class="form-table" style="width:100%;">
        <tr>
            <th style="width:120px;padding:8px 0 4px;"><label for="_seo_title"><?php esc_html_e( 'SEO Title', 'probusiness' ); ?></label></th>
            <td style="padding:8px 0 4px;">
                <input type="text"
                       id="_seo_title"
                       name="_seo_title"
                       value="<?php echo esc_attr( $seo_title ); ?>"
                       placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>"
                       style="width:100%;padding:8px;"
                       maxlength="60">
                <small style="color:#888;"><?php esc_html_e( 'Recommended: up to 60 characters.', 'probusiness' ); ?></small>
            </td>
        </tr>
        <tr>
            <th style="padding:8px 0 4px;"><label for="_seo_description"><?php esc_html_e( 'Meta Description', 'probusiness' ); ?></label></th>
            <td style="padding:8px 0 4px;">
                <textarea id="_seo_description"
                          name="_seo_description"
                          rows="3"
                          style="width:100%;padding:8px;"
                          maxlength="160"
                          placeholder="<?php esc_attr_e( 'Brief description for search engines…', 'probusiness' ); ?>"><?php echo esc_textarea( $seo_desc ); ?></textarea>
                <small style="color:#888;"><?php esc_html_e( 'Recommended: 120–160 characters.', 'probusiness' ); ?></small>
            </td>
        </tr>
    </table>
    <?php
}

function probusiness_save_seo_meta( int $post_id ): void {
    if (
        ! isset( $_POST['probusiness_seo_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['probusiness_seo_nonce'] ) ), 'probusiness_save_seo_meta' )
    ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['_seo_title'] ) ) {
        update_post_meta( $post_id, '_seo_title', sanitize_text_field( wp_unslash( $_POST['_seo_title'] ) ) );
    }
    if ( isset( $_POST['_seo_description'] ) ) {
        update_post_meta( $post_id, '_seo_description', sanitize_textarea_field( wp_unslash( $_POST['_seo_description'] ) ) );
    }
}
add_action( 'save_post', 'probusiness_save_seo_meta' );
