<?php
/**
 * Template part: Popular Products (uses WooCommerce)
 * Path: template-parts/popular.php
 */

if ( ! class_exists( 'WooCommerce' ) ) {
    // WooCommerce غير مُثبت — يمكنك عرض رسالة أو الخروج
    return;
}

$args = array(
    'post_type'      => 'product',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
);


$query = new WP_Query( $args );
?>

<!-- Start Popular Product -->
<div class="popular-product">
    <div class="container">
        <div class="row">

            <?php if ( $query->have_posts() ) : ?>
                <?php while ( $query->have_posts() ) : $query->the_post(); global $product; ?>

                    <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                        <div class="product-item-sm d-flex">

                            <div class="thumbnail">
                                <?php
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail( 'medium', array( 'class' => 'img-fluid', 'alt' => get_the_title() ) );
                                } else {
                                    // صورة افتراضية لو مفيش صورة
                                    echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/product-placeholder.png' ) . '" class="img-fluid" alt="' . esc_attr( get_the_title() ) . '">';
                                }
                                ?>
                            </div>

                            <div class="pt-3">
                                <h3><?php the_title(); ?></h3>

                                <p>
                                    <?php echo wp_trim_words( get_the_excerpt() ? get_the_excerpt() : get_the_content(), 15 ); ?>
                                </p>

                                <p>
                                    <a href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'furni' ); ?></a>
                                </p>
                            </div>

                        </div>
                    </div>

                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="col-12">
                    <p><?php esc_html_e( 'No featured products found.', 'furni' ); ?></p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<!-- End Popular Product -->
