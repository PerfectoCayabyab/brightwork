<?php
/**
 * Title: Testimonial
 * Slug: brightwork/testimonial
 * Categories: brightwork, text
 * Description: A large editorial pull quote with attribution.
 *
 * @package Brightwork
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"constrained","contentSize":"780px"}} -->
	<div class="wp-block-group">
		<!-- wp:quote {"className":"is-style-editorial"} -->
		<blockquote class="wp-block-quote is-style-editorial">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( '“They took our vague ideas and turned them into a site that feels like us — fast, calm, and easy to update. It just works, and it looks like we spent far more than we did.”', 'brightwork' ); ?></p>
			<!-- /wp:paragraph -->
			<cite><?php esc_html_e( 'Maya Ellison — Founder, Northlight Ceramics', 'brightwork' ); ?></cite>
		</blockquote>
		<!-- /wp:quote -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
