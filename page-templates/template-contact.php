<?php
/**
 * Template Name: Contact Page
 * Template Post Type: page
 *
 * @package ProBusiness
 */

get_header();
?>

<div class="page-hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p style="color:rgba(255,255,255,0.7);max-width:540px;margin:12px auto 0;">
            <?php echo esc_html( probusiness_get_option( 'contact_section_desc', __( 'We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.', 'probusiness' ) ) ); ?>
        </p>
        <div class="breadcrumb" style="margin-top:20px;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'probusiness' ); ?></a>
            <span>›</span>
            <span><?php the_title(); ?></span>
        </div>
    </div>
</div>

<!-- Reuse the contact section from front-page -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="contact-grid">

            <!-- Contact Info -->
            <div class="contact-info">
                <h3><?php esc_html_e( 'Contact Information', 'probusiness' ); ?></h3>
                <p><?php esc_html_e( 'Reach us through any of the channels below or fill in the contact form.', 'probusiness' ); ?></p>
                <div class="contact-details">
                    <?php
                    $items = [
                        [ 'icon' => '📞', 'label' => __( 'Phone', 'probusiness' ),    'value' => probusiness_get_option( 'contact_phone', '+1 (555) 234-5678' ) ],
                        [ 'icon' => '✉️', 'label' => __( 'Email', 'probusiness' ),    'value' => probusiness_get_option( 'contact_email', 'hello@probusiness.com' ) ],
                        [ 'icon' => '📍', 'label' => __( 'Address', 'probusiness' ),  'value' => probusiness_get_option( 'contact_address', '123 Business Ave, Suite 100, New York, NY 10001' ) ],
                        [ 'icon' => '🕒', 'label' => __( 'Hours', 'probusiness' ),    'value' => probusiness_get_option( 'business_hours', 'Mon–Fri: 9am – 6pm EST' ) ],
                    ];
                    foreach ( $items as $item ) :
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

                <?php if ( the_content() ) : ?>
                <div class="entry-content" style="margin-top:32px;">
                    <?php the_content(); ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Contact Form (same as homepage) -->
            <div class="contact-form-wrapper">
                <h3><?php esc_html_e( 'Send Us a Message', 'probusiness' ); ?></h3>
                <div id="contact-form-message" class="form-message" role="alert" aria-live="assertive" style="display:none;"></div>

                <form id="probusiness-contact-form" class="contact-form" method="post" novalidate>
                    <?php wp_nonce_field( 'probusiness_contact_nonce', 'probusiness_nonce' ); ?>
                    <input type="hidden" name="action" value="probusiness_contact_submit">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_name"><?php esc_html_e( 'Full Name', 'probusiness' ); ?> *</label>
                            <input type="text" id="contact_name" name="contact_name" required autocomplete="name" maxlength="100">
                        </div>
                        <div class="form-group">
                            <label for="contact_email"><?php esc_html_e( 'Email Address', 'probusiness' ); ?> *</label>
                            <input type="email" id="contact_email" name="contact_email" required autocomplete="email" maxlength="200">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_phone"><?php esc_html_e( 'Phone', 'probusiness' ); ?></label>
                            <input type="tel" id="contact_phone" name="contact_phone" autocomplete="tel" maxlength="30">
                        </div>
                        <div class="form-group">
                            <label for="contact_service"><?php esc_html_e( 'Service Interested In', 'probusiness' ); ?></label>
                            <select id="contact_service" name="contact_service">
                                <option value=""><?php esc_html_e( 'Select…', 'probusiness' ); ?></option>
                                <?php foreach ( get_posts( [ 'post_type' => 'services', 'posts_per_page' => 20, 'post_status' => 'publish' ] ) as $svc ) : ?>
                                <option value="<?php echo esc_attr( $svc->post_title ); ?>"><?php echo esc_html( $svc->post_title ); ?></option>
                                <?php endforeach; ?>
                                <option value="Other"><?php esc_html_e( 'Other', 'probusiness' ); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact_subject"><?php esc_html_e( 'Subject', 'probusiness' ); ?> *</label>
                        <input type="text" id="contact_subject" name="contact_subject" required maxlength="200">
                    </div>
                    <div class="form-group">
                        <label for="contact_message"><?php esc_html_e( 'Message', 'probusiness' ); ?> *</label>
                        <textarea id="contact_message" name="contact_message" rows="6" required maxlength="5000"></textarea>
                    </div>
                    <div style="display:none;" aria-hidden="true">
                        <input type="text" name="hp_field" tabindex="-1" autocomplete="off">
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="contact-submit-btn">
                        <span class="btn-text"><?php esc_html_e( 'Send Message', 'probusiness' ); ?></span>
                        <span class="btn-loading" style="display:none;"><?php esc_html_e( 'Sending…', 'probusiness' ); ?></span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
