<?php
/**
 * Blog Section Customizer
 *
 * @package Furni
 */

function furni_blog_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'furni_blog_section', array(
        'title'    => __( 'Blog Section', 'furni' ),
        'priority' => 45,
    ) );

    // العنوان
    $wp_customize->add_setting( 'furni_blog_title', array(
        'default'   => __( 'Recent Blog', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_blog_title', array(
        'label'   => __( 'Section Title', 'furni' ),
        'section' => 'furni_blog_section',
        'type'    => 'text',
    ) );

    // رابط زر "View All Posts"
    $wp_customize->add_setting( 'furni_blog_view_all_link', array(
        'default'   => home_url( '/blog' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_blog_view_all_link', array(
        'label'   => __( 'View All Posts Link', 'furni' ),
        'section' => 'furni_blog_section',
        'type'    => 'url',
    ) );
    
    // عدد الأعمدة
    $wp_customize->add_setting( 'furni_blog_columns', array(
        'default'           => 3,
        'transport'         => 'refresh',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'furni_blog_columns', array(
        'label'   => __( 'Blog Columns', 'furni' ),
        'section' => 'furni_blog_section',
        'type'    => 'select',
        'choices' => array(
            2 => __( '2 Columns', 'furni' ),
            3 => __( '3 Columns', 'furni' ),
            4 => __( '4 Columns', 'furni' ),
        ),
    ) );

}
add_action( 'customize_register', 'furni_blog_customize_register' );
