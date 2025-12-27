<?php 
function home_products_customizer( $wp_customize ) {

    $wp_customize->add_section( 'home_products_section', array(
        'title' => 'Home Products Section',
        'priority' => 30,
    ));

    $wp_customize->add_setting( 'home_products_title', array(
        'default' => 'Crafted with excellent material.',
    ));

    $wp_customize->add_control( 'home_products_title', array(
        'label' => 'Section Title',
        'section' => 'home_products_section',
        'type' => 'text',
    ));

    $wp_customize->add_setting( 'home_products_desc', array(
        'default' => 'Donec vitae odio quis nisl dapibus malesuada.',
    ));

    $wp_customize->add_control( 'home_products_desc', array(
        'label' => 'Section Description',
        'section' => 'home_products_section',
        'type' => 'textarea',
    ));
}
add_action( 'customize_register', 'home_products_customizer' );
