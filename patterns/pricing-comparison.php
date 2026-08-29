<?php
/**
 * Title: Pricing Comparison
 * Slug: rivoframe/pricing-comparison
 * Categories: rivoframe, rivoframe-cards
 * Keywords: pricing, plans, comparison, rows
 * Description: A sidebar intro paired with stacked horizontal pricing rows, one plan highlighted.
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

    <!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|70"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-top">

        <!-- wp:column {"verticalAlignment":"top","width":"30%"} -->
        <div class="wp-block-column is-vertically-aligned-top" style="flex-basis:30%">

            <!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
            <h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html_x( 'Plans That Scale With You', 'Pricing comparison heading', 'rivoframe' ); ?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"foreground-light"} -->
            <p class="has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'Switch or cancel anytime. Every plan includes updates, backups, and access to the pattern library.', 'Pricing comparison description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical"}} -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Compare all features', 'Pricing comparison button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"is-style-outline","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Talk to sales', 'Pricing comparison button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"top"} -->
        <div class="wp-block-column is-vertically-aligned-top">

            <!-- wp:group {"style":{"spacing":{"padding":"var:preset|spacing|30","blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"surface","layout":{"type":"default"}} -->
            <div class="wp-block-group has-surface-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding:var(--wp--preset--spacing--30)">

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"2px"}},"borderColor":"primary","backgroundColor":"primary","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-border-color has-primary-border-color has-primary-background-color has-background" style="border-width:2px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">

                    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                    <div class="wp-block-columns are-vertically-aligned-center">

                        <!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
                        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"padding":{"top":"var:preset|spacing|10","bottom":"var:preset|spacing|10","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}},"border":{"radius":"999px"}},"backgroundColor":"accent","textColor":"foreground","fontSize":"xx-small"} -->
                            <p class="has-foreground-color has-accent-background-color has-text-color has-background has-xx-small-font-size" style="border-radius:999px;padding-top:var(--wp--preset--spacing--10);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--10);padding-left:var(--wp--preset--spacing--20);font-weight:700;letter-spacing:0.06em;text-transform:uppercase"><?php echo esc_html_x( 'Recommended', 'Pricing row badge', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0","top":"var:preset|spacing|10"}}},"textColor":"background","fontSize":"medium"} -->
                            <p class="has-background-color has-text-color has-medium-font-size" style="margin-top:var(--wp--preset--spacing--10);margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Growth', 'Pricing row plan name', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                            <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.75rem","fontWeight":"700"},"spacing":{"margin":{"top":"0"}}},"textColor":"background"} -->
                            <p class="has-background-color has-text-color" style="margin-top:0;font-size:1.75rem;font-weight:700"><?php echo esc_html_x( '$79/mo', 'Pricing row amount', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column {"verticalAlignment":"center"} -->
                        <div class="wp-block-column is-vertically-aligned-center">
                            <!-- wp:list {"className":"is-style-checkmark-list","textColor":"background","fontSize":"small"} -->
                            <ul class="is-style-checkmark-list has-background-color has-text-color has-small-font-size"><li><?php echo esc_html_x( 'Unlimited pages', 'Pricing row feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Priority email support', 'Pricing row feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Team collaboration', 'Pricing row feature', 'rivoframe' ); ?></li></ul>
                            <!-- /wp:list -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column {"verticalAlignment":"center","width":"20%"} -->
                        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%">
                            <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                            <div class="wp-block-buttons">
                                <!-- wp:button {"backgroundColor":"background","textColor":"primary","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                                <div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-background-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Start Growth', 'Pricing row button', 'rivoframe' ); ?></a></div>
                                <!-- /wp:button -->
                            </div>
                            <!-- /wp:buttons -->
                        </div>
                        <!-- /wp:column -->

                    </div>
                    <!-- /wp:columns -->

                </div>
                <!-- /wp:group -->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">

                    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                    <div class="wp-block-columns are-vertically-aligned-center">

                        <!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
                        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0"}}},"fontSize":"medium"} -->
                            <p class="has-medium-font-size" style="margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Scale', 'Pricing row plan name', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                            <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.75rem","fontWeight":"700"},"spacing":{"margin":{"top":"0"}}},"textColor":"foreground"} -->
                            <p class="has-foreground-color has-text-color" style="margin-top:0;font-size:1.75rem;font-weight:700"><?php echo esc_html_x( '$149/mo', 'Pricing row amount', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column {"verticalAlignment":"center"} -->
                        <div class="wp-block-column is-vertically-aligned-center">
                            <!-- wp:list {"className":"is-style-checkmark-list","fontSize":"small"} -->
                            <ul class="is-style-checkmark-list has-small-font-size"><li><?php echo esc_html_x( 'Everything in Growth', 'Pricing row feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Dedicated onboarding', 'Pricing row feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Custom integrations', 'Pricing row feature', 'rivoframe' ); ?></li></ul>
                            <!-- /wp:list -->
                        </div>
                        <!-- /wp:column -->

                        <!-- wp:column {"verticalAlignment":"center","width":"20%"} -->
                        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%">
                            <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
                            <div class="wp-block-buttons">
                                <!-- wp:button {"backgroundColor":"surface","textColor":"foreground","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                                <div class="wp-block-button"><a class="wp-block-button__link has-foreground-color has-surface-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Start Scale', 'Pricing row button', 'rivoframe' ); ?></a></div>
                                <!-- /wp:button -->
                            </div>
                            <!-- /wp:buttons -->
                        </div>
                        <!-- /wp:column -->

                    </div>
                    <!-- /wp:columns -->

                </div>
                <!-- /wp:group -->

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
