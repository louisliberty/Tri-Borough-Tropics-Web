<?php
defined( 'ABSPATH' ) || exit;
$partners   = tbt_partners();
$story      = tbt_starter_post( 'story' );
$disclosure = tbt_starter_post( 'disclosure' );
?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<?php tbt_wordmark(); ?>
			<p class="only-d-block">Living-soil grow tips from New York City.<br><?php tbt_email_html(); ?></p>
		</div>
		<nav aria-label="Learn" class="only-d-flex">
			<strong>Learn</strong>
			<?php
			foreach ( array( 'guide_soil' => 'Living soil 101', 'guide_cure' => 'Dry & cure', 'guide_ny' => 'Growing at home in NY' ) as $key => $label ) {
				$guide = tbt_starter_post( $key );
				printf( '<a href="%s">%s</a>', esc_url( $guide ? tbt_post_url( $guide ) : home_url( '/#guides' ) ), esc_html( $label ) );
			}
			if ( $story ) {
				printf( '<a href="%s">Our story</a>', esc_url( tbt_post_url( $story ) ) );
			}
			?>
		</nav>
		<nav aria-label="Partners" class="only-d-flex">
			<strong>Partners <span class="soft">(affiliate links)</span></strong>
			<?php foreach ( $partners as $partner ) : ?>
				<a href="<?php echo esc_url( $partner['url'] ); ?>" target="_blank" rel="sponsored noopener"><?php echo esc_html( $partner['name'] . ' · ' . $partner['off'] . ' off' ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<div class="wrap legal">
		<p><strong>State compliant. Nothing for sale.</strong> For adults 21+. <span class="only-d">In New York, adults 21+ may grow up to 3 mature and 3 immature plants for personal use, with a household limit of 12.</span> Homegrown cannabis can’t be sold. Affiliate links may earn us a commission. © <?php echo esc_html( wp_date( 'Y' ) ); ?> Tri Borough Tropics NYC</p>
		<p class="legal-links">
			<?php if ( $disclosure ) : ?>
				<a href="<?php echo esc_url( tbt_post_url( $disclosure ) ); ?>">Affiliate disclosure</a>
			<?php endif; ?>
			<?php the_privacy_policy_link(); ?>
		</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
