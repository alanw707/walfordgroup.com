<?php
/**
 * Title: Gallery preview
 * Slug: walfordgroup/gallery-preview
 * Categories: walfordgroup
 */
?>
<!-- wp:group {"tagName":"section","className":"wg-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group wg-section">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"2rem","left":"4rem"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:html --><div class="wg-gallery-grid"><div class="wg-gallery-tile wg-stock-1" aria-label="Concert crowd and nightlife atmosphere stock photo"><span>Nightlife</span></div><div class="wg-gallery-tile wg-stock-2" aria-label="Party and hosted event atmosphere stock photo"><span>VIP Hosting</span></div><div class="wg-gallery-tile wg-stock-3" aria-label="Live entertainment and event room stock photo"><span>Corporate Energy</span></div></div><!-- /wp:html -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
			<!-- wp:paragraph {"className":"wg-kicker"} --><p class="wg-kicker">Gallery &amp; proof</p><!-- /wp:paragraph -->
			<!-- wp:heading --><h2 class="wp-block-heading">Built for rooms that need to feel alive.</h2><!-- /wp:heading -->
			<!-- wp:paragraph {"className":"wg-lede"} --><p class="wg-lede">Approved photos and short-form video can replace these cinematic placeholders once client media is ready.</p><!-- /wp:paragraph -->
			<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"wg-button-outline"} --><div class="wp-block-button wg-button-outline"><a class="wp-block-button__link wp-element-button" href="/services/">View Services</a></div><!-- /wp:button --><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( walfordgroup_get_instagram_url() ); ?>">Instagram</a></div><!-- /wp:button --><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( walfordgroup_get_facebook_url() ); ?>">Facebook</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
