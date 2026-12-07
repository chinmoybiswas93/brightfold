<?php
/**
 * Title: No products found
 * Slug: brightfold/hidden-no-products
 * Inserter: no
 * Description: Message shown when a product archive has no products.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:paragraph {"align":"center","textColor":"foreground-light"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color"><?php esc_html_e( 'No products were found matching your selection.', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->
