<?php
/**
 * Hero Section Customizer
 *
 * @package Furni
 */

function furni_hero_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'furni_hero_section', array(
        'title'    => __( 'Hero Section', 'furni' ),
        'priority' => 30,
    ) );

    // العنوان
    $wp_customize->add_setting( 'furni_hero_title', array(
        'default'   => __( 'Modern Interior Design Studio', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_hero_title', array(
        'label'   => __( 'Hero Title', 'furni' ),
        'section' => 'furni_hero_section',
        'type'    => 'text',
    ) );

    // الوصف
    $wp_customize->add_setting( 'furni_hero_desc', array(
        'default'   => __( 'Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit.', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_hero_desc', array(
        'label'   => __( 'Hero Description', 'furni' ),
        'section' => 'furni_hero_section',
        'type'    => 'textarea',
    ) );

    // زر 1
    $wp_customize->add_setting( 'furni_hero_btn1_text', array(
        'default'   => __( 'Shop Now', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_hero_btn1_text', array(
        'label'   => __( 'Button 1 Text', 'furni' ),
        'section' => 'furni_hero_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'furni_hero_btn1_link', array(
        'default'   => '#',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_hero_btn1_link', array(
        'label'   => __( 'Button 1 Link', 'furni' ),
        'section' => 'furni_hero_section',
        'type'    => 'url',
    ) );

    // زر 2
    $wp_customize->add_setting( 'furni_hero_btn2_text', array(
        'default'   => __( 'Explore', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_hero_btn2_text', array(
        'label'   => __( 'Button 2 Text', 'furni' ),
        'section' => 'furni_hero_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'furni_hero_btn2_link', array(
        'default'   => '#',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_hero_btn2_link', array(
        'label'   => __( 'Button 2 Link', 'furni' ),
        'section' => 'furni_hero_section',
        'type'    => 'url',
    ) );

    // صورة
    $wp_customize->add_setting( 'furni_hero_image', array(
        'default'   => get_template_directory_uri() . '/assets/images/couch.png',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'furni_hero_image', array(
        'label'    => __( 'Hero Image', 'furni' ),
        'section'  => 'furni_hero_section',
        'settings' => 'furni_hero_image',
    ) ) );
}
add_action( 'customize_register', 'furni_hero_customize_register' );
