<?php
/**
 * Main index template — used as fallback when no more specific template exists.
 *
 * @package ProBusiness
 */

get_header();

// If this is the blog index (non-static front page)
if ( is_home() && ! is_front_page() ) :
?>

<div class="page-hero">
    <div class="container">
        <h1><?php esc_html_e( 'Latest Articles', 'probusiness' ); ?></h1>
        <div class="breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'probusiness' ); ?></a>
            <span>›</span>
            <span><?php esc_html_e( 'Blog', 'probusiness' ); ?></span>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="container">
        <div class="blog-grid">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <article <?php post_class( 'blog-card' ); ?> itemscope itemtype="https://schema.org/Article">
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="blog-thumb">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail( 'probusiness-card', [ 'itemprop' => 'image' ] ); ?>
                    </a>
                </div>
                <?php endif; ?>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span itemprop="datePublished" content="<?php the_date( 'c' ); ?>"><?php the_date(); ?></span>
                        <span>·</span>
                        <span itemprop="author"><?php the_author(); ?></span>
                    </div>
                    <h2 class="blog-title" itemprop="headline">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <p class="blog-excerpt" itemprop="description"><?php echo esc_html( get_the_excerpt() ); ?></p>
                    <a href="<?php the_permalink(); ?>" class="service-link"><?php esc_html_e( 'Read more', 'probusiness' ); ?> →</a>
                </div>
            </article>
            <?php endwhile; ?>
            </div><!-- /.blog-grid -->

            <div class="text-center mt-4">
                <?php the_posts_pagination( [
                    'prev_text' => '← ' . __( 'Older Posts', 'probusiness' ),
                    'next_text' => __( 'Newer Posts', 'probusiness' ) . ' →',
                ] ); ?>
            </div>

        <?php else : ?>
            <p><?php esc_html_e( 'No posts yet.', 'probusiness' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php else : ?>

    <?php
    // Fall back to front-page content
    get_template_part( 'front-page' );
    ?>

<?php endif; ?>

<?php get_footer(); ?>
