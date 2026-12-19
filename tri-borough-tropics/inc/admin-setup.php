<?php
/**
 * Appearance > Launch checklist: one button for the starter pages, then a live
 * list of everything that still needs the owner before the site goes public.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_theme_page( 'Launch checklist', 'Launch checklist', 'edit_theme_options', 'tbt-launch', 'tbt_launch_page' );
} );

add_action( 'admin_post_tbt_starter', function () {
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'publish_pages' ) ) {
		wp_die( 'You do not have permission to do this.' );
	}
	check_admin_referer( 'tbt_starter' );
	tbt_create_starter_content();
	wp_safe_redirect( admin_url( 'themes.php?page=tbt-launch&done=1' ) );
	exit;
} );

function tbt_customize_link( $control ) {
	return admin_url( 'customize.php?autofocus[control]=' . $control );
}

function tbt_launch_items() {
	$items = array( 'stop' => array(), 'license' => array(), 'todo' => array(), 'ok' => array() );

	foreach ( tbt_image_schema() as $slot => $image ) {
		if ( get_theme_mod( "tbt_img_$slot", 0 ) ) {
			continue; // Replaced by the owner.
		}
		$level             = 'empty' === $image[5] ? 'todo' : $image[5];
		$items[ $level ][] = array( $image[0], $image[4], tbt_customize_link( "tbt_img_$slot" ), 'Change picture' );
	}

	foreach ( tbt_text_schema() as $section ) {
		foreach ( $section[1] as $key => $field ) {
			if ( tbt_is_placeholder( tbt_text( $key ) ) ) {
				$items['todo'][] = array( $section[0] . ': ' . $field[0], 'Still shows: ' . str_replace( "\n", ', ', tbt_text( $key ) ), tbt_customize_link( "tbt_$key" ), 'Fill in' );
			}
		}
	}

	if ( ! tbt_text( 'form_action' ) ) {
		$items['todo'][] = array( 'Newsletter signup', 'Not connected, so visitors see “Signup opens soon”. Pick an email provider whose rules allow both cannabis education and affiliate links, then paste its form address.', tbt_customize_link( 'tbt_form_action' ), 'Connect' );
	}

	foreach ( (array) get_option( 'tbt_starter_ids', array() ) as $id ) {
		$post = get_post( $id );
		if ( $post && 'draft' === $post->post_status ) {
			$items['todo'][] = array( $post->post_title, tbt_is_placeholder( $post->post_content ) ? 'Draft with [placeholders] to fill in. Hidden from visitors.' : 'Draft, ready for you to check and publish. Hidden from visitors.', get_edit_post_link( $id, 'raw' ), 'Edit' );
		}
	}

	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( ! $privacy || 'publish' !== get_post_status( $privacy ) ) {
		$items['todo'][] = array( 'Privacy policy', 'Not published. The site sets an age-check cookie and will collect emails.', admin_url( 'options-privacy.php' ), 'Set up' );
	}
	return $items;
}

function tbt_launch_page() {
	$groups = array(
		'stop'    => array( 'Fix before launch', 'These clash with what the site says about itself.' ),
		'license' => array( 'Pictures that need a license or permission', 'None came with proof of a license. Get one, get permission, or swap the picture.' ),
		'todo'    => array( 'Still to fill in', '' ),
		'ok'      => array( 'Confirm these are your own photos', '' ),
	);
	$items = tbt_launch_items();
	echo '<div class="wrap"><h1>Launch checklist</h1>';
	if ( isset( $_GET['done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>Starter pages are ready. Drafts stay hidden until you publish them.</p></div>';
	}
	if ( ! get_option( 'tbt_starter_ids' ) ) {
		echo '<div class="card"><h2>Start here</h2><p>This adds four grow guides and an Our Story page as drafts, publishes the affiliate disclosure page, and sets up the homepage and the Guides page. It does not change or delete anything you already have.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tbt_starter">';
		wp_nonce_field( 'tbt_starter' );
		submit_button( 'Create starter pages' );
		echo '</form></div>';
	}
	foreach ( $groups as $key => $group ) {
		if ( ! $items[ $key ] ) {
			continue;
		}
		printf( '<h2>%s (%d)</h2>', esc_html( $group[0] ), count( $items[ $key ] ) );
		if ( $group[1] ) {
			echo '<p>' . esc_html( $group[1] ) . '</p>';
		}
		echo '<table class="widefat striped" style="max-width:980px"><tbody>';
		foreach ( $items[ $key ] as $item ) {
			printf( '<tr><td style="width:28%%"><strong>%s</strong></td><td>%s</td><td style="width:120px"><a class="button" href="%s">%s</a></td></tr>', esc_html( $item[0] ), esc_html( $item[1] ), esc_url( $item[2] ), esc_html( $item[3] ) );
		}
		echo '</tbody></table>';
	}
	echo '</div>';
}

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$items = tbt_launch_items();
	$open  = count( $items['stop'] ) + count( $items['license'] ) + count( $items['todo'] );
	if ( $open || ! get_option( 'tbt_starter_ids' ) ) {
		printf( '<div class="notice notice-warning"><p><strong>Tri Borough Tropics:</strong> %d things to finish before launch. <a href="%s">Open the checklist</a></p></div>', (int) $open, esc_url( admin_url( 'themes.php?page=tbt-launch' ) ) );
	}
} );
