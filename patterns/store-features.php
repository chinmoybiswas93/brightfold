<?php
/**
 * Title: Store Features
 * Slug: rivoframe/store-features
 * Categories: rivoframe, rivoframe-cards
 * Keywords: store, shop, features, trust, shipping, returns
 * Description: A four-column strip of store promises: shipping, returns, secure payment and support.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Free shipping', 'Store feature title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'On every order over $50.', 'Store feature description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Easy returns', 'Store feature title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Thirty days to change your mind.', 'Store feature description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Secure payment', 'Store feature title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Checkout protected end to end.', 'Store feature description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Friendly support', 'Store feature title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Real people, seven days a week.', 'Store feature description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
