jQuery(document).ready(function ($) {

  $('.ajax-add-to-cart').on('click', function (e) {
    e.preventDefault();

    let productID = $(this).data('product-id');

    $.ajax({
      type: 'POST',
      url: furniAjax.ajax_url,
      data: {
        action: 'furni_add_to_cart',
        product_id: productID,
        nonce: furniAjax.nonce
      },
      beforeSend() {
        $('body').append('<div class="ajax-message">Adding...</div>');
      },
      success(response) {

        $('.ajax-message').remove();

        if (response.success) {

          $('#cart-count').text(response.data.cart_count);

          $('body').append(
            '<div class="ajax-success">تمت إضافة المنتج للسلة</div>'
          );

          setTimeout(() => {
            $('.ajax-success').fadeOut(300, function () {
              $(this).remove();
            });
          }, 2000);

        }
      }
    });
  });

});
