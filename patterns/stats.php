<?php
/**
 * Title: Stats Row
 * Slug: brightwork/stats
 * Categories: brightwork, columns
 * Description: A row of large numbers with short labels.
 *
 * @package Brightwork
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"border":{"top":{"color":"rgba(27,26,24,0.12)","width":"1px"},"bottom":{"color":"rgba(27,26,24,0.12)","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="border-top-color:rgba(27,26,24,0.12);border-top-width:1px;border-bottom-color:rgba(27,26,24,0.12);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"xx-large"} -->
			<h3 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( '12 yrs', 'brightwork' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Crafting for the web', 'brightwork' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"xx-large"} -->
			<h3 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( '140+', 'brightwork' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Projects shipped', 'brightwork' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"xx-large"} -->
			<h3 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( '100', 'brightwork' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Lighthouse scores, often', 'brightwork' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"xx-large"} -->
			<h3 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( '∞', 'brightwork' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"muted","fontSize":"small"} -->
			<p class="has-text-align-center has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Cups of coffee', 'brightwork' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
