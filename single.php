<?php
/**
 * The template for displaying all single posts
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

                <?php
                while ( have_posts() ) :
                    the_post();
                ?>

                <article <?php post_class('single-post'); ?>>

                    <!-- صورة البوست -->
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail mb-4">
                            <?php the_post_thumbnail( 'large', ['class' => 'img-fluid rounded w-100'] ); ?>
                        </div>
                    <?php endif; ?>

                    <!-- العنوان -->
                    <h1 class="mb-3"><?php the_title(); ?></h1>

                    <!-- المحتوى -->
                    <div class="post-content mb-4">
                        <?php the_content(); ?>
                    </div>

                    <!-- بيانات الناشر -->
                    <div class="post-meta mb-4">
                        <span class="author">
                            <?php esc_html_e( 'Published by', 'furni' ); ?> 
                            <?php the_author_posts_link(); ?>
                        </span>
                        <span class="date ms-3">
                            <?php echo get_the_date(); ?>
                        </span>
                    </div>

                    <!-- التنقل بين البوستات -->
                    <div class="post-navigation mb-4">
                        <?php
							the_post_navigation(
								array(
									'prev_text' => '<span class="nav-icon fs-1">&laquo;</span>',
									'next_text' => '<span class="nav-icon fs-1">&raquo;</span>',
								)
							);
                        ?>
                    </div>

                    <!-- التعليقات -->
                    <div class="comments-area mt-5">
                        <?php
                        if ( comments_open() || get_comments_number() ) :
                            comments_template();
                        endif;
                        ?>
                    </div>

                </article>

                <?php endwhile; ?>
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
