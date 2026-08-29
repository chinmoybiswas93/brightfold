<?php
/**
 * Title: Header (Minimal)
 * Slug: rivoframe/header-minimal
 * Categories: header, rivoframe
 * Block Types: core/template-part/header
 * Keywords: header, minimal, site title, navigation, menu
 * Description: A borderless site header with a small navigation, for pages that need a quieter top edge.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">

    <!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
    <div class="wp-block-group alignwide">

        <!-- wp:site-title {"level":0} /-->

        <!-- wp:navigation {"textColor":"foreground","overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"background","overlayTextColor":"foreground","layout":{"type":"flex","justifyContent":"right"},"style":{"typography":{"fontSize":"var:preset|font-size|small","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"600"},"spacing":{"blockGap":"var:preset|spacing|30"}}} /-->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
