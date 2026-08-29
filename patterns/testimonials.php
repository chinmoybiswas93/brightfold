<?php
/**
 * Title: Testimonials
 * Slug: rivoframe/testimonials
 * Categories: rivoframe, rivoframe-cards
 * Keywords: testimonials, quotes, reviews, social proof
 * Description: A three-column grid of customer testimonials with names and roles.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-alt-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
    <div class="wp-block-group alignwide">

    <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
    <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'What people say', 'Testimonials heading', 'rivoframe' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Trusted by teams building on WordPress every day.', 'Testimonials description', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border","backgroundColor":"background","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-border-color has-border-border-color has-background-background-color has-background" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

                <!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"accent"} -->
                <p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30);font-size:2rem;line-height:1">★★★★★</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
                <p style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Setting up the site took an afternoon instead of a week. The block patterns covered almost everything we needed out of the box.', 'Testimonial quote', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}},"fontSize":"small"} -->
                <p class="has-small-font-size" style="margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Amara Osei', 'Testimonial author name', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Product Lead, Northwind', 'Testimonial author role', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border","backgroundColor":"background","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-border-color has-border-border-color has-background-background-color has-background" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

                <!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"accent"} -->
                <p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30);font-size:2rem;line-height:1">★★★★★</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
                <p style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Our editors picked it up immediately. Nothing is hidden behind a page builder, so the Site Editor just works the way the docs say it should.', 'Testimonial quote', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}},"fontSize":"small"} -->
                <p class="has-small-font-size" style="margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Diego Marchetti', 'Testimonial author name', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Editor, Fieldnotes Magazine', 'Testimonial author role', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border","backgroundColor":"background","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-border-color has-border-border-color has-background-background-color has-background" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

                <!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"accent"} -->
                <p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30);font-size:2rem;line-height:1">★★★★★</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
                <p style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Fast, accessible, and easy to hand off to a client. The style variations mean we can rebrand a site without rewriting any CSS.', 'Testimonial quote', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}},"fontSize":"small"} -->
                <p class="has-small-font-size" style="margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Priya Raghunathan', 'Testimonial author name', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Founder, Litmus Studio', 'Testimonial author role', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->

            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
