<?php
defined( 'ABSPATH' ) || exit;

function tbt_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . $path;
}

/** Saved text, or its default. */
function tbt_text( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( tbt_text_schema() as $section ) {
			foreach ( $section[1] as $k => $field ) {
				$defaults[ $k ] = $field[1];
			}
		}
	}
	$value = get_theme_mod( 'tbt_' . $key, '' );
	return '' !== trim( (string) $value ) ? $value : $defaults[ $key ];
}

/** True while a value still holds a [placeholder]. */
function tbt_is_placeholder( $value ) {
	return (bool) preg_match( '/\[[^\]]+\]/u', $value );
}

/** Print a picture slot: the uploaded picture, the bundled one, or an empty labelled slot. */
function tbt_image( $slot, $class = '', $sizes = '100vw', $eager = false ) {
	$schema = tbt_image_schema();
	list( $label, $file, $alt, $focus ) = $schema[ $slot ];
	$style = $focus ? 'object-position:' . $focus : '';
	$attr  = array(
		'class'    => $class,
		'sizes'    => $sizes,
		'loading'  => $eager ? 'eager' : 'lazy',
		'decoding' => 'async',
	);
	if ( $eager ) {
		$attr['fetchpriority'] = 'high';
	}
	$id = (int) get_theme_mod( 'tbt_img_' . $slot, 0 );
	if ( $id && wp_attachment_is_image( $id ) ) {
		if ( '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
			$attr['alt'] = $label;
		}
		echo wp_get_attachment_image( $id, 'large', false, $attr );
		return;
	}
	// No picture yet, or a picture left out of this copy of the theme: show a labelled slot.
	if ( ! $file || ! file_exists( get_template_directory() . "/assets/img/photos/$file.jpg" ) ) {
		// Portrait and logo slots name what goes in them; a missing photo gets the swirl pattern.
		$empty = 'empty' === $schema[ $slot ][5];
		printf( '<div class="slot %s"><span>%s</span></div>', esc_attr( $class . ( $empty ? '' : ' slot-photo' ) ), esc_html( $empty ? ( 'portrait' === $slot ? 'Grower' : $label ) : 'Photo to come' ) );
		return;
	}
	$size  = (array) getimagesize( get_template_directory() . "/assets/img/photos/$file.jpg" );
	$small = (array) getimagesize( get_template_directory() . "/assets/img/photos/$file-sm.jpg" );
	printf(
		'<img class="%s" src="%s" srcset="%s %dw, %s %dw" sizes="%s" width="%d" height="%d" alt="%s" style="%s" loading="%s" decoding="async"%s>',
		esc_attr( $class ),
		esc_url( tbt_asset( "img/photos/$file.jpg" ) ),
		esc_url( tbt_asset( "img/photos/$file-sm.jpg" ) ),
		(int) $small[0],
		esc_url( tbt_asset( "img/photos/$file.jpg" ) ),
		(int) $size[0],
		esc_attr( $sizes ),
		(int) $size[0],
		(int) $size[1],
		esc_attr( $alt ),
		esc_attr( $style ),
		esc_attr( $attr['loading'] ),
		$eager ? ' fetchpriority="high"' : ''
	);
}

function tbt_icon( $name, $size = 24 ) {
	$paths = array(
		'soil'  => '<path d="M3 17h18M5 21h14"/><path d="M12 17V9"/><path d="M12 11c-3 0-5-2-5-5 3 0 5 2 5 5zM12 9c0-3 2-5 5-5 0 3-2 5-5 5z"/>',
		'jar'   => '<rect x="6" y="3" width="12" height="4" rx="1"/><path d="M6 7h12v12a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2z"/><path d="M9 12h6"/>',
		'city'  => '<path d="M3 21V10h5v11M8 21V5h6v16M14 21v-8h7v8M2 21h20"/>',
		'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'copy'  => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/>',
		'insta' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
		'menu'  => '<path d="M4 7h16M4 12h16M4 17h16"/>',
	);
	printf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		(int) $size,
		$paths[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup above.
	);
}

/** Horizontal wordmark from the approved header. */
function tbt_wordmark() {
	?>
	<a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Tri Borough Tropics NYC, home"><span class="wm-main"><span class="wm-tri">TRI</span><span class="wm-borough">Borough</span></span><span class="wm-sub">TROPICS<br><span>NYC</span></span></a>
	<?php
}

