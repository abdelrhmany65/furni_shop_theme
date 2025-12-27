<?php
if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

$args = array(
    'post_type'      => 'product',
    'posts_per_page' => 3, // عدد المنتجات
    'post_status'    => 'publish',
);

$query = new WP_Query( $args );
?>

<!-- Start Product Section -->
<div class="product-section">
    <div class="container">
        <div class="row">

            <!-- Start Column 1 -->
            <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                <h2 class="mb-4 section-title">
                    <?php echo esc_html( get_theme_mod( 'home_products_title', 'Crafted with excellent material.' ) ); ?>
                </h2>

                <p class="mb-4">
                    <?php echo esc_html( get_theme_mod( 'home_products_desc', 'Donec vitae odio quis nisl dapibus malesuada.' ) ); ?>
                </p>

                <p>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn text-white">
                        Explore
                    </a>
                </p>
            </div>
            <!-- End Column 1 -->

            <?php if ( $query->have_posts() ) : ?>
                <?php while ( $query->have_posts() ) : $query->the_post(); global $product; ?>

                    <!-- Start Product Column -->
                    <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                        <a class="product-item" href="<?php the_permalink(); ?>">

                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium', array(
                                    'class' => 'img-fluid product-thumbnail'
                                ) ); ?>
                            <?php endif; ?>

                            <h3 class="product-title"><?php the_title(); ?></h3>

                            <strong class="product-price">
                                <?php echo wp_kses_post( $product->get_price_html() ); ?>
                            </strong>

                            <!-- أيقونة الإضافة -->
                                <span class="icon-cross ajax-add-to-cart"
                                    data-product-id="<?php echo get_the_ID(); ?>">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cross.svg" class="img-fluid">
                                </span>


                        </a>
                    </div>
                    <!-- End Product Column -->

                <?php endwhile; wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
    </div>
</div>
<!-- End Product Section -->
