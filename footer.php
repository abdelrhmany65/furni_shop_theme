<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Furni
 */

?>

<footer class="footer-section">
    <div class="container relative">

        <div class="sofa-img">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sofa.png" alt="Image" class="img-fluid">
        </div>

        <div class="row g-5 mb-5">
            <div class="col-lg-4">
                <div class="mb-4 footer-logo-wrap">
                    <a href="#" class="footer-logo">
                        <?php echo esc_html( get_theme_mod( 'furni_footer_logo', 'Furni.' ) ); ?>
                    </a>
                </div>
                <p class="mb-4">
                    <?php echo esc_html( get_theme_mod( 'furni_footer_desc', 'Default footer description...' ) ); ?>
                </p>

                <ul class="list-unstyled custom-social">
                    <li><a href="<?php echo esc_url( get_theme_mod( 'furni_footer_facebook_link', '#' ) ); ?>"><span class="fa fa-brands fa-facebook-f"></span></a></li>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'furni_footer_twitter_link', '#' ) ); ?>"><span class="fa fa-brands fa-twitter"></span></a></li>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'furni_footer_instagram_link', '#' ) ); ?>"><span class="fa fa-brands fa-instagram"></span></a></li>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'furni_footer_linkedin_link', '#' ) ); ?>"><span class="fa fa-brands fa-linkedin"></span></a></li>
                </ul>
            </div>

            <div class="col-lg-8">
                <div class="row links-wrap">
                    <?php for ( $col = 1; $col <= 4; $col++ ) : ?>
                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( get_theme_mod( "furni_footer_col{$col}_link{$i}_url", '#' ) ); ?>">
                                            <?php echo esc_html( get_theme_mod( "furni_footer_col{$col}_link{$i}_text", "Link {$i}" ) ); ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

    </div>
</footer>


<?php wp_footer(); ?>

</body>
</html>
