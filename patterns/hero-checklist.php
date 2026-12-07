<?php
/**
 * Title: Hero with Checklist
 * Slug: rivoframe/hero-checklist
 * Categories: rivoframe, rivoframe-hero
 * Keywords: hero, banner, checklist, benefits, gallery
 * Description: A hero pairing a heading and checkmark benefit list with a staggered photo gallery.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

    <!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|80"}}}} -->
    <div class="wp-block-columns alignwide are-vertically-aligned-center">

        <!-- wp:column {"verticalAlignment":"center"} -->
        <div class="wp-block-column is-vertically-aligned-center">

            <!-- wp:heading {"level":1,"style":{"typography":{"fontWeight":"800"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"xxx-large"} -->
            <h1 class="wp-block-heading has-xxx-large-font-size" style="margin-bottom:var(--wp--preset--spacing--30);font-weight:800"><?php echo esc_html_x( 'Everything You Need, Nothing You Don’t', 'Hero checklist heading', 'rivoframe' ); ?></h1>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"foreground-light"} -->
            <p class="has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html_x( 'RivoFrame handles the fundamentals so your team can spend its time on the parts of the site that actually matter.', 'Hero checklist description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:list {"className":"is-style-checkmark-list","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
            <ul class="is-style-checkmark-list" style="margin-bottom:var(--wp--preset--spacing--40)"><li><?php echo esc_html_x( 'Ready-made patterns for every common section', 'Hero checklist item', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'No plugin lock-in or CPT dependencies', 'Hero checklist item', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Accessible, semantic markup by default', 'Hero checklist item', 'rivoframe' ); ?></li></ul>
            <!-- /wp:list -->

            <!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Explore Patterns', 'Hero checklist button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"textColor":"secondary","fontSize":"small"} -->
            <p class="has-secondary-color has-text-color has-small-font-size" style="margin-top:var(--wp--preset--spacing--30);font-weight:600"><?php echo esc_html_x( 'Trusted by 300+ teams who switched this year', 'Hero checklist trust line', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center"} -->
        <div class="wp-block-column is-vertically-aligned-center">

            <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
            <div class="wp-block-columns">

                <!-- wp:column -->
                <div class="wp-block-column">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"style":{"spacing":{"padding":"var:preset|spacing|10"},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"primary-light","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group has-primary-light-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding:var(--wp--preset--spacing--10)">
                            <!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/typing.webp' ); ?>" alt="<?php echo esc_attr_x( 'Hands typing on a keyboard at a wooden desk', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:3/4;object-fit:cover"/></figure>
                            <!-- /wp:image -->
                        </div>
                        <!-- /wp:group -->
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"className":"rivoframe-avatar is-small","backgroundColor":"primary","textColor":"background"} -->
                            <p class="rivoframe-avatar is-small has-background-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'NF', 'Avatar initials', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0","top":"0"}}},"fontSize":"small"} -->
                            <p class="has-small-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Noor Farah', 'Gallery caption name', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column">
                    <!-- wp:spacer {"height":"var:preset|spacing|60"} -->
                    <div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div>
                    <!-- /wp:spacer -->
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"style":{"spacing":{"padding":"var:preset|spacing|10"},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"primary-light","layout":{"type":"constrained"}} -->
                        <div class="wp-block-group has-primary-light-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding:var(--wp--preset--spacing--10)">
                            <!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/planning.webp' ); ?>" alt="<?php echo esc_attr_x( 'Laptop, notebook and sticky notes on a desk', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:3/4;object-fit:cover"/></figure>
                            <!-- /wp:image -->
                        </div>
                        <!-- /wp:group -->
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"className":"rivoframe-avatar is-small","backgroundColor":"secondary","textColor":"background"} -->
                            <p class="rivoframe-avatar is-small has-background-color has-secondary-background-color has-text-color has-background"><?php echo esc_html_x( 'EN', 'Avatar initials', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0","top":"0"}}},"fontSize":"small"} -->
                            <p class="has-small-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Elias Novak', 'Gallery caption name', 'rivoframe' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:column -->

            </div>
            <!-- /wp:columns -->

        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
