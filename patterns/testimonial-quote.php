<?php
/**
 * Title: Testimonial with Portrait
 * Slug: brightfold/testimonial-quote
 * Categories: brightfold, brightfold-cards
 * Keywords: testimonial, quote, review, featured
 * Description: One large client quote with a framed photo, a quote icon and the client’s initials, name and role.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-style-framed"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/orchid.webp' ); ?>" alt="<?php echo esc_attr_x( 'White orchid on a desk', 'Image alt text', 'brightfold' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/quote","className":"is-style-badge"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.35","letterSpacing":"-0.01em"}},"textColor":"foreground","fontSize":"xx-large"} -->
<p class="has-foreground-color has-text-color has-xx-large-font-size" style="font-weight:600;letter-spacing:-0.01em;line-height:1.35"><?php echo esc_html_x( 'Switching to Brightfold cut our build time in half. The patterns already look like a finished site, so we spent our time on the content instead.', 'Large testimonial quote', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-avatar is-large","backgroundColor":"primary","textColor":"on-primary"} -->
<p class="brightfold-avatar is-large has-on-primary-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'HO', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Halima Osei', 'Testimonial author name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Founder and Creative Director, Northwind Studio', 'Testimonial author role', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
