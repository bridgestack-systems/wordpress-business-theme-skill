<?php
/**
 * Homepage Template (front-page.php)
 * Used when a static front page is set, OR as the blog index fallback.
 *
 * @package ProBusiness
 */

get_header();
?>

<!-- ============================================
     HERO SECTION
     Schema: WebPage > mainEntity
     ============================================ -->
<section class="hero-section" aria-label="<?php esc_attr_e( 'Introduction', 'probusiness' ); ?>" itemscope itemtype="https://schema.org/WebPageElement">

    <div class="container">
        <div class="hero-grid">

            <!-- Hero Content -->
            <div class="hero-content">
                <div class="hero-badge" aria-hidden="true">
                    <span>⭐</span>
                    <?php echo esc_html( probusiness_get_option( 'hero_badge', __( 'Trusted by 500+ Companies Worldwide', 'probusiness' ) ) ); ?>
                </div>

                <h1 class="hero-title" itemprop="headline">
                    <?php
                    $headline = probusiness_get_option( 'hero_headline', __( 'Grow Your Business With Expert Guidance', 'probusiness' ) );
                    $parts    = explode( '|', $headline, 2 );
                    echo esc_html( $parts[0] );
                    if ( ! empty( $parts[1] ) ) {
                        echo ' <span>' . esc_html( trim( $parts[1] ) ) . '</span>';
                    }
                    ?>
                </h1>

                <p class="hero-desc" itemprop="description">
                    <?php echo esc_html( probusiness_get_option( 'hero_subheading', __( 'We provide strategic consulting, digital transformation, and financial planning services to help your business reach its full potential. Proven results, measurable growth.', 'probusiness' ) ) ); ?>
                </p>

                <div class="hero-actions">
                    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-white btn-lg">
                        <?php echo esc_html( probusiness_get_option( 'hero_cta_primary', __( 'Get Free Consultation', 'probusiness' ) ) ); ?>
                    </a>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-secondary btn-lg" style="border-color:rgba(255,255,255,0.4);color:#fff;">
                        <?php echo esc_html( probusiness_get_option( 'hero_cta_secondary', __( 'View Our Services', 'probusiness' ) ) ); ?>
                    </a>
                </div>

                <!-- Stats -->
                <div class="hero-stats">
                    <?php
                    $stats = [
                        [ 'number' => probusiness_get_option( 'stat_1_number', '500+' ), 'label' => probusiness_get_option( 'stat_1_label', __( 'Happy Clients', 'probusiness' ) ) ],
                        [ 'number' => probusiness_get_option( 'stat_2_number', '12+' ),  'label' => probusiness_get_option( 'stat_2_label', __( 'Years Experience', 'probusiness' ) ) ],
                        [ 'number' => probusiness_get_option( 'stat_3_number', '98%' ),  'label' => probusiness_get_option( 'stat_3_label', __( 'Success Rate', 'probusiness' ) ) ],
                    ];
                    foreach ( $stats as $stat ) :
                    ?>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo esc_html( $stat['number'] ); ?></div>
                        <div class="stat-label"><?php echo esc_html( $stat['label'] ); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div><!-- /.hero-content -->

            <!-- Hero Image / Illustration -->
            <div class="hero-image" aria-hidden="true">
                <div class="hero-image-card">
                    <?php
                    $hero_img_id = probusiness_get_option( 'hero_image' );
                    if ( $hero_img_id ) :
                        echo wp_get_attachment_image( (int) $hero_img_id, 'probusiness-hero', false, [
                            'class' => 'hero-img-main',
                            'alt'   => esc_attr( get_bloginfo( 'name' ) ),
                        ] );
                    else :
                    ?>
                    <div class="hero-img-placeholder" role="img" aria-label="<?php esc_attr_e( 'Business professionals', 'probusiness' ); ?>">
                        🏢
                    </div>
                    <?php endif; ?>

                    <!-- Floating Card 1 -->
                    <div class="hero-floating-card card-1" aria-hidden="true">
                        <div class="floating-icon">✓</div>
                        <div>
                            <div style="font-size:0.75rem;color:#6b7280;margin-bottom:2px;"><?php esc_html_e( 'Project Completed', 'probusiness' ); ?></div>
                            <div><?php esc_html_e( 'Digital Strategy', 'probusiness' ); ?></div>
                        </div>
                    </div>

                    <!-- Floating Card 2 -->
                    <div class="hero-floating-card card-2" aria-hidden="true">
                        <div class="floating-icon">📈</div>
                        <div>
                            <div style="font-size:0.75rem;color:#6b7280;margin-bottom:2px;"><?php esc_html_e( 'Revenue Growth', 'probusiness' ); ?></div>
                            <div>+127% <?php esc_html_e( 'YoY', 'probusiness' ); ?></div>
                        </div>
                    </div>
                </div>
            </div><!-- /.hero-image -->

        </div>
    </div>
