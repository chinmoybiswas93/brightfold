<?php
/**
 * Title: FAQ
 * Slug: rivoframe/faq
 * Categories: rivoframe
 * Keywords: faq, questions, answers, accordion, details
 * Description: A list of frequently asked questions using collapsible details blocks.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

    <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
    <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html_x( 'Frequently asked questions', 'Sample heading content', 'rivoframe' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--60)"><?php echo esc_html_x( 'Everything you need to know before getting started.', 'Sample paragraph content', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
    <div class="wp-block-group">

        <!-- wp:details {"summary":"<?php echo esc_attr_x( 'How do I get started?', 'Sample question', 'rivoframe' ); ?>","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border"} -->
        <details class="wp-block-details has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'How do I get started?', 'Sample question', 'rivoframe' ); ?></summary><!-- wp:paragraph {"textColor":"foreground-light"} -->
        <p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Install the theme, open the Site Editor, and start replacing the placeholder content with your own. Every template and template part is editable without touching code.', 'Sample answer', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph --></details>
        <!-- /wp:details -->

        <!-- wp:details {"summary":"<?php echo esc_attr_x( 'Can I change the colors and fonts?', 'Sample question', 'rivoframe' ); ?>","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border"} -->
        <details class="wp-block-details has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'Can I change the colors and fonts?', 'Sample question', 'rivoframe' ); ?></summary><!-- wp:paragraph {"textColor":"foreground-light"} -->
        <p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Yes. Open Appearance → Editor → Styles and pick one of the bundled style variations, or adjust the palette and typography to taste.', 'Sample answer', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph --></details>
        <!-- /wp:details -->

        <!-- wp:details {"summary":"<?php echo esc_attr_x( 'Does it require any plugins?', 'Sample question', 'rivoframe' ); ?>","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border"} -->
        <details class="wp-block-details has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'Does it require any plugins?', 'Sample question', 'rivoframe' ); ?></summary><!-- wp:paragraph {"textColor":"foreground-light"} -->
        <p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'No. The theme is built entirely on core blocks and works on a clean WordPress install with no additional plugins.', 'Sample answer', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph --></details>
        <!-- /wp:details -->

        <!-- wp:details {"summary":"<?php echo esc_attr_x( 'How do I add a custom template?', 'Sample question', 'rivoframe' ); ?>","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border"} -->
        <details class="wp-block-details has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><summary><?php echo esc_html_x( 'How do I add a custom template?', 'Sample question', 'rivoframe' ); ?></summary><!-- wp:paragraph {"textColor":"foreground-light"} -->
        <p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Create the template in the Site Editor, or register one from a plugin with the rivoframe_custom_templates filter and drop the matching HTML file in the templates directory.', 'Sample answer', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph --></details>
        <!-- /wp:details -->

    </div>
    <!-- /wp:group -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
