<?php
/*
Template Name: Contact Page
*/
get_header();
get_template_part('template-parts/hero');
?>

<div class="untree_co-section">
  <div class="container">
    <div class="block">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-8 pb-4">

          <?php if ( isset($_GET['status']) ): ?>
            <?php if ($_GET['status'] === 'success'): ?>
              <div class="alert alert-success">تم إرسال رسالتك بنجاح</div>
            <?php else: ?>
              <div class="alert alert-danger">حدث خطأ، حاول مرة أخرى</div>
            <?php endif; ?>
          <?php endif; ?>

          <!-- بيانات التواصل (نفس الكلاسات) -->
           <?php get_template_part('template-parts/contact'); ?>
           
          <!-- الفورم -->
          <form method="post">
            <?php wp_nonce_field('contact_form_action','contact_nonce'); ?>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label class="text-black">First name</label>
                  <input type="text" name="fname" class="form-control" required>
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label class="text-black">Last name</label>
                  <input type="text" name="lname" class="form-control" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="text-black">Email address</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group mb-5">
              <label class="text-black">Message</label>
              <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" name="contact_submit" class="btn btn-primary-hover-outline">
              Send Message
            </button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>
