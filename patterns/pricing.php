<?php
/**
 * Title: Pricing
 * Slug: rivoframe/pricing
 * Categories: rivoframe, rivoframe-cards
 * Keywords: pricing, plans, table, cards
 * Description: A three-card pricing table section for pages.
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
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--20)"><?php echo esc_html_x( 'Pricing Plans', 'Pricing heading', 'rivoframe' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"textColor":"foreground-light"} -->
	<p class="has-text-align-center has-foreground-light-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Choose the plan that best fits your needs.', 'Pricing description', 'rivoframe' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3,"textAlign":"center","fontSize":"large"} -->
				<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html_x( 'Starter', 'Pricing plan name', 'rivoframe' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"700"}},"textColor":"foreground"} -->
				<p class="has-text-align-center has-foreground-color has-text-color" style="font-size:2.25rem;font-weight:700"><?php echo esc_html_x( '$19', 'Pricing amount', 'rivoframe' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-checkmark-list","fontSize":"small"} -->
				<ul class="is-style-checkmark-list has-small-font-size"><li><?php echo esc_html_x( '1 project', 'Pricing feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Basic support', 'Pricing feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Community access', 'Pricing feature', 'rivoframe' ); ?></li></ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"surface","textColor":"foreground","style":{"border":{"radius":"var:custom|border|radius"}}} -->
					<div class="wp-block-button"><a class="wp-block-button__link has-foreground-color has-surface-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Choose Starter', 'Pricing button', 'rivoframe' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|border|radius","width":"2px"}},"borderColor":"primary","backgroundColor":"background-alt","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-primary-border-color has-background-alt-background-color has-background" style="border-width:2px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.06em"}},"textColor":"primary","fontSize":"small"} -->
				<p class="has-text-align-center has-primary-color has-text-color has-small-font-size" style="font-weight:600;letter-spacing:0.06em;text-transform:uppercase"><?php echo esc_html_x( 'Most Popular', 'Pricing badge', 'rivoframe' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"textAlign":"center","fontSize":"large"} -->
				<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html_x( 'Pro', 'Pricing plan name', 'rivoframe' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"700"}},"textColor":"foreground"} -->
				<p class="has-text-align-center has-foreground-color has-text-color" style="font-size:2.25rem;font-weight:700"><?php echo esc_html_x( '$49', 'Pricing amount', 'rivoframe' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-checkmark-list","fontSize":"small"} -->
				<ul class="is-style-checkmark-list has-small-font-size"><li><?php echo esc_html_x( '10 projects', 'Pricing feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Priority support', 'Pricing feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Advanced analytics', 'Pricing feature', 'rivoframe' ); ?></li></ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","textColor":"background","style":{"border":{"radius":"var:custom|border|radius"}}} -->
					<div class="wp-block-button"><a class="wp-block-button__link has-background-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Choose Pro', 'Pricing button', 'rivoframe' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"var:custom|border|radius","width":"1px"}},"borderColor":"border","layout":{"type":"constrained"}} -->
			<div class="wp-block-group has-border-color has-border-border-color" style="border-width:1px;border-radius:var(--wp--custom--border--radius);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3,"textAlign":"center","fontSize":"large"} -->
				<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html_x( 'Business', 'Pricing plan name', 'rivoframe' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2.25rem","fontWeight":"700"}},"textColor":"foreground"} -->
				<p class="has-text-align-center has-foreground-color has-text-color" style="font-size:2.25rem;font-weight:700"><?php echo esc_html_x( '$99', 'Pricing amount', 'rivoframe' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-checkmark-list","fontSize":"small"} -->
				<ul class="is-style-checkmark-list has-small-font-size"><li><?php echo esc_html_x( 'Unlimited projects', 'Pricing feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Dedicated support', 'Pricing feature', 'rivoframe' ); ?></li><li><?php echo esc_html_x( 'Custom integrations', 'Pricing feature', 'rivoframe' ); ?></li></ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
				<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"surface","textColor":"foreground","style":{"border":{"radius":"var:custom|border|radius"}}} -->
					<div class="wp-block-button"><a class="wp-block-button__link has-foreground-color has-surface-background-color has-text-color has-background wp-element-button" style="border-radius:var(--wp--custom--border--radius)"><?php echo esc_html_x( 'Choose Business', 'Pricing button', 'rivoframe' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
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
