<?php
/**
 * Title: Call to Action
 * Slug: brightfold/call-to-action
 * Categories: brightfold, brightfold-cta
 * Keywords: cta, call to action, banner
 * Description: A rounded blue panel with a heading, a line of text and two buttons.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"border":{"radius":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dradius\u002d\u002dmedia)"},"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"shadow":"var:preset|shadow|lifted"},"gradient":"deep","layout":{"type":"default"}} -->
<div class="wp-block-group has-deep-gradient-background has-background" style="border-radius:var(--wp--custom--radius--media);padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50);box-shadow:var(--wp--preset--shadow--lifted)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.03em"}},"textColor":"on-primary","fontSize":"huge"} -->
<h2 class="wp-block-heading has-text-align-center has-on-primary-color has-text-color has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'Ready to get started?', 'CTA heading', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"on-primary","fontSize":"large"} -->
<p class="has-text-align-center has-on-primary-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Join thousands of teams building fast, beautiful sites. Free to use, easy to change.', 'CTA description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"on-primary","textColor":"primary-dark"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-dark-color has-on-primary-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html_x( 'Start now', 'CTA button', 'brightfold' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"on-primary","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-on-primary-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'Talk to us', 'CTA secondary button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
