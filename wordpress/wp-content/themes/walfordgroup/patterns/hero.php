<?php
/**
 * Title: Premium hero
 * Slug: walfordgroup/hero
 * Categories: walfordgroup, featured
 * Description: Large luxury homepage hero with VIP event positioning and conversion CTAs.
 */
?>
<!-- wp:group {"tagName":"section","className":"wg-hero wg-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group wg-hero wg-section">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"3rem","left":"4rem"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">
			<!-- wp:paragraph {"className":"wg-kicker"} -->
			<p class="wg-kicker">VIP · Corporate · Private Events</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"style":{"typography":{"letterSpacing":"-0.04em"}}} -->
			<h1 class="wp-block-heading" style="letter-spacing:-0.04em">Premium VIP &amp; Corporate Event Hosting</h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"wg-lede"} -->
			<p class="wg-lede">Exclusive experiences, seamless execution, and high-touch hospitality for unforgettable nights, client events, and private celebrations.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
			<div class="wp-block-buttons" style="margin-top:2rem">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( walfordgroup_get_inquiry_url() ); ?>">Plan Your Event</a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"wg-button-outline"} -->
				<div class="wp-block-button wg-button-outline"><a class="wp-block-button__link wp-element-button" href="/services/">View Services</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
			<!-- wp:html -->
			<div class="wg-ticker" aria-label="Event types"><span>Nightlife Hosting</span><span>Corporate Mixers</span><span>Private Parties</span><span>Brand Activations</span></div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"wg-panel","style":{"spacing":{"padding":{"top":"1rem","right":"1rem","bottom":"1rem","left":"1rem"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group wg-panel wg-media-panel" style="padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem">
				<!-- wp:html -->
				<div class="wg-media-stack" aria-label="Premium nightlife hosting feature card">
					<div class="wg-party-beam wg-party-beam-one"></div>
					<div class="wg-party-beam wg-party-beam-two"></div>
					<div class="wg-showcase-card">
						<div class="wg-showcase-badge"><span>Now Booking Las Vegas</span></div>
						<div class="wg-showcase-content">
							<p>Las Vegas Hosting</p>
							<h2>VIP nights, dayclubs &amp; private events handled end-to-end.</h2>
						</div>
					</div>
					<div class="wg-showcase-rail" aria-label="Service highlights">
						<div><strong>VIP</strong><span>Nightlife access</span></div>
						<div><strong>DAY</strong><span>Pool parties</span></div>
						<div><strong>EVENTS</strong><span>Corporate &amp; private</span></div>
					</div>
				</div>
				<!-- /wp:html -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
