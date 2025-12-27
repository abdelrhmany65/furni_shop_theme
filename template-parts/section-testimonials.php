<?php
$args = [
    'post_type'      => 'testimonial',
    'posts_per_page' => -1,
];

$query = new WP_Query($args);

if ( ! $query->have_posts() ) return;
?>

<!-- Start Testimonial Slider -->
<div class="testimonial-section">
    <div class="container">

        <div class="row">
            <div class="col-lg-7 mx-auto text-center">
                <h2 class="section-title">Testimonials</h2>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="testimonial-slider-wrap text-center">

                    <div id="testimonial-nav">
                        <span class="prev" data-controls="prev">
                            <span class="fa fa-chevron-left"></span>
                        </span>
                        <span class="next" data-controls="next">
                            <span class="fa fa-chevron-right"></span>
                        </span>
                    </div>

                    <div class="testimonial-slider">

                        <?php while ( $query->have_posts() ) : $query->the_post(); ?>

                        <div class="item">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 mx-auto">

                                    <div class="testimonial-block text-center">

                                        <blockquote class="mb-5">
                                            <p>&ldquo;<?php the_content(); ?>&rdquo;</p>
                                        </blockquote>

                                        <div class="author-info">
                                            <div class="author-pic">
                                                <?php the_post_thumbnail('thumbnail', [
                                                    'class' => 'img-fluid',
                                                    'alt'   => get_the_title()
                                                ]); ?>
                                            </div>

                                            <h3 class="font-weight-bold">
                                                <?php the_title(); ?>
                                            </h3>

                                            <span class="position d-block mb-3">
                                                <?php echo esc_html(
                                                    get_post_meta(get_the_ID(), 'position', true)
                                                ); ?>
                                            </span>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- END item -->

                        <?php endwhile; wp_reset_postdata(); ?>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<!-- End Testimonial Slider -->
