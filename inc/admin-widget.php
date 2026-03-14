<?php
/**
 * Custom Admin Dashboard Widget
 * Shows recent contact form submissions and quick stats.
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

/* ============================================
   REGISTER DASHBOARD WIDGETS
   ============================================ */
function probusiness_add_dashboard_widgets(): void {
    wp_add_dashboard_widget(
        'probusiness_submissions_widget',
        __( 'ProBusiness — Recent Contact Submissions', 'probusiness' ),
        'probusiness_submissions_widget_callback',
        null,
        null,
        'normal',
        'high'
    );

    wp_add_dashboard_widget(
        'probusiness_overview_widget',
        __( 'ProBusiness — Site Overview', 'probusiness' ),
        'probusiness_overview_widget_callback',
        null,
        null,
        'side',
        'high'
    );
}
add_action( 'wp_dashboard_setup', 'probusiness_add_dashboard_widgets' );


/* ============================================
   RECENT SUBMISSIONS WIDGET
   ============================================ */
function probusiness_submissions_widget_callback(): void {
    global $wpdb;
    $table = $wpdb->prefix . 'probusiness_contact';

    // Check table exists
    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
        echo '<p style="color:#666;padding:8px 0;">' . esc_html__( 'Contact table not yet created. Submit your first form!', 'probusiness' ) . '</p>';
        probusiness_widget_footer_link();
        return;
    }

    $submissions = $wpdb->get_results( // phpcs:ignore
        "SELECT * FROM {$table} ORDER BY submitted_at DESC LIMIT 8"
    );

    $total_new  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", 'new' ) ); // phpcs:ignore
    $total_all  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore
    $this_month = (int) $wpdb->get_var( $wpdb->prepare( // phpcs:ignore
        "SELECT COUNT(*) FROM {$table} WHERE MONTH(submitted_at) = %d AND YEAR(submitted_at) = %d",
        (int) gmdate( 'n' ), (int) gmdate( 'Y' )
    ) );

    // Summary bar
    ?>
    <div style="display:flex;gap:20px;padding:12px 0 16px;border-bottom:1px solid #f0f0f0;flex-wrap:wrap;">
        <div style="text-align:center;">
            <div style="font-size:24px;font-weight:800;color:#2563eb;"><?php echo esc_html( $total_new ); ?></div>
            <div style="font-size:12px;color:#666;"><?php esc_html_e( 'New', 'probusiness' ); ?></div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:24px;font-weight:800;color:#1e293b;"><?php echo esc_html( $total_all ); ?></div>
            <div style="font-size:12px;color:#666;"><?php esc_html_e( 'Total', 'probusiness' ); ?></div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:24px;font-weight:800;color:#10b981;"><?php echo esc_html( $this_month ); ?></div>
            <div style="font-size:12px;color:#666;"><?php esc_html_e( 'This Month', 'probusiness' ); ?></div>
        </div>
    </div>

    <?php if ( empty( $submissions ) ) : ?>
    <p style="color:#666;padding:16px 0;"><?php esc_html_e( 'No contact form submissions yet.', 'probusiness' ); ?></p>
    <?php else : ?>

    <div class="probusiness-widget" style="margin-top:4px;">
        <?php foreach ( $submissions as $sub ) :
            $status_colors = [
                'new'     => '#2563eb',
                'read'    => '#16a34a',
                'replied' => '#92400e',
                'spam'    => '#991b1b',
            ];
            $color = $status_colors[ $sub->status ] ?? '#666';
            $time_ago = human_time_diff( strtotime( $sub->submitted_at ), current_time( 'timestamp' ) );
        ?>
        <div class="submission-item" style="padding:12px 0;border-bottom:1px solid #f8f8f8;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div style="flex:1;min-width:0;">
                    <div class="submission-name" style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?php echo esc_html( $sub->name ); ?>
                        <span style="font-weight:400;color:#666;margin-left:6px;font-size:12px;">
                            &lt;<?php echo esc_html( $sub->email ); ?>&gt;
                        </span>
                    </div>
                    <div class="submission-meta" style="font-size:12px;color:#666;margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?php echo esc_html( $sub->subject ); ?>
                    </div>
                </div>
                <div style="flex-shrink:0;margin-left:12px;text-align:right;">
                    <span style="display:inline-block;padding:2px 8px;border-radius:3px;font-size:11px;font-weight:600;background:<?php echo esc_attr( $color ); ?>22;color:<?php echo esc_attr( $color ); ?>;">
                        <?php echo esc_html( ucfirst( $sub->status ) ); ?>
                    </span>
                    <div style="font-size:11px;color:#999;margin-top:3px;"><?php echo esc_html( $time_ago . ' ' . __( 'ago', 'probusiness' ) ); ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>

    <?php probusiness_widget_footer_link(); ?>
    <?php
}

