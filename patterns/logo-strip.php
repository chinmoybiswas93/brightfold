<?php
/**
 * Title: Logo Strip
 * Slug: brightfold/logo-strip
 * Categories: brightfold
 * Keywords: logos, clients, partners, brands, social proof
 * Description: A quiet row of client wordmarks under a short label.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center","fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.08em"}},"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Trusted by teams at', 'Logo strip label', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|80"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","letterSpacing":"-0.03em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
<p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'Northwind', 'Client logo name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","letterSpacing":"0.18em"}},"textColor":"foreground-light","fontSize":"medium"} -->
<p class="has-foreground-light-color has-text-color has-medium-font-size" style="font-weight:600;letter-spacing:0.18em"><?php echo esc_html_x( 'FIELDNOTES', 'Client logo name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"400","fontStyle":"italic","fontFamily":"var:preset|font-family|system-serif"}},"textColor":"foreground-light","fontSize":"x-large"} -->
<p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-family:var(--wp--preset--font-family--system-serif);font-style:italic;font-weight:400"><?php echo esc_html_x( 'Litmus', 'Client logo name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.01em","textTransform":"lowercase"}},"textColor":"foreground-light","fontSize":"x-large"} -->
<p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:700;letter-spacing:-0.01em;text-transform:lowercase"><?php echo esc_html_x( 'halcyon', 'Client logo name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"300","letterSpacing":"0.04em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
<p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:300;letter-spacing:0.04em"><?php echo esc_html_x( 'Meridian', 'Client logo name', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
