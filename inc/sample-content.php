<?php
/**
 * Sample Content & Demo Data Importer
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

/* ============================================
   IMPORT TRIGGER (one-time, on theme activation)
   ============================================ */
function probusiness_import_sample_content(): void {
    // Only run once
    if ( get_option( 'probusiness_sample_imported' ) ) {
        return;
    }

    probusiness_create_sample_services();
    probusiness_create_sample_testimonials();
    probusiness_create_sample_pages();
    probusiness_create_service_categories();
    probusiness_create_contact_table(); // Ensure table exists

    update_option( 'probusiness_sample_imported', true );

    // Set up front page if not already set
    if ( ! get_option( 'page_on_front' ) ) {
        $home_page = get_page_by_path( 'home' );
        if ( $home_page ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $home_page->ID );
        }
    }
}
add_action( 'after_switch_theme', 'probusiness_import_sample_content' );


/* ============================================
   ADMIN NOTICE + MANUAL IMPORT BUTTON
   ============================================ */
function probusiness_sample_content_notice(): void {
    if ( get_option( 'probusiness_sample_imported' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || $screen->id !== 'dashboard' ) {
        return;
    }
    ?>
    <div class="notice notice-info is-dismissible">
        <p>
            <strong><?php esc_html_e( 'ProBusiness Theme:', 'probusiness' ); ?></strong>
            <?php esc_html_e( 'Click to import demo content (services, testimonials, pages).', 'probusiness' ); ?>
            <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=probusiness-submissions&pb_import_demo=1' ), 'pb_import_demo' ) ); ?>"
               class="button button-primary" style="margin-left:12px;">
                <?php esc_html_e( 'Import Demo Content', 'probusiness' ); ?>
            </a>
        </p>
    </div>
    <?php
}
add_action( 'admin_notices', 'probusiness_sample_content_notice' );

// Handle manual import request
function probusiness_handle_manual_import(): void {
    if (
        isset( $_GET['pb_import_demo'], $_GET['_wpnonce'] ) &&
        wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'pb_import_demo' ) &&
        current_user_can( 'manage_options' )
    ) {
        delete_option( 'probusiness_sample_imported' );
        probusiness_import_sample_content();
        wp_safe_redirect( admin_url( 'admin.php?page=probusiness-submissions&pb_imported=1' ) );
        exit;
    }
}
add_action( 'admin_init', 'probusiness_handle_manual_import' );


/* ============================================
   CREATE SERVICE CATEGORIES
   ============================================ */
function probusiness_create_service_categories(): void {
    $categories = [
        'consulting'  => 'Consulting',
        'digital'     => 'Digital',
        'financial'   => 'Financial',
        'marketing'   => 'Marketing',
        'hr'          => 'Human Resources',
        'strategy'    => 'Strategy',
    ];

    foreach ( $categories as $slug => $name ) {
        if ( ! term_exists( $slug, 'service_category' ) ) {
            wp_insert_term( $name, 'service_category', [ 'slug' => $slug ] );
        }
    }
}


/* ============================================
   CREATE SAMPLE SERVICES
   ============================================ */
