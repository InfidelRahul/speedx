<?php
/**
 * SpeedX Theme Index (Fallback Template)
 *
 * This is the fallback template for all requests.
 *
 * @package SpeedX
 * @since 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php if ( have_posts() ) : ?>
        <div class="posts-loop">
            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>

                    <footer class="entry-footer">
                        <span class="posted-on"><?php echo get_the_date(); ?></span>
                        <span class="byline"><?php the_author_posts_link(); ?></span>
                    </footer>
                </article>
            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <p><?php esc_html_e( 'No posts found.', 'speedx' ); ?></p>
    <?php endif; ?>
</main>

<?php
get_footer();
