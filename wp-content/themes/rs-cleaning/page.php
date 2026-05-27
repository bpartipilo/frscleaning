<?php
/**
 * Default Page Template
 *
 * @package RS_Cleaning
 */

get_header(); ?>

<main class="site-main">
    <section class="page-banner">
        <div class="page-banner__overlay"></div>
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span>/</span>
                <span><?php the_title(); ?></span>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container-narrow">
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="page-content">
                    <?php the_content(); ?>
                </article>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
