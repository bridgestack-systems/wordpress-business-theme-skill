</main><!-- /#main-content -->

<!-- ============================================
     SITE FOOTER
     ============================================ -->
<footer id="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">

            <!-- Brand Column -->
            <div class="footer-brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                    <?php
                    if ( has_custom_logo() ) :
                        the_custom_logo();
                    else :
                        $logo_text = probusiness_get_option( 'logo_text', get_bloginfo( 'name' ) );
                        $parts     = explode( ' ', $logo_text, 2 );
                        echo esc_html( $parts[0] );
                        if ( ! empty( $parts[1] ) ) {
                            echo ' <span>' . esc_html( $parts[1] ) . '</span>';
                        }
                    endif;
                    ?>
                </a>
                <p>
                    <?php echo esc_html( probusiness_get_option( 'footer_tagline', __( 'Professional services you can trust. We help businesses grow through strategic consulting, digital solutions, and expert guidance.', 'probusiness' ) ) ); ?>
                </p>
                <div class="footer-social" aria-label="<?php esc_attr_e( 'Social Media Links', 'probusiness' ); ?>">
                    <?php
                    $socials = [
                        'social_twitter'  => [ 'label' => 'Twitter / X', 'icon' => '𝕏' ],
                        'social_linkedin' => [ 'label' => 'LinkedIn',    'icon' => 'in' ],
                        'social_facebook' => [ 'label' => 'Facebook',    'icon' => 'f' ],
                        'social_instagram'=> [ 'label' => 'Instagram',   'icon' => '&#9920;' ],
                    ];
                    foreach ( $socials as $key => $data ) :
                        $url = probusiness_get_option( $key, '' );
                        if ( $url ) :
                    ?>
                    <a href="<?php echo esc_url( $url ); ?>" class="social-link" aria-label="<?php echo esc_attr( $data['label'] ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo $data['icon']; // phpcs:ignore ?>
                    </a>
                    <?php
                        endif;
                    endforeach;

                    // Show placeholder links if none configured
                    $has_social = false;
                    foreach ( array_keys( $socials ) as $k ) {
                        if ( probusiness_get_option( $k ) ) { $has_social = true; break; }
                    }
                    if ( ! $has_social ) :
                    ?>
                    <a href="#" class="social-link" aria-label="Twitter">𝕏</a>
                    <a href="#" class="social-link" aria-label="LinkedIn">in</a>
                    <a href="#" class="social-link" aria-label="Facebook">f</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Services Column -->
            <div class="footer-widget">
                <h5><?php esc_html_e( 'Services', 'probusiness' ); ?></h5>
                <?php
                if ( has_nav_menu( 'footer-1' ) ) :
                    wp_nav_menu( [
                        'theme_location' => 'footer-1',
                        'container'      => false,
                        'menu_class'     => 'footer-links',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ] );
                else :
                    // Fallback: list recent services
                    $services = get_posts( [
                        'post_type'      => 'services',
                        'posts_per_page' => 5,
                        'post_status'    => 'publish',
                    ] );
                    if ( $services ) :
                ?>
                <ul class="footer-links">
                    <?php foreach ( $services as $svc ) : ?>
                    <li><a href="<?php echo esc_url( get_permalink( $svc ) ); ?>"><?php echo esc_html( $svc->post_title ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
                <?php
                    else :
                ?>
                <ul class="footer-links">
                    <li><a href="#"><?php esc_html_e( 'Business Consulting', 'probusiness' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'Digital Strategy', 'probusiness' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'Financial Planning', 'probusiness' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'Marketing Solutions', 'probusiness' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'HR Management', 'probusiness' ); ?></a></li>
                </ul>
                <?php
                    endif;
                endif;
                ?>
            </div>

            <!-- Quick Links Column -->
            <div class="footer-widget">
                <h5><?php esc_html_e( 'Quick Links', 'probusiness' ); ?></h5>
                <?php
                if ( has_nav_menu( 'footer-2' ) ) :
                    wp_nav_menu( [
                        'theme_location' => 'footer-2',
                        'container'      => false,
                        'menu_class'     => 'footer-links',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ] );
                else :
                ?>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'probusiness' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'probusiness' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Our Services', 'probusiness' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'probusiness' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'probusiness' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'probusiness' ); ?></a></li>
                </ul>
                <?php endif; ?>
            </div>

            <!-- Contact Column -->
            <div class="footer-widget">
                <h5><?php esc_html_e( 'Contact Us', 'probusiness' ); ?></h5>

                <?php $address = probusiness_get_option( 'contact_address', '123 Business Ave, Suite 100' ); ?>
                <?php $city    = probusiness_get_option( 'contact_city', 'New York, NY 10001' ); ?>
                <?php $phone   = probusiness_get_option( 'contact_phone', '+1 (555) 234-5678' ); ?>
                <?php $email   = probusiness_get_option( 'contact_email', 'hello@probusiness.com' ); ?>
                <?php $hours   = probusiness_get_option( 'business_hours', 'Mon–Fri: 9am – 6pm EST' ); ?>

                <?php if ( $address ) : ?>
                <div class="footer-contact-item">
                    <span class="icon" aria-hidden="true">📍</span>
                    <span><?php echo esc_html( $address ); ?><?php echo $city ? ', ' . esc_html( $city ) : ''; ?></span>
                </div>
                <?php endif; ?>

                <?php if ( $phone ) : ?>
                <div class="footer-contact-item">
                    <span class="icon" aria-hidden="true">📞</span>
                    <a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                </div>
                <?php endif; ?>

                <?php if ( $email ) : ?>
                <div class="footer-contact-item">
                    <span class="icon" aria-hidden="true">✉️</span>
                    <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                </div>
                <?php endif; ?>

                <?php if ( $hours ) : ?>
                <div class="footer-contact-item">
                    <span class="icon" aria-hidden="true">🕒</span>
                    <span><?php echo esc_html( $hours ); ?></span>
                </div>
                <?php endif; ?>
            </div>

        </div><!-- /.footer-grid -->

        <!-- Footer Bottom Bar -->
        <div class="footer-bottom">
            <p>
                &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                <a href="<?php echo esc_url( home_url() ); ?>"><?php bloginfo( 'name' ); ?></a>.
                <?php esc_html_e( 'All rights reserved.', 'probusiness' ); ?>
            </p>
            <p>
                <?php
                printf(
                    /* translators: %s: Theme name */
                    esc_html__( 'Powered by %s', 'probusiness' ),
                    '<a href="https://wordpress.org" target="_blank" rel="noopener">WordPress</a>'
                );
                ?>
                &nbsp;|&nbsp;
                <?php esc_html_e( 'Theme: ProBusiness', 'probusiness' ); ?>
            </p>
        </div>

    </div><!-- /.container -->
</footer><!-- /#site-footer -->

<?php wp_footer(); ?>
</body>
</html>
