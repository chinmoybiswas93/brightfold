<?php
/**
 * Title: Card Grid
 * Slug: brightfold/card-grid
 * Categories: brightfold, brightfold-cards
 * Keywords: cards, grid, features, services
 * Description: A section intro above six feature cards, each with an icon, title and short description.
 *
 * @package Brightfold
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-pill","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-pill"><?php echo esc_html_x( 'Features', 'Features eyebrow', 'brightfold' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Everything you need to launch', 'Features heading', 'brightfold' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"foreground-light","fontSize":"large"} -->
<p class="has-text-align-center has-foreground-light-color has-text-color has-large-font-size"><?php echo esc_html_x( 'Sensible defaults, polished sections and room to make it yours.', 'Features description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/chart-bar","className":"is-style-badge"} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Fast by default', 'Feature title', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'No page builder and no heavy scripts, so pages load quickly on any connection.', 'Feature description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/styles","className":"is-style-badge"} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Your brand, your way', 'Feature title', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Change colours, fonts and spacing for the whole site in one place.', 'Feature description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/mobile","className":"is-style-badge"} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Looks right everywhere', 'Feature title', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Every section adapts to phones, tablets and wide screens without extra work.', 'Feature description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/shield","className":"is-style-badge"} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Built on WordPress', 'Feature title', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Core blocks only, so your content stays portable and secure with every update.', 'Feature description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/search","className":"is-style-badge"} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Ready for search', 'Feature title', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Clean markup and real headings help search engines understand each page.', 'Feature description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:icon {"icon":"core/comment","className":"is-style-badge"} /-->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html_x( 'Help when you need it', 'Feature title', 'brightfold' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"foreground-light"} -->
<p class="has-foreground-light-color has-text-color"><?php echo esc_html_x( 'Clear documentation and a friendly support forum for every question.', 'Feature description', 'brightfold' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