function probusiness_widget_footer_link(): void {
    ?>
    <p style="margin:12px 0 4px;padding-top:12px;border-top:1px solid #f0f0f0;">
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=probusiness-submissions' ) ); ?>" style="color:#2563eb;font-size:13px;font-weight:600;">
            <?php esc_html_e( 'View All Submissions →', 'probusiness' ); ?>
        </a>
    </p>
    <?php
}


/* ============================================
   SITE OVERVIEW WIDGET
   ============================================ */
function probusiness_overview_widget_callback(): void {
    $services_count    = wp_count_posts( 'services' );
    $testimonials_count = wp_count_posts( 'testimonials' );
    $submissions_count = probusiness_submission_count();
    $pages_count       = wp_count_posts( 'page' );
    $posts_count       = wp_count_posts( 'post' );

    $items = [
        [
            'label' => __( 'Services', 'probusiness' ),
            'count' => (int) ( $services_count->publish ?? 0 ),
            'icon'  => '💼',
            'url'   => admin_url( 'edit.php?post_type=services' ),
        ],
        [
            'label' => __( 'Testimonials', 'probusiness' ),
            'count' => (int) ( $testimonials_count->publish ?? 0 ),
            'icon'  => '💬',
            'url'   => admin_url( 'edit.php?post_type=testimonials' ),
        ],
        [
            'label' => __( 'Form Submissions', 'probusiness' ),
            'count' => $submissions_count,
            'icon'  => '📧',
            'url'   => admin_url( 'admin.php?page=probusiness-submissions' ),
        ],
        [
            'label' => __( 'Pages', 'probusiness' ),
            'count' => (int) ( $pages_count->publish ?? 0 ),
            'icon'  => '📄',
            'url'   => admin_url( 'edit.php?post_type=page' ),
        ],
        [
            'label' => __( 'Blog Posts', 'probusiness' ),
            'count' => (int) ( $posts_count->publish ?? 0 ),
            'icon'  => '✍️',
            'url'   => admin_url( 'edit.php' ),
        ],
    ];
    ?>
    <div style="padding:4px 0;">
        <?php foreach ( $items as $item ) : ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f8f8f8;">
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:18px;" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
                <a href="<?php echo esc_url( $item['url'] ); ?>" style="font-size:13px;color:#1d2327;text-decoration:none;">
                    <?php echo esc_html( $item['label'] ); ?>
                </a>
            </div>
            <span style="font-size:16px;font-weight:700;color:#2563eb;"><?php echo esc_html( $item['count'] ); ?></span>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="display:flex;gap:8px;margin-top:16px;flex-wrap:wrap;">
        <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=services' ) ); ?>" class="button button-primary button-small">
            + <?php esc_html_e( 'Add Service', 'probusiness' ); ?>
        </a>
        <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=testimonials' ) ); ?>" class="button button-small">
            + <?php esc_html_e( 'Add Testimonial', 'probusiness' ); ?>
        </a>
        <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-small">
            ✎ <?php esc_html_e( 'Customize Theme', 'probusiness' ); ?>
        </a>
    </div>
    <?php
}
