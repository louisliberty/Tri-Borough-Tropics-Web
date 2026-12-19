<?php
/**
 * Tri Borough Tropics theme.
 *
 * @package tri-borough-tropics
 */

defined( 'ABSPATH' ) || exit;

define( 'TBT_VERSION', '1.0.0' );

require get_template_directory() . '/inc/options.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/starter-content.php';
require get_template_directory() . '/inc/admin-setup.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'editor-color-palette', array(
		array( 'name' => 'Tropic Lime', 'slug' => 'lime', 'color' => '#B8F23A' ),
		array( 'name' => 'Borough Purple', 'slug' => 'purple', 'color' => '#A45CE6' ),
		array( 'name' => 'Deep Violet', 'slug' => 'violet', 'color' => '#6E2FB0' ),
		array( 'name' => 'Five A.M.', 'slug' => 'night', 'color' => '#0E0B14' ),
		array( 'name' => 'Bone', 'slug' => 'bone', 'color' => '#F4F1EA' ),
	) );
	register_nav_menus( array( 'primary' => 'Main menu' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'tbt-site', $uri . '/assets/css/site.css', array(), TBT_VERSION );
	wp_enqueue_script( 'tbt-site', $uri . '/assets/js/site.js', array(), TBT_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

/**
 * 21+ age gate, part 1 of 2 (the dialog itself is template-parts/age-gate.php).
 *
 * The page is hidden by default and only shown once the visitor has said yes, so:
 *  - it works behind page caches and CDNs, which serve everyone the same HTML;
 *  - if scripts are blocked or fail, the site stays closed instead of opening.
 */
add_action( 'wp_head', function () {
	if ( is_customize_preview() ) {
		return; // The owner is editing; the gate would cover the preview.
	}
	?>
<style id="tbt-gate-css">html:not(.tbt-21) body{overflow:hidden}html:not(.tbt-21) body>*:not(#tbt-gate){display:none!important}html.tbt-21 #tbt-gate{display:none!important}</style>
<script id="tbt-gate-check">try{if(/(?:^|;\s*)tbt_21=1(?:;|$)/.test(document.cookie))document.documentElement.classList.add('tbt-21')}catch(e){}</script>
	<?php
}, 0 );

/** Feeds would show content without the age check, so they are off. */
add_action( 'template_redirect', function () {
	if ( is_feed() ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
} );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );

/** No comments: they would need moderating for sales talk. */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/** Bridge mark as the favicon until a Site Icon is set in the Customizer. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		printf( "<link rel=\"icon\" type=\"image/svg+xml\" href=\"%s\">\n", esc_url( tbt_asset( 'img/bridge-mark.svg' ) ) );
	}
	echo "<meta name=\"theme-color\" content=\"#0E0B14\">\n<meta name=\"rating\" content=\"adult\">\n";
} );

add_filter( 'excerpt_length', function () { return 22; } );
add_filter( 'excerpt_more', function () { return '…'; } );
