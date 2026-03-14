<?php
/**
 * Custom Meta Boxes / Fields
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

/* ============================================
   REGISTER META BOXES
   ============================================ */
function probusiness_add_meta_boxes(): void {
    // Service Details
    add_meta_box(
        'probusiness_service_details',
        __( 'Service Details', 'probusiness' ),
        'probusiness_service_details_callback',
        'services',
        'normal',
        'high'
    );

    // Testimonial Details
    add_meta_box(
        'probusiness_testimonial_details',
        __( 'Testimonial Author Details', 'probusiness' ),
        'probusiness_testimonial_details_callback',
        'testimonials',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'probusiness_add_meta_boxes' );


/* ============================================
   SERVICE DETAILS META BOX
   ============================================ */
function probusiness_service_details_callback( WP_Post $post ): void {
    wp_nonce_field( 'probusiness_save_service_meta', 'probusiness_service_nonce' );

    $price        = get_post_meta( $post->ID, '_service_price', true );
    $price_note   = get_post_meta( $post->ID, '_service_price_note', true );
    $icon         = get_post_meta( $post->ID, '_service_icon', true );
    $duration     = get_post_meta( $post->ID, '_service_duration', true );
    $features_raw = get_post_meta( $post->ID, '_service_features', true );
    $features     = is_array( $features_raw ) ? $features_raw : [];
    $highlighted  = (bool) get_post_meta( $post->ID, '_service_highlighted', true );
    ?>
    <style>
        .pb-meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
        .pb-meta-group { display:flex; flex-direction:column; gap:6px; }
        .pb-meta-group label { font-weight:600; font-size:13px; }
        .pb-meta-group input[type="text"],
        .pb-meta-group input[type="number"],
        .pb-meta-group textarea { width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; font-size:13px; }
        .pb-features-list { list-style:none; margin:0; padding:0; }
        .pb-features-list li { display:flex; gap:8px; align-items:center; margin-bottom:8px; }
        .pb-features-list li input { flex:1; }
        .pb-features-list li button { padding:4px 10px; cursor:pointer; }
        .pb-meta-section { margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid #eee; }
        .pb-meta-section:last-child { border-bottom:none; }
        .pb-meta-section h4 { margin-bottom:12px; color:#1e1e1e; font-size:13px; text-transform:uppercase; letter-spacing:0.05em; }
    </style>

    <div class="pb-meta-section">
        <h4><?php esc_html_e( 'Pricing', 'probusiness' ); ?></h4>
        <div class="pb-meta-grid">
            <div class="pb-meta-group">
                <label for="_service_price"><?php esc_html_e( 'Price', 'probusiness' ); ?></label>
                <input type="text"
                       id="_service_price"
                       name="_service_price"
                       value="<?php echo esc_attr( $price ); ?>"
                       placeholder="<?php esc_attr_e( 'e.g. From $2,500', 'probusiness' ); ?>">
                <small><?php esc_html_e( 'Displayed on service cards.', 'probusiness' ); ?></small>
            </div>
            <div class="pb-meta-group">
                <label for="_service_price_note"><?php esc_html_e( 'Price Note', 'probusiness' ); ?></label>
                <input type="text"
                       id="_service_price_note"
                       name="_service_price_note"
                       value="<?php echo esc_attr( $price_note ); ?>"
                       placeholder="<?php esc_attr_e( 'e.g. per project / per month', 'probusiness' ); ?>">
            </div>
        </div>
    </div>

    <div class="pb-meta-section">
        <h4><?php esc_html_e( 'Display Options', 'probusiness' ); ?></h4>
        <div class="pb-meta-grid">
            <div class="pb-meta-group">
                <label for="_service_icon"><?php esc_html_e( 'Icon (emoji or dashicon)', 'probusiness' ); ?></label>
                <input type="text"
                       id="_service_icon"
                       name="_service_icon"
                       value="<?php echo esc_attr( $icon ); ?>"
                       placeholder="<?php esc_attr_e( 'e.g. 💼', 'probusiness' ); ?>">
            </div>
            <div class="pb-meta-group">
                <label for="_service_duration"><?php esc_html_e( 'Typical Duration', 'probusiness' ); ?></label>
                <input type="text"
                       id="_service_duration"
                       name="_service_duration"
                       value="<?php echo esc_attr( $duration ); ?>"
                       placeholder="<?php esc_attr_e( 'e.g. 4–6 weeks', 'probusiness' ); ?>">
            </div>
        </div>
        <div class="pb-meta-group">
            <label>
                <input type="checkbox"
                       name="_service_highlighted"
                       value="1"
                       <?php checked( $highlighted ); ?>>
                <?php esc_html_e( 'Mark as featured/highlighted service', 'probusiness' ); ?>
            </label>
        </div>
    </div>

    <div class="pb-meta-section">
        <h4><?php esc_html_e( 'Service Features (bullet list)', 'probusiness' ); ?></h4>
        <ul class="pb-features-list" id="pb-features-list">
            <?php
            $features = array_filter( array_map( 'strval', (array) $features ) );
            if ( empty( $features ) ) {
                $features = [ '' ];
            }
            foreach ( $features as $idx => $feat ) :
            ?>
            <li>
                <input type="text"
                       name="_service_features[]"
                       value="<?php echo esc_attr( $feat ); ?>"
                       placeholder="<?php esc_attr_e( 'Feature description', 'probusiness' ); ?>">
                <button type="button" class="button pb-remove-feature" title="<?php esc_attr_e( 'Remove', 'probusiness' ); ?>">✕</button>
            </li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="button button-secondary" id="pb-add-feature" style="margin-top:8px;">
            + <?php esc_html_e( 'Add Feature', 'probusiness' ); ?>
        </button>
    </div>

    <script>
    (function(){
        var list = document.getElementById('pb-features-list');
        document.getElementById('pb-add-feature').addEventListener('click', function(){
            var li = document.createElement('li');
            li.innerHTML = '<input type="text" name="_service_features[]" placeholder="<?php echo esc_js( __( 'Feature description', 'probusiness' ) ); ?>"><button type="button" class="button pb-remove-feature" title="<?php echo esc_js( __( 'Remove', 'probusiness' ) ); ?>">✕</button>';
            list.appendChild(li);
            li.querySelector('input').focus();
        });
        list.addEventListener('click', function(e){
            if (e.target.classList.contains('pb-remove-feature')) {
                if (list.querySelectorAll('li').length > 1) {
                    e.target.closest('li').remove();
                } else {
                    e.target.closest('li').querySelector('input').value = '';
                }
            }
        });
    })();
    </script>
    <?php
}


/* ============================================
   TESTIMONIAL DETAILS META BOX
   ============================================ */
function probusiness_testimonial_details_callback( WP_Post $post ): void {
    wp_nonce_field( 'probusiness_save_testimonial_meta', 'probusiness_testimonial_nonce' );

    $author_name    = get_post_meta( $post->ID, '_testimonial_author_name', true );
    $author_role    = get_post_meta( $post->ID, '_testimonial_author_role', true );
    $author_company = get_post_meta( $post->ID, '_testimonial_author_company', true );
    $author_email   = get_post_meta( $post->ID, '_testimonial_author_email', true );
    $rating         = (int) ( get_post_meta( $post->ID, '_testimonial_rating', true ) ?: 5 );
    $service_ref    = get_post_meta( $post->ID, '_testimonial_service', true );
    ?>
    <style>
        .pb-stars-select { display:flex; gap:8px; align-items:center; }
        .pb-stars-select input[type=radio] { display:none; }
        .pb-stars-select label { font-size:22px; cursor:pointer; color:#ddd; }
        .pb-stars-select input:checked ~ label,
        .pb-stars-select label:hover,
        .pb-stars-select label:hover ~ label { color:#f59e0b; }
    </style>

    <div class="pb-meta-section">
        <h4><?php esc_html_e( 'Author Information', 'probusiness' ); ?></h4>
        <div class="pb-meta-grid">
            <div class="pb-meta-group">
                <label for="_testimonial_author_name"><?php esc_html_e( 'Full Name', 'probusiness' ); ?> <span style="color:red">*</span></label>
                <input type="text"
                       id="_testimonial_author_name"
                       name="_testimonial_author_name"
                       value="<?php echo esc_attr( $author_name ); ?>"
                       placeholder="<?php esc_attr_e( 'Jane Doe', 'probusiness' ); ?>"
                       required>
            </div>
            <div class="pb-meta-group">
                <label for="_testimonial_author_email"><?php esc_html_e( 'Email (private)', 'probusiness' ); ?></label>
                <input type="email"
                       id="_testimonial_author_email"
                       name="_testimonial_author_email"
                       value="<?php echo esc_attr( $author_email ); ?>"
                       placeholder="<?php esc_attr_e( 'jane@company.com', 'probusiness' ); ?>">
                <small><?php esc_html_e( 'Never displayed publicly.', 'probusiness' ); ?></small>
            </div>
            <div class="pb-meta-group">
                <label for="_testimonial_author_role"><?php esc_html_e( 'Job Title / Role', 'probusiness' ); ?></label>
                <input type="text"
                       id="_testimonial_author_role"
                       name="_testimonial_author_role"
                       value="<?php echo esc_attr( $author_role ); ?>"
                       placeholder="<?php esc_attr_e( 'CEO', 'probusiness' ); ?>">
            </div>
            <div class="pb-meta-group">
                <label for="_testimonial_author_company"><?php esc_html_e( 'Company Name', 'probusiness' ); ?></label>
                <input type="text"
                       id="_testimonial_author_company"
                       name="_testimonial_author_company"
                       value="<?php echo esc_attr( $author_company ); ?>"
                       placeholder="<?php esc_attr_e( 'Acme Corp', 'probusiness' ); ?>">
            </div>
        </div>
    </div>

    <div class="pb-meta-section">
        <h4><?php esc_html_e( 'Rating', 'probusiness' ); ?></h4>
        <div class="pb-stars-select">
            <?php for ( $i = 5; $i >= 1; $i-- ) : ?>
            <input type="radio"
                   id="rating_<?php echo esc_attr( $i ); ?>"
                   name="_testimonial_rating"
                   value="<?php echo esc_attr( $i ); ?>"
                   <?php checked( $rating, $i ); ?>>
            <label for="rating_<?php echo esc_attr( $i ); ?>" title="<?php echo esc_attr( $i ); ?> <?php esc_attr_e( 'stars', 'probusiness' ); ?>">★</label>
            <?php endfor; ?>
            <span style="margin-left:8px;font-size:13px;color:#666;"><?php echo esc_html( $rating ); ?>/5</span>
        </div>
    </div>

    <div class="pb-meta-section">
        <div class="pb-meta-group">
            <label for="_testimonial_service"><?php esc_html_e( 'Related Service', 'probusiness' ); ?></label>
            <select id="_testimonial_service" name="_testimonial_service" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                <option value=""><?php esc_html_e( '— None —', 'probusiness' ); ?></option>
                <?php
                $services = get_posts( [ 'post_type' => 'services', 'posts_per_page' => -1, 'post_status' => 'publish' ] );
                foreach ( $services as $svc ) :
                ?>
                <option value="<?php echo esc_attr( $svc->ID ); ?>" <?php selected( $service_ref, $svc->ID ); ?>>
                    <?php echo esc_html( $svc->post_title ); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <p style="color:#666;font-size:12px;">
        <?php esc_html_e( 'Tip: Set the post title to something descriptive like "Jane Doe - TechVentures". The actual quote goes in the content editor above.', 'probusiness' ); ?>
    </p>
    <?php
}


/* ============================================
   SAVE META BOX DATA
   ============================================ */
function probusiness_save_service_meta( int $post_id ): void {
    if (
        ! isset( $_POST['probusiness_service_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['probusiness_service_nonce'] ) ), 'probusiness_save_service_meta' )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $text_fields = [
        '_service_price',
        '_service_price_note',
        '_service_icon',
        '_service_duration',
    ];

    foreach ( $text_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }

    // Features array
    if ( isset( $_POST['_service_features'] ) && is_array( $_POST['_service_features'] ) ) {
        $features = array_values( array_filter( array_map(
            fn( $f ) => sanitize_text_field( wp_unslash( $f ) ),
            $_POST['_service_features']
        ) ) );
        update_post_meta( $post_id, '_service_features', $features );
    } else {
        delete_post_meta( $post_id, '_service_features' );
    }

    // Checkbox
    update_post_meta( $post_id, '_service_highlighted', isset( $_POST['_service_highlighted'] ) ? '1' : '' );
}
add_action( 'save_post_services', 'probusiness_save_service_meta' );


function probusiness_save_testimonial_meta( int $post_id ): void {
    if (
        ! isset( $_POST['probusiness_testimonial_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['probusiness_testimonial_nonce'] ) ), 'probusiness_save_testimonial_meta' )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = [
        '_testimonial_author_name'    => 'sanitize_text_field',
        '_testimonial_author_role'    => 'sanitize_text_field',
        '_testimonial_author_company' => 'sanitize_text_field',
        '_testimonial_author_email'   => 'sanitize_email',
        '_testimonial_service'        => 'absint',
    ];

    foreach ( $fields as $field => $sanitize_cb ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, $sanitize_cb( wp_unslash( $_POST[ $field ] ) ) );
        }
    }

    // Rating (1–5)
    if ( isset( $_POST['_testimonial_rating'] ) ) {
        $rating = max( 1, min( 5, (int) $_POST['_testimonial_rating'] ) );
        update_post_meta( $post_id, '_testimonial_rating', $rating );
    }
}
add_action( 'save_post_testimonials', 'probusiness_save_testimonial_meta' );


/* ============================================
   REST API: Expose meta fields
   ============================================ */
function probusiness_register_meta_rest(): void {
    $service_fields = [
        '_service_price', '_service_price_note', '_service_icon',
        '_service_duration', '_service_highlighted', '_service_features',
    ];

    foreach ( $service_fields as $field ) {
        register_post_meta( 'services', $field, [
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => str_ends_with( $field, '_features' ) ? 'array' : 'string',
            'auth_callback' => fn() => current_user_can( 'edit_posts' ),
        ] );
    }

    $testi_fields = [
        '_testimonial_author_name', '_testimonial_author_role',
        '_testimonial_author_company', '_testimonial_rating',
        '_testimonial_service',
    ];

    foreach ( $testi_fields as $field ) {
        register_post_meta( 'testimonials', $field, [
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => 'string',
            'auth_callback' => fn() => current_user_can( 'edit_posts' ),
        ] );
    }
}
add_action( 'init', 'probusiness_register_meta_rest' );
