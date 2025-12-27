<?php
defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/hero' ); 

?>

<div class="untree_co-section before-footer-section">
  <div class="container">

    <form class="row mb-5" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
      <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>

      <div class="col-md-12">
        <div class="site-blocks-table">

          <table class="table">
            <thead>
              <tr>
                <th class="product-thumbnail">Image</th>
                <th class="product-name">Product</th>
                <th class="product-price">Price</th>
                <th class="product-quantity">Quantity</th>
                <th class="product-total">Total</th>
                <th class="product-remove">Remove</th>
              </tr>
            </thead>

            <tbody>
                
              <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                $_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                
                if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 ) :
              ?>

              <tr>
                <td class="product-thumbnail">
                  <?php echo $_product->get_image( 'thumbnail', ['class' => 'img-fluid'] ); ?>
                </td>

                <td class="product-name">
                  <h2 class="h5 text-black">
                    <?php echo esc_html( $_product->get_name() ); ?>
                  </h2>
                </td>

                <td class="product-price">
                  <?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); ?>
                </td>

                <td class="product-quantity">
                  <div class="input-group mb-3 d-flex align-items-center quantity-container" style="max-width:120px;">
                    <?php
                    // إصلاح التحذير: تعريف المتغير محلياً وتمريره للدالة
                    $product = $_product; 

                    if ( $_product->is_sold_individually() ) {
                        $product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
                    } else {
                        $product_quantity = woocommerce_quantity_input(
                            array(
                                'input_name'   => "cart[{$cart_item_key}][qty]",
                                'input_value'  => $cart_item['quantity'],
                                'max_value'    => $_product->get_max_purchase_quantity(),
                                'min_value'    => '0',
                                'product_name' => $_product->get_name(),
                            ),
                            $_product,
                            false
                        );
                    }
                    echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item );
                    ?>
                  </div>
                </td>

                <td class="product-total">
                  <?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); ?>
                </td>

                <td class="product-remove">
                  <a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>"
                     class="btn btn-black btn-sm">
                    X
                  </a>
                </td>
              </tr>

              <?php endif; endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>

      <div class="row mb-5">
        <div class="col-md-6 mb-3 mb-md-0">
          <button type="submit" name="update_cart" class="btn btn-black btn-sm btn-block">
            Update Cart
          </button>
        </div>
        <div class="col-md-6 con-sho">
          <a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>" class="btn btn-outline-black btn-sm btn-block">
            Continue Shopping
          </a>
        </div>
      </div>
      
      <?php do_action( 'woocommerce_cart_contents' ); ?>
       </form>

<?php if ( wc_coupons_enabled() ) : ?>
<div class="row mb-5 justify-content-between align-items-center">
  
  <!-- الكوبون -->
  <div class="col-md-6">
    <label class="text-black h4">Coupon</label>
    <div class="row">
      <div class="col-md-8 mb-3 mb-md-0">
        <input type="text" name="coupon_code" class="form-control p-3" placeholder="Coupon Code">
      </div>
      <div class="col-md-4">
        <button type="submit" name="apply_coupon" class="btn btn-black w-100">Apply</button>
      </div>
    </div>
  </div>

  <!-- Cart Totals -->
  <div class="col-md-6">
    <div class="cart-totals-box p-4 border rounded shadow-sm h-100">
      <h3 class="text-black h4 text-uppercase border-bottom pb-2 mb-4">Cart Totals</h3>

      <div class="row mb-3">
        <div class="col-6"><span>Subtotal</span></div>
        <div class="col-6 text-end"><strong><?php wc_cart_totals_subtotal_html(); ?></strong></div>
      </div>

      <div class="row mb-4">
        <div class="col-6"><span>Total</span></div>
        <div class="col-6 text-end"><strong><?php wc_cart_totals_order_total_html(); ?></strong></div>
      </div>

      <div class="row">
        <div class="Proceed col-12">
          <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-black btn-lg w-100">
            Proceed To Checkout
          </a>
        </div>
      </div>
    </div>
  </div>

</div>
<?php endif; ?>



  </div>
</div>

<?php get_footer(); ?>