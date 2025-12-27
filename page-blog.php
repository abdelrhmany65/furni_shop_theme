<?php
/*
Template Name: Custom Blog Page
*/

get_header();

get_template_part( 'template-parts/hero' ); 

$blog_title    = get_theme_mod( 'furni_blog_title', 'Recent Blog' );
$view_all_link = get_permalink(); // نفس الصفحة الحالية

// إعداد الاستعلام مع الترقيم
$paged = max( 1, get_query_var( 'paged' ) );
$query = new WP_Query( array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => get_option( 'posts_per_page' ), // من إعدادات القراءة
    'paged'               => $paged,
    'ignore_sticky_posts' => true,
) );
?>

<div class="blog-section">
    <div class="container">

        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title"><?php echo esc_html( $blog_title ); ?></h2>
            </div>
            <div class="col-md-6 text-start text-md-end">
                <a href="<?php echo esc_url( $view_all_link ); ?>" class="more">
                    <?php esc_html_e( 'View All Posts', 'furni' ); ?>
                </a>
            </div>
        </div>

        <div class="row">
            <?php if ( $query->have_posts() ) : ?>
                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0 my-5">
                        <div class="post-entry">
                            <a href="<?php the_permalink(); ?>" class="post-thumbnail">
                                <?php
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail( 'medium', array( 'class' => 'img-fluid', 'alt' => get_the_title() ) );
                                } else {
                                    echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/post-placeholder.jpg' ) . '" class="img-fluid" alt="' . esc_attr( get_the_title() ) . '">';
                                }
                                ?>
                            </a>
                            <div class="post-content-entry">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="meta">
                                    <span>by <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                                        <?php the_author(); ?>
                                    </a></span>
                                    <span>on <a href="<?php the_permalink(); ?>">
                                        <?php echo get_the_date(); ?>
                                    </a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <!-- Fallback لو مفيش بوستات -->
                <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                    <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                        <div class="post-entry">
                            <a href="#" class="post-thumbnail">
                                <img src="<?php echo esc_url( get_template_directory_uri() . "/assets/images/post-{$i}.jpg" ); ?>" alt="Image" class="img-fluid ">
                            </a>
                            <div class="post-content-entry">
                                <h3><a href="#">Sample Blog Title <?php echo $i; ?></a></h3>
                                <div class="meta">
                                    <span>by <a href="#">Author Name</a></span>
                                    <span>on <a href="#">Jan 1, 2024</a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            <?php endif; wp_reset_postdata(); ?>
        </div>

        <!-- Pagination بنفس الستايل العام -->
        <?php if ( $query->max_num_pages > 1 ) : ?>
            <div class="row mt-4">
                <div class="col-12">
                    <nav class="d-flex justify-content-center" aria-label="Blog pagination">
                        <?php
                        echo paginate_links( array(
                            'total'   => $query->max_num_pages,
                            'current' => $paged,
                            'mid_size'=> 2,
                            'prev_text' => '&laquo;',
                            'next_text' => '&raquo;',
                            'type'    => 'list', // يطّلع <ul><li> مناسب للستايل
                        ) );
                        ?>
                    </nav>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
