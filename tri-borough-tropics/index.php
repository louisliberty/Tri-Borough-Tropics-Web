<?php
/** Guides list, archives and search. */
defined( 'ABSPATH' ) || exit;
get_header();
$heading = is_search() ? 'Search results' : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : 'Learn the living-soil way.' );
?>
<section class="wrap page-top">
	<p class="k">Grow guides</p>
	<h1 class="h"><?php echo esc_html( $heading ); ?></h1>
</section>
<section class="wrap list-section">
	<?php if ( have_posts() ) : ?>
		<div class="guides guides-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<a class="card guide" href="<?php the_permalink(); ?>">
					<?php tbt_guide_image( get_post(), tbt_slot_for_post( get_post() ), 'guide-photo', '(max-width: 760px) 90vw, 400px' ); ?>
					<div class="guide-body">
						<span class="mini lime"><?php echo esc_html( tbt_guide_label( get_post() ) ); ?></span>
						<h2 class="h"><?php the_title(); ?></h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => 'Newer', 'next_text' => 'Older' ) ); ?>
	<?php else : ?>
		<p class="sub">Our first guides are on the way.</p>
	<?php endif; ?>
</section>
<?php
get_footer();
