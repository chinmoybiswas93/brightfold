<?php
/**
 * Title: Header (Centered)
 * Slug: rivoframe/header-centered
 * Categories: header, rivoframe
 * Block Types: core/template-part/header
 * Keywords: header, centered, logo, navigation, menu
 * Description: A logo-led site header with the logo stacked above a centered navigation.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)">

    <!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
    <div class="wp-block-group alignwide">

        <!-- wp:site-logo {"width":180,"align":"center"} /-->

        <!-- wp:navigation {"textColor":"foreground","overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"background","overlayTextColor":"foreground","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"fontSize":"var:preset|font-size|small","textTransform":"uppercase","letterSpacing":"0.06em","fontWeight":"600"}}} /-->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
