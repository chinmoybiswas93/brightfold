<?php
/**
 * Title: Pricing
 * Slug: brightfold/pricing
 * Categories: brightfold, brightfold-cards
 * Keywords: pricing, plans, packages, price
 * Description: Three plan cards with prices and feature lists, the middle plan highlighted as most popular.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'Pricing', 'Pricing eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Simple plans that grow with you', 'Pricing heading', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Every plan includes all patterns, styles and updates. Cancel any time.', 'Pricing description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Starter', 'Pricing plan name', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'For a personal site or a first launch.', 'Pricing plan description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.03em","lineHeight":"1"}},"textColor":"foreground","fontSize":"huge"} -->
<p class="brightfold-stat has-foreground-color has-text-color has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em;line-height:1"><?php echo esc_html_x( '$19', 'Pricing amount', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'per month', 'Pricing period', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"foreground","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-foreground-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'Choose Starter', 'Pricing button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:separator {"className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"line"} -->
<hr class="wp-block-separator has-text-color has-line-color has-alpha-channel-opacity has-line-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20)"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'One website', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'All patterns and styles', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Email support', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card-featured","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card-featured"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Business', 'Pricing plan name', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html_x( 'Most popular', 'Pricing badge', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'For growing teams that publish every week.', 'Pricing plan description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.03em","lineHeight":"1"}},"textColor":"foreground","fontSize":"huge"} -->
<p class="brightfold-stat has-foreground-color has-text-color has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em;line-height:1"><?php echo esc_html_x( '$49', 'Pricing amount', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'per month', 'Pricing period', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Choose Business', 'Pricing button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:separator {"className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"line"} -->
<hr class="wp-block-separator has-text-color has-line-color has-alpha-channel-opacity has-line-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20)"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Five websites', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Store-ready layouts', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Priority support', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Onboarding call', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Agency', 'Pricing plan name', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'For studios building sites for clients.', 'Pricing plan description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.03em","lineHeight":"1"}},"textColor":"foreground","fontSize":"huge"} -->
<p class="brightfold-stat has-foreground-color has-text-color has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em;line-height:1"><?php echo esc_html_x( '$99', 'Pricing amount', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'per month', 'Pricing period', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"foreground","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-foreground-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'Choose Agency', 'Pricing button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:separator {"className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"line"} -->
<hr class="wp-block-separator has-text-color has-line-color has-alpha-channel-opacity has-line-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20)"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Unlimited websites', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Client handoff kit', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Dedicated manager', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Early access', 'Pricing feature', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
