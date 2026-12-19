<?php
defined( 'ABSPATH' ) || exit;
$action = tbt_text( 'form_action' );
?>
<section id="contact" class="signup">
	<div class="wrap">
		<div>
			<h2 class="h">Grow tips &amp; gear deals, <br class="only-d"><span class="lime">once a month.</span></h2>
			<p class="sub only-d-block">New guides, what’s working in the room, and partner sales first. No spam.</p>
			<p class="contact-line">Questions? <?php tbt_email_html(); ?></p>
		</div>
		<form class="card" aria-label="Newsletter signup"<?php echo $action ? ' action="' . esc_url( $action ) . '" method="post" target="_blank"' : ' data-off'; ?>>
			<label class="field">EMAIL<input type="email" name="<?php echo esc_attr( tbt_text( 'form_field' ) ); ?>" placeholder="you@example.com" autocomplete="email" required<?php disabled( ! $action ); ?>></label>
			<label class="check"><input type="checkbox" required<?php disabled( ! $action ); ?>> I’m 21 or older</label>
			<button type="submit" class="btn btn-l"<?php disabled( ! $action ); ?>><?php echo $action ? 'Sign me up' : 'Signup opens soon'; ?></button>
		</form>
	</div>
</section>
