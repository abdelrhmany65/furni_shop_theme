<?php
defined( 'ABSPATH' ) || exit;

get_header();
get_template_part('template-parts/hero');
?>

<div class="untree_co-section product-section before-footer-section">
  <div class="container">
    <div class="row">

      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); global $product; ?>

          <!-- Start Column -->
          <div class="col-12 col-md-4 col-lg-3 mb-5">
            <a class="product-item" href="<?php the_permalink(); ?>">

              <!-- صورة المنتج -->
              <?php
              if ( has_post_thumbnail() ) {
                the_post_thumbnail( 'medium', [
                  'class' => 'img-fluid product-thumbnail'
                ]);
              } else {
                echo '<img src="' . esc_url( wc_placeholder_img_src() ) . '" class="img-fluid product-thumbnail">';
              }
              ?>

              <!-- اسم المنتج -->
              <h3 class="product-title">
                <?php the_title(); ?>
              </h3>

              <!-- السعر -->
              <strong class="product-price">
                <?php echo $product->get_price_html(); ?>
              </strong>

              <!-- أيقونة الإضافة -->
                <span class="icon-cross ajax-add-to-cart"
                    data-product-id="<?php echo get_the_ID(); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cross.svg" class="img-fluid">
                </span>


            </a>
          </div>
          <!-- End Column -->

        <?php endwhile; ?>

      <?php else : ?>
        <p>لا توجد منتجات</p>
      <?php endif; ?>

    </div>

    <!-- Pagination -->
    <div class="mt-5">
      <?php woocommerce_pagination(); ?>
    </div>

  </div>
</div>

<?php get_footer(); ?>
