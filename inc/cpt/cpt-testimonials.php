<?php
if ( ! defined('ABSPATH') ) exit;

function theme_register_testimonials_cpt() {

    register_post_type('testimonial', [
        'labels' => [
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
        ],
        'public'      => true,
        'menu_icon'   => 'dashicons-format-quote',
        'supports'    => ['title', 'editor', 'thumbnail'],
        'show_in_rest'=> true,
    ]);

}
add_action('init', 'theme_register_testimonials_cpt');
