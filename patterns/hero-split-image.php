<?php
/**
 * Title: Hero with Split Image Collage
 * Slug: rivoframe/hero-split-image
 * Categories: rivoframe, rivoframe-hero
 * Keywords: hero, banner, collage, gallery, stats
 * Description: A light hero with an offset photo collage on one side and heading, description, and inline stats on the other.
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

        <!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">

            <!-- wp:group {"style":{"spacing":{"padding":"var:preset|spacing|20"},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"primary-light","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-primary-light-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding:var(--wp--preset--spacing--20)">

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                <div class="wp-block-columns">

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
                        <div class="wp-block-group">
                            <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/workspace-tablet.webp' ); ?>" alt="<?php echo esc_attr_x( 'Keyboard, drawing tablet and mouse on a wooden desk', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                            <!-- /wp:image -->
                            <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/workspace-bright.webp' ); ?>" alt="<?php echo esc_attr_x( 'Bright workspace with a laptop, coffee and flowers', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                            <!-- /wp:image -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:spacer {"height":"var:preset|spacing|60"} -->
                        <div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div>
                        <!-- /wp:spacer -->
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
                        <div class="wp-block-group">
                            <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/orchid.webp' ); ?>" alt="<?php echo esc_attr_x( 'White orchid on a desk', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                            <!-- /wp:image -->
                            <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/typing.webp' ); ?>" alt="<?php echo esc_attr_x( 'Hands typing on a keyboard at a wooden desk', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                            <!-- /wp:image -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                </div>
                <!-- /wp:columns -->

            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">

            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"primary","fontSize":"small"} -->
            <p class="has-primary-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:600;letter-spacing:0.06em;text-transform:uppercase"><?php echo esc_html_x( 'How we work', 'Hero split-image eyebrow', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":1,"style":{"typography":{"fontWeight":"800"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"fontSize":"xxx-large"} -->
            <h1 class="wp-block-heading has-xxx-large-font-size" style="margin-bottom:var(--wp--preset--spacing--30);font-weight:800"><?php echo esc_html_x( 'A Studio Built Around Your Workflow', 'Hero split-image heading', 'rivoframe' ); ?></h1>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"textColor":"foreground-light"} -->
            <p class="has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'From first sketch to shipped site, every step happens in one place — no handoffs, no lost context, no surprises.', 'Hero split-image description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
            <div class="wp-block-columns">

                <!-- wp:column -->
                <div class="wp-block-column">
                    <!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"foreground"} -->
                    <p class="has-foreground-color has-text-color" style="margin-bottom:0;font-size:2rem;font-weight:800"><?php echo esc_html_x( '12', 'Inline stat number', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                    <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Years of practice', 'Inline stat label', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column">
                    <!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"foreground"} -->
                    <p class="has-foreground-color has-text-color" style="margin-bottom:0;font-size:2rem;font-weight:800"><?php echo esc_html_x( '96%', 'Inline stat number', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                    <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Client retention', 'Inline stat label', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column">
                    <!-- wp:paragraph {"style":{"typography":{"fontSize":"2rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"foreground"} -->
                    <p class="has-foreground-color has-text-color" style="margin-bottom:0;font-size:2rem;font-weight:800"><?php echo esc_html_x( '180+', 'Inline stat number', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                    <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Projects delivered', 'Inline stat label', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:column -->

            </div>
            <!-- /wp:columns -->

            <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
            <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
                <!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Start a Project', 'Hero split-image button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