</section>

<!-- ============================================
     SERVICES SECTION
     ============================================ -->
<section class="services-section" id="services" aria-label="<?php esc_attr_e( 'Our Services', 'probusiness' ); ?>">
    <div class="container">

        <div class="section-header">
            <span class="section-label"><?php esc_html_e( 'What We Offer', 'probusiness' ); ?></span>
            <h2 class="section-title"><?php echo esc_html( probusiness_get_option( 'services_section_title', __( 'Professional Services Tailored For You', 'probusiness' ) ) ); ?></h2>
            <p class="section-desc"><?php echo esc_html( probusiness_get_option( 'services_section_desc', __( 'From strategy to execution, we provide end-to-end solutions that drive measurable results for your business.', 'probusiness' ) ) ); ?></p>
        </div>

        <div class="services-grid" itemscope itemtype="https://schema.org/ItemList">
            <?php
            $services_query = new WP_Query( [
                'post_type'      => 'services',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ] );

            if ( $services_query->have_posts() ) :
                $position = 1;
                while ( $services_query->have_posts() ) :
                    $services_query->the_post();
                    $price    = get_post_meta( get_the_ID(), '_service_price', true );
                    $icon     = get_post_meta( get_the_ID(), '_service_icon', true ) ?: '💼';
                    $features = get_post_meta( get_the_ID(), '_service_features', true );
            ?>
            <article class="service-card" itemscope itemtype="https://schema.org/Offer" itemprop="itemListElement">
                <meta itemprop="position" content="<?php echo esc_attr( $position++ ); ?>">
                <div class="service-icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></div>
                <h3 class="service-title" itemprop="name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="service-desc" itemprop="description"><?php echo esc_html( get_the_excerpt() ); ?></p>
                <?php if ( $price ) : ?>
                <div class="service-price" itemprop="priceSpecification" itemscope itemtype="https://schema.org/PriceSpecification">
                    <span class="price-amount" itemprop="price"><?php echo esc_html( $price ); ?></span>
                    <span class="price-period"><?php esc_html_e( '/ project', 'probusiness' ); ?></span>
                </div>
                <?php endif; ?>
                <a href="<?php the_permalink(); ?>" class="service-link">
                    <?php esc_html_e( 'Learn more', 'probusiness' ); ?> →
                </a>
            </article>
            <?php
                endwhile;
                wp_reset_postdata();

            else :
                // Fallback static cards
                $default_services = [
                    [ 'icon' => '📊', 'title' => __( 'Business Consulting', 'probusiness' ),    'desc' => __( 'Strategic advisory services to optimize operations, reduce costs, and accelerate growth.', 'probusiness' ),       'price' => 'From $2,500' ],
                    [ 'icon' => '💻', 'title' => __( 'Digital Strategy', 'probusiness' ),       'desc' => __( 'Transform your digital presence with data-driven strategies and innovative solutions.', 'probusiness' ),          'price' => 'From $1,800' ],
                    [ 'icon' => '💰', 'title' => __( 'Financial Planning', 'probusiness' ),     'desc' => __( 'Expert financial analysis, budgeting, and planning to secure your business future.', 'probusiness' ),            'price' => 'From $3,200' ],
                    [ 'icon' => '📣', 'title' => __( 'Marketing Solutions', 'probusiness' ),    'desc' => __( 'Integrated marketing campaigns that build brand awareness and drive qualified leads.', 'probusiness' ),           'price' => 'From $1,500' ],
                    [ 'icon' => '🤝', 'title' => __( 'HR Management', 'probusiness' ),          'desc' => __( 'Talent acquisition, HR policies, and organizational development to build great teams.', 'probusiness' ),          'price' => 'From $2,000' ],
                    [ 'icon' => '🔒', 'title' => __( 'Risk Management', 'probusiness' ),        'desc' => __( 'Identify, assess, and mitigate business risks to protect your assets and reputation.', 'probusiness' ),           'price' => 'From $2,800' ],
                ];
                foreach ( $default_services as $svc ) :
            ?>
            <div class="service-card">
                <div class="service-icon" aria-hidden="true"><?php echo esc_html( $svc['icon'] ); ?></div>
                <h3 class="service-title"><?php echo esc_html( $svc['title'] ); ?></h3>
                <p class="service-desc"><?php echo esc_html( $svc['desc'] ); ?></p>
                <div class="service-price">
                    <span class="price-amount"><?php echo esc_html( $svc['price'] ); ?></span>
                </div>
                <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-link">
                    <?php esc_html_e( 'Learn more', 'probusiness' ); ?> →
                </a>
            </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-primary">
                <?php esc_html_e( 'View All Services', 'probusiness' ); ?>
            </a>
        </div>

    </div>
