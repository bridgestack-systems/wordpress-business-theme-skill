<?php
/**
 * Contact Form Handler & Database Storage
 *
 * @package ProBusiness
 */

defined( 'ABSPATH' ) || exit;

/* ============================================
   DATABASE TABLE CREATION
   ============================================ */
function probusiness_create_contact_table(): void {
    global $wpdb;

    $table_name      = $wpdb->prefix . 'probusiness_contact';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
        id          BIGINT(20)   UNSIGNED NOT NULL AUTO_INCREMENT,
        name        VARCHAR(100) NOT NULL DEFAULT '',
        email       VARCHAR(200) NOT NULL DEFAULT '',
        phone       VARCHAR(30)  NOT NULL DEFAULT '',
        service     VARCHAR(100) NOT NULL DEFAULT '',
        subject     VARCHAR(200) NOT NULL DEFAULT '',
        message     TEXT         NOT NULL,
        status      VARCHAR(20)  NOT NULL DEFAULT 'new',
        ip_address  VARCHAR(45)  NOT NULL DEFAULT '',
        user_agent  VARCHAR(300) NOT NULL DEFAULT '',
        submitted_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY email (email(50)),
        KEY status (status),
        KEY submitted_at (submitted_at)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );

    update_option( 'probusiness_db_version', '1.0.0' );
}
add_action( 'after_switch_theme', 'probusiness_create_contact_table' );

// Also create on admin_init to handle updates
function probusiness_maybe_create_table(): void {
    if ( get_option( 'probusiness_db_version' ) !== '1.0.0' ) {
        probusiness_create_contact_table();
    }
}
add_action( 'admin_init', 'probusiness_maybe_create_table' );


/* ============================================
   AJAX HANDLER (logged-in & logged-out)
   ============================================ */
add_action( 'wp_ajax_probusiness_contact_submit',        'probusiness_handle_contact_form' );
add_action( 'wp_ajax_nopriv_probusiness_contact_submit', 'probusiness_handle_contact_form' );

function probusiness_handle_contact_form(): void {
    // Verify nonce
    if ( ! isset( $_POST['nonce'] ) ||
         ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'probusiness_contact_nonce' ) ) {
        wp_send_json_error( [ 'message' => __( 'Security check failed. Please refresh and try again.', 'probusiness' ) ], 403 );
    }

    // Honeypot check
    if ( ! empty( $_POST['hp_field'] ) ) {
        // Silently succeed to fool bots
        wp_send_json_success( [ 'message' => __( 'Thank you! Your message has been sent.', 'probusiness' ) ] );
    }

    // Rate limiting: max 3 submissions per IP per hour
    $ip           = probusiness_get_client_ip();
    $rate_key     = 'pb_contact_' . md5( $ip );
    $rate_count   = (int) get_transient( $rate_key );
    if ( $rate_count >= 3 ) {
        wp_send_json_error( [ 'message' => __( 'Too many submissions. Please wait before trying again.', 'probusiness' ) ], 429 );
    }

    // Validate required fields
    $errors = [];
    $name    = sanitize_text_field( wp_unslash( $_POST['contact_name']    ?? '' ) );
    $email   = sanitize_email( wp_unslash( $_POST['contact_email']        ?? '' ) );
    $subject = sanitize_text_field( wp_unslash( $_POST['contact_subject'] ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ?? '' ) );
    $phone   = sanitize_text_field( wp_unslash( $_POST['contact_phone']   ?? '' ) );
    $service = sanitize_text_field( wp_unslash( $_POST['contact_service'] ?? '' ) );

    if ( strlen( $name ) < 2 ) {
        $errors[] = __( 'Please enter your full name.', 'probusiness' );
    }
    if ( ! is_email( $email ) ) {
        $errors[] = __( 'Please enter a valid email address.', 'probusiness' );
    }
    if ( strlen( $subject ) < 3 ) {
        $errors[] = __( 'Please enter a subject.', 'probusiness' );
    }
    if ( strlen( $message ) < 10 ) {
        $errors[] = __( 'Please enter a message of at least 10 characters.', 'probusiness' );
    }

    if ( ! empty( $errors ) ) {
        wp_send_json_error( [ 'message' => implode( ' ', $errors ) ], 422 );
    }

    // Save to database
    global $wpdb;
    $table = $wpdb->prefix . 'probusiness_contact';

    // Ensure table exists
    probusiness_maybe_create_table();

    $inserted = $wpdb->insert(
        $table,
        [
            'name'         => $name,
            'email'        => $email,
            'phone'        => $phone,
            'service'      => $service,
            'subject'      => $subject,
            'message'      => $message,
            'status'       => 'new',
            'ip_address'   => $ip,
            'user_agent'   => substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ?? '' ) ), 0, 300 ),
            'submitted_at' => current_time( 'mysql' ),
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' ]
    );

    if ( false === $inserted ) {
        wp_send_json_error( [ 'message' => __( 'Could not save your message. Please try again.', 'probusiness' ) ], 500 );
    }

    $submission_id = $wpdb->insert_id;

    // Update rate limit counter
    set_transient( $rate_key, $rate_count + 1, HOUR_IN_SECONDS );

    // Send admin notification email
    probusiness_send_admin_notification( $submission_id, compact( 'name', 'email', 'phone', 'service', 'subject', 'message' ) );

    // Send auto-reply to user
    probusiness_send_auto_reply( $name, $email );

    wp_send_json_success( [
        'message' => __( 'Thank you! Your message has been sent. We\'ll be in touch within one business day.', 'probusiness' ),
        'id'      => $submission_id,
    ] );
}


