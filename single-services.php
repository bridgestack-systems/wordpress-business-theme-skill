<?php
/**
 * Single Service Template
 *
 * @package ProBusiness
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

<?php
$price       = get_post_meta( get_the_ID(), '_service_price', true );
$price_note  = get_post_meta( get_the_ID(), '_service_price_note', true );
$icon        = get_post_meta( get_the_ID(), '_service_icon', true ) ?: '💼';
$duration    = get_post_meta( get_the_ID(), '_service_duration', true );
$features    = (array) get_post_meta( get_the_ID(), '_service_features', true );
$categories  = get_the_terms( get_the_ID(), 'service_category' );
?>

<!-- Service Header -->
<div class="single-service-header" itemscope itemtype="https://schema.org/Service">
    <div class="container">
        <nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'probusiness' ); ?>">
            <div class="breadcrumb" style="margin-bottom:24px;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:rgba(255,255,255,0.6);"><?php esc_html_e( 'Home', 'probusiness' ); ?></a>
                <span style="color:rgba(255,255,255,0.4);">›</span>
                <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" style="color:rgba(255,255,255,0.6);"><?php esc_html_e( 'Services', 'probusiness' ); ?></a>
                <span style="color:rgba(255,255,255,0.4);">›</span>
                <span style="color:rgba(255,255,255,0.9);" aria-current="page"><?php the_title(); ?></span>
            </div>
        </nav>

        <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap;">
            <div style="font-size:3rem;" aria-hidden="true"><?php echo esc_html( $icon ); ?></div>
            <div>
                <h1 itemprop="name"><?php the_title(); ?></h1>
                <p itemprop="description" style="color:rgba(255,255,255,0.75);font-size:1.1rem;margin-bottom:0;">
                    <?php echo esc_html( get_the_excerpt() ); ?>
                </p>
                <div class="service-meta-info">
                    <?php if ( $price ) : ?>
                    <span class="service-meta-badge">💰 <?php echo esc_html( $price ); ?></span>
                    <?php endif; ?>
                    <?php if ( $duration ) : ?>
                    <span class="service-meta-badge">⏱️ <?php echo esc_html( $duration ); ?></span>
                    <?php endif; ?>
                    <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
                    <span class="service-meta-badge">🏷️ <?php echo esc_html( implode( ', ', wp_list_pluck( $categories, 'name' ) ) ); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Service Body -->
<div class="single-service-body">
    <div class="container">
        <div class="single-service-layout">

            <!-- Main Content -->
            <div class="service-content">
                <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom:36px;border-radius:16px;overflow:hidden;">
                    <?php the_post_thumbnail( 'probusiness-card', [ 'style' => 'width:100%;height:auto;' ] ); ?>
                </div>
                <?php endif; ?>

                <div class="entry-content" itemprop="description" style="font-size:1.05rem;line-height:1.85;">
                    <?php the_content(); ?>
                </div>

                <!-- Features List (if set) -->
                <?php $clean_features = array_filter( $features ); if ( ! empty( $clean_features ) ) : ?>
                <div style="background:#f8fafc;border-radius:16px;padding:32px;margin-top:36px;">
                    <h3 style="margin-bottom:20px;"><?php esc_html_e( "What's Included", 'probusiness' ); ?></h3>
                    <ul style="display:grid;grid-template-columns:1fr 1fr;gap:12px;list-style:none;">
                        <?php foreach ( $clean_features as $feat ) : ?>
                        <li style="display:flex;align-items:center;gap:12px;">
                            <span style="width:22px;height:22px;background:rgba(37,99,235,0.1);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#2563eb;font-size:0.8rem;flex-shrink:0;">✓</span>
                            <?php echo esc_html( $feat ); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- CTA Block -->
                <div style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border-radius:16px;padding:36px;margin-top:36px;text-align:center;color:#fff;">
                    <h3 style="color:#fff;margin-bottom:12px;"><?php esc_html_e( 'Ready to Get Started?', 'probusiness' ); ?></h3>
                    <p style="color:rgba(255,255,255,0.8);margin-bottom:24px;"><?php esc_html_e( 'Schedule a free 30-minute consultation and discover how we can help your business grow.', 'probusiness' ); ?></p>
                    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-white">
                        <?php esc_html_e( 'Book Free Consultation', 'probusiness' ); ?>
                    </a>
                </div>

            </div><!-- /.service-content -->

            <!-- Sidebar -->
            <aside class="service-sidebar" aria-label="<?php esc_attr_e( 'Service Details', 'probusiness' ); ?>">

                <!-- Pricing Card -->
                <?php if ( $price ) : ?>
                <div class="sidebar-card" style="background:#f8fafc;border-radius:16px;padding:28px;border:1px solid #e2e8f0;margin-bottom:24px;">
                    <h4 style="margin-bottom:16px;"><?php esc_html_e( 'Investment', 'probusiness' ); ?></h4>
                    <div style="font-size:2rem;font-weight:800;color:#2563eb;margin-bottom:4px;"><?php echo esc_html( $price ); ?></div>
                    <?php if ( $price_note ) : ?>
                    <div style="color:#6b7280;font-size:0.9rem;margin-bottom:20px;"><?php echo esc_html( $price_note ); ?></div>
                    <?php endif; ?>
                    <?php if ( $duration ) : ?>
                    <div style="display:flex;align-items:center;gap:8px;color:#6b7280;font-size:0.9rem;margin-bottom:20px;">
                        <span>⏱️</span> <?php echo esc_html( $duration ); ?>
                    </div>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-primary w-100">
                        <?php esc_html_e( 'Get a Quote', 'probusiness' ); ?>
                    </a>
                </div>
                <?php endif; ?>

                <!-- Contact Card -->
                <div class="sidebar-card">
                    <h4 style="margin-bottom:16px;"><?php esc_html_e( 'Have Questions?', 'probusiness' ); ?></h4>
                    <p style="color:#6b7280;font-size:0.9rem;margin-bottom:20px;">
                        <?php esc_html_e( 'Our team is ready to answer any questions and help you determine if this service is right for you.', 'probusiness' ); ?>
                    </p>
                    <?php $phone = probusiness_get_option( 'contact_phone', '' ); if ( $phone ) : ?>
                    <a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ); ?>" style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #e2e8f0;font-weight:600;color:#1e293b;text-decoration:none;">
                        <span style="font-size:1.2rem;">📞</span>
                        <?php echo esc_html( $phone ); ?>
                    </a>
                    <?php endif; ?>
                    <?php $email = probusiness_get_option( 'contact_email', '' ); if ( $email ) : ?>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>" style="display:flex;align-items:center;gap:12px;padding:12px 0;font-weight:600;color:#1e293b;text-decoration:none;">
                        <span style="font-size:1.2rem;">✉️</span>
                        <?php echo esc_html( $email ); ?>
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Other Services -->
                <?php
                $other_services = get_posts( [
                    'post_type'      => 'services',
                    'posts_per_page' => 4,
                    'post_status'    => 'publish',
                    'post__not_in'   => [ get_the_ID() ],
                    'orderby'        => 'menu_order',
                ] );
                if ( $other_services ) :
                ?>
                <div class="sidebar-card" style="margin-top:24px;">
                    <h4 style="margin-bottom:16px;"><?php esc_html_e( 'Other Services', 'probusiness' ); ?></h4>
                    <ul style="list-style:none;display:flex;flex-direction:column;gap:8px;">
                        <?php foreach ( $other_services as $svc ) :
                            $svc_icon = get_post_meta( $svc->ID, '_service_icon', true ) ?: '💼';
                        ?>
                        <li>
                            <a href="<?php echo esc_url( get_permalink( $svc ) ); ?>" style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:8px;background:#f8fafc;color:#1e293b;text-decoration:none;font-size:0.9rem;font-weight:500;transition:background 0.2s;">
                                <span><?php echo esc_html( $svc_icon ); ?></span>
                                <?php echo esc_html( $svc->post_title ); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

            </aside><!-- /.service-sidebar -->

        </div><!-- /.single-service-layout -->
    </div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
