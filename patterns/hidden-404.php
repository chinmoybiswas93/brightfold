<?php
/**
 * Title: 404 content
 * Slug: rivoframe/hidden-404
 * Inserter: no
 * Description: Content of the page-not-found template.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size">404</h1>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"foreground-light","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-foreground-light-color has-text-color has-x-large-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php esc_html_e( 'Page not found', 'rivoframe' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"foreground-light"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color"><?php esc_html_e( 'The page you are looking for does not exist or has been moved. Try searching below.', 'rivoframe' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:spacer {"height":"var:preset|spacing|40"} -->
<div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:search {"showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search this site…', 'rivoframe' ); ?>","width":50,"widthUnit":"%","buttonUseIcon":true,"align":"center"} /-->

<!-- wp:spacer {"height":"var:preset|spacing|50"} -->
<div style="height:var(--wp--preset--spacing--50)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons">
    <!-- wp:button -->
    <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← Back to Home', 'rivoframe' ); ?></a></div>
    <!-- /wp:button -->
</div>
<!-- /wp:buttons -->
