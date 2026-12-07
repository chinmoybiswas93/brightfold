<?php
/**
 * Title: Blog heading
 * Slug: brightfold/hidden-blog-heading
 * Inserter: no
 * Description: Page title shown above the posts page.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Blog', 'brightfold' ); ?></h1>
<!-- /wp:heading -->
