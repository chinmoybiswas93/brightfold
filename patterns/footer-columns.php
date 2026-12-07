<?php
/**
 * Title: Footer (Columns)
 * Slug: rivoframe/footer-columns
 * Categories: footer, rivoframe
 * Keywords: footer, columns, links, social, colophon
 * Block Types: core/template-part/footer
 * Viewport Width: 1400
 * Description: A footer with the site title, tagline and social links, three link columns and a colophon row.
 *
 * @package RivoFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"top":{"color":"var:preset|color|line","width":"1px","style":"solid"}}},"backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background-alt-background-color has-background" style="border-top-color:var(--wp--preset--color--line);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"rivoframe-branding","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group rivoframe-branding"><!-- wp:site-logo {"width":40} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fixed","flexSize":"320px"}},"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Calm, fast websites for small teams. Built on WordPress, ready for your content.', 'Footer tagline', 'rivoframe' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"foreground-light","iconColorValue":"#3a4f66","size":"has-small-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<ul class="wp-block-social-links has-small-icon-size has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"github"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:700"><?php echo esc_html_x( 'Product', 'Footer column heading', 'rivoframe' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-rivoframe-plain","style":{"spacing":{"padding":{"left":"0"}}},"fontSize":"small"} -->
<ul style="padding-left:0" class="wp-block-list is-style-rivoframe-plain has-small-font-size"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Features', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Pricing', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Layouts', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Changelog', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:700"><?php echo esc_html_x( 'Company', 'Footer column heading', 'rivoframe' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-rivoframe-plain","style":{"spacing":{"padding":{"left":"0"}}},"fontSize":"small"} -->
<ul style="padding-left:0" class="wp-block-list is-style-rivoframe-plain has-small-font-size"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'About', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Team', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Careers', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Contact', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"textColor":"foreground","fontSize":"small"} -->
<p class="has-foreground-color has-text-color has-small-font-size" style="font-weight:700"><?php echo esc_html_x( 'Resources', 'Footer column heading', 'rivoframe' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-rivoframe-plain","style":{"spacing":{"padding":{"left":"0"}}},"fontSize":"small"} -->
<ul style="padding-left:0" class="wp-block-list is-style-rivoframe-plain has-small-font-size"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Blog', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Help center', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Privacy', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Terms', 'Footer link', 'rivoframe' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"className":"is-style-wide","backgroundColor":"line"} -->
<hr class="wp-block-separator has-text-color has-line-color has-alpha-channel-opacity has-line-background-color has-background is-style-wide"/>
<!-- /wp:separator -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html( sprintf( /* translators: %s: current year */ _x( '© %s · Built with WordPress · Powered by RivoFrame', 'Footer colophon', 'rivoframe' ), gmdate( 'Y' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"small"} -->
<p class="has-foreground-light-color has-text-color has-small-font-size"><?php echo esc_html_x( 'Made with care for the open web.', 'Footer note', 'rivoframe' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
