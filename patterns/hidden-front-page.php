<?php
/**
 * Title: Front page
 * Slug: brightfold/hidden-front-page
 * Inserter: no
 * Description: Landing page shown on the front page when it lists the latest posts.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:pattern {"slug":"brightfold/hero-banner"} /-->

<!-- wp:pattern {"slug":"brightfold/logo-strip"} /-->

<!-- wp:pattern {"slug":"brightfold/card-grid"} /-->

<!-- wp:pattern {"slug":"brightfold/features-alternating"} /-->

<!-- wp:pattern {"slug":"brightfold/stats-band"} /-->

<!-- wp:pattern {"slug":"brightfold/testimonials"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-alt-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'From the blog', 'Latest posts eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Latest articles', 'Latest posts heading', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Notes on design, content and running a website.', 'Latest posts description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":12,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","width":"100%","style":{"border":{"radius":"12px"}}} /-->

<!-- wp:post-terms {"term":"category","className":"is-style-eyebrow","style":{"typography":{"textTransform":"uppercase"}}} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"foreground-light","fontSize":"small"} /-->

<!-- wp:post-date {"style":{"typography":{"fontWeight":"500"}},"textColor":"foreground-light","fontSize":"x-small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Your first posts will appear here.', 'No posts message', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"brightfold/call-to-action"} /-->
