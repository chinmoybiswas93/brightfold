<?php
/**
 * Title: Call to Action with Social Proof
 * Slug: brightfold/cta-social-proof
 * Categories: brightfold, brightfold-cta
 * Keywords: call to action, avatars, social proof, dark
 * Description: A dark call to action with an overlapping row of initials, a rating, heading and two buttons.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"ink","textColor":"on-ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-ink-color has-ink-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--90);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"brightfold-avatar-stack is-on-ink","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group brightfold-avatar-stack is-on-ink"><!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"primary","textColor":"on-primary"} -->
<p class="brightfold-avatar has-on-primary-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'AK', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"secondary","textColor":"on-primary"} -->
<p class="brightfold-avatar has-on-primary-color has-secondary-background-color has-text-color has-background"><?php echo esc_html_x( 'MR', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"primary-dark","textColor":"on-primary"} -->
<p class="brightfold-avatar has-on-primary-color has-primary-dark-background-color has-text-color has-background"><?php echo esc_html_x( 'JS', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"accent","textColor":"ink"} -->
<p class="brightfold-avatar has-ink-color has-accent-background-color has-text-color has-background"><?php echo esc_html_x( 'LT', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"on-ink-muted","fontSize":"small"} -->
<p class="has-on-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Joined by 2,400 builders this year', 'Social proof caption', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.03em"}},"textColor":"on-ink","fontSize":"huge"} -->
<h2 class="wp-block-heading has-text-align-center has-on-ink-color has-text-color has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'Ready to launch your next project?', 'Social proof heading', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"on-ink-muted","fontSize":"large"} -->
<p class="has-text-align-center has-on-ink-muted-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Get a working site in days, not months, without giving up control of your design.', 'Social proof description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Start your project', 'Social proof primary button', 'brightfold' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"on-ink","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-on-ink-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'See pricing', 'Social proof secondary button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