</section>

<!-- ============================================
     WHY CHOOSE US / FEATURES SECTION
     ============================================ -->
<section class="features-section" aria-label="<?php esc_attr_e( 'Why Choose Us', 'probusiness' ); ?>">
    <div class="container">
        <div class="features-grid">

            <!-- Features List -->
            <div>
                <div class="section-header" style="text-align:left;margin-bottom:40px;max-width:100%;">
                    <span class="section-label"><?php esc_html_e( 'Why Choose Us', 'probusiness' ); ?></span>
                    <h2 class="section-title"><?php echo esc_html( probusiness_get_option( 'features_title', __( 'We Deliver Results That Matter', 'probusiness' ) ) ); ?></h2>
                    <p class="section-desc" style="text-align:left;"><?php echo esc_html( probusiness_get_option( 'features_desc', __( 'Our team of seasoned professionals brings decades of combined experience to every engagement.', 'probusiness' ) ) ); ?></p>
                </div>

                <div class="features-list">
                    <?php
                    $features = [
                        [ 'icon' => '🏆', 'title' => __( 'Industry Expertise', 'probusiness' ),     'desc' => __( '15+ years of experience across finance, tech, healthcare, and retail industries.', 'probusiness' ) ],
                        [ 'icon' => '📈', 'title' => __( 'Proven ROI',          'probusiness' ),     'desc' => __( 'Our clients see an average 3.5× return on investment within the first 12 months.', 'probusiness' ) ],
                        [ 'icon' => '⚡', 'title' => __( 'Agile Delivery',      'probusiness' ),     'desc' => __( 'Rapid implementation cycles with iterative feedback keep projects on time and on budget.', 'probusiness' ) ],
                        [ 'icon' => '🛡️', 'title' => __( 'Dedicated Support',   'probusiness' ),    'desc' => __( '24/7 client support with a dedicated account manager for every engagement.', 'probusiness' ) ],
                    ];
                    foreach ( $features as $feat ) :
                    ?>
                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true"><?php echo esc_html( $feat['icon'] ); ?></div>
                        <div class="feature-content">
                            <h4><?php echo esc_html( $feat['title'] ); ?></h4>
                            <p><?php echo esc_html( $feat['desc'] ); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4">
                    <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-primary">
                        <?php esc_html_e( 'About Our Team', 'probusiness' ); ?>
                    </a>
                </div>
            </div>

            <!-- Image -->
            <div class="features-image">
                <?php
                $feat_img_id = probusiness_get_option( 'features_image' );
                if ( $feat_img_id ) :
                    echo wp_get_attachment_image( (int) $feat_img_id, 'probusiness-card', false, [
                        'class' => '',
                        'style' => 'width:100%;height:480px;object-fit:cover;border-radius:20px;',
                    ] );
                else :
                ?>
                <div class="features-img-placeholder" aria-hidden="true">💡</div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- ============================================
     TESTIMONIALS SECTION
     ============================================ -->
