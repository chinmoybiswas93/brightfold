<?php
/**
 * Title: Footer (Columns)
 * Slug: rivoframe/footer-columns
 * Categories: footer, rivoframe
 * Block Types: core/template-part/footer
 * Keywords: footer, columns, quick links, social, colophon
 * Description: Expanded footer with a site title column, a quick links menu, social icons and a colophon row.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-alt-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)">

    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
    <div class="wp-block-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:site-title {"level":3} /-->
            <!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"}},"textColor":"foreground-light"} -->
            <p class="has-foreground-light-color has-text-color" style="font-size:var(--wp--preset--font-size--small)"><?php echo esc_html_x( 'A clean, modern WordPress block theme built for performance and extensibility.', 'Sample footer description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":4,"fontSize":"medium"} -->
            <h4 class="wp-block-heading has-medium-font-size"><?php echo esc_html_x( 'Quick Links', 'Footer navigation heading', 'rivoframe' ); ?></h4>
            <!-- /wp:heading -->
            <!-- wp:navigation {"layout":{"type":"flex","orientation":"vertical"},"style":{"typography":{"fontSize":"var:preset|font-size|small"},"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
                <!-- wp:navigation-link {"label":"<?php echo esc_attr_x( 'Home', 'Footer link label', 'rivoframe' ); ?>","url":"/","kind":"custom","isTopLevelLink":true} /-->
                <!-- wp:navigation-link {"label":"<?php echo esc_attr_x( 'About', 'Footer link label', 'rivoframe' ); ?>","url":"/about","kind":"custom","isTopLevelLink":true} /-->
                <!-- wp:navigation-link {"label":"<?php echo esc_attr_x( 'Blog', 'Footer link label', 'rivoframe' ); ?>","url":"/blog","kind":"custom","isTopLevelLink":true} /-->
                <!-- wp:navigation-link {"label":"<?php echo esc_attr_x( 'Contact', 'Footer link label', 'rivoframe' ); ?>","url":"/contact","kind":"custom","isTopLevelLink":true} /-->
            <!-- /wp:navigation -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":4,"fontSize":"medium"} -->
            <h4 class="wp-block-heading has-medium-font-size"><?php echo esc_html_x( 'Connect', 'Footer social heading', 'rivoframe' ); ?></h4>
            <!-- /wp:heading -->
            <!-- wp:social-links {"iconColor":"foreground-light","iconColorValue":"#4a5568","size":"has-small-icon-size","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}},"className":"is-style-logos-only"} -->
            <ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only">
                <!-- wp:social-link {"url":"#","service":"facebook"} /-->
                <!-- wp:social-link {"url":"#","service":"x"} /-->
                <!-- wp:social-link {"url":"#","service":"instagram"} /-->
                <!-- wp:social-link {"url":"#","service":"linkedin"} /-->
            </ul>
            <!-- /wp:social-links -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    <!-- wp:separator {"className":"is-style-wide"} -->
    <hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
    <!-- /wp:separator -->

    <!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
    <div class="wp-block-group">
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"}},"textColor":"foreground-light"} -->
        <p class="has-foreground-light-color has-text-color" style="font-size:var(--wp--preset--font-size--small)"><?php echo esc_html_x( '© 2026 · Built with WordPress', 'Footer colophon', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->
        <!-- wp:paragraph {"style":{"typography":{"fontSize":"var:preset|font-size|small"}},"textColor":"foreground-light"} -->
        <p class="has-foreground-light-color has-text-color" style="font-size:var(--wp--preset--font-size--small)"><?php echo esc_html_x( 'Powered by RivoFrame', 'Footer colophon', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
