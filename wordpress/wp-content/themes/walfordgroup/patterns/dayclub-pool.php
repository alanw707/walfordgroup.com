<?php
/**
 * Title: Dayclub and pool party feature
 * Slug: walfordgroup/dayclub-pool
 * Categories: walfordgroup, featured
 * Description: Sunny poolside/dayclub section with image collage and conversion CTA.
 */
?>
<!-- wp:group {"tagName":"section","className":"wg-section wg-pool-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group wg-section wg-pool-section">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"2rem","left":"4rem"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:paragraph {"className":"wg-kicker"} --><p class="wg-kicker">Dayclub &amp; Pool Parties</p><!-- /wp:paragraph -->
			<!-- wp:heading --><h2 class="wp-block-heading">Vegas dayclub energy, VIP service, poolside atmosphere.</h2><!-- /wp:heading -->
			<!-- wp:paragraph {"className":"wg-lede"} --><p class="wg-lede">From cabanas and bottle service to birthday groups and Las Vegas-style resort dayclubs, Walford Group brings the same hosted experience to daytime pool party moments.</p><!-- /wp:paragraph -->
			<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( walfordgroup_get_inquiry_url() ); ?>">Inquire</a></div><!-- /wp:button --><!-- wp:button {"className":"wg-button-outline"} --><div class="wp-block-button wg-button-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( walfordgroup_get_inquiry_url() ); ?>">Plan Poolside</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:html -->
			<div class="wg-pool-collage wg-pool-feature" aria-label="Vegas dayclub and pool party atmosphere">
				<div class="wg-pool-photo wg-pool-photo-main"><span>Casino Cabanas</span></div>
				<div class="wg-pool-chips" aria-label="Dayclub details"><span>Daybeds</span><span>Bottle Service</span><span>Group Hosting</span></div>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
