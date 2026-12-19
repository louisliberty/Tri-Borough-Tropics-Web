<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?><?php echo is_customize_preview() ? ' class="tbt-21"' : ''; ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
get_template_part( 'template-parts/age-gate' );
wp_body_open();
?>
<a class="skip" href="#main">Skip to content</a>
<div class="topbar">
	<div class="wrap">
		<span class="only-d">For adults 21+ · State compliant. Nothing for sale.</span>
		<span class="only-d">Save 15% at AC Infinity with code <strong>URBANGARDEN</strong></span>
		<span class="only-m">15% off AC Infinity with code <strong>URBANGARDEN</strong></span>
	</div>
</div>
<header class="site-header">
	<div class="wrap">
		<?php tbt_wordmark(); ?>
		<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Menu"><?php tbt_icon( 'menu', 20 ); ?></button>
		<nav id="site-nav" class="nav" aria-label="Main">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => 'tbt_fallback_menu' ) ); ?>
		</nav>
		<a href="<?php echo esc_url( home_url( '/#gear' ) ); ?>" class="btn btn-l header-cta">Get the discount codes</a>
	</div>
</header>
<main id="main" tabindex="-1">
