<?php
/**
 * The template for displaying archive pages
 *
 * @package Furni
 */

get_header();
?>

<div class="container my-5">
    <div class="row">
        <!-- المحتوى الرئيسي -->
        <div class="col-lg-8">
            <main id="primary" class="site-main">

                <?php if ( have_posts() ) : ?>

                    <header class="page-header mb-4">
                        <?php
                        the_archive_title( '<h1 class="page-title mb-3">', '</h1>' );
                        the_archive_description( '<div class="archive-description text-muted mb-4">', '</div>' );
                        ?>
                    </header>

                    <div class="row">
                        <?php while ( have_posts() ) : the_post(); ?>
                            <div class="col-12 mb-4">
                                <article <?php post_class('card shadow-sm h-100'); ?>>
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <a href="<?php the_permalink(); ?>" class="card-img-top">
                                            <?php the_post_thumbnail( 'large', ['class' => 'img-fluid rounded-top w-100'] ); ?>
                                        </a>
                                    <?php endif; ?>

                                    <div class="card-body">
                                        <h2 class="card-title h4">
                                            <a href="<?php the_permalink(); ?>" class="text-decoration-none">
                                                <?php the_title(); ?>
                                            </a>
                                        </h2>

                                        <div class="card-text mb-3">
                                            <?php the_excerpt(); ?>
                                        </div>

                                        <div class="post-meta small text-muted">
                                            <span class="me-2">
                                                <?php esc_html_e( 'By', 'furni' ); ?> <?php the_author_posts_link(); ?>
                                            </span>
                                            <span>
                                                <?php echo get_the_date(); ?>
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        <?php
                        the_posts_pagination( array(
                            'mid_size'  => 2,
                            'prev_text' => __( '« Prev', 'furni' ),
                            'next_text' => __( 'Next »', 'furni' ),
                        ) );
                        ?>
                    </div>

                <?php else : ?>
                    <div class="alert alert-info">
                        <?php esc_html_e( 'No posts found.', 'furni' ); ?>
                    </div>
                <?php endif; ?>

            </main>
        </div>

        <!-- الـ Sidebar -->
        <div class="col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php
get_footer();
