<?php
/**
 * Title: Testimonials
 * Slug: brightfold/testimonials
 * Categories: brightfold, brightfold-cards
 * Keywords: testimonials, reviews, quotes, social proof
 * Description: Three review cards with a star rating, quote and the reviewer’s initials, name and role.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-alt-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'Reviews', 'Testimonials eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Loved by the teams who use it', 'Testimonials heading', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'A few words from people who launched with us this year.', 'Testimonials description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.65"}},"textColor":"foreground","fontSize":"medium"} -->
<p class="has-foreground-color has-text-color has-medium-font-size" style="line-height:1.65"><?php echo esc_html_x( 'Setting up the site took an afternoon instead of a week. The patterns covered almost everything we needed.', 'Testimonial quote', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"primary","textColor":"on-primary"} -->
<p class="brightfold-avatar has-on-primary-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'AO', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Amara Osei', 'Testimonial author name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Product Lead, Northwind', 'Testimonial author role', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.65"}},"textColor":"foreground","fontSize":"medium"} -->
<p class="has-foreground-color has-text-color has-medium-font-size" style="line-height:1.65"><?php echo esc_html_x( 'Our editors picked it up immediately. Nothing is hidden behind a page builder, it just works the way the docs say.', 'Testimonial quote', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"secondary","textColor":"on-primary"} -->
<p class="brightfold-avatar has-on-primary-color has-secondary-background-color has-text-color has-background"><?php echo esc_html_x( 'DM', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Diego Marchetti', 'Testimonial author name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Editor, Fieldnotes Magazine', 'Testimonial author role', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /-->

<!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"18px"}},"textColor":"accent"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.65"}},"textColor":"foreground","fontSize":"medium"} -->
<p class="has-foreground-color has-text-color has-medium-font-size" style="line-height:1.65"><?php echo esc_html_x( 'Fast, accessible and easy to hand off to a client. The colour styles let us rebrand without rewriting any CSS.', 'Testimonial quote', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"brightfold-avatar","backgroundColor":"ink","textColor":"on-ink"} -->
<p class="brightfold-avatar has-on-ink-color has-ink-background-color has-text-color has-background"><?php echo esc_html_x( 'PR', 'Avatar initials', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"2px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Priya Raghunathan', 'Testimonial author name', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Founder, Litmus Studio', 'Testimonial author role', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
