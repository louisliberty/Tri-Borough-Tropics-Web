<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article>
		<header class="wrap narrow page-top"><h1 class="h"><?php the_title(); ?></h1></header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="wrap narrow"><?php the_post_thumbnail( 'large', array( 'class' => 'lead-photo' ) ); ?></div>
		<?php endif; ?>
		<div class="wrap narrow prose"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
get_footer();