<section class="testimonials-section" id="testimonials" aria-label="<?php esc_attr_e( 'Client Testimonials', 'probusiness' ); ?>">
    <div class="container">

        <div class="section-header">
            <span class="section-label"><?php esc_html_e( 'Client Stories', 'probusiness' ); ?></span>
            <h2 class="section-title"><?php echo esc_html( probusiness_get_option( 'testimonials_title', __( 'What Our Clients Say About Us', 'probusiness' ) ) ); ?></h2>
            <p class="section-desc"><?php echo esc_html( probusiness_get_option( 'testimonials_desc', __( 'Don\'t just take our word for it — hear from the businesses we\'ve helped transform.', 'probusiness' ) ) ); ?></p>
        </div>

        <?php
        $testi_query = new WP_Query( [
            'post_type'      => 'testimonials',
            'posts_per_page' => 9,
            'post_status'    => 'publish',
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ] );

        $testimonials = [];

        if ( $testi_query->have_posts() ) :
            while ( $testi_query->have_posts() ) :
                $testi_query->the_post();
                $testimonials[] = [
                    'quote'    => get_the_content(),
                    'name'     => get_post_meta( get_the_ID(), '_testimonial_author_name', true ) ?: get_the_title(),
                    'role'     => get_post_meta( get_the_ID(), '_testimonial_author_role', true ),
                    'company'  => get_post_meta( get_the_ID(), '_testimonial_author_company', true ),
                    'rating'   => (int) ( get_post_meta( get_the_ID(), '_testimonial_rating', true ) ?: 5 ),
                    'initials' => strtoupper( substr( get_post_meta( get_the_ID(), '_testimonial_author_name', true ) ?: get_the_title(), 0, 2 ) ),
                    'img_id'   => get_post_thumbnail_id(),
                ];
            endwhile;
            wp_reset_postdata();
        endif;

        if ( empty( $testimonials ) ) {
            $testimonials = [
                [ 'quote' => __( 'ProBusiness transformed how we approach growth. Their strategic consulting helped us increase revenue by 140% in just 18 months. The team is professional, insightful, and genuinely invested in our success.', 'probusiness' ), 'name' => 'Sarah Johnson',    'role' => 'CEO',            'company' => 'TechVentures Inc.',  'rating' => 5, 'initials' => 'SJ', 'img_id' => 0 ],
                [ 'quote' => __( 'The digital strategy roadmap they provided was exactly what we needed to compete in today\'s market. Exceptional ROI and an incredibly smooth engagement from start to finish.', 'probusiness' ),                                    'name' => 'Michael Chen',     'role' => 'COO',            'company' => 'Nexus Solutions',    'rating' => 5, 'initials' => 'MC', 'img_id' => 0 ],
                [ 'quote' => __( 'Their financial planning expertise saved us from a costly expansion mistake and redirected us toward a much more profitable opportunity. Best consulting investment we\'ve ever made.', 'probusiness' ),                              'name' => 'Amanda Rodriguez', 'role' => 'CFO',            'company' => 'GrowthFirst Corp',   'rating' => 5, 'initials' => 'AR', 'img_id' => 0 ],
                [ 'quote' => __( 'Working with ProBusiness for our HR transformation was seamless. They helped us attract top talent and build a culture that drives performance. Our employee retention rate jumped 35%.', 'probusiness' ),                           'name' => 'David Park',       'role' => 'VP of People',   'company' => 'CloudBase Ltd',      'rating' => 5, 'initials' => 'DP', 'img_id' => 0 ],
                [ 'quote' => __( 'The marketing solutions team delivered a campaign that exceeded every KPI we set. Brand awareness up 200%, leads up 180%. They truly understand the modern digital landscape.', 'probusiness' ),                                   'name' => 'Lisa Thompson',    'role' => 'CMO',            'company' => 'Bright Digital',     'rating' => 5, 'initials' => 'LT', 'img_id' => 0 ],
                [ 'quote' => __( 'Their risk management framework gave our board the confidence to proceed with a complex international expansion. Thorough, thoughtful, and pragmatic advice throughout the whole process.', 'probusiness' ),                        'name' => 'James Wilson',     'role' => 'Managing Director', 'company' => 'Global Trade Co',  'rating' => 5, 'initials' => 'JW', 'img_id' => 0 ],
            ];
        }
        ?>

        <div class="testimonials-slider" role="region" aria-label="<?php esc_attr_e( 'Testimonials', 'probusiness' ); ?>" aria-live="polite">
            <div class="testimonials-track" id="testimonials-track">
                <?php foreach ( $testimonials as $t ) : ?>
                <div class="testimonial-card" itemscope itemtype="https://schema.org/Review">
                    <?php echo probusiness_stars( $t['rating'] ); // phpcs:ignore ?>
                    <blockquote class="testimonial-quote" itemprop="reviewBody">
                        "<?php echo esc_html( $t['quote'] ); ?>"
                    </blockquote>
                    <div class="testimonial-author" itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <div class="author-avatar" aria-hidden="true">
                            <?php if ( $t['img_id'] ) : ?>
                                <?php echo wp_get_attachment_image( $t['img_id'], 'probusiness-avatar', false, [ 'alt' => esc_attr( $t['name'] ) ] ); ?>
                            <?php else : ?>
                                <?php echo esc_html( $t['initials'] ); ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="author-name" itemprop="name"><?php echo esc_html( $t['name'] ); ?></div>
                            <div class="author-role"><?php echo esc_html( $t['role'] . ( $t['company'] ? ', ' . $t['company'] : '' ) ); ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Slider Controls -->
        <div class="slider-controls">
            <button class="slider-btn" id="slider-prev" aria-label="<?php esc_attr_e( 'Previous testimonials', 'probusiness' ); ?>">←</button>
            <div class="slider-dots" id="slider-dots" role="tablist" aria-label="<?php esc_attr_e( 'Testimonial pagination', 'probusiness' ); ?>">
                <?php
                $dot_count = ceil( count( $testimonials ) / 3 );
                for ( $i = 0; $i < $dot_count; $i++ ) :
                ?>
                <button class="dot <?php echo $i === 0 ? 'active' : ''; ?>"
                        data-index="<?php echo esc_attr( $i ); ?>"
                        role="tab"
                        aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                        aria-label="<?php echo esc_attr( sprintf( __( 'Page %d', 'probusiness' ), $i + 1 ) ); ?>">
                </button>
                <?php endfor; ?>
            </div>
            <button class="slider-btn" id="slider-next" aria-label="<?php esc_attr_e( 'Next testimonials', 'probusiness' ); ?>">→</button>
        </div>

    </div>
