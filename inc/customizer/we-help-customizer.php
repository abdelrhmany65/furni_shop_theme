<?php
/**
 * We Help Section Customizer
 *
 * @package Furni
 */

function furni_we_help_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'furni_we_help_section', array(
        'title'    => __( 'We Help Section', 'furni' ),
        'priority' => 40,
    ) );

    // العنوان
    $wp_customize->add_setting( 'furni_we_help_title', array(
        'default'   => __( 'We Help You Make Modern Interior Design', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_we_help_title', array(
        'label'   => __( 'Section Title', 'furni' ),
        'section' => 'furni_we_help_section',
        'type'    => 'text',
    ) );

    // الوصف
    $wp_customize->add_setting( 'furni_we_help_desc', array(
        'default'   => __( 'Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada.', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_we_help_desc', array(
        'label'   => __( 'Section Description', 'furni' ),
        'section' => 'furni_we_help_section',
        'type'    => 'textarea',
    ) );

    // الصور (3 صور افتراضية)
    for ( $i = 1; $i <= 3; $i++ ) {
        $wp_customize->add_setting( "furni_we_help_img{$i}", array(
            'default'   => get_template_directory_uri() . "/assets/images/img-grid-{$i}.jpg",
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "furni_we_help_img{$i}", array(
            'label'    => __( "Grid Image {$i}", 'furni' ),
            'section'  => 'furni_we_help_section',
            'settings' => "furni_we_help_img{$i}",
        ) ) );
    }

    // قائمة النقاط (4 عناصر افتراضية)
    for ( $i = 1; $i <= 4; $i++ ) {
        $wp_customize->add_setting( "furni_we_help_list{$i}", array(
            'default'   => __( "Default list item {$i}", 'furni' ),
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( "furni_we_help_list{$i}", array(
            'label'   => __( "List Item {$i}", 'furni' ),
            'section' => 'furni_we_help_section',
            'type'    => 'text',
        ) );
    }

    // زر CTA
    $wp_customize->add_setting( 'furni_we_help_btn_text', array(
        'default'   => __( 'Explore', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_we_help_btn_text', array(
        'label'   => __( 'Button Text', 'furni' ),
        'section' => 'furni_we_help_section',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'furni_we_help_btn_link', array(
        'default'   => '#',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_we_help_btn_link', array(
        'label'   => __( 'Button Link', 'furni' ),
        'section' => 'furni_we_help_section',
        'type'    => 'url',
    ) );
}
add_action( 'customize_register', 'furni_we_help_customize_register' );
