<?php
defined( 'ABSPATH' ) || exit;
$partner = $args['partner'];
$key     = $args['key'];
?>
<article class="card partner partner-<?php echo esc_attr( $key ); ?>">
	<div class="partner-glow" aria-hidden="true"></div>
	<div class="partner-top">
		<div>
			<?php tbt_image( $partner['logo'], 'partner-logo', '180px' ); ?>
			<h3 class="h"><?php echo esc_html( $partner['name'] ); ?></h3>
		</div>
		<div class="partner-off"><span class="h"><?php echo esc_html( $partner['off'] ); ?></span><span class="off-label">OFF YOUR ORDER</span></div>
	</div>
	<p class="partner-text"><?php echo esc_html( $partner['text'] ); ?></p>
	<?php tbt_image( $partner['photo'], 'partner-photo', '(max-width: 760px) 90vw, 520px' ); ?>
	<div class="partner-list">
		<p class="mini">WHAT WE USE</p>
		<ul>
			<?php foreach ( array_filter( array_map( 'trim', explode( "\n", tbt_text( $partner['list'] ) ) ) ) as $line ) : ?>
				<li><?php echo esc_html( $line ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="partner-cta">
		<span class="code"><?php echo esc_html( $partner['code'] ); ?></span>
		<button type="button" class="copy" data-copy="<?php echo esc_attr( $partner['code'] ); ?>" aria-label="Copy code <?php echo esc_attr( $partner['code'] ); ?>"><?php tbt_icon( 'copy', 20 ); ?></button>
		<a href="<?php echo esc_url( $partner['url'] ); ?>" class="btn btn-l" target="_blank" rel="sponsored noopener">Shop <?php echo esc_html( $partner['name'] ); ?> <?php tbt_icon( 'arrow', 18 ); ?></a>
	</div>
	<p class="partner-note">Affiliate link. We may earn a commission.</p>
</article>
