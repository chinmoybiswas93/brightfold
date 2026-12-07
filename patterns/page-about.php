<?php
/**
 * Title: About Page
 * Slug: rivoframe/page-about
 * Categories: rivoframe-pages
 * Keywords: about, page, team, story
 * Description: A full about page: page header, story with image, team, testimonial and a call to action. Works best with the Full width, no title template.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

    <!-- wp:heading {"textAlign":"center","level":1} -->
    <h1 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'About us', 'Page layout title', 'rivoframe' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html_x( 'We are a small team that builds calm, fast websites for people who care about the details.', 'Page layout intro', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"rivoframe/two-column-text-image"} /-->

<!-- wp:pattern {"slug":"rivoframe/team-members"} /-->

<!-- wp:pattern {"slug":"rivoframe/testimonial-quote"} /-->

<!-- wp:pattern {"slug":"rivoframe/call-to-action"} /-->
