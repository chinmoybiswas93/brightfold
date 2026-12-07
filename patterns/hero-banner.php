<?php
/**
 * Title: Hero Banner
 * Slug: brightfold/hero-banner
 * Categories: brightfold, brightfold-hero, featured
 * Keywords: hero, banner, header, intro
 * Description: A centered hero on a soft glow, with a badge, large heading, two buttons, a rating line and a wide framed image.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"gradient":"soft-glow","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-glow-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--90);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'Websites for growing teams', 'Hero eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","letterSpacing":"-0.03em","fontWeight":"800","lineHeight":"1.05"}},"fontSize":"display"} -->
<h1 class="wp-block-heading has-text-align-center has-display-font-size" style="font-weight:800;letter-spacing:-0.03em;line-height:1.05"><?php echo esc_html_x( 'Launch a website your customers trust', 'Hero heading', 'brightfold' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Plan, design and publish a fast, accessible site with patterns that already look finished. Change any colour, font or section in the Site Editor.', 'Hero description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Start your project', 'Hero primary button', 'brightfold' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"foreground","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-foreground-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'See how it works', 'Hero secondary button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Rated 4.9 out of 5 by 2,400 teams', 'Hero rating', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"aspectRatio":"16/7","scale":"cover","sizeSlug":"large","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-style-framed"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/laptop-notebook.webp' ); ?>" alt="<?php echo esc_attr_x( 'Laptop, notebook and coffee on a bright desk', 'Image alt text', 'brightfold' ); ?>" style="aspect-ratio:16/7;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