function probusiness_create_sample_services(): void {
    $services = [
        [
            'title'    => 'Business Strategy Consulting',
            'excerpt'  => 'Strategic advisory services to optimize your operations, reduce costs, and accelerate sustainable growth.',
            'content'  => '<p>Our business strategy consulting service provides comprehensive analysis and actionable recommendations to transform your organization. We work closely with your leadership team to understand your unique challenges and opportunities.</p><h3>What\'s Included</h3><p>Our consultants will conduct a thorough assessment of your current state, identify key performance gaps, and develop a customized roadmap for achieving your business goals.</p><ul><li>In-depth business analysis and assessment</li><li>Competitive landscape evaluation</li><li>Strategic roadmap development</li><li>Implementation support and accountability</li><li>Monthly progress reviews</li></ul>',
            'icon'     => '📊',
            'price'    => 'From $2,500',
            'duration' => '4–8 weeks',
            'features' => [
                'Business model analysis',
                'Competitive positioning',
                'Growth strategy development',
                'KPI framework setup',
                'Quarterly review sessions',
            ],
            'category' => 'consulting',
        ],
        [
            'title'    => 'Digital Transformation',
            'excerpt'  => 'End-to-end digital strategy and implementation to modernize your business and stay ahead of the competition.',
            'content'  => '<p>Navigate the digital landscape with confidence. Our digital transformation practice helps businesses leverage technology to create new value, improve efficiency, and drive growth.</p><h3>Our Approach</h3><p>We begin with a comprehensive digital readiness assessment, then develop a phased transformation plan aligned with your business objectives and budget.</p>',
            'icon'     => '💻',
            'price'    => 'From $1,800',
            'duration' => '3–6 months',
            'features' => [
                'Digital readiness assessment',
                'Technology roadmap',
                'Process automation',
                'Data analytics setup',
                'Team digital upskilling',
            ],
            'category' => 'digital',
        ],
        [
            'title'    => 'Financial Planning & Analysis',
            'excerpt'  => 'Expert financial analysis, forecasting, and planning to secure your business\'s financial future.',
            'content'  => '<p>Sound financial management is the cornerstone of business success. Our financial planning team works with you to build robust financial models, optimize cash flow, and prepare for both opportunities and challenges.</p>',
            'icon'     => '💰',
            'price'    => 'From $3,200',
            'duration' => '6–12 weeks',
            'features' => [
                'Financial health assessment',
                'Budget planning & forecasting',
                'Cash flow optimization',
                'Investment analysis',
                'Risk & scenario modeling',
            ],
            'category' => 'financial',
        ],
        [
            'title'    => 'Marketing & Growth Strategy',
            'excerpt'  => 'Integrated marketing campaigns that build brand authority, generate qualified leads, and accelerate revenue growth.',
            'content'  => '<p>Transform your marketing from a cost center into a growth engine. We develop data-driven strategies that attract your ideal customers and convert them into loyal advocates.</p>',
            'icon'     => '📣',
            'price'    => 'From $1,500',
            'duration' => '8–16 weeks',
            'features' => [
                'Market & audience research',
                'Brand positioning strategy',
                'Content & SEO strategy',
                'Paid media planning',
                'Marketing automation setup',
            ],
            'category' => 'marketing',
        ],
        [
            'title'    => 'HR & Organizational Development',
            'excerpt'  => 'Build the team and culture that drives peak performance, from recruitment strategy to leadership development.',
            'content'  => '<p>People are your most valuable asset. We help you attract top talent, develop your existing team, and build a culture that drives engagement, innovation, and results.</p>',
            'icon'     => '🤝',
            'price'    => 'From $2,000',
            'duration' => '4–12 weeks',
            'features' => [
                'Talent acquisition strategy',
                'HR policy development',
                'Performance management systems',
                'Leadership development',
                'Culture & engagement programs',
            ],
            'category' => 'hr',
        ],
        [
            'title'    => 'Risk Management & Compliance',
            'excerpt'  => 'Identify, assess, and mitigate business risks to protect your assets, reputation, and long-term viability.',
            'content'  => '<p>In today\'s complex business environment, proactive risk management is essential. Our experts help you identify vulnerabilities, implement controls, and build organizational resilience.</p>',
            'icon'     => '🔒',
            'price'    => 'From $2,800',
            'duration' => '6–10 weeks',
            'features' => [
                'Enterprise risk assessment',
                'Compliance gap analysis',
                'Risk mitigation frameworks',
                'Business continuity planning',
                'Insurance optimization',
            ],
            'category' => 'strategy',
        ],
    ];

    foreach ( $services as $order => $svc ) {
        // Check if it already exists
        $existing = get_posts( [
            'post_type'      => 'services',
            'title'          => $svc['title'],
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ] );

        if ( ! empty( $existing ) ) {
            continue;
        }

        $post_id = wp_insert_post( [
            'post_title'   => $svc['title'],
            'post_excerpt' => $svc['excerpt'],
            'post_content' => $svc['content'],
            'post_status'  => 'publish',
            'post_type'    => 'services',
            'menu_order'   => $order,
        ], true );

        if ( is_wp_error( $post_id ) ) {
            continue;
        }

        update_post_meta( $post_id, '_service_icon',     $svc['icon'] );
        update_post_meta( $post_id, '_service_price',    $svc['price'] );
        update_post_meta( $post_id, '_service_duration', $svc['duration'] );
        update_post_meta( $post_id, '_service_features', $svc['features'] );

        // Assign category
        $term = get_term_by( 'slug', $svc['category'], 'service_category' );
        if ( $term ) {
            wp_set_object_terms( $post_id, $term->term_id, 'service_category' );
        }
    }
}


