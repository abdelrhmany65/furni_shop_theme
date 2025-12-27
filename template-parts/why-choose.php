<div class="why-choose-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <h2 class="section-title">
                    <?php echo esc_html( get_theme_mod( 'furni_why_choose_title', 'Why Choose Us' ) ); ?>
                </h2>
                <p><?php echo esc_html( get_theme_mod( 'furni_why_choose_desc' ) ); ?></p>

                <div class="row my-5">
                    <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="<?php echo esc_url( get_theme_mod( "furni_feature{$i}_icon" ) ); ?>" alt="Feature <?php echo $i; ?>" class="img-fluid">
                                </div>
                                <h3><?php echo esc_html( get_theme_mod( "furni_feature{$i}_title" ) ); ?></h3>
                                <p><?php echo esc_html( get_theme_mod( "furni_feature{$i}_desc" ) ); ?></p>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="img-wrap">
                    <img src="<?php echo esc_url( get_theme_mod( 'furni_why_choose_image' ) ); ?>" alt="Why Choose Us" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>
