<?php
/**
 * Title: Related products heading
 * Slug: brightfold/hidden-related-products-heading
 * Inserter: no
 * Description: Heading above the related products on the single product template.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:heading {"level":2,"style":{"typography":{"fontSize":"20px"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40);font-size:20px"><?php esc_html_e( 'Related products', 'brightfold' ); ?></h2>
<!-- /wp:heading -->