/* ============================================
   CREATE SAMPLE TESTIMONIALS
   ============================================ */
function probusiness_create_sample_testimonials(): void {
    $testimonials = [
        [
            'title'   => 'Sarah Johnson - TechVentures Inc.',
            'content' => 'ProBusiness transformed how we approach growth. Their strategic consulting helped us increase revenue by 140% in just 18 months. The team is professional, insightful, and genuinely invested in our success.',
            'name'    => 'Sarah Johnson',
            'role'    => 'CEO',
            'company' => 'TechVentures Inc.',
            'rating'  => 5,
        ],
        [
            'title'   => 'Michael Chen - Nexus Solutions',
            'content' => "The digital strategy roadmap they provided was exactly what we needed to compete in today's market. Exceptional ROI and an incredibly smooth engagement from start to finish.",
            'name'    => 'Michael Chen',
            'role'    => 'COO',
            'company' => 'Nexus Solutions',
            'rating'  => 5,
        ],
        [
            'title'   => 'Amanda Rodriguez - GrowthFirst Corp',
            'content' => "Their financial planning expertise saved us from a costly expansion mistake and redirected us toward a much more profitable opportunity. Best consulting investment we've ever made.",
            'name'    => 'Amanda Rodriguez',
            'role'    => 'CFO',
            'company' => 'GrowthFirst Corp',
            'rating'  => 5,
        ],
        [
            'title'   => 'David Park - CloudBase Ltd',
            'content' => 'Working with ProBusiness for our HR transformation was seamless. They helped us attract top talent and build a culture that drives performance. Our employee retention rate jumped 35%.',
            'name'    => 'David Park',
            'role'    => 'VP of People',
            'company' => 'CloudBase Ltd',
            'rating'  => 5,
        ],
        [
            'title'   => 'Lisa Thompson - Bright Digital',
            'content' => 'The marketing solutions team delivered a campaign that exceeded every KPI we set. Brand awareness up 200%, leads up 180%. They truly understand the modern digital landscape.',
            'name'    => 'Lisa Thompson',
            'role'    => 'CMO',
            'company' => 'Bright Digital',
            'rating'  => 5,
        ],
        [
            'title'   => 'James Wilson - Global Trade Co',
            'content' => 'Their risk management framework gave our board the confidence to proceed with a complex international expansion. Thorough, thoughtful, and pragmatic advice throughout the whole process.',
            'name'    => 'James Wilson',
            'role'    => 'Managing Director',
            'company' => 'Global Trade Co',
            'rating'  => 5,
        ],
    ];

    foreach ( $testimonials as $order => $testi ) {
        $existing = get_posts( [
            'post_type'      => 'testimonials',
            'title'          => $testi['title'],
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ] );

        if ( ! empty( $existing ) ) {
            continue;
        }

        $post_id = wp_insert_post( [
            'post_title'   => $testi['title'],
            'post_content' => $testi['content'],
            'post_status'  => 'publish',
            'post_type'    => 'testimonials',
            'menu_order'   => $order,
        ] );

        if ( is_wp_error( $post_id ) ) {
            continue;
        }

        update_post_meta( $post_id, '_testimonial_author_name',    $testi['name'] );
        update_post_meta( $post_id, '_testimonial_author_role',    $testi['role'] );
        update_post_meta( $post_id, '_testimonial_author_company', $testi['company'] );
        update_post_meta( $post_id, '_testimonial_rating',         $testi['rating'] );
    }
}


/* ============================================
   CREATE SAMPLE PAGES
   ============================================ */
