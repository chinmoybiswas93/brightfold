<?php
/**
 * Title: Search results loop
 * Slug: rivoframe/hidden-query-loop-search
 * Inserter: no
 * Description: Search results list used by the search template.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"relevance","author":"","search":"","exclude":[],"sticky":"","inherit":true},"layout":{"type":"constrained"}} -->
<div class="wp-block-query">

    <!-- wp:query-total {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}}} /-->

    <!-- wp:post-template -->

        <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">

            <!-- wp:post-title {"level":2,"isLink":true,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->

            <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
            <div class="wp-block-group">
                <!-- wp:post-date {"className":"is-style-eyebrow"} /-->
                <!-- wp:post-terms {"term":"category","className":"is-style-eyebrow"} /-->
            </div>
            <!-- /wp:group -->

            <!-- wp:post-excerpt {"moreText":"<?php echo esc_attr__( 'Read more →', 'rivoframe' ); ?>","excerptLength":30,"style":{"typography":{"fontSize":"var:preset|font-size|small"}},"textColor":"foreground-light"} /-->

        </div>
        <!-- /wp:group -->

    <!-- /wp:post-template -->

    <!-- wp:spacer {"height":"var:preset|spacing|40"} -->
    <div style="height:var(--wp--preset--spacing--40)" aria-hidden="true" class="wp-block-spacer"></div>
    <!-- /wp:spacer -->

    <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
        <!-- wp:query-pagination-previous /-->
        <!-- wp:query-pagination-numbers /-->
        <!-- wp:query-pagination-next /-->
    <!-- /wp:query-pagination -->

    <!-- wp:query-no-results -->
        <!-- wp:paragraph {"align":"center","textColor":"foreground-light","fontSize":"large"} -->
        <p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php esc_html_e( 'No results found', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->
        <!-- wp:paragraph {"align":"center","textColor":"foreground-light"} -->
        <p class="has-text-align-center has-foreground-light-color has-text-color"><?php esc_html_e( 'Try a different search term or browse our latest posts.', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->
    <!-- /wp:query-no-results -->

</div>
<!-- /wp:query -->
