<?php
/**
 * Template Name: Services Page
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
            <?php echo esc_html( probusiness_get_option( 'services_section_desc', __( 'Professional solutions tailored to your business needs.', 'probusiness' ) ) ); ?>
        </p>
        <div class="breadcrumb" style="margin-top:20px;">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'probusiness' ); ?></a>
            <span>›</span>
            <span><?php the_title(); ?></span>
        </div>
    </div>
</div>

<!-- Category Filter -->
<?php
$categories = get_terms( [ 'taxonomy' => 'service_category', 'hide_empty' => true ] );
if ( $categories && ! is_wp_error( $categories ) ) :
?>
<div style="background:#fff;border-bottom:1px solid #e2e8f0;padding:20px 0;position:sticky;top:72px;z-index:100;">
    <div class="container" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
        <span style="font-weight:600;font-size:0.9rem;color:#6b7280;margin-right:8px;"><?php esc_html_e( 'Filter:', 'probusiness' ); ?></span>
        <a href="<?php echo esc_url( get_permalink() ); ?>"
           class="btn btn-secondary"
           style="padding:8px 18px;font-size:0.85rem;<?php echo ! isset( $_GET['category'] ) ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : ''; ?>">
            <?php esc_html_e( 'All', 'probusiness' ); ?>
        </a>
        <?php foreach ( $categories as $cat ) : ?>
        <a href="<?php echo esc_url( add_query_arg( 'category', $cat->slug ) ); ?>"
           class="btn btn-secondary"
           style="padding:8px 18px;font-size:0.85rem;<?php echo ( isset( $_GET['category'] ) && sanitize_key( $_GET['category'] ) === $cat->slug ) ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : ''; ?>">
            <?php echo esc_html( $cat->name ); ?>
            <span style="opacity:0.7;">(<?php echo esc_html( $cat->count ); ?>)</span>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<section style="padding:80px 0;background:#f8fafc;">
    <div class="container">
        <?php
        $args = [
            'post_type'      => 'services',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
        ];

        if ( isset( $_GET['category'] ) && sanitize_key( $_GET['category'] ) ) {
            $args['tax_query'] = [ [
                'taxonomy' => 'service_category',
                'field'    => 'slug',
                'terms'    => sanitize_key( $_GET['category'] ),
            ] ];
        }

        $query = new WP_Query( $args );
        ?>

        <div class="services-grid" itemscope itemtype="https://schema.org/ItemList">
            <?php if ( $query->have_posts() ) :
                $pos = 1;
                while ( $query->have_posts() ) :
                    $query->the_post();
                    $price = get_post_meta( get_the_ID(), '_service_price', true );
                    $icon  = get_post_meta( get_the_ID(), '_service_icon', true ) ?: '💼';
                    $feats = array_filter( (array) get_post_meta( get_the_ID(), '_service_features', true ) );
            ?>
            <article class="service-card" itemscope itemtype="https://schema.org/Offer" itemprop="itemListElement">
                <meta itemprop="position" content="<?php echo esc_attr( $pos++ ); ?>">
                <div class="service-icon" aria-hidden="true"><?php echo esc_html( $icon ); ?></div>
                <h2 class="service-title" style="font-size:1.2rem;" itemprop="name">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p class="service-desc" itemprop="description"><?php echo esc_html( get_the_excerpt() ); ?></p>
                <?php if ( ! empty( $feats ) ) : ?>
                <ul style="list-style:none;margin-bottom:20px;display:flex;flex-direction:column;gap:6px;">
                    <?php foreach ( array_slice( $feats, 0, 3 ) as $feat ) : ?>
                    <li style="display:flex;gap:8px;align-items:center;font-size:0.88rem;color:#6b7280;">
                        <span style="color:#2563eb;">✓</span> <?php echo esc_html( $feat ); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <?php if ( $price ) : ?>
                <div class="service-price">
                    <span class="price-amount"><?php echo esc_html( $price ); ?></span>
                </div>
                <?php endif; ?>
                <a href="<?php the_permalink(); ?>" class="service-link"><?php esc_html_e( 'Learn more', 'probusiness' ); ?> →</a>
            </article>
            <?php
                endwhile;
                wp_reset_postdata();
            else : ?>
            <p style="text-align:center;grid-column:1/-1;color:#6b7280;padding:40px 0;">
                <?php esc_html_e( 'No services found.', 'probusiness' ); ?>
            </p>
            <?php endif; ?>
        </div>

        <?php if ( $query->found_posts > 0 ) : ?>
        <div style="text-align:center;margin-top:56px;">
            <h3 style="margin-bottom:16px;"><?php esc_html_e( 'Ready to Get Started?', 'probusiness' ); ?></h3>
            <p style="color:#6b7280;margin-bottom:28px;max-width:480px;margin-left:auto;margin-right:auto;">
                <?php esc_html_e( 'Schedule a free consultation to discuss your project and discover the best solution for your business.', 'probusiness' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-primary btn-lg">
                <?php esc_html_e( 'Request Free Consultation', 'probusiness' ); ?>
            </a>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
