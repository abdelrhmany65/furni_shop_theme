<?php
/**
 * Contact Info Section Customizer
 *
 * @package Furni
 */

function furni_contact_customize_register( $wp_customize ) {

    $wp_customize->add_section( 'furni_contact_section', array(
        'title'    => __( 'Contact Info Section', 'furni' ),
        'priority' => 55,
    ) );

    // Address
    $wp_customize->add_setting( 'furni_contact_address', array(
        'default'   => __( '43 Raymouth Rd. Baltemoer, London 3910', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_contact_address', array(
        'label'   => __( 'Address', 'furni' ),
        'section' => 'furni_contact_section',
        'type'    => 'text',
    ) );

    // Address Icon
    $wp_customize->add_setting( 'furni_contact_address_icon', array(
        'default'   => 'fa-solid fa-location-dot', // Font Awesome icon
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_contact_address_icon', array(
        'label'   => __( 'Address Icon Class', 'furni' ),
        'section' => 'furni_contact_section',
        'type'    => 'text',
    ) );

    // Email
    $wp_customize->add_setting( 'furni_contact_email', array(
        'default'   => __( 'info@yourdomain.com', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_contact_email', array(
        'label'   => __( 'Email', 'furni' ),
        'section' => 'furni_contact_section',
        'type'    => 'email',
    ) );

    // Email Icon
    $wp_customize->add_setting( 'furni_contact_email_icon', array(
        'default'   => 'fa-solid fa-envelope',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_contact_email_icon', array(
        'label'   => __( 'Email Icon Class', 'furni' ),
        'section' => 'furni_contact_section',
        'type'    => 'text',
    ) );

    // Phone
    $wp_customize->add_setting( 'furni_contact_phone', array(
        'default'   => __( '+1 294 3925 3939', 'furni' ),
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_contact_phone', array(
        'label'   => __( 'Phone', 'furni' ),
        'section' => 'furni_contact_section',
        'type'    => 'text',
    ) );

    // Phone Icon
    $wp_customize->add_setting( 'furni_contact_phone_icon', array(
        'default'   => 'fa-solid fa-phone',
        'transport' => 'refresh',
    ) );
    $wp_customize->add_control( 'furni_contact_phone_icon', array(
        'label'   => __( 'Phone Icon Class', 'furni' ),
        'section' => 'furni_contact_section',
        'type'    => 'text',
    ) );
}
add_action( 'customize_register', 'furni_contact_customize_register' );
