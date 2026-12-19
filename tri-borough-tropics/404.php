<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap narrow page-top missing">
	<p class="k">Page not found</p>
	<h1 class="h">Nothing growing here.</h1>
	<p class="sub">The page may have moved. Try the guides or head home.</p>
	<div class="buttons"><a class="btn btn-l" href="<?php echo esc_url( home_url( '/#guides' ) ); ?>">See the grow guides</a><a class="btn btn-o" href="<?php echo esc_url( home_url( '/' ) ); ?>">Go home</a></div>
</section>
<?php
get_footer();
