<?php
/**
 * Title: Call to Action with Social Proof
 * Slug: rivoframe/cta-social-proof
 * Categories: rivoframe, rivoframe-cta
 * Keywords: call to action, cover, avatars, social proof
 * Description: A full-bleed dark call-to-action banner with an overlapping avatar stack for social proof.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- wp:cover {"overlayColor":"foreground","isUserOverlayColor":true,"minHeight":420,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"var:custom|border|radius"}}} -->
<div class="wp-block-cover alignfull has-custom-border" style="border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50);min-height:420px">
    <span aria-hidden="true" class="wp-block-cover__background has-foreground-background-color has-background-dim-100 has-background-dim"></span>
    <div class="wp-block-cover__inner-container">

        <!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
        <div class="wp-block-group alignwide">

            <!-- wp:group {"style":{"spacing":{"blockGap":"0","margin":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
            <div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--30)">
                <!-- wp:paragraph {"className":"rivoframe-avatar has-accent-ring","backgroundColor":"primary","textColor":"background"} -->
                <p class="rivoframe-avatar has-accent-ring has-background-color has-primary-background-color has-text-color has-background"><?php echo esc_html_x( 'AK', 'Avatar initials', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"rivoframe-avatar has-accent-ring","style":{"spacing":{"margin":{"left":"-16px"}}},"backgroundColor":"foreground","textColor":"background"} -->
                <p class="rivoframe-avatar has-accent-ring has-background-color has-foreground-background-color has-text-color has-background" style="margin-left:-16px"><?php echo esc_html_x( 'MR', 'Avatar initials', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"rivoframe-avatar has-accent-ring","style":{"spacing":{"margin":{"left":"-16px"}}},"backgroundColor":"secondary","textColor":"background"} -->
                <p class="rivoframe-avatar has-accent-ring has-background-color has-secondary-background-color has-text-color has-background" style="margin-left:-16px"><?php echo esc_html_x( 'JS', 'Avatar initials', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
                <!-- wp:paragraph {"className":"rivoframe-avatar has-accent-ring","style":{"spacing":{"margin":{"left":"-16px"}}},"backgroundColor":"primary","textColor":"background"} -->
                <p class="rivoframe-avatar has-accent-ring has-background-color has-primary-background-color has-text-color has-background" style="margin-left:-16px"><?php echo esc_html_x( 'LT', 'Avatar initials', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"background","fontSize":"small"} -->
            <p class="has-text-align-center has-background-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:600"><?php echo esc_html_x( 'Joined by 2,400+ builders this year', 'CTA social proof label', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"800"}},"textColor":"background","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-background-color has-text-color has-xx-large-font-size" style="font-weight:800"><?php echo esc_html_x( 'Ready to Launch Your Next Project?', 'CTA social proof heading', 'rivoframe' ); ?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|50"}}},"textColor":"background"} -->
            <p class="has-text-align-center has-background-color has-text-color" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Get a working site in days, not months, without giving up control of your design.', 'CTA social proof description', 'rivoframe' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"background","textColor":"foreground","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-foreground-color has-background-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Start Your Project', 'CTA social proof button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"is-style-outline","style":{"border":{"radius":"var:custom|border|radius"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-background-color has-text-color has-link-color wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'See Pricing', 'CTA social proof button', 'rivoframe' ); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

        </div>
        <!-- /wp:group -->

    </div>
</div>
<!-- /wp:cover -->
