<?php
/**
 * Title: Stats Band
 * Slug: brightfold/stats-band
 * Categories: brightfold, brightfold-cards
 * Keywords: stats, numbers, figures, counters, metrics
 * Description: Four large figures with labels in a bordered card.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"11rem"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"foreground","fontSize":"xxx-large"} -->
<p class="has-text-align-center brightfold-stat has-foreground-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '10 yrs', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Designing for the web', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"foreground","fontSize":"xxx-large"} -->
<p class="has-text-align-center brightfold-stat has-foreground-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '180+', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Sites launched', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"foreground","fontSize":"xxx-large"} -->
<p class="has-text-align-center brightfold-stat has-foreground-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '96%', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Clients who return', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"foreground","fontSize":"xxx-large"} -->
<p class="has-text-align-center brightfold-stat has-foreground-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '4.9/5', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Average review', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
