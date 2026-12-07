<?php
/**
 * Title: Hero with Checklist
 * Slug: brightfold/hero-checklist
 * Categories: brightfold, brightfold-hero
 * Keywords: hero, banner, checklist, benefits
 * Description: A hero pairing a heading, three benefits with check icons and a trust line with a tall framed photo.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|90","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--90);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html_x( 'Ready in a weekend', 'Hero checklist eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontWeight":"800","letterSpacing":"-0.03em"}},"fontSize":"huge"} -->
<h1 class="wp-block-heading has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'Everything your new website needs, already designed', 'Hero checklist heading', 'brightfold' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Pick a layout, swap in your words and photos, and publish. The hard design decisions are made for you.', 'Hero checklist description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground"} -->
<p class="has-foreground-color has-text-color"><?php echo esc_html_x( 'Pages for services, pricing, team and contact', 'Hero checklist item', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground"} -->
<p class="has-foreground-color has-text-color"><?php echo esc_html_x( 'Three colour styles and two type pairings', 'Hero checklist item', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/check","style":{"dimensions":{"width":"20px"}},"textColor":"primary"} /-->

<!-- wp:paragraph {"textColor":"foreground"} -->
<p class="has-foreground-color has-text-color"><?php echo esc_html_x( 'Accessible, responsive and right-to-left ready', 'Hero checklist item', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Get started', 'Hero checklist button', 'brightfold' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"foreground","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-foreground-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'Browse layouts', 'Hero checklist secondary button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"brightfold-avatar-stack","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group brightfold-avatar-stack"><!-- wp:paragraph {"className":"brightfold-avatar is-small","backgroundColor":"primary","textColor":"on-primary"} -->
<p class="brightfold-avatar is-small has-on-primary-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'AK', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"brightfold-avatar is-small","backgroundColor":"secondary","textColor":"on-primary"} -->
<p class="brightfold-avatar is-small has-on-primary-color has-secondary-background-color has-text-color has-background"><?php echo esc_html_x( 'MR', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"brightfold-avatar is-small","backgroundColor":"ink","textColor":"on-ink"} -->
<p class="brightfold-avatar is-small has-on-ink-color has-ink-background-color has-text-color has-background"><?php echo esc_html_x( 'JS', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Trusted by 2,400 small businesses', 'Hero checklist social proof', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-style-framed"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/typing.webp' ); ?>" alt="<?php echo esc_attr_x( 'Hands typing on a keyboard at a wooden desk', 'Image alt text', 'brightfold' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
