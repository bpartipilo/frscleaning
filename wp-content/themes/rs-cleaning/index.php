<?php
/**
 * Main template file (fallback)
 *
 * @package RS_Cleaning
 */

get_header(); ?>

<main class="site-main">
    <section class="page-banner">
        <div class="container">
            <h1><?php echo is_home() ? 'Latest News' : 'FRS Cleaning'; ?></h1>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="posts-grid">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="post-card__image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'medium_large' ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="post-card__content">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="post-card__meta">
                                    <span><i class="far fa-calendar-alt"></i> <?php echo get_the_date(); ?></span>
                                </div>
                                <?php the_excerpt(); ?>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline">Read More</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div class="pagination">
                    <?php the_posts_pagination( array(
                        'mid_size'  => 2,
                        'prev_text' => '<i class="fas fa-chevron-left"></i>',
                        'next_text' => '<i class="fas fa-chevron-right"></i>',
                    ) ); ?>
                </div>
            <?php else : ?>
                <div class="text-center">
                    <h2>No posts found</h2>
                    <p>There are no posts to display at this time.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