/* ============================================
   SEND ADMIN NOTIFICATION EMAIL
   ============================================ */
function probusiness_send_admin_notification( int $id, array $data ): void {
    $admin_email = probusiness_get_option( 'contact_email', get_option( 'admin_email' ) );
    $site_name   = get_bloginfo( 'name' );

    $subject = sprintf(
        /* translators: 1: site name, 2: submission ID */
        __( '[%1$s] New Contact Form Submission #%2$d', 'probusiness' ),
        $site_name,
        $id
    );

    $body  = sprintf( __( 'A new contact form submission has been received on %s.', 'probusiness' ), $site_name ) . "\n\n";
    $body .= str_repeat( '-', 50 ) . "\n";
    $body .= sprintf( __( 'Name: %s', 'probusiness' ),    $data['name'] )    . "\n";
    $body .= sprintf( __( 'Email: %s', 'probusiness' ),   $data['email'] )   . "\n";
    $body .= sprintf( __( 'Phone: %s', 'probusiness' ),   $data['phone'] ?: __( 'Not provided', 'probusiness' ) ) . "\n";
    $body .= sprintf( __( 'Service: %s', 'probusiness' ), $data['service'] ?: __( 'Not specified', 'probusiness' ) ) . "\n";
    $body .= sprintf( __( 'Subject: %s', 'probusiness' ), $data['subject'] ) . "\n";
    $body .= str_repeat( '-', 50 ) . "\n";
    $body .= __( 'Message:', 'probusiness' ) . "\n" . $data['message'] . "\n\n";
    $body .= str_repeat( '-', 50 ) . "\n";
    $body .= sprintf( __( 'View all submissions: %s', 'probusiness' ), admin_url( 'admin.php?page=probusiness-submissions' ) ) . "\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>',
    ];

    wp_mail( $admin_email, $subject, $body, $headers );
}


/* ============================================
   SEND AUTO-REPLY TO USER
   ============================================ */
function probusiness_send_auto_reply( string $name, string $email ): void {
    $site_name    = get_bloginfo( 'name' );
    $contact_name = probusiness_get_option( 'contact_email', get_option( 'admin_email' ) );
    $reply_name   = probusiness_get_option( 'logo_text', $site_name );

    $subject = sprintf(
        /* translators: 1: site name */
        __( 'We received your message — %s', 'probusiness' ),
        $site_name
    );

    $body  = sprintf( __( 'Hi %s,', 'probusiness' ), $name ) . "\n\n";
    $body .= __( 'Thank you for reaching out! We\'ve received your message and will respond within one business day.', 'probusiness' ) . "\n\n";
    $body .= __( 'If your request is urgent, feel free to call us directly.', 'probusiness' ) . "\n\n";
    $body .= str_repeat( '-', 50 ) . "\n";
    $body .= sprintf( __( 'Best regards,', 'probusiness' ) ) . "\n";
    $body .= sprintf( __( 'The %s Team', 'probusiness' ), $reply_name ) . "\n";
    $body .= home_url() . "\n";

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $reply_name . ' <' . $contact_name . '>',
    ];

    wp_mail( $email, $subject, $body, $headers );
}


