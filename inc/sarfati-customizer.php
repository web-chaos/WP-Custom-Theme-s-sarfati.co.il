<?php

add_action( 'customize_register', 'sarfati_theme_customize' );
function sarfati_theme_customize( $wp_customize ){

    $wp_customize->add_panel( 
        'sarfati_theme_settings',
            array(
                'priority' => 10, 
                'capability' => '',
                'title' => __('Sarfati Settings', 'sarfati'),
                'description' => '',
        ) 
    );

    // contact Settings
    $wp_customize->add_section(
        'sarfati_contact_settings', // id секции
        array(
            'title'     => __('Contacts Settings', 'sarfati'),
            'priority'  => 20,
            'panel' => 'sarfati_theme_settings', 
        )
    );

	$wp_customize->add_setting(
        'sarfati_contact_preamble',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_preamble',
        array(
            'label' => __( 'Preamble in footer', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'textarea',
        )
    );

    //email
    $wp_customize->add_setting(
        'sarfati_contact_phone',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_phone',
        array(
            'label' => __( 'Telephone', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    //email
    $wp_customize->add_setting(
        'sarfati_contact_email',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_email',
        array(
            'label' => __( 'Email', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    //phone
    $wp_customize->add_setting(
        'sarfati_contact_address',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_address',
        array(
            'label' => __( 'Address', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    //phone
    $wp_customize->add_setting(
        'sarfati_contact_zipcode',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_zipcode',
        array(
            'label' => __( 'Zip code', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    //facebook
    $wp_customize->add_setting(
        'sarfati_contact_facebook',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_facebook',
        array(
            'label' => __( 'Facebook', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    //in
    $wp_customize->add_setting(
        'sarfati_contact_in',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_in',
        array(
            'label' => __( 'LinkedIn', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'sarfati_contact_copyright',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
            'sanitize_callback' => 'esc_attr',
        )
    );

    $wp_customize->add_control(
        'sarfati_contact_copyright',
        array(
            'label' => __( 'Сopyright', 'sarfati' ),
            'description' => '',
            'section' => 'sarfati_contact_settings',
            'type' => 'text',
        )
    );

    $wp_customize->add_section(
        'sarfati_contact_panel', // id секции
        array(
            'title'     => __('Menu settings', 'baran'),
            'priority'  => 20,
            'panel' => 'sarfati_theme_settings', 
        )
    );

    $wp_customize->add_setting(
        'sarfati_menu_default_image',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
        )
    );
    
    $wp_customize->add_control( 
        new WP_Customize_Image_Control( $wp_customize, 'sarfati_menu_default_image', array(
        'label'             => __( 'Default menu image' ),
        'section'           => 'sarfati_contact_panel',
        // 'settings'          => 'sarfati_theme_settings',    
    )));


    $wp_customize->add_section(
        'sarfati_header_settings', // id секции
        array(
            'title'     => __('Header single project settings', 'baran'),
            'priority'  => 20,
            'panel' => 'sarfati_theme_settings', 
        )
    );

    $wp_customize->add_setting(
        'sarfati_noscroll_image',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
        )
    );
    
    $wp_customize->add_control( 
        new WP_Customize_Image_Control( $wp_customize, 'sarfati_noscroll_image', array(
        'label'             => __( 'Header logo' ),
        'section'           => 'sarfati_header_settings',
        // 'settings'          => 'sarfati_theme_settings',    
    )));

    $wp_customize->add_setting(
        'sarfati_scroll_image',
        array(
            'default'      => '', 
            'transport'         => 'refresh',
        )
    );
    
    $wp_customize->add_control( 
        new WP_Customize_Image_Control( $wp_customize, 'sarfati_scroll_image', array(
        'label'             => __( 'Header scroll logo' ),
        'section'           => 'sarfati_header_settings',
        // 'settings'          => 'sarfati_theme_settings',    
    )));
}