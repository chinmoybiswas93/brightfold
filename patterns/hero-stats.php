<?php
/**
 * Title: Hero with Stats
 * Slug: brightfold/hero-stats
 * Categories: brightfold, brightfold-hero, featured
 * Keywords: hero, banner, stats, counters, dark
 * Description: A dark hero with a heading, two buttons and a framed photo, above a row of four figures.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"ink","textColor":"on-ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-on-ink-color has-ink-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|80","left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill"><?php echo esc_html_x( 'Proven at scale', 'Hero stats eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"fontWeight":"800","letterSpacing":"-0.03em"}},"textColor":"on-ink","fontSize":"huge"} -->
<h1 class="wp-block-heading has-on-ink-color has-text-color has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'Numbers that speak for themselves', 'Hero stats heading', 'brightfold' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"on-ink-muted","fontSize":"large"} -->
<p class="has-on-ink-muted-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Teams of every size launch with Brightfold to ship faster and keep their sites fast long after launch day.', 'Hero stats description', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'See case studies', 'Hero stats primary button', 'brightfold' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"on-ink","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-on-ink-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'Talk to sales', 'Hero stats secondary button', 'brightfold' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","className":"is-style-framed"} -->
<figure class="wp-block-image size-large is-style-framed"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/laptop-notebook.webp' ); ?>" alt="<?php echo esc_attr_x( 'Laptop, notebook and coffee on a bright desk', 'Image alt text', 'brightfold' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"style":{"border":{"top":{"color":"#ffffff26","width":"1px","style":"solid"}},"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:#ffffff26;border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"on-ink","fontSize":"xxx-large"} -->
<p class="brightfold-stat has-on-ink-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '320+', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"on-ink-muted","fontSize":"small"} -->
<p class="has-on-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Sites launched', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"on-ink","fontSize":"xxx-large"} -->
<p class="brightfold-stat has-on-ink-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '99.9%', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"on-ink-muted","fontSize":"small"} -->
<p class="has-on-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Uptime average', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"on-ink","fontSize":"xxx-large"} -->
<p class="brightfold-stat has-on-ink-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '18k', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"on-ink-muted","fontSize":"small"} -->
<p class="has-on-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Active editors', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-stat","style":{"typography":{"fontWeight":"800","letterSpacing":"-0.02em","lineHeight":"1.1"}},"textColor":"on-ink","fontSize":"xxx-large"} -->
<p class="brightfold-stat has-on-ink-color has-text-color has-xxx-large-font-size" style="font-weight:800;letter-spacing:-0.02em;line-height:1.1"><?php echo esc_html_x( '40+', 'Stat number', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"on-ink-muted","fontSize":"small"} -->
<p class="has-on-ink-muted-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Countries served', 'Stat label', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
