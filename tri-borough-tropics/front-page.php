<?php
/** Homepage, from the approved “Homepage · desktop” and “Homepage · phone” boards. */
defined( 'ABSPATH' ) || exit;
get_header();
$story  = tbt_starter_post( 'story' );
$cure   = tbt_starter_post( 'guide_cure' );
$insta  = tbt_text( 'instagram_url' );
$grower = tbt_text( 'grower_name' );
$disclosure = tbt_starter_post( 'disclosure' );
?>
<section class="hero">
	<div class="wrap">
		<div class="hero-copy">
			<p class="k"><span class="only-d">Organic living soil · Grown in NYC</span><span class="only-m">Organic living soil · NYC</span></p>
			<h1 class="h">Tropical flavor.<br><span class="lime">City grown.</span></h1>
			<p class="lede"><span class="only-d">Tri Borough Tropics is a small-batch, living-soil grow in New York City. We share what works: the soil, the gear and the slow cure, so you can grow better at home.</span><span class="only-m">A small-batch living-soil grow in NYC, sharing the soil, gear and slow cure that work.</span></p>
		</div>
		<div class="hero-art">
			<?php tbt_image( 'hero', 'hero-photo', '(max-width: 760px) 86vw, 500px', true ); ?>
			<div class="badge"><div class="badge-pill" role="img" aria-label="Tri Borough Tropics logo"><?php tbt_badge(); ?></div></div>
		</div>
		<div class="hero-actions">
			<div class="buttons"><a href="#guides" class="btn btn-l">Start with our grow guides</a><a href="#gear" class="btn btn-o">Shop our gear picks</a></div>
			<p class="hero-insta only-d-flex"><span class="lime"><?php tbt_icon( 'insta', 22 ); ?></span><a href="<?php echo esc_url( $insta ); ?>" target="_blank" rel="noopener"><?php echo esc_html( tbt_text( 'instagram_at' ) ); ?></a></p>
		</div>
	</div>
</section>

<div class="strip"><div class="wrap"><span>ORGANIC LIVING SOIL</span><i aria-hidden="true">✦</i><span>SMALL BATCH</span><i aria-hidden="true">✦</i><span>SLOW CURED</span><i aria-hidden="true">✦</i><span>REGENERATIVE &amp; REUSED</span><i aria-hidden="true">✦</i><span>GROWN IN NYC</span></div></div>

