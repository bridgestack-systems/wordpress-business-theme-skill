<?php
/**
 * 404 Page Template
 *
 * @package ProBusiness
 */

get_header();
?>

<section style="min-height:80vh;display:flex;align-items:center;justify-content:center;text-align:center;background:linear-gradient(135deg,#1e293b,#0f172a);color:#fff;padding:120px 0 80px;">
    <div class="container">
        <div style="font-size:7rem;font-weight:900;color:rgba(37,99,235,0.5);line-height:1;margin-bottom:8px;">404</div>
        <h1 style="color:#fff;margin-bottom:16px;"><?php esc_html_e( 'Page Not Found', 'probusiness' ); ?></h1>
        <p style="color:rgba(255,255,255,0.65);font-size:1.15rem;max-width:480px;margin:0 auto 36px;">
            <?php esc_html_e( "Sorry, the page you're looking for doesn't exist or has been moved.", 'probusiness' ); ?>
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-white"><?php esc_html_e( '← Go Home', 'probusiness' ); ?></a>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary" style="border-color:rgba(255,255,255,0.3);color:rgba(255,255,255,0.8);"><?php esc_html_e( 'Contact Us', 'probusiness' ); ?></a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
