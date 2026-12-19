<?php
/** 21+ age gate, part 2 of 2. First thing in the body, shown until the visitor confirms. */
defined( 'ABSPATH' ) || exit;
if ( is_customize_preview() ) {
	return;
}
?>
<div id="tbt-gate" class="gate" data-nosnippet>
	<div class="gate-card card" role="dialog" aria-modal="true" aria-labelledby="gate-title" aria-describedby="gate-text">
		<div role="img" aria-label="Tri Borough Tropics"><?php tbt_badge(); ?></div>
		<div data-gate="ask">
			<h1 id="gate-title" class="h">Are you 21 or older?</h1>
			<p id="gate-text">This site talks about growing cannabis, so it’s for adults 21 and over only.</p>
			<div class="gate-buttons">
				<button type="button" class="btn btn-l" data-gate-yes>Yes, I’m 21+</button>
				<button type="button" class="btn btn-o" data-gate-no>No</button>
			</div>
			<label class="gate-remember"><input type="checkbox" data-gate-remember> Remember me on this device</label>
		</div>
		<div data-gate="no" tabindex="-1" hidden>
			<h1 class="h">Come back when you’re 21.</h1>
			<p>This site is only for adults 21 and over.</p>
			<div class="gate-buttons"><button type="button" class="btn btn-o" data-gate-back>I pressed No by mistake</button></div>
		</div>
		<noscript><p>Please turn on JavaScript to confirm your age and enter the site.</p></noscript>
	</div>
</div>
<?php
