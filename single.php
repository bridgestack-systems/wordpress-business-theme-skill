<?php
/**
 * Single Post Template
 *
 * @package ProBusiness
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

<div class="page-hero">
    <div class="container">
        <div style="max-width:720px;margin:0 auto;text-align:center;">
            <div class="blog-meta" style="justify-content:center;margin-bottom:16px;display:flex;gap:16px;color:rgba(255,255,255,0.65);font-size:0.9rem;">
                <span><?php the_time( get_option( 'date_format' ) ); ?></span>
                <span>·</span>
                <span><?php the_author(); ?></span>
                <?php if ( has_category() ) : ?>
                <span>·</span>
                <span><?php the_category( ', ' ); ?></span>
                <?php endif; ?>
            </div>
            <h1 style="font-size:clamp(1.75rem,4vw,2.75rem);"><?php the_title(); ?></h1>
        </div>
    </div>
</div>

<div class="page-content">
    <div class="container">
        <div style="max-width:760px;margin:0 auto;">

            <?php if ( has_post_thumbnail() ) : ?>
            <div style="margin-bottom:40px;border-radius:16px;overflow:hidden;">
                <?php the_post_thumbnail( 'probusiness-card', [ 'style' => 'width:100%;height:auto;' ] ); ?>
            </div>
            <?php endif; ?>

            <article <?php post_class(); ?> itemscope itemtype="https://schema.org/Article">
                <div class="entry-content" itemprop="articleBody" style="font-size:1.05rem;line-height:1.85;">
                    <?php the_content(); ?>
                    <?php wp_link_pages(); ?>
                </div>

                <?php if ( has_tag() ) : ?>
                <footer class="entry-footer" style="margin-top:40px;padding-top:24px;border-top:1px solid #e2e8f0;">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <strong style="font-size:0.9rem;"><?php esc_html_e( 'Tags:', 'probusiness' ); ?></strong>
                        <?php the_tags( '', ' ', '' ); ?>
                    </div>
                </footer>
                <?php endif; ?>
            </article>

            <!-- Author Box -->
            <div style="background:#f8fafc;border-radius:16px;padding:28px;margin-top:40px;display:flex;gap:20px;align-items:flex-start;">
                <div style="width:64px;height:64px;border-radius:50%;overflow:hidden;flex-shrink:0;background:#e2e8f0;">
                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', get_the_author(), [ 'style' => 'width:64px;height:64px;' ] ); ?>
                </div>
                <div>
                    <h4 style="margin-bottom:8px;"><?php esc_html_e( 'Written by', 'probusiness' ); ?> <?php the_author(); ?></h4>
                    <p style="margin-bottom:0;color:#6b7280;font-size:0.95rem;"><?php the_author_meta( 'description' ); ?></p>
                </div>
            </div>

            <!-- Post Navigation -->
            <nav class="post-navigation" style="margin-top:40px;display:grid;grid-template-columns:1fr 1fr;gap:20px;" aria-label="<?php esc_attr_e( 'Post navigation', 'probusiness' ); ?>">
                <?php
                $prev = get_previous_post();
                $next = get_next_post();
                if ( $prev ) :
                ?>
                <div style="background:#f8fafc;padding:20px;border-radius:12px;">
                    <div style="font-size:0.8rem;color:#6b7280;margin-bottom:6px;">← <?php esc_html_e( 'Previous', 'probusiness' ); ?></div>
                    <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" style="font-weight:600;font-size:0.95rem;color:#1e293b;"><?php echo esc_html( get_the_title( $prev ) ); ?></a>
                </div>
                <?php endif; if ( $next ) : ?>
                <div style="background:#f8fafc;padding:20px;border-radius:12px;text-align:right;">
                    <div style="font-size:0.8rem;color:#6b7280;margin-bottom:6px;"><?php esc_html_e( 'Next', 'probusiness' ); ?> →</div>
                    <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" style="font-weight:600;font-size:0.95rem;color:#1e293b;"><?php echo esc_html( get_the_title( $next ) ); ?></a>
                </div>
                <?php endif; ?>
            </nav>

            <!-- Comments -->
            <?php if ( comments_open() || get_comments_number() ) : ?>
            <div style="margin-top:48px;">
                <?php comments_template(); ?>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
