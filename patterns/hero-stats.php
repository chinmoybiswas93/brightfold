<?php
/**
 * Title: Hero with Stats
 * Slug: rivoframe/hero-stats
 * Categories: rivoframe, rivoframe-hero, featured
 * Keywords: hero, banner, stats, counters, dark
 * Description: A dark full-width hero with heading, image, and a stat-counter row.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"foreground","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-foreground-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">

    <!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|80"},"margin":{"bottom":"var:preset|spacing|70"}}}} -->
    <div class="wp-block-columns alignwide are-vertically-aligned-center" style="margin-bottom:var(--wp--preset--spacing--70)">

        <!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">

            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background","fontSize":"small"} -->
            <p class="has-background-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:600;letter-spacing:0.06em;text-transform:uppercase"><?php echo esc_html_x( 'Proven at scale', 'Hero stats eyebrow', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":1,"style":{"typography":{"fontWeight":"800"}},"textColor":"background","fontSize":"xxx-large"} -->
            <h1 class="wp-block-heading has-background-color has-text-color has-xxx-large-font-size" style="font-weight:800"><?php echo esc_html_x( 'Numbers That Speak for Themselves', 'Hero stats heading', 'rivoframe' ); ?></h1>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40"}},"typography":{"fontSize":"var:preset|font-size|medium"}},"textColor":"background"} -->
            <p class="has-background-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--40);font-size:var(--wp--preset--font-size--medium)"><?php echo esc_html_x( 'Teams of every size trust RivoFrame to ship faster and keep their site running smoothly long after launch.', 'Hero stats description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"background","textColor":"foreground","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-foreground-color has-background-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'See Case Studies', 'Hero stats button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"is-style-outline","style":{"border":{"radius":"var:custom|border|radius"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-background-color has-text-color has-link-color wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Contact Sales', 'Hero stats button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
            <!-- wp:group {"style":{"spacing":{"padding":"var:preset|spacing|20"},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"primary-dark","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-primary-dark-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding:var(--wp--preset--spacing--20)">
                <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/workspace-bright.webp' ); ?>" alt="<?php echo esc_attr_x( 'Bright workspace with a laptop, coffee and flowers', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","minimumColumnWidth":"11rem"}} -->
    <div class="wp-block-group">

        <!-- wp:group {"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"background"} -->
            <p class="has-text-align-center has-background-color has-text-color" style="margin-bottom:0;font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '320+', 'Stat number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"0"}}},"textColor":"background","fontSize":"small"} -->
            <p class="has-text-align-center has-background-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Sites launched', 'Stat label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"accent"} -->
            <p class="has-text-align-center has-accent-color has-text-color" style="margin-bottom:0;font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '99.9%', 'Stat number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"0"}}},"textColor":"background","fontSize":"small"} -->
            <p class="has-text-align-center has-background-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Uptime average', 'Stat label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"background"} -->
            <p class="has-text-align-center has-background-color has-text-color" style="margin-bottom:0;font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '18k', 'Stat number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"0"}}},"textColor":"background","fontSize":"small"} -->
            <p class="has-text-align-center has-background-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Active editors', 'Stat label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"800"},"spacing":{"margin":{"bottom":"0"}}},"textColor":"background"} -->
            <p class="has-text-align-center has-background-color has-text-color" style="margin-bottom:0;font-size:2.25rem;font-weight:800"><?php echo esc_html_x( '40+', 'Stat number', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
            <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"0"}}},"textColor":"background","fontSize":"small"} -->
            <p class="has-text-align-center has-background-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Countries served', 'Stat label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

    </div>
    <!-- /wp:group -->

</div>
<!-- /wp:group -->
