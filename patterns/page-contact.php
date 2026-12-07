<?php
/**
 * Title: Contact Page
 * Slug: rivoframe/page-contact
 * Categories: rivoframe-pages
 * Keywords: contact, page, address, email, phone
 * Description: A full contact page: page header, address, email, phone and opening hours, and a call to action. Works best with the Full width, no title template.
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
    <h1 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Contact', 'Page layout title', 'rivoframe' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html_x( 'Questions, projects or just a hello. We would love to hear from you.', 'Page layout intro', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">
    <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
    <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Get in touch', 'Contact section heading', 'rivoframe' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'We usually reply within one business day.', 'Contact section description', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Address', 'Contact card label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Visit us', 'Contact card title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( '123 Example Street, Suite 400, Springfield', 'Contact address', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Email', 'Contact card label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Write to us', 'Contact card title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'hello@example.com', 'Contact email', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Phone', 'Contact card label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Call us', 'Contact card title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( '+1 (555) 010-0000', 'Contact phone', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Hours', 'Contact card label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Opening hours', 'Contact card title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Monday to Friday, 9am to 5pm', 'Contact hours', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"rivoframe/call-to-action"} /-->
