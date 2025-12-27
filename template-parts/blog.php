<?php
$blog_title = get_theme_mod( 'furni_blog_title', 'Recent Blog' );
$view_all_link = get_theme_mod( 'furni_blog_view_all_link', home_url( '/blog' ) );

$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
);
$query = new WP_Query( $args );
?>

<div class="blog-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-6">
                <h2 class="section-title"><?php echo esc_html( $blog_title ); ?></h2>
            </div>
            <div class="col-md-6 text-start text-md-end">
                <a href="<?php echo esc_url( $view_all_link ); ?>" class="more"><?php esc_html_e( 'View All Posts', 'furni' ); ?></a>
            </div>
        </div>

        <div class="row">
            <?php if ( $query->have_posts() ) : ?>
                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                        <div class="post-entry">
                            <a href="<?php the_permalink(); ?>" class="post-thumbnail">
                                <?php 
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail( 'medium', ['class' => 'img-fluid'] );
                                } else {
                                    echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/post-placeholder.jpg' ) . '" class="img-fluid" alt="Placeholder">';
                                }
                                ?>
                            </a>
                            <div class="post-content-entry">
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="meta">
                                    <span>by <a href="#"><?php the_author(); ?></a></span>
                                    <span>on <a href="#"><?php echo get_the_date(); ?></a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <!-- fallback افتراضي -->
                <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                    <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                        <div class="post-entry">
                            <a href="#" class="post-thumbnail">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/post-<?php echo $i; ?>.jpg" alt="Image" class="img-fluid">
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
            <?php endif; ?>
        </div>
    </div>
</div>
