<?php
/**
 * Title: Logo Strip
 * Slug: rivoframe/logo-strip
 * Categories: rivoframe
 * Keywords: logos, clients, partners, brands, social proof
 * Description: A centered row of client or partner logo placeholders with an intro line.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

    <!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.08em","fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"textColor":"foreground-light","fontSize":"small"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--50);font-weight:600;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html_x( 'Trusted by teams everywhere', 'Logo strip heading', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} -->
    <div class="wp-block-group">

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
        <p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html_x( 'Northwind', 'Logo placeholder', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
        <p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html_x( 'Fieldnotes', 'Logo placeholder', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
        <p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html_x( 'Litmus', 'Logo placeholder', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
        <p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html_x( 'Halcyon', 'Logo placeholder', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","letterSpacing":"-0.02em"}},"textColor":"foreground-light","fontSize":"x-large"} -->
        <p class="has-foreground-light-color has-text-color has-x-large-font-size" style="font-weight:700;letter-spacing:-0.02em"><?php echo esc_html_x( 'Meridian', 'Logo placeholder', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
