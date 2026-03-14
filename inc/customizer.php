<?php
/**
 * WordPress Customizer Integration
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

function probusiness_customize_register( WP_Customize_Manager $wp_customize ): void {

    /* ============================================
       PANEL: ProBusiness Theme Options
       ============================================ */
    $wp_customize->add_panel( 'probusiness_panel', [
        'title'       => __( 'ProBusiness Theme', 'probusiness' ),
        'description' => __( 'Configure your ProBusiness theme settings.', 'probusiness' ),
        'priority'    => 10,
    ] );


    /* ============================================
       SECTION: Colors
       ============================================ */
    $wp_customize->add_section( 'probusiness_colors', [
        'title'    => __( 'Brand Colors', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 10,
    ] );

    $colors = [
        'primary_color'   => [ 'label' => __( 'Primary Color', 'probusiness' ),   'default' => '#2563eb' ],
        'secondary_color' => [ 'label' => __( 'Secondary/Dark Color', 'probusiness' ), 'default' => '#1e293b' ],
        'accent_color'    => [ 'label' => __( 'Accent Color', 'probusiness' ),    'default' => '#f59e0b' ],
    ];

    foreach ( $colors as $setting_id => $config ) {
        $wp_customize->add_setting( $setting_id, [
            'default'           => $config['default'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting_id, [
            'label'   => $config['label'],
            'section' => 'probusiness_colors',
        ] ) );
    }


    /* ============================================
       SECTION: Hero Section
       ============================================ */
    $wp_customize->add_section( 'probusiness_hero', [
        'title'    => __( 'Hero Section', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 20,
    ] );

    $hero_settings = [
        'hero_badge'         => [ 'label' => __( 'Badge Text', 'probusiness' ),         'default' => 'Trusted by 500+ Companies Worldwide', 'type' => 'text' ],
        'hero_headline'      => [ 'label' => __( 'Headline (use | to split accent)', 'probusiness' ), 'default' => 'Grow Your Business With Expert|Guidance', 'type' => 'text' ],
        'hero_subheading'    => [ 'label' => __( 'Subheading', 'probusiness' ),          'default' => 'We provide strategic consulting, digital transformation, and financial planning services to help your business reach its full potential.', 'type' => 'textarea' ],
        'hero_cta_primary'   => [ 'label' => __( 'Primary CTA Button Text', 'probusiness' ), 'default' => 'Get Free Consultation', 'type' => 'text' ],
        'hero_cta_secondary' => [ 'label' => __( 'Secondary CTA Button Text', 'probusiness' ), 'default' => 'View Our Services', 'type' => 'text' ],
        'stat_1_number'      => [ 'label' => __( 'Stat 1 Number', 'probusiness' ),       'default' => '500+',  'type' => 'text' ],
        'stat_1_label'       => [ 'label' => __( 'Stat 1 Label', 'probusiness' ),        'default' => 'Happy Clients', 'type' => 'text' ],
        'stat_2_number'      => [ 'label' => __( 'Stat 2 Number', 'probusiness' ),       'default' => '12+',   'type' => 'text' ],
        'stat_2_label'       => [ 'label' => __( 'Stat 2 Label', 'probusiness' ),        'default' => 'Years Experience', 'type' => 'text' ],
        'stat_3_number'      => [ 'label' => __( 'Stat 3 Number', 'probusiness' ),       'default' => '98%',   'type' => 'text' ],
        'stat_3_label'       => [ 'label' => __( 'Stat 3 Label', 'probusiness' ),        'default' => 'Success Rate', 'type' => 'text' ],
    ];

    foreach ( $hero_settings as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => $cfg['type'] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field',
            'transport'         => 'refresh',
        ] );

        if ( $cfg['type'] === 'textarea' ) {
            $wp_customize->add_control( $id, [
                'label'   => $cfg['label'],
                'section' => 'probusiness_hero',
                'type'    => 'textarea',
            ] );
        } else {
            $wp_customize->add_control( $id, [
                'label'   => $cfg['label'],
                'section' => 'probusiness_hero',
                'type'    => 'text',
            ] );
        }
    }

    // Hero background image
    $wp_customize->add_setting( 'hero_image', [
        'default'           => '',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'hero_image', [
        'label'     => __( 'Hero Background Image', 'probusiness' ),
        'section'   => 'probusiness_hero',
        'mime_type' => 'image',
    ] ) );


    /* ============================================
       SECTION: Services Section
       ============================================ */
    $wp_customize->add_section( 'probusiness_services_section', [
        'title'    => __( 'Services Section', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 25,
    ] );

    foreach ( [
        'services_section_title' => [ 'label' => __( 'Section Title', 'probusiness' ), 'default' => 'Professional Services Tailored For You' ],
        'services_section_desc'  => [ 'label' => __( 'Section Description', 'probusiness' ), 'default' => 'From strategy to execution, we provide end-to-end solutions that drive measurable results for your business.' ],
    ] as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $cfg['label'],
            'section' => 'probusiness_services_section',
            'type'    => 'text',
        ] );
    }


    /* ============================================
       SECTION: Testimonials Section
       ============================================ */
    $wp_customize->add_section( 'probusiness_testimonials_section', [
        'title'    => __( 'Testimonials Section', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 30,
    ] );

    foreach ( [
        'testimonials_title' => [ 'label' => __( 'Section Title', 'probusiness' ), 'default' => 'What Our Clients Say About Us' ],
        'testimonials_desc'  => [ 'label' => __( 'Section Description', 'probusiness' ), 'default' => "Don't just take our word for it — hear from the businesses we've helped transform." ],
    ] as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $cfg['label'],
            'section' => 'probusiness_testimonials_section',
            'type'    => 'text',
        ] );
    }


    /* ============================================
       SECTION: Contact Information
       ============================================ */
    $wp_customize->add_section( 'probusiness_contact_info', [
        'title'    => __( 'Contact Information', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 40,
    ] );

    $contact_fields = [
        'contact_phone'         => [ 'label' => __( 'Phone Number', 'probusiness' ),   'default' => '+1 (555) 234-5678',        'type' => 'text' ],
        'contact_email'         => [ 'label' => __( 'Contact Email', 'probusiness' ),  'default' => 'hello@probusiness.com',    'type' => 'email' ],
        'contact_address'       => [ 'label' => __( 'Street Address', 'probusiness' ), 'default' => '123 Business Ave, Suite 100', 'type' => 'text' ],
        'contact_city'          => [ 'label' => __( 'City / State / ZIP', 'probusiness' ), 'default' => 'New York, NY 10001',   'type' => 'text' ],
        'contact_country'       => [ 'label' => __( 'Country Code', 'probusiness' ),   'default' => 'US',                      'type' => 'text' ],
        'business_hours'        => [ 'label' => __( 'Business Hours', 'probusiness' ), 'default' => 'Mon–Fri: 9am – 6pm EST',  'type' => 'text' ],
        'contact_section_title' => [ 'label' => __( 'Contact Section Title', 'probusiness' ), 'default' => 'Start Your Business Transformation', 'type' => 'text' ],
        'contact_section_desc'  => [ 'label' => __( 'Contact Section Description', 'probusiness' ), 'default' => 'Ready to take your business to the next level? Contact us today for a free 30-minute strategy session.', 'type' => 'textarea' ],
    ];

    foreach ( $contact_fields as $id => $cfg ) {
        $sanitize = $cfg['type'] === 'email' ? 'sanitize_email' : ( $cfg['type'] === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field' );
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => $sanitize,
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $cfg['label'],
            'section' => 'probusiness_contact_info',
            'type'    => $cfg['type'] === 'textarea' ? 'textarea' : 'text',
        ] );
    }


    /* ============================================
       SECTION: Social Media
       ============================================ */
    $wp_customize->add_section( 'probusiness_social', [
        'title'    => __( 'Social Media Links', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 45,
    ] );

    $social_fields = [
        'social_twitter'   => [ 'label' => __( 'Twitter / X URL', 'probusiness' ),  'default' => '' ],
        'social_linkedin'  => [ 'label' => __( 'LinkedIn URL', 'probusiness' ),      'default' => '' ],
        'social_facebook'  => [ 'label' => __( 'Facebook URL', 'probusiness' ),      'default' => '' ],
        'social_instagram' => [ 'label' => __( 'Instagram URL', 'probusiness' ),     'default' => '' ],
        'social_youtube'   => [ 'label' => __( 'YouTube URL', 'probusiness' ),       'default' => '' ],
    ];

    foreach ( $social_fields as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $cfg['label'],
            'section' => 'probusiness_social',
            'type'    => 'url',
        ] );
    }


    /* ============================================
       SECTION: CTA Section
       ============================================ */
    $wp_customize->add_section( 'probusiness_cta', [
        'title'    => __( 'CTA Section', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 50,
    ] );

    foreach ( [
        'cta_title'    => [ 'label' => __( 'CTA Title', 'probusiness' ),    'default' => 'Ready to Transform Your Business?' ],
        'cta_desc'     => [ 'label' => __( 'CTA Description', 'probusiness' ), 'default' => "Join hundreds of successful businesses that have accelerated their growth with our expert consulting services." ],
        'cta_button_1' => [ 'label' => __( 'Button 1 Text', 'probusiness' ), 'default' => 'Get Free Consultation' ],
        'cta_button_2' => [ 'label' => __( 'Button 2 Text', 'probusiness' ), 'default' => 'Call Us Now' ],
        'cta_button_text' => [ 'label' => __( 'Nav CTA Button Text', 'probusiness' ), 'default' => 'Get Free Quote' ],
    ] as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $cfg['label'],
            'section' => 'probusiness_cta',
            'type'    => 'text',
        ] );
    }


    /* ============================================
       SECTION: Footer
       ============================================ */
    $wp_customize->add_section( 'probusiness_footer', [
        'title'    => __( 'Footer', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 60,
    ] );

    $wp_customize->add_setting( 'footer_tagline', [
        'default'           => 'Professional services you can trust. We help businesses grow through strategic consulting, digital solutions, and expert guidance.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'footer_tagline', [
        'label'   => __( 'Footer Tagline', 'probusiness' ),
        'section' => 'probusiness_footer',
        'type'    => 'textarea',
    ] );

    $wp_customize->add_setting( 'logo_text', [
        'default'           => get_bloginfo( 'name' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( 'logo_text', [
        'label'       => __( 'Logo Text (if no image set)', 'probusiness' ),
        'description' => __( 'Use a space to split word — second word gets primary color.', 'probusiness' ),
        'section'     => 'probusiness_footer',
        'type'        => 'text',
    ] );

    /* ============================================
       SECTION: Features/Why Us Section
       ============================================ */
    $wp_customize->add_section( 'probusiness_features', [
        'title'    => __( 'Why Choose Us Section', 'probusiness' ),
        'panel'    => 'probusiness_panel',
        'priority' => 28,
    ] );

    foreach ( [
        'features_title' => [ 'label' => __( 'Section Title', 'probusiness' ),  'default' => 'We Deliver Results That Matter' ],
        'features_desc'  => [ 'label' => __( 'Section Description', 'probusiness' ), 'default' => 'Our team of seasoned professionals brings decades of combined experience to every engagement.' ],
    ] as $id => $cfg ) {
        $wp_customize->add_setting( $id, [
            'default'           => $cfg['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ] );
        $wp_customize->add_control( $id, [
            'label'   => $cfg['label'],
            'section' => 'probusiness_features',
            'type'    => 'text',
        ] );
    }

    $wp_customize->add_setting( 'features_image', [
        'default'           => '',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ] );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'features_image', [
        'label'     => __( 'Features Section Image', 'probusiness' ),
        'section'   => 'probusiness_features',
        'mime_type' => 'image',
    ] ) );
}
add_action( 'customize_register', 'probusiness_customize_register' );


/* ============================================
   LIVE PREVIEW JS (postMessage transport)
   ============================================ */
function probusiness_customize_preview_js(): void {
    wp_enqueue_script(
        'probusiness-customizer-preview',
        PROBUSINESS_URI . '/assets/js/customizer-preview.js',
        [ 'customize-preview' ],
        PROBUSINESS_VERSION,
        true
    );
}
add_action( 'customize_preview_init', 'probusiness_customize_preview_js' );