/** Stacked badge lettering. */
function tbt_badge() {
	echo '<span class="badge-type"><span class="b-tri">TRI</span><span class="b-borough">Borough</span><span class="b-tropics">TROPICS</span></span>';
}

/** A starter page or guide by key: the post, or null. Visitors only get published ones. */
function tbt_starter_post( $key ) {
	$ids = (array) get_option( 'tbt_starter_ids', array() );
	$post = empty( $ids[ $key ] ) ? null : get_post( $ids[ $key ] );
	if ( ! $post || 'trash' === $post->post_status ) {
		return null;
	}
	if ( 'publish' === $post->post_status || current_user_can( 'edit_post', $post->ID ) ) {
		return $post;
	}
	return null;
}

function tbt_post_url( $post ) {
	return 'publish' === $post->post_status ? get_permalink( $post ) : get_preview_post_link( $post );
}

function tbt_read_minutes( $post ) {
	return max( 1, (int) round( str_word_count( wp_strip_all_tags( $post->post_content ) ) / 220 ) );
}

function tbt_guide_label( $post ) {
	if ( ! $post ) {
		return 'Guide · Coming soon';
	}
	if ( 'publish' !== $post->post_status ) {
		return 'Guide · Draft';
	}
	return sprintf( 'Guide · %d min read', tbt_read_minutes( $post ) );
}

/** The four guide cards on the homepage: starter guides first, then the newest posts. */
function tbt_home_guides() {
	$cards = array();
	$used  = array();
	$ids   = (array) get_option( 'tbt_starter_ids', array() );
	foreach ( tbt_guide_defaults() as $key => $guide ) {
		$post = tbt_starter_post( $key );
		if ( ! $post && ! empty( $ids[ $key ] ) && ( ! get_post( $ids[ $key ] ) || 'trash' === get_post_status( $ids[ $key ] ) ) ) {
			continue; // The owner deleted this guide.
		}
		$cards[] = array( 'post' => $post, 'title' => $post ? get_the_title( $post ) : $guide['title'], 'text' => $post && $post->post_excerpt ? $post->post_excerpt : $guide['text'], 'slot' => $guide['slot'] );
		if ( $post ) {
			$used[] = $post->ID;
		}
	}
	if ( count( $cards ) < 4 ) {
		foreach ( get_posts( array( 'numberposts' => 4 - count( $cards ), 'post__not_in' => $used ) ) as $post ) {
			$cards[] = array( 'post' => $post, 'title' => get_the_title( $post ), 'text' => get_the_excerpt( $post ), 'slot' => 'soil_mix' );
		}
	}
	return $cards;
}

/** Picture for a guide: its own featured image, or the approved design's photo. */
function tbt_guide_image( $post, $slot, $class, $sizes ) {
	if ( $post && has_post_thumbnail( $post ) ) {
		echo get_the_post_thumbnail( $post, 'large', array( 'class' => $class, 'sizes' => $sizes ) );
	} elseif ( $slot ) {
		tbt_image( $slot, $class, $sizes );
	}
}

/** Which approved photo belongs to a starter guide. */
function tbt_slot_for_post( $post ) {
	$key    = array_search( $post->ID, array_map( 'intval', (array) get_option( 'tbt_starter_ids', array() ) ), true );
	$guides = tbt_guide_defaults();
	return $key && isset( $guides[ $key ] ) ? $guides[ $key ]['slot'] : '';
}

function tbt_guides_url() {
	$page = (int) get_option( 'page_for_posts' );
	return $page ? get_permalink( $page ) : home_url( '/#guides' );
}

/** Menu used until one is assigned in Appearance > Menus. */
function tbt_fallback_menu() {
	$home  = home_url( '/' );
	$items = array( '#grow' => 'Our grow', '#guides' => 'Grow guides', '#gear' => 'Gear & deals', '#journal' => 'Journal', '#contact' => 'Contact' );
	echo '<ul class="menu">';
	foreach ( $items as $hash => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $home . $hash ), esc_html( $label ) );
	}
	echo '</ul>';
}

function tbt_email_html() {
	$email = tbt_text( 'contact_email' );
	if ( is_email( $email ) ) {
		printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( antispambot( $email ) ) );
	} else {
		echo '<span class="todo">' . esc_html( $email ) . '</span>';
	}
}
