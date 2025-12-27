<?php
/**
 * Why Choose Us Section Customizer
 *
 * @package Furni
 */

function furni_why_choose_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'furni_why_choose_section', array(
        'title'    => __( 'Why Choose Us Section', 'furni' ),
        'priority' => 35,
    ) );

    // العنوان الرئيسي
    $wp_customize->add_setting( 'furni_why_choose_title', array(
        'default'   => __( 'Why Choose Us', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_why_choose_title', array(
        'label'   => __( 'Section Title', 'furni' ),
        'section' => 'furni_why_choose_section',
        'type'    => 'text',
    ) );

    // الوصف الرئيسي
    $wp_customize->add_setting( 'furni_why_choose_desc', array(
        'default'   => __( 'Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit.', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_why_choose_desc', array(
        'label'   => __( 'Section Description', 'furni' ),
        'section' => 'furni_why_choose_section',
        'type'    => 'textarea',
    ) );

    // صورة جانبية
    $wp_customize->add_setting( 'furni_why_choose_image', array(
        'default'   => get_template_directory_uri() . '/assets/images/why-choose-us-img.jpg',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'furni_why_choose_image', array(
        'label'    => __( 'Side Image', 'furni' ),
        'section'  => 'furni_why_choose_section',
        'settings' => 'furni_why_choose_image',
    ) ) );

    // المميزات (مثال: 4 Features)
    for ( $i = 1; $i <= 4; $i++ ) {
        $wp_customize->add_setting( "furni_feature{$i}_icon", array(
            'default'   => get_template_directory_uri() . "/assets/images/feature{$i}.svg",
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "furni_feature{$i}_icon", array(
            'label'    => __( "Feature {$i} Icon", 'furni' ),
            'section'  => 'furni_why_choose_section',
            'settings' => "furni_feature{$i}_icon",
        ) ) );

        $wp_customize->add_setting( "furni_feature{$i}_title", array(
            'default'   => __( "Feature {$i} Title", 'furni' ),
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( "furni_feature{$i}_title", array(
            'label'   => __( "Feature {$i} Title", 'furni' ),
            'section' => 'furni_why_choose_section',
            'type'    => 'text',
        ) );

        $wp_customize->add_setting( "furni_feature{$i}_desc", array(
            'default'   => __( 'Feature description here...', 'furni' ),
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( "furni_feature{$i}_desc", array(
            'label'   => __( "Feature {$i} Description", 'furni' ),
            'section' => 'furni_why_choose_section',
            'type'    => 'textarea',
        ) );
    }
}
add_action( 'customize_register', 'furni_why_choose_customize_register' );