function probusiness_create_sample_pages(): void {
    $pages = [
        [
            'title'    => 'Home',
            'slug'     => 'home',
            'template' => '',
            'content'  => '',
        ],
        [
            'title'    => 'About Us',
            'slug'     => 'about',
            'template' => '',
            'content'  => '<p>ProBusiness is a leading professional services firm dedicated to helping businesses achieve their full potential. Founded in 2012, we have worked with over 500 companies across diverse industries.</p><p>Our team of experienced consultants brings deep expertise in strategy, finance, digital transformation, marketing, and human resources.</p><h2>Our Mission</h2><p>To empower businesses with the insights, strategies, and support they need to grow sustainably and compete effectively in today\'s fast-changing environment.</p><h2>Our Values</h2><ul><li><strong>Integrity</strong> — We act with transparency and honesty in everything we do.</li><li><strong>Excellence</strong> — We hold ourselves to the highest professional standards.</li><li><strong>Partnership</strong> — We are invested in our clients\' success as if it were our own.</li><li><strong>Innovation</strong> — We continuously evolve our approaches to deliver better outcomes.</li></ul>',
        ],
        [
            'title'    => 'Services',
            'slug'     => 'services',
            'template' => 'page-templates/template-services.php',
            'content'  => '',
        ],
        [
            'title'    => 'Contact',
            'slug'     => 'contact',
            'template' => 'page-templates/template-contact.php',
            'content'  => '',
        ],
        [
            'title'    => 'Blog',
            'slug'     => 'blog',
            'template' => '',
            'content'  => '',
        ],
    ];

    foreach ( $pages as $page_data ) {
        $existing = get_page_by_path( $page_data['slug'] );
        if ( $existing ) {
            continue;
        }

        $args = [
            'post_title'   => $page_data['title'],
            'post_name'    => $page_data['slug'],
            'post_content' => $page_data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ];

        $page_id = wp_insert_post( $args );

        if ( ! is_wp_error( $page_id ) && ! empty( $page_data['template'] ) ) {
            update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
        }
    }

    // Set Blog page
    $blog_page = get_page_by_path( 'blog' );
    if ( $blog_page && ! get_option( 'page_for_posts' ) ) {
        update_option( 'page_for_posts', $blog_page->ID );
    }

    // Set Home page
    $home_page = get_page_by_path( 'home' );
    if ( $home_page && ! get_option( 'page_on_front' ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_page->ID );
    }

    // Create sample contact submissions for demo
    probusiness_create_sample_submissions();
}


/* ============================================
   CREATE SAMPLE CONTACT SUBMISSIONS
   ============================================ */
function probusiness_create_sample_submissions(): void {
    global $wpdb;
    $table = $wpdb->prefix . 'probusiness_contact';

    // Check if table exists and is empty
    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
        return;
    }
    if ( (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ) > 0 ) { // phpcs:ignore
        return;
    }

    $sample_submissions = [
        [
            'name'         => 'John Anderson',
            'email'        => 'j.anderson@company.com',
            'phone'        => '+1 (555) 100-2020',
            'service'      => 'Business Strategy Consulting',
            'subject'      => 'Interested in business strategy consulting',
            'message'      => 'Hi, I\'m looking for strategic guidance for our SaaS startup. We\'re preparing for Series A and need help with our go-to-market strategy.',
            'status'       => 'replied',
            'submitted_at' => gmdate( 'Y-m-d H:i:s', strtotime( '-5 days' ) ),
        ],
        [
            'name'         => 'Maria Santos',
            'email'        => 'm.santos@techcorp.io',
            'phone'        => '+1 (555) 200-3030',
            'service'      => 'Digital Transformation',
            'subject'      => 'Digital transformation inquiry',
            'message'      => 'We\'re a 50-person manufacturing company looking to digitize our operations. Can we schedule a discovery call?',
            'status'       => 'read',
            'submitted_at' => gmdate( 'Y-m-d H:i:s', strtotime( '-2 days' ) ),
        ],
        [
            'name'         => 'Robert Kim',
            'email'        => 'rkim@retailchain.com',
            'phone'        => '',
            'service'      => 'Financial Planning & Analysis',
            'subject'      => 'Financial planning for retail expansion',
            'message'      => 'We\'re planning to open 10 new locations over the next 3 years and need financial modeling and feasibility analysis.',
            'status'       => 'new',
            'submitted_at' => gmdate( 'Y-m-d H:i:s', strtotime( '-12 hours' ) ),
        ],
        [
            'name'         => 'Emily Chen',
            'email'        => 'emily.chen@startup.co',
            'phone'        => '+1 (555) 400-5050',
            'service'      => 'HR & Organizational Development',
            'subject'      => 'Help with hiring strategy',
            'message'      => 'Our team has grown from 5 to 50 people in 18 months and we\'re struggling with culture and processes. We need your help.',
            'status'       => 'new',
            'submitted_at' => gmdate( 'Y-m-d H:i:s', strtotime( '-1 hour' ) ),
        ],
    ];

    foreach ( $sample_submissions as $sub ) {
        $wpdb->insert( $table, array_merge( $sub, [ 'ip_address' => '127.0.0.1', 'user_agent' => 'Demo Data Importer' ] ) ); // phpcs:ignore
    }
}