</section>

<!-- ============================================
     CONTACT SECTION
     ============================================ -->
<section class="contact-section" id="contact" aria-label="<?php esc_attr_e( 'Contact Us', 'probusiness' ); ?>">
    <div class="container">

        <div class="section-header">
            <span class="section-label"><?php esc_html_e( 'Get In Touch', 'probusiness' ); ?></span>
            <h2 class="section-title"><?php echo esc_html( probusiness_get_option( 'contact_section_title', __( 'Start Your Business Transformation', 'probusiness' ) ) ); ?></h2>
            <p class="section-desc"><?php echo esc_html( probusiness_get_option( 'contact_section_desc', __( 'Ready to take your business to the next level? Contact us today for a free 30-minute strategy session.', 'probusiness' ) ) ); ?></p>
        </div>

        <div class="contact-grid">

            <!-- Contact Info -->
            <div class="contact-info">
                <h3><?php esc_html_e( 'Contact Information', 'probusiness' ); ?></h3>
                <p><?php esc_html_e( 'Reach us through any of the channels below. We respond to all inquiries within one business day.', 'probusiness' ); ?></p>

                <div class="contact-details">
                    <?php
                    $contact_items = [
                        [ 'icon' => '📞', 'label' => __( 'Phone', 'probusiness' ),    'value' => probusiness_get_option( 'contact_phone', '+1 (555) 234-5678' ) ],
                        [ 'icon' => '✉️', 'label' => __( 'Email', 'probusiness' ),    'value' => probusiness_get_option( 'contact_email', 'hello@probusiness.com' ) ],
                        [ 'icon' => '📍', 'label' => __( 'Address', 'probusiness' ),  'value' => probusiness_get_option( 'contact_address', '123 Business Ave, Suite 100, New York, NY 10001' ) ],
                        [ 'icon' => '🕒', 'label' => __( 'Business Hours', 'probusiness' ), 'value' => probusiness_get_option( 'business_hours', 'Mon–Fri: 9am – 6pm EST' ) ],
                    ];
                    foreach ( $contact_items as $item ) :
                        if ( ! $item['value'] ) continue;
                    ?>
                    <div class="contact-item">
                        <div class="contact-icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></div>
                        <div class="contact-item-content">
                            <h5><?php echo esc_html( $item['label'] ); ?></h5>
                            <p><?php echo esc_html( $item['value'] ); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h3><?php esc_html_e( 'Send Us a Message', 'probusiness' ); ?></h3>

                <div id="contact-form-message" class="form-message" role="alert" aria-live="assertive" style="display:none;"></div>

                <form id="probusiness-contact-form"
                      class="contact-form"
                      method="post"
                      novalidate
                      itemscope itemtype="https://schema.org/ContactPage">

                    <?php wp_nonce_field( 'probusiness_contact_nonce', 'probusiness_nonce' ); ?>
                    <input type="hidden" name="action" value="probusiness_contact_submit">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_name"><?php esc_html_e( 'Your Name', 'probusiness' ); ?> <span aria-hidden="true">*</span></label>
                            <input type="text"
                                   id="contact_name"
                                   name="contact_name"
                                   placeholder="<?php esc_attr_e( 'John Smith', 'probusiness' ); ?>"
                                   required
                                   autocomplete="name"
                                   maxlength="100">
                        </div>
                        <div class="form-group">
                            <label for="contact_email"><?php esc_html_e( 'Email Address', 'probusiness' ); ?> <span aria-hidden="true">*</span></label>
                            <input type="email"
                                   id="contact_email"
                                   name="contact_email"
                                   placeholder="<?php esc_attr_e( 'john@company.com', 'probusiness' ); ?>"
                                   required
                                   autocomplete="email"
                                   maxlength="200">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_phone"><?php esc_html_e( 'Phone Number', 'probusiness' ); ?></label>
                            <input type="tel"
                                   id="contact_phone"
                                   name="contact_phone"
                                   placeholder="<?php esc_attr_e( '+1 (555) 000-0000', 'probusiness' ); ?>"
                                   autocomplete="tel"
                                   maxlength="30">
                        </div>
                        <div class="form-group">
                            <label for="contact_service"><?php esc_html_e( 'Service Interested In', 'probusiness' ); ?></label>
                            <select id="contact_service" name="contact_service">
                                <option value=""><?php esc_html_e( 'Select a service…', 'probusiness' ); ?></option>
                                <?php
                                $services_list = get_posts( [
                                    'post_type'      => 'services',
                                    'posts_per_page' => 20,
                                    'post_status'    => 'publish',
                                    'orderby'        => 'title',
                                    'order'          => 'ASC',
                                ] );
                                if ( $services_list ) :
                                    foreach ( $services_list as $svc ) :
                                ?>
                                <option value="<?php echo esc_attr( $svc->post_title ); ?>"><?php echo esc_html( $svc->post_title ); ?></option>
                                <?php
                                    endforeach;
                                else :
                                    $defaults = [ 'Business Consulting', 'Digital Strategy', 'Financial Planning', 'Marketing Solutions', 'HR Management', 'Risk Management' ];
                                    foreach ( $defaults as $d ) :
                                ?>
                                <option value="<?php echo esc_attr( $d ); ?>"><?php echo esc_html( $d ); ?></option>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                                <option value="Other"><?php esc_html_e( 'Other', 'probusiness' ); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact_subject"><?php esc_html_e( 'Subject', 'probusiness' ); ?> <span aria-hidden="true">*</span></label>
                        <input type="text"
                               id="contact_subject"
                               name="contact_subject"
                               placeholder="<?php esc_attr_e( 'How can we help you?', 'probusiness' ); ?>"
                               required
                               maxlength="200">
                    </div>

                    <div class="form-group">
                        <label for="contact_message"><?php esc_html_e( 'Your Message', 'probusiness' ); ?> <span aria-hidden="true">*</span></label>
                        <textarea id="contact_message"
                                  name="contact_message"
                                  rows="5"
                                  placeholder="<?php esc_attr_e( 'Tell us about your project, goals, and timeline…', 'probusiness' ); ?>"
                                  required
                                  maxlength="5000"></textarea>
                    </div>

                    <!-- Honeypot anti-spam -->
                    <div style="display:none;" aria-hidden="true">
                        <label for="hp_field"><?php esc_html_e( 'Leave this field empty', 'probusiness' ); ?></label>
                        <input type="text" id="hp_field" name="hp_field" tabindex="-1" autocomplete="off">
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="contact-submit-btn">
                        <span class="btn-text"><?php esc_html_e( 'Send Message', 'probusiness' ); ?></span>
                        <span class="btn-loading" style="display:none;"><?php esc_html_e( 'Sending…', 'probusiness' ); ?></span>
                    </button>

                </form>
            </div><!-- /.contact-form-wrapper -->

        </div><!-- /.contact-grid -->
    </div>
</section>

<!-- ============================================
     CTA SECTION
     ============================================ -->
<section class="cta-section">
    <div class="container">
        <h2><?php echo esc_html( probusiness_get_option( 'cta_title', __( 'Ready to Transform Your Business?', 'probusiness' ) ) ); ?></h2>
        <p><?php echo esc_html( probusiness_get_option( 'cta_desc', __( 'Join hundreds of successful businesses that have accelerated their growth with our expert consulting services. Book a free strategy session today.', 'probusiness' ) ) ); ?></p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-white btn-lg">
                <?php echo esc_html( probusiness_get_option( 'cta_button_1', __( 'Get Free Consultation', 'probusiness' ) ) ); ?>
            </a>
            <a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', probusiness_get_option( 'contact_phone', '+15552345678' ) ) ); ?>" class="btn btn-lg" style="border:2px solid rgba(255,255,255,0.4);color:#fff;">
                <?php echo esc_html( probusiness_get_option( 'cta_button_2', __( 'Call Us Now', 'probusiness' ) ) ); ?>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
