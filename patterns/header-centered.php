<?php
/**
 * Title: Header (Centered)
 * Slug: brightfold/header-centered
 * Categories: header, brightfold
 * Keywords: header, centered, logo, navigation, menu
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 * Description: A centered header with the logo and title above a centered navigation and search toggle.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"bottom":{"color":"var:preset|color|line","width":"1px","style":"solid"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"brightfold-branding","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"center"}} -->
<div class="wp-block-group brightfold-branding"><!-- wp:site-logo {"width":40} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:navigation {"textColor":"foreground","overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"background","overlayTextColor":"foreground","style":{"spacing":{"blockGap":"var:preset|spacing|50"},"typography":{"fontWeight":"500","fontSize":"15px"}},"layout":{"type":"flex","justifyContent":"center"}} /-->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'brightfold' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'brightfold' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search form button', 'brightfold' ); ?>","buttonPosition":"button-only","buttonUseIcon":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
