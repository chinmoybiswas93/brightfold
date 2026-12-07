<?php
/**
 * Title: Testimonial with Portrait
 * Slug: rivoframe/testimonial-quote
 * Categories: rivoframe, rivoframe-cards
 * Keywords: testimonial, quote, portrait, review
 * Description: A large pull-quote testimonial with author attribution beside a tall portrait image.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

    <!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
    <div class="wp-block-columns alignwide are-vertically-aligned-center">

        <!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">

            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.06em"},"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"foreground-light","fontSize":"small"} -->
            <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30);font-weight:600;letter-spacing:0.06em;text-transform:uppercase"><?php echo esc_html_x( 'Featured client — Northwind Studio', 'Testimonial quote client label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"style":{"typography":{"fontSize":"3.5rem","fontWeight":"800","lineHeight":"1"},"spacing":{"margin":{"bottom":"var:preset|spacing|10"}}},"textColor":"accent"} -->
            <p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--10);font-size:3.5rem;font-weight:800;line-height:1">“</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.75rem","fontStyle":"italic","fontWeight":"700","lineHeight":"1.4"},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|border","width":"1px","style":"solid"}},"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"foreground"} -->
            <p class="has-foreground-color has-text-color" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--border);border-bottom-style:solid;border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--40);font-size:1.75rem;font-style:italic;font-weight:700;line-height:1.4"><em><?php echo esc_html_x( 'Switching to RivoFrame cut our build time in half. The patterns already look like a finished site — we just make it ours.', 'Testimonial quote text', 'rivoframe' ); ?></em></p>
            <!-- /wp:paragraph -->

            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
            <div class="wp-block-group">
                <!-- wp:paragraph {"className":"rivoframe-avatar is-large","backgroundColor":"primary","textColor":"background"} -->
                <p class="rivoframe-avatar is-large has-background-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'HO', 'Avatar initials', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group">
                    <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"medium"} -->
                    <p class="has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php echo esc_html_x( 'Halima Osei', 'Testimonial quote author name', 'rivoframe' ); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                    <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><em><?php echo esc_html_x( 'Founder & Creative Director', 'Testimonial quote author role', 'rivoframe' ); ?></em></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
            <!-- wp:group {"style":{"spacing":{"padding":"var:preset|spacing|20"},"border":{"radius":"var:custom|border|radius"}},"backgroundColor":"primary-light","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-primary-light-background-color has-background" style="border-radius:var(--wp--custom--border--radius);padding:var(--wp--preset--spacing--20)">
                <!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/laptop-notebook.webp' ); ?>" alt="<?php echo esc_attr_x( 'Laptop and notebook on a sunlit table', 'Image alt text', 'rivoframe' ); ?>" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:3/4;object-fit:cover"/></figure>
                <!-- /wp:image -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
