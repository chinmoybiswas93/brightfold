<?php
/**
 * Title: Why Choose Us
 * Slug: rivoframe/why-choose-us
 * Categories: rivoframe, rivoframe-cta
 * Keywords: benefits, reasons, why choose us, numbered list
 * Description: A centered intro with two buttons above a dark panel of numbered benefit statements.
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

    <!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--20)">
        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"999px"}},"backgroundColor":"primary-light","textColor":"primary-dark","fontSize":"small"} -->
        <p class="has-primary-dark-color has-primary-light-background-color has-text-color has-background has-small-font-size" style="border-radius:999px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--30);font-weight:600;letter-spacing:0.06em;text-transform:uppercase"><?php echo esc_html_x( 'Why choose us', 'Why choose us eyebrow', 'rivoframe' ); ?></p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
    <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Reasons Teams Stay With RivoFrame', 'Why choose us heading', 'rivoframe' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'It is not just what we build — it is how we keep showing up after launch day.', 'Why choose us description', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
    <div class="wp-block-buttons" style="margin-bottom:var(--wp--preset--spacing--60)">
        <!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"var:custom|border|radius"}}} -->
        <div class="wp-block-button"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'View Our Work', 'Why choose us button', 'rivoframe' ); ?></a></div>
        <!-- /wp:button -->
        <!-- wp:button {"className":"is-style-outline","style":{"border":{"radius":"var:custom|border|radius"}}} -->
        <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Book a Call', 'Why choose us button', 'rivoframe' ); ?></a></div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->

    <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"foreground","layout":{"type":"constrained"}} -->
    <div class="wp-block-group has-foreground-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
        <div class="wp-block-columns">

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background-alt"} -->
                <p class="has-background-alt-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '01', 'Numbered benefit index', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background","fontSize":"large"} -->
                <h3 class="wp-block-heading has-background-color has-text-color has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Built to last', 'Numbered benefit title', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background-alt","fontSize":"small"} -->
                <p class="has-background-alt-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'No page builders, no bloat — just standard blocks that keep working through every WordPress update.', 'Numbered benefit description', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"background","fontSize":"small"} -->
                <p class="has-background-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Show more →', 'Numbered benefit link', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
                <p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '02', 'Numbered benefit index', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background","fontSize":"large"} -->
                <h3 class="wp-block-heading has-background-color has-text-color has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Genuinely fast', 'Numbered benefit title', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background-alt","fontSize":"small"} -->
                <p class="has-background-alt-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Lean markup and no render-blocking scripts mean your Core Web Vitals stay green as you grow.', 'Numbered benefit description', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"background","fontSize":"small"} -->
                <p class="has-background-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Show more →', 'Numbered benefit link', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background-alt"} -->
                <p class="has-background-alt-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '03', 'Numbered benefit index', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background","fontSize":"large"} -->
                <h3 class="wp-block-heading has-background-color has-text-color has-large-font-size" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Always supported', 'Numbered benefit title', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background-alt","fontSize":"small"} -->
                <p class="has-background-alt-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'A real person answers every ticket, and our changelog is public so you always know what shipped.', 'Numbered benefit description', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"background","fontSize":"small"} -->
                <p class="has-background-color has-text-color has-small-font-size" style="font-weight:600"><?php echo esc_html_x( 'Show more →', 'Numbered benefit link', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:column -->

        </div>
        <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
