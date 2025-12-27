<?php
defined( 'ABSPATH' ) || exit;
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo '<p>' . esc_html__( 'You must be logged in to checkout.', 'woocommerce' ) . '</p>';
    return;
}

?>

<div class="untree_co-section">
  <div class="container">

    <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
      <div class="row">

        <!-- Billing Column -->
        <div class="col-md-6 mb-5 mb-md-0">
          <h2 class="h3 mb-3 text-black"><?php esc_html_e( 'Billing Details', 'woocommerce' ); ?></h2>
          <div class="p-3 p-lg-5 border bg-white">
            <?php
            foreach ( $checkout->get_checkout_fields( 'billing' ) as $key => $field ) {
                woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
            }
            ?>
          </div>
        </div>

        <div class="col-md-6">
          <h2 class="h3 mb-3 text-black"><?php esc_html_e( 'Your Order', 'woocommerce' ); ?></h2>
          <div class="p-3 p-lg-5 border bg-white">
            <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
            <table class="table site-block-order-table mb-5">
              <thead>
                <tr>
                  <th><?php esc_html_e( 'Product', 'woocommerce' ); ?></th>
                  <th><?php esc_html_e( 'Total', 'woocommerce' ); ?></th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                    $_product   = $cart_item['data'];
                    $product_name = $_product->get_name();
                    $quantity   = $cart_item['quantity'];
                    $total      = WC()->cart->get_product_subtotal( $_product, $quantity );
                    echo '<tr>';
                    echo '<td>' . esc_html( $product_name ) . ' <strong class="mx-2">x</strong> ' . esc_html( $quantity ) . '</td>';
                    echo '<td>' . wp_kses_post( $total ) . '</td>';
                    echo '</tr>';
                }
                ?>
                <tr>
                  <td class="text-black font-weight-bold"><strong><?php esc_html_e( 'Cart Subtotal', 'woocommerce' ); ?></strong></td>
                  <td class="text-black"><?php echo WC()->cart->get_cart_subtotal(); ?></td>
                </tr>
                <tr>
                  <td class="text-black font-weight-bold"><strong><?php esc_html_e( 'Order Total', 'woocommerce' ); ?></strong></td>
                  <td class="text-black font-weight-bold"><?php echo WC()->cart->get_total(); ?></td>
                </tr>
              </tbody>
            </table>

            <!-- Payment Methods Collapse -->
            <?php if ( WC()->cart->needs_payment() ) : ?>
              <div class="woocommerce-checkout-payment">
                <?php
                foreach ( WC()->payment_gateways()->get_available_payment_gateways() as $gateway ) :
                  ?>
                  <div class="border p-3 mb-3">
                    <h3 class="h6 mb-0">
                      <a class="d-block" data-bs-toggle="collapse" href="#collapse-<?php echo esc_attr( $gateway->id ); ?>" role="button" aria-expanded="false" aria-controls="collapse-<?php echo esc_attr( $gateway->id ); ?>">
                        <?php echo esc_html( $gateway->get_title() ); ?>
                      </a>
                    </h3>
                    <div class="collapse" id="collapse-<?php echo esc_attr( $gateway->id ); ?>">
                      <div class="py-2">
                        <?php echo wp_kses_post( $gateway->get_description() ); ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="form-group">
              <button type="submit" class="btn btn-black btn-lg py-3 btn-block" id="place_order"><?php esc_html_e( 'Place Order', 'woocommerce' ); ?></button>
              <?php do_action( 'woocommerce_review_order_after_submit' ); ?>
            </div>

          </div>
        </div>

      </div>
    </form>

  </div>
</div>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
