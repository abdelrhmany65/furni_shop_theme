<?php
/**
 * Template part for displaying Hero Section
 *
 * @package furni
 */
?>

<!-- Start Hero Section -->
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>
                        <?php
                        // العنوان الديناميكي: اسم الصفحة الحالية ما عدا الهوم
                        echo esc_html( function_exists( 'furni_get_hero_title' )
                            ? furni_get_hero_title()
                            : get_theme_mod( 'furni_hero_title', 'Modern Interior Design Studio' )
                        );
                        ?>
                    </h1>

                    <p class="mb-4">
                        <?php echo esc_html( get_theme_mod( 'furni_hero_desc', 'Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit.' ) ); ?>
                    </p>

                    <p>
                        <a href="<?php echo esc_url( get_theme_mod( 'furni_hero_btn1_link', '#' ) ); ?>" class="btn btn-secondary me-2">
                            <?php echo esc_html( get_theme_mod( 'furni_hero_btn1_text', 'Shop Now' ) ); ?>
                        </a>
                        <a href="<?php echo esc_url( get_theme_mod( 'furni_hero_btn2_link', '#' ) ); ?>" class="btn btn-white-outline text-white">
                            <?php echo esc_html( get_theme_mod( 'furni_hero_btn2_text', 'Explore' ) ); ?>
                        </a>
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="hero-img-wrap">
                    <img src="<?php echo esc_url( get_theme_mod( 'furni_hero_image', get_template_directory_uri() . '/assets/images/couch.png' ) ); ?>" class="img-fluid" alt="Hero Image">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Hero Section -->
