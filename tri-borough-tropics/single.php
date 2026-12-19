<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$slot = tbt_slot_for_post( get_post() );
	?>
	<article>
		<header class="wrap narrow page-top">
			<p class="k"><a href="<?php echo esc_url( tbt_guides_url() ); ?>">Grow guides</a></p>
			<h1 class="h"><?php the_title(); ?></h1>
			<p class="mini"><?php echo esc_html( tbt_guide_label( get_post() ) . ' · Updated ' . get_the_modified_date() ); ?></p>
		</header>
		<?php if ( $slot || has_post_thumbnail() ) : ?>
			<div class="wrap narrow"><?php tbt_guide_image( get_post(), $slot, 'lead-photo', '(max-width: 820px) 92vw, 760px' ); ?></div>
		<?php endif; ?>
		<div class="wrap narrow prose"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
get_template_part( 'template-parts/signup' );
get_footer();
