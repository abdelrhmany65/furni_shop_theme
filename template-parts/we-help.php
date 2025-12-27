<?php
/**
 * Template part for displaying We Help Section
 *
 * @package Furni
 */
?>

<div class="we-help-section">
    <div class="container">
        <div class="row justify-content-between">
            <!-- صور الشبكة -->
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="imgs-grid">
                    <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                        <div class="grid grid-<?php echo $i; ?>">
                            <img src="<?php echo esc_url( get_theme_mod( "furni_we_help_img{$i}", get_template_directory_uri() . "/assets/images/img-grid-{$i}.jpg" ) ); ?>" 
                                 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> Grid <?php echo $i; ?>" 
                                 class="img-fluid">
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- النصوص -->
            <div class="col-lg-5 ps-lg-5">
                <h2 class="section-title mb-4">
                    <?php echo esc_html( get_theme_mod( 'furni_we_help_title', 'We Help You Make Modern Interior Design' ) ); ?>
                </h2>

                <p>
                    <?php echo esc_html( get_theme_mod( 'furni_we_help_desc', 'Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada.' ) ); ?>
                </p>

                <!-- قائمة النقاط -->
                <ul class="list-unstyled custom-list my-4">
                    <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                        <li>
                            <?php echo esc_html( get_theme_mod( "furni_we_help_list{$i}", 'Default list item text' ) ); ?>
                        </li>
                    <?php endfor; ?>
                </ul>

                <!-- زر CTA -->
                <p>
                    <a href="<?php echo esc_url( get_theme_mod( 'furni_we_help_btn_link', '#' ) ); ?>" class="btn text-white">
                        <?php echo esc_html( get_theme_mod( 'furni_we_help_btn_text', 'Explore' ) ); ?>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
