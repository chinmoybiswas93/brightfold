<?php
/**
 * Title: Header
 * Slug: rivoframe/header
 * Categories: header, rivoframe
 * Block Types: core/template-part/header
 * Keywords: header, site logo, site title, navigation, menu, search
 * Description: Site header with the site logo and site title on the left, and navigation plus a search toggle on the right. Each identity element appears when configured.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background-background-color has-background" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">

    <!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
    <div class="wp-block-group alignwide">

        <!-- wp:group {"className":"rivoframe-branding","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
        <div class="wp-block-group rivoframe-branding">

            <!-- wp:site-logo {"width":48} /-->

            <!-- wp:site-title {"level":0} /-->

        </div>
        <!-- /wp:group -->

        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
        <div class="wp-block-group">

            <!-- wp:navigation {"textColor":"foreground","overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"background","overlayTextColor":"foreground","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"600","fontSize":"var:preset|font-size|small"}}} /-->

            <!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'rivoframe' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'rivoframe' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search form button', 'rivoframe' ); ?>","buttonPosition":"button-only","buttonUseIcon":true} /-->

        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