<section id="grow" class="wrap section">
	<div class="grow-intro">
		<?php tbt_image( 'growroom', 'grow-photo', '(max-width: 760px) 90vw, 560px' ); ?>
		<div class="grow-copy">
			<p class="k">Our grow</p>
			<h2 class="h h2">Soil first. Everything else follows.</h2>
			<p class="sub only-d-block"><?php echo esc_html( sprintf( '%s started Tri Borough Tropics %s with one tent and a bag of living soil. Today it’s a dialed-in city grow, and the same methods work in your apartment.', $grower, tbt_text( 'years_ago' ) ) ); ?></p>
			<div class="grower only-d-flex">
				<?php tbt_image( 'portrait', 'portrait', '72px' ); ?>
				<div><strong><?php echo esc_html( $grower ); ?></strong><p><?php echo esc_html( tbt_text( 'grower_role' ) ); ?></p></div>
			</div>
			<?php if ( $story ) : ?>
				<a href="<?php echo esc_url( tbt_post_url( $story ) ); ?>" class="btn btn-o story-link">Read our story <?php tbt_icon( 'arrow', 18 ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<div class="features">
		<?php
		$features = array(
			array( 'soil', 'soil', 'Living soil', 'Living soil', 'Organic, regenerative beds that get richer every run. We reuse our soil instead of tossing it.', 'Regenerative beds we reuse every run.' ),
			array( 'cure', 'jar', 'Slow dry, slow cure', 'Slow cure', 'Everything is cured slowly, then stored in TerpLoc bags from Grove Bags.', 'Cured and stored in TerpLoc bags.' ),
			array( 'bud', 'city', 'Grown in New York City', 'Grown in NYC', 'A small-batch grow in Queens. Proof you can grow world-class in a city apartment.', 'Small batch, city grown.' ),
		);
		foreach ( $features as $f ) :
			?>
			<div class="card feature">
				<?php tbt_image( $f[0], 'feature-photo', '(max-width: 760px) 1px, 400px' ); ?>
				<div class="feature-body">
					<span class="ic"><?php tbt_icon( $f[1] ); ?></span>
					<div>
						<h3 class="h"><span class="only-d"><?php echo esc_html( $f[2] ); ?></span><span class="only-m"><?php echo esc_html( $f[3] ); ?></span></h3>
						<p><span class="only-d"><?php echo esc_html( $f[4] ); ?></span><span class="only-m"><?php echo esc_html( $f[5] ); ?></span></p>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section id="gear" class="gear">
	<div class="wrap">
		<p class="k">Grow with what we use</p>
		<h2 class="h h2">Our gear. Your discount.</h2>
		<p class="sub only-d-block">We only recommend what runs in our own room. Use code URBANGARDEN at both shops.</p>
		<div class="partners">
			<?php
			foreach ( tbt_partners() as $key => $partner ) {
				get_template_part( 'template-parts/partner-card', null, array( 'key' => $key, 'partner' => $partner ) );
			}
			?>
		</div>
		<p class="disclosure">Heads up: these are affiliate links. If you buy through them we may earn a small commission, at no extra cost to you. It helps keep the guides free.<?php if ( $disclosure ) : ?> <a href="<?php echo esc_url( tbt_post_url( $disclosure ) ); ?>">Read our affiliate disclosure</a>.<?php endif; ?></p>
	</div>
</section>

<section id="guides" class="wrap section">
	<div class="section-head">
		<div><p class="k">Grow guides</p><h2 class="h h2">Learn the living-soil way.</h2></div>
		<?php if ( get_option( 'page_for_posts' ) ) : ?>
			<a href="<?php echo esc_url( tbt_guides_url() ); ?>" class="btn btn-o only-d-flex">All guides <?php tbt_icon( 'arrow', 18 ); ?></a>
		<?php endif; ?>
	</div>
	<div class="guides">
		<?php
		foreach ( tbt_home_guides() as $card ) :
			$tag = $card['post'] ? 'a' : 'div';
			?>
			<<?php echo $tag; // phpcs:ignore ?> class="card guide"<?php echo $card['post'] ? ' href="' . esc_url( tbt_post_url( $card['post'] ) ) . '"' : ''; ?>>
				<?php tbt_guide_image( $card['post'], $card['slot'], 'guide-photo', '(max-width: 760px) 90vw, 290px' ); ?>
				<div class="guide-body">
					<span class="mini lime"><?php echo esc_html( tbt_guide_label( $card['post'] ) ); ?></span>
					<h3 class="h"><?php echo esc_html( $card['title'] ); ?></h3>
					<p><?php echo esc_html( $card['text'] ); ?></p>
				</div>
				<?php if ( $card['post'] ) : ?><span class="guide-arrow"><?php tbt_icon( 'arrow', 18 ); ?></span><?php endif; ?>
			</<?php echo $tag; // phpcs:ignore ?>>
		<?php endforeach; ?>
	</div>
</section>

<section id="storage" class="wrap section grove-section">
	<div class="card grove">
		<?php tbt_image( 'grove', 'grove-photo', '220px' ); ?>
		<div>
			<p class="k purple"><?php echo esc_html( tbt_text( 'grove_kicker' ) ); ?></p>
			<h2 class="h"><?php echo esc_html( tbt_text( 'grove_heading' ) ); ?></h2>
			<p><?php echo esc_html( tbt_text( 'grove_text' ) ); ?></p>
		</div>
		<?php if ( $cure ) : ?>
			<a href="<?php echo esc_url( tbt_post_url( $cure ) ); ?>" class="btn btn-o">Our cure routine</a>
		<?php endif; ?>
	</div>
</section>

<section id="journal" class="wrap section">
	<div class="section-head only-d-flex">
		<div><p class="k">From the grow room</p><h2 class="h h2">Follow the run.</h2></div>
		<a href="<?php echo esc_url( $insta ); ?>" class="btn btn-o" target="_blank" rel="noopener"><?php tbt_icon( 'insta', 18 ); ?> Follow on Instagram</a>
	</div>
	<div class="run">
		<?php
		foreach ( array( 'run_1', 'run_2', 'run_3', 'run_4' ) as $slot ) {
			tbt_image( $slot, 'run-photo', '(max-width: 760px) 45vw, 290px' );
		}
		?>
	</div>
	<a href="<?php echo esc_url( $insta ); ?>" class="btn btn-o run-insta" target="_blank" rel="noopener"><?php tbt_icon( 'insta', 18 ); ?> <?php echo esc_html( tbt_text( 'instagram_at' ) ); ?></a>
</section>

<?php
get_template_part( 'template-parts/signup' );
get_footer();
