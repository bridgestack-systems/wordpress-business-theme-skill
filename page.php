<?php
/**
 * Default Page Template
 *
 * @package ProBusiness
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

<div class="page-hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <div class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'probusiness' ); ?>">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'probusiness' ); ?></a>
            <span aria-hidden="true">›</span>
            <span aria-current="page"><?php the_title(); ?></span>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="container">
        <div style="max-width:800px;margin:0 auto;">
            <div class="entry-content" itemprop="text">
                <?php
                the_content();
                wp_link_pages( [
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'probusiness' ),
                    'after'  => '</div>',
                ] );
                ?>
            </div>
        </div>
    </div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
