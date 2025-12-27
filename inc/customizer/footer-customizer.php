<?php
/**
 * Footer Section Customizer
 *
 * @package Furni
 */

function furni_footer_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'furni_footer_section', array(
        'title'    => __( 'Footer Section', 'furni' ),
        'priority' => 50,
    ) );

    // شعار الفوتر
    $wp_customize->add_setting( 'furni_footer_logo', array(
        'default'   => 'Furni.',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_footer_logo', array(
        'label'   => __( 'Footer Logo Text', 'furni' ),
        'section' => 'furni_footer_section',
        'type'    => 'text',
    ) );

    // وصف الفوتر
    $wp_customize->add_setting( 'furni_footer_desc', array(
        'default'   => 'Donec facilisis quam ut purus rutrum lobortis. Donec vitae odio quis nisl dapibus malesuada.',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_footer_desc', array(
        'label'   => __( 'Footer Description', 'furni' ),
        'section' => 'furni_footer_section',
        'type'    => 'textarea',
    ) );

    // روابط السوشيال
    $socials = ['facebook','twitter','instagram','linkedin'];
    foreach ( $socials as $social ) {
        $wp_customize->add_setting( "furni_footer_{$social}_link", array(
            'default'   => '#',
            'transport' => 'refresh',
        ) );
        $wp_customize->add_control( "furni_footer_{$social}_link", array(
            'label'   => ucfirst($social) . ' URL',
            'section' => 'furni_footer_section',
            'type'    => 'url',
        ) );
    }

    // الأعمدة (4 أعمدة × 4 روابط)
    for ( $col = 1; $col <= 4; $col++ ) {
        for ( $i = 1; $i <= 4; $i++ ) {
            $wp_customize->add_setting( "furni_footer_col{$col}_link{$i}_text", array(
                'default'   => "Link {$i}",
                'transport' => 'refresh',
            ) );
            $wp_customize->add_control( "furni_footer_col{$col}_link{$i}_text", array(
                'label'   => __( "Column {$col} - Link {$i} Text", 'furni' ),
                'section' => 'furni_footer_section',
                'type'    => 'text',
            ) );

            $wp_customize->add_setting( "furni_footer_col{$col}_link{$i}_url", array(
                'default'   => '#',
                'transport' => 'refresh',
            ) );
            $wp_customize->add_control( "furni_footer_col{$col}_link{$i}_url", array(
                'label'   => __( "Column {$col} - Link {$i} URL", 'furni' ),
                'section' => 'furni_footer_section',
                'type'    => 'url',
            ) );
        }
    }
}
add_action( 'customize_register', 'furni_footer_customize_register' );
