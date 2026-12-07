<?php
/**
 * Title: 404 content
 * Slug: brightfold/hidden-404
 * Inserter: no
 * Description: Content of the page-not-found template.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'Error 404', '404 eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.03em"}},"fontSize":"huge"} -->
<h1 class="wp-block-heading has-text-align-center has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'We can’t find that page', '404 heading', 'brightfold' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'The page may have moved, or the link may be mistyped. Search the site or head back to the home page.', '404 description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'brightfold' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search this site…', '404 search placeholder', 'brightfold' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search form button', 'brightfold' ); ?>","buttonUseIcon":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} /-->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Back to home', '404 button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
