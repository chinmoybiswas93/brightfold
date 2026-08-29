<?php
/**
 * Title: Team Members
 * Slug: rivoframe/team-members
 * Categories: rivoframe, rivoframe-cards
 * Keywords: team, people, staff, about, members
 * Description: A four-column grid of team members with photo placeholders, names, and roles.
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

    <!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
    <h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Meet the team', 'Team heading', 'rivoframe' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}},"textColor":"foreground-light"} -->
    <p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--60)"><?php echo esc_html_x( 'The people behind the work.', 'Team description', 'rivoframe' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
    <div class="wp-block-columns">

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group">
                <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img alt="" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
                <h3 class="wp-block-heading has-large-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php echo esc_html_x( 'Rosa Delgado', 'Team member name', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Creative Director', 'Team member role', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group">
                <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img alt="" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
                <h3 class="wp-block-heading has-large-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php echo esc_html_x( 'Kwame Boateng', 'Team member name', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Lead Engineer', 'Team member role', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group">
                <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img alt="" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
                <h3 class="wp-block-heading has-large-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php echo esc_html_x( 'Marta Kowalczyk', 'Team member name', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Content Strategist', 'Team member role', 'rivoframe' ); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
            <div class="wp-block-group">
                <!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","style":{"border":{"radius":"var:custom|border|radius"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img alt="" style="border-radius:var(--wp--custom--border--radius);aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                <!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"}}}} -->
                <h3 class="wp-block-heading has-large-font-size" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0"><?php echo esc_html_x( 'Tobias Lindqvist', 'Team member name', 'rivoframe' ); ?></h3>
                <!-- /wp:heading -->
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0"}}},"textColor":"foreground-light","fontSize":"small"} -->
                <p class="has-foreground-light-color has-text-color has-small-font-size" style="margin-top:0"><?php echo esc_html_x( 'Support Lead', 'Team member role', 'rivoframe' ); ?></p>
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
