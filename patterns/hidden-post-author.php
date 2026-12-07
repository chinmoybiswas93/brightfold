<?php
/**
 * Title: Post author card
 * Slug: brightfold/hidden-post-author
 * Inserter: no
 * Description: Author card at the end of a single post.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"className":"is-style-card brightfold-author-card","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-card brightfold-author-card"><!-- wp:avatar {"size":64,"isLink":true,"style":{"border":{"radius":"999px"}}} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html_x( 'Written by', 'Post author label', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|foreground"}}}},"textColor":"foreground","fontSize":"large"} /-->

<!-- wp:post-author-biography {"textColor":"foreground-light","fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
