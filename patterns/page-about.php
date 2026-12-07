<?php
/**
 * Title: About Page
 * Slug: brightfold/page-about
 * Categories: brightfold-pages
 * Keywords: about, page, team, story
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 * Description: A full about page: heading band, story with photo, figures, team, a client quote and a call to action. Works best with the Full width, no title template.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"gradient":"soft-glow","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-glow-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--90);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'About', 'Page layout eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.03em"}},"fontSize":"huge"} -->
<h1 class="wp-block-heading has-text-align-center has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'We build calm, fast websites', 'Page layout title', 'brightfold' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'A small studio for people who care about the details, from the first sketch to long after launch.', 'Page layout intro', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"brightfold/two-column-text-image"} /-->

<!-- wp:pattern {"slug":"brightfold/stats-band"} /-->

<!-- wp:pattern {"slug":"brightfold/team-members"} /-->

<!-- wp:pattern {"slug":"brightfold/testimonial-quote"} /-->

<!-- wp:pattern {"slug":"brightfold/call-to-action"} /-->
