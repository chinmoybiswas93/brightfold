<?php
/**
 * Title: Contact Page
 * Slug: brightfold/page-contact
 * Categories: brightfold-pages
 * Keywords: contact, page, address, email, phone
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 * Description: A full contact page: heading band, address, email, phone and opening hours cards, questions and a call to action. Works best with the Full width, no title template.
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
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'Contact', 'Page layout eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center","fontWeight":"800","letterSpacing":"-0.03em"}},"fontSize":"huge"} -->
<h1 class="wp-block-heading has-text-align-center has-huge-font-size" style="font-weight:800;letter-spacing:-0.03em"><?php echo esc_html_x( 'Let’s talk about your project', 'Page layout title', 'brightfold' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Questions, projects or just a hello. We usually reply within one business day.', 'Page layout intro', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/map-marker","className":"is-style-badge"} /-->

<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Visit us', 'Contact card title', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( '123 Example Street, Suite 400, Springfield', 'Contact address', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/envelope","className":"is-style-badge"} /-->

<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Write to us', 'Contact card title', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'hello@example.com', 'Contact email', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/mobile","className":"is-style-badge"} /-->

<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Call us', 'Contact card title', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( '+1 (555) 010-0000', 'Contact phone', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/scheduled","className":"is-style-badge"} /-->

<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Opening hours', 'Contact card title', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Monday to Friday, 9am to 5pm', 'Contact hours', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"brightfold/faq"} /-->

<!-- wp:pattern {"slug":"brightfold/call-to-action"} /-->