/* ============================================
   ADMIN PAGE: VIEW SUBMISSIONS
   ============================================ */
function probusiness_add_submissions_page(): void {
    add_menu_page(
        __( 'Contact Submissions', 'probusiness' ),
        __( 'Contact Forms', 'probusiness' ),
        'manage_options',
        'probusiness-submissions',
        'probusiness_render_submissions_page',
        'dashicons-email-alt2',
        30
    );
}
add_action( 'admin_menu', 'probusiness_add_submissions_page' );


function probusiness_render_submissions_page(): void {
    global $wpdb;
    $table = $wpdb->prefix . 'probusiness_contact';

    // Handle status update
    if ( isset( $_POST['pb_update_status'], $_POST['pb_submission_id'], $_POST['_wpnonce'] ) ) {
        if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'pb_update_status' ) ) {
            $sub_id     = absint( $_POST['pb_submission_id'] );
            $new_status = sanitize_key( $_POST['pb_update_status'] );
            if ( in_array( $new_status, [ 'new', 'read', 'replied', 'spam' ], true ) ) {
                $wpdb->update( $table, [ 'status' => $new_status ], [ 'id' => $sub_id ], [ '%s' ], [ '%d' ] );
                echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Status updated.', 'probusiness' ) . '</p></div>';
            }
        }
    }

    // Handle delete
    if ( isset( $_GET['delete_id'], $_GET['_wpnonce'] ) ) {
        if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'pb_delete_submission' ) ) {
            $wpdb->delete( $table, [ 'id' => absint( $_GET['delete_id'] ) ], [ '%d' ] );
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Submission deleted.', 'probusiness' ) . '</p></div>';
        }
    }

    // Pagination
    $per_page    = 20;
    $current_page = max( 1, (int) ( $_GET['paged'] ?? 1 ) );
    $offset      = ( $current_page - 1 ) * $per_page;

    $status_filter = sanitize_key( $_GET['status'] ?? '' );
    $where         = $status_filter ? $wpdb->prepare( 'WHERE status = %s', $status_filter ) : '';

    $total   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore
    $rows    = $wpdb->get_results( // phpcs:ignore
        $wpdb->prepare( "SELECT * FROM {$table} {$where} ORDER BY submitted_at DESC LIMIT %d OFFSET %d", $per_page, $offset )
    );

    $status_counts = $wpdb->get_results( "SELECT status, COUNT(*) AS cnt FROM {$table} GROUP BY status" ); // phpcs:ignore
    $counts        = array_column( $status_counts, 'cnt', 'status' );

    $total_pages = (int) ceil( $total / $per_page );
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline"><?php esc_html_e( 'Contact Form Submissions', 'probusiness' ); ?></h1>
        <span style="margin-left:12px;font-size:14px;color:#666;">
            <?php echo esc_html( sprintf( __( '%d total', 'probusiness' ), $total ) ); ?>
        </span>
        <hr class="wp-header-end">

        <!-- Status filter tabs -->
        <ul class="subsubsub">
            <?php
            $statuses = [
                ''        => __( 'All', 'probusiness' ),
                'new'     => __( 'New', 'probusiness' ),
                'read'    => __( 'Read', 'probusiness' ),
                'replied' => __( 'Replied', 'probusiness' ),
                'spam'    => __( 'Spam', 'probusiness' ),
            ];
            $links = [];
            foreach ( $statuses as $slug => $label ) {
                $count = $slug === '' ? $total : (int) ( $counts[ $slug ] ?? 0 );
                $url   = add_query_arg( [ 'page' => 'probusiness-submissions', 'status' => $slug ], admin_url( 'admin.php' ) );
                $class = $status_filter === $slug ? 'current' : '';
                $links[] = sprintf(
                    '<li><a href="%s" class="%s">%s <span class="count">(%d)</span></a></li>',
                    esc_url( $url ), esc_attr( $class ), esc_html( $label ), $count
                );
            }
            echo implode( ' | ', $links ); // phpcs:ignore
            ?>
        </ul>

        <?php if ( empty( $rows ) ) : ?>
        <p style="padding:24px 0;"><?php esc_html_e( 'No submissions found.', 'probusiness' ); ?></p>
        <?php else : ?>

        <table class="wp-list-table widefat fixed striped" style="margin-top:8px;">
            <thead>
                <tr>
                    <th><?php esc_html_e( '#', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Name', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Email', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Subject', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Service', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Status', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Date', 'probusiness' ); ?></th>
                    <th><?php esc_html_e( 'Actions', 'probusiness' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $rows as $row ) : ?>
                <tr>
                    <td><?php echo esc_html( $row->id ); ?></td>
                    <td>
                        <strong><?php echo esc_html( $row->name ); ?></strong>
                        <?php if ( $row->phone ) : ?>
                        <br><small><?php echo esc_html( $row->phone ); ?></small>
                        <?php endif; ?>
                    </td>
                    <td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
                    <td>
                        <strong><?php echo esc_html( $row->subject ); ?></strong>
                        <br><small style="color:#666;"><?php echo esc_html( wp_trim_words( $row->message, 12 ) ); ?></small>
                    </td>
                    <td><?php echo esc_html( $row->service ?: '—' ); ?></td>
                    <td>
                        <?php
                        $badge = [
                            'new'     => '<span class="probusiness-badge badge-new">New</span>',
                            'read'    => '<span class="probusiness-badge badge-read">Read</span>',
                            'replied' => '<span class="probusiness-badge" style="background:#fef3c7;color:#92400e;">Replied</span>',
                            'spam'    => '<span class="probusiness-badge" style="background:#fee2e2;color:#991b1b;">Spam</span>',
                        ];
                        echo $badge[ $row->status ] ?? esc_html( $row->status ); // phpcs:ignore
                        ?>
                    </td>
                    <td><?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $row->submitted_at ) ) ); ?></td>
                    <td>
                        <!-- Update status form -->
                        <form method="post" style="display:inline-flex;gap:4px;align-items:center;">
                            <?php wp_nonce_field( 'pb_update_status' ); ?>
                            <input type="hidden" name="pb_submission_id" value="<?php echo esc_attr( $row->id ); ?>">
                            <select name="pb_update_status" style="padding:4px;">
                                <?php foreach ( [ 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'spam' => 'Spam' ] as $s => $l ) : ?>
                                <option value="<?php echo esc_attr( $s ); ?>" <?php selected( $row->status, $s ); ?>><?php echo esc_html( $l ); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="button button-small"><?php esc_html_e( 'Update', 'probusiness' ); ?></button>
                        </form>
                        &nbsp;
                        <a href="<?php echo esc_url( wp_nonce_url( add_query_arg( [ 'page' => 'probusiness-submissions', 'delete_id' => $row->id ], admin_url( 'admin.php' ) ), 'pb_delete_submission' ) ); ?>"
                           class="button button-small"
                           onclick="return confirm('<?php esc_attr_e( 'Delete this submission?', 'probusiness' ); ?>')">
                            <?php esc_html_e( 'Delete', 'probusiness' ); ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ( $total_pages > 1 ) : ?>
        <div class="tablenav bottom">
            <div class="tablenav-pages">
                <?php
                echo paginate_links( [ // phpcs:ignore
                    'base'      => add_query_arg( 'paged', '%#%' ),
                    'format'    => '',
                    'total'     => $total_pages,
                    'current'   => $current_page,
                    'prev_text' => '&laquo;',
                    'next_text' => '&raquo;',
                ] );
                ?>
            </div>
        </div>
        <?php endif; ?>

        <?php endif; ?>
    </div>
    <?php
}


/* ============================================
   HELPER: Get Client IP
   ============================================ */
function probusiness_get_client_ip(): string {
    $ip_keys = [ 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ];
    foreach ( $ip_keys as $key ) {
        if ( ! empty( $_SERVER[ $key ] ) ) {
            $ip = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
            // Handle comma-separated IPs
            $ip = trim( explode( ',', $ip )[0] );
            if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}
