<?php
/**
 * Title: Header
 * Slug: brightfold/header
 * Categories: header, brightfold
 * Keywords: header, site logo, site title, navigation, menu, search, button
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 * Description: Site header with the logo and title on the left, and navigation, a search toggle and a button on the right.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"bottom":{"color":"var:preset|color|line","width":"1px","style":"solid"}}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background-background-color has-background" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"brightfold-branding","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group brightfold-branding"><!-- wp:site-logo {"width":40} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"textColor":"foreground","overlay":"navigation-overlay","icon":"menu","overlayBackgroundColor":"background","overlayTextColor":"foreground","style":{"spacing":{"blockGap":"var:preset|spacing|50"},"typography":{"fontWeight":"500","fontSize":"15px"}},"layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'brightfold' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search…', 'Search form placeholder', 'brightfold' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search form button', 'brightfold' ); ?>","buttonPosition":"button-only","buttonUseIcon":true} /-->

<!-- wp:buttons {"className":"brightfold-header-cta","layout":{"type":"flex"}} -->
<div class="wp-block-buttons brightfold-header-cta"><!-- wp:button {"style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem","left":"1.1rem","right":"1.1rem"}}},"fontSize":"small"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-small-font-size has-custom-font-size wp-element-button" href="#" style="padding-top:0.55rem;padding-right:1.1rem;padding-bottom:0.55rem;padding-left:1.1rem"><?php echo esc_html_x( 'Get started', 'Header button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
