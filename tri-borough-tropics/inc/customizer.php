<?php
defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( $wp ) {
	$wp->add_panel( 'tbt', array( 'title' => 'Tri Borough Tropics', 'priority' => 20, 'description' => 'Names, gear, pictures and the newsletter form. Affiliate links and codes are fixed in the theme so they cannot be changed by accident.' ) );

	foreach ( tbt_text_schema() as $id => $section ) {
		$wp->add_section( "tbt_$id", array( 'title' => $section[0], 'panel' => 'tbt' ) );
		foreach ( $section[1] as $key => $field ) {
			$clean = array( 'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field', 'url' => 'esc_url_raw' );
			$wp->add_setting( "tbt_$key", array( 'default' => $field[1], 'sanitize_callback' => $clean[ $field[2] ] ) );
			$wp->add_control( "tbt_$key", array( 'label' => $field[0], 'section' => "tbt_$id", 'type' => $field[2] ) );
		}
	}

	$wp->add_section( 'tbt_images', array( 'title' => 'Pictures & partner logos', 'panel' => 'tbt' ) );
	foreach ( tbt_image_schema() as $slot => $image ) {
		$wp->add_setting( "tbt_img_$slot", array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp->add_control( new WP_Customize_Media_Control( $wp, "tbt_img_$slot", array(
			'label'       => $image[0],
			'description' => $image[4],
			'section'     => 'tbt_images',
			'mime_type'   => 'image',
		) ) );
	}
} );
