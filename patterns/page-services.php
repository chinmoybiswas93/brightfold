<?php
/**
 * Title: Services Page
 * Slug: rivoframe/page-services
 * Categories: rivoframe-pages
 * Keywords: services, page, process, pricing, faq
 * Description: A full services page: page header, service cards, a four-step process, pricing, FAQ and a call to action. Works best with the Full width, no title template.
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
    <h1 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Services', 'Page layout title', 'rivoframe' ); ?></h1>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html_x( 'Strategy, design and development, shaped around what your business needs.', 'Page layout intro', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"rivoframe/card-grid"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">
    <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
    <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'How we work', 'Process section heading', 'rivoframe' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'A clear, four-step process from first call to launch.', 'Process section description', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( '01', 'Process step number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Discover', 'Process step title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'We learn your goals, audience and constraints.', 'Process step description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( '02', 'Process step number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Design', 'Process step title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'We shape the structure, look and content together.', 'Process step description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( '03', 'Process step number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Build', 'Process step title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'We develop, test and refine every page.', 'Process step description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:paragraph {"className":"is-style-eyebrow","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
            <p class="is-style-eyebrow" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( '04', 'Process step number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|10"}}}} -->
            <h3 class="wp-block-heading has-medium-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--10)"><?php echo esc_html_x( 'Launch', 'Process step title', 'rivoframe' ); ?></h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small","style":{"spacing":{"margin":{"top":"0"}}}} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'We go live and keep improving with you.', 'Process step description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"rivoframe/pricing"} /-->

<!-- wp:pattern {"slug":"rivoframe/faq"} /-->

<!-- wp:pattern {"slug":"rivoframe/call-to-action"} /-->
