<?php
/**
 * Title: Footer
 * Slug: rivoframe/footer
 * Categories: footer, rivoframe
 * Block Types: core/template-part/footer
 * Keywords: footer, colophon, minimal, bar
 * Description: Slim footer bar with a single colophon line.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background-alt-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">

    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

        <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"typography":{"fontSize":"var:preset|font-size|small"}},"textColor":"foreground-light"} -->
        <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:var(--wp--preset--font-size--small)"><?php echo esc_html_x( '© 2026 · Built with WordPress · Powered by RivoFrame', 'Footer colophon', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
