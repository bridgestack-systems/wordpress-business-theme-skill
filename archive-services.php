<?php
/**
 * Services Archive Template
 *
 * @package ProBusiness
 */

get_header();
?>

<div class="page-hero">
    <div class="container">
        <h1><?php esc_html_e( 'Our Services', 'probusiness' ); ?></h1>
        <p style="color:rgba(255,255,255,0.7);font-size:1.1rem;max-width:540px;margin:12px auto 0;">
            <?php echo esc_html( probusiness_get_option( 'services_section_desc', __( 'Professional solutions tailored to your business needs.', 'probusiness' ) ) ); ?>
        </p>
        <div class="breadcrumb" style="margin-top:20px;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'probusiness' ); ?></a>
            <span>›</span>
            <span><?php esc_html_e( 'Services', 'probusiness' ); ?></span>
        </div>
    </div>
</div>

<section style="padding:80px 0;background:#f8fafc;">
    <div class="container">
        <div class="services-grid" itemscope itemtype="https://schema.org/ItemList">
            <?php if ( have_posts() ) :
                $position = 1;
                while ( have_posts() ) : the_post();
                    $price = get_post_meta( get_the_ID(), '_service_price', true );
                    $icon  = get_post_meta( get_the_ID(), '_service_icon', true ) ?: '💼';
            ?>
            <article class="service-card" itemscope itemtype="https://schema.org/Offer" itemprop="itemListElement">
                <meta itemprop="position" content="<?php echo esc_attr( $position++ ); ?>">
                <div class="service-icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></div>
                <h2 class="service-title" style="font-size:1.2rem;" itemprop="name">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p class="service-desc" itemprop="description"><?php echo esc_html( get_the_excerpt() ); ?></p>
                <?php if ( $price ) : ?>
                <div class="service-price">
                    <span class="price-amount"><?php echo esc_html( $price ); ?></span>
                </div>
                <?php endif; ?>
                <a href="<?php the_permalink(); ?>" class="service-link"><?php esc_html_e( 'Learn more', 'probusiness' ); ?> →</a>
            </article>
            <?php endwhile; else : ?>
            <p><?php esc_html_e( 'No services found.', 'probusiness' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
