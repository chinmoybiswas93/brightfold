<?php
/**
 * Title: Sidebar
 * Slug: brightfold/hidden-sidebar
 * Inserter: no
 * Description: Search, recent posts, categories and tags for the sidebar template part.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Search', 'brightfold' ); ?></h3>
        <!-- /wp:heading -->
        <!-- wp:search {"showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search…', 'brightfold' ); ?>","buttonUseIcon":true} /-->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Recent Posts', 'brightfold' ); ?></h3>
        <!-- /wp:heading -->
        <!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true} /-->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Categories', 'brightfold' ); ?></h3>
        <!-- /wp:heading -->
        <!-- wp:categories {"showPostCounts":true} /-->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"level":3,"fontSize":"large"} -->
        <h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Tags', 'brightfold' ); ?></h3>
        <!-- /wp:heading -->
        <!-- wp:tag-cloud {"smallestFontSize":"12px","largestFontSize":"18px"} /-->
    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
