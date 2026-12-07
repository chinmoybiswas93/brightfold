<?php
/**
 * Brightfold - Functions and definitions
 *
 * @package Brightfold
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'BRIGHTFOLD_VERSION', '1.0.0' );
define( 'BRIGHTFOLD_DIR', get_template_directory() );
define( 'BRIGHTFOLD_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function brightfold_setup() {
    // Add support for block styles.
    add_theme_support( 'wp-block-styles' );

    // Enqueue editor styles. The WooCommerce sheet joins them only when Woo is active.
    $editor_styles = array( 'style.css', 'assets/css/theme.css' );

    if ( class_exists( 'WooCommerce' ) ) {
        $editor_styles[] = 'assets/css/woocommerce.css';
    }

    add_editor_style( $editor_styles );

    // Add support for responsive embeds.
    add_theme_support( 'responsive-embeds' );

    // Add support for post formats.
    add_theme_support(
        'post-formats',
        array( 'aside', 'gallery', 'image', 'link', 'quote', 'video' )
    );

    // Add support for custom logo.
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 100,
            'width'       => 350,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    // Add support for post thumbnails.
    add_theme_support( 'post-thumbnails' );

    // Add custom image sizes.
    add_image_size( 'brightfold-card-thumbnail', 600, 400, true );
}
add_action( 'after_setup_theme', 'brightfold_setup' );

/**
 * Cache-busting version for a theme asset.
 *
 * The three stylesheets below used to ship `BRIGHTFOLD_VERSION`, which only
 * changes on a release. Every CSS edit between releases therefore kept serving
 * from the browser cache until someone hard-reloaded — several rounds of "that
 * isn't fixed" traced back to exactly that. The file's own mtime changes
 * whenever the file does, which is precisely the semantics wanted here.
 *
 * Falls back to the theme version if the file is unreadable (mtime can fail on
 * some hosts' opcode/asset caches), so the argument is never `false` — which
 * would make WordPress append its own version instead.
 *
 * @param string $relative_path Path relative to the theme root, e.g. `/style.css`.
 * @return string
 */
function brightfold_asset_version( $relative_path ) {
    $file = BRIGHTFOLD_DIR . $relative_path;

    if ( ! file_exists( $file ) ) {
        return BRIGHTFOLD_VERSION;
    }

    $mtime = filemtime( $file );

    return $mtime ? (string) $mtime : BRIGHTFOLD_VERSION;
}

/**
 * Enqueue theme styles and scripts.
 */
function brightfold_enqueue_styles() {
    wp_enqueue_style(
        'brightfold-style',
        get_stylesheet_uri(),
        array(),
        brightfold_asset_version( '/style.css' )
    );

    // Enqueue custom theme styles (after block library so overrides apply).
    if ( file_exists( BRIGHTFOLD_DIR . '/assets/css/theme.css' ) ) {
        wp_enqueue_style(
            'brightfold-custom',
            BRIGHTFOLD_URI . '/assets/css/theme.css',
            array( 'brightfold-style', 'wp-block-library' ),
            brightfold_asset_version( '/assets/css/theme.css' )
        );
    }

    // WooCommerce styles on the store screens; other Woo blocks are covered by
    // brightfold_enqueue_woocommerce_for_blocks().
    if (
        wp_style_is( 'brightfold-woocommerce', 'registered' )
        && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() )
    ) {
        wp_enqueue_style( 'brightfold-woocommerce' );
    }
}
add_action( 'wp_enqueue_scripts', 'brightfold_enqueue_styles' );

/**
 * Register the WooCommerce stylesheet.
 *
 * Registered on `init`, not `wp_enqueue_scripts`: a block theme renders its
 * template before `wp_head` runs, and brightfold_enqueue_woocommerce_for_blocks()
 * needs the handle to exist by then. Last in the cascade (it depends on
 * `brightfold-custom`) so it overrides whatever Woo itself still enqueues.
 */
function brightfold_register_woocommerce_style() {
    if ( ! class_exists( 'WooCommerce' ) || ! file_exists( BRIGHTFOLD_DIR . '/assets/css/woocommerce.css' ) ) {
        return;
    }

    wp_register_style(
        'brightfold-woocommerce',
        BRIGHTFOLD_URI . '/assets/css/woocommerce.css',
        array( 'brightfold-custom' ),
        brightfold_asset_version( '/assets/css/woocommerce.css' )
    );
}
add_action( 'init', 'brightfold_register_woocommerce_style' );

/**
 * Enqueue the WooCommerce stylesheet when a Woo block renders outside the
 * store screens — a product collection on the home page, a Mini Cart added
 * to the header, store notices in a custom template.
 *
 * A block theme renders the whole template before `wp_head`, so a style
 * enqueued while a block renders still prints in the head.
 *
 * @param string $block_content Rendered block markup.
 * @param array  $block         Parsed block.
 * @return string Unchanged block markup.
 */
function brightfold_enqueue_woocommerce_for_blocks( $block_content, $block ) {
    if (
        ! empty( $block['blockName'] )
        && 0 === strpos( $block['blockName'], 'woocommerce/' )
        && wp_style_is( 'brightfold-woocommerce', 'registered' )
        && ! wp_style_is( 'brightfold-woocommerce', 'enqueued' )
    ) {
        wp_enqueue_style( 'brightfold-woocommerce' );
    }

    return $block_content;
}

if ( class_exists( 'WooCommerce' ) ) {
    add_filter( 'render_block', 'brightfold_enqueue_woocommerce_for_blocks', 10, 2 );
}

/**
 * Give grid product images a `sizes` attribute that matches the grid.
 *
 * WordPress describes the image as up to 1024px wide, so browsers fetch a far
 * larger file than the card shows. The card is at most 300px wide and the
 * grid steps 4 / 3 / 2 / 1 columns at the breakpoints in woocommerce.css §17,
 * so the srcset's 600w candidate is picked instead. Only images inside a
 * product grid (`isDescendentOfQueryLoop`) are touched.
 *
 * @param string $block_content Rendered block markup.
 * @param array  $block         Parsed block.
 * @return string
 */
function brightfold_product_image_sizes( $block_content, $block ) {
    if ( empty( $block['attrs']['isDescendentOfQueryLoop'] ) || false === strpos( $block_content, 'sizes=' ) ) {
        return $block_content;
    }

    $tags = new WP_HTML_Tag_Processor( $block_content );

    while ( $tags->next_tag( 'img' ) ) {
        if ( null !== $tags->get_attribute( 'sizes' ) ) {
            $tags->set_attribute( 'sizes', '(max-width: 689px) 100vw, (max-width: 999px) 50vw, (max-width: 1199px) 33vw, 300px' );
        }
    }

    return $tags->get_updated_html();
}

if ( class_exists( 'WooCommerce' ) ) {
    add_filter( 'render_block_woocommerce/product-image', 'brightfold_product_image_sizes', 10, 2 );
}

/**
 * Add the category eyebrow to legacy product-grid cards.
 *
 * The empty cart's "New in store" shelf is a `woocommerce/product-new` block,
 * which predates `product-collection` and builds each card from a fixed list
 * of parts — image, title, rating, price, button. There is no category part
 * and no block attribute that adds one, so the theme's card (which ends
 * image → title → price → categories → button) cannot be matched by CSS
 * alone. `woocommerce_blocks_product_grid_item_html` is the block's own
 * extension point for exactly this.
 *
 * The markup mirrors `is-style-eyebrow`, but cannot use that class: a block
 * style variation only resolves for the block types listed in
 * `styles/blocks/eyebrow.json`, and this is not a block. Section 19 of
 * `woocommerce.css` carries the same type spec for the class below.
 *
 * @param string     $html    Product grid item HTML.
 * @param object     $data    Product parts passed to the template.
 * @param WC_Product $product Product object.
 * @return string
 */
function brightfold_product_grid_item_categories( $html, $data, $product ) {
    $terms = get_the_terms( $product->get_id(), 'product_cat' );

    if ( empty( $terms ) || is_wp_error( $terms ) ) {
        return $html;
    }

    $links = array();

    foreach ( $terms as $term ) {
        $link = get_term_link( $term );

        if ( is_wp_error( $link ) ) {
            continue;
        }

        $links[] = sprintf(
            '<a href="%1$s">%2$s</a>',
            esc_url( $link ),
            esc_html( $term->name )
        );
    }

    if ( empty( $links ) ) {
        return $html;
    }

    $categories = '<div class="wc-block-grid__product-categories">'
        . implode( ', ', $links )
        . '</div>';

    /*
     * The eyebrow sits directly above the button. When the block is
     * configured with the button hidden, `$data->button` is an empty string
     * and str_replace would match everywhere, so fall back to the row end.
     */
    if ( '' !== $data->button && false !== strpos( $html, $data->button ) ) {
        return str_replace( $data->button, $categories . $data->button, $html );
    }

    return str_replace( '</li>', $categories . '</li>', $html );
}

if ( class_exists( 'WooCommerce' ) ) {
    add_filter( 'woocommerce_blocks_product_grid_item_html', 'brightfold_product_grid_item_categories', 10, 3 );
}

/**
 * WooCommerce theme support.
 *
 * Declaring `woocommerce` support is not strictly required for a block theme —
 * WooCommerce already treats any block theme as supported — but it is what
 * carries the product gallery arguments, so it is declared explicitly.
 */
function brightfold_woocommerce_setup() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    add_theme_support(
        'woocommerce',
        array(
            'thumbnail_image_width'         => 600,
            'single_image_width'            => 900,
            'gallery_thumbnail_image_width' => 150,
            'product_grid'                  => array(
                'default_columns' => 3,
                'min_columns'     => 2,
                'max_columns'     => 4,
            ),
        )
    );

    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    /*
     * Drop WooCommerce's three classic stylesheets — the theme styles every Woo
     * surface itself, from the same design tokens as the rest of the theme.
     *
     * This filter only covers `woocommerce-layout`, `woocommerce-smallscreen`
     * and `woocommerce-general`. It deliberately does NOT affect
     * `woocommerce-blocktheme.css` (enqueued separately for block themes, and
     * still wanted here for the `--wc-*` variables and the star icon font) or
     * the self-contained Cart and Checkout block stylesheets.
     */
    add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

    /*
     * Use a chevron between breadcrumb crumbs instead of Woo's slash.
     *
     * `woocommerce_breadcrumb_defaults` supplies the delimiter to both the
     * classic `woocommerce_breadcrumb()` and the Breadcrumbs block, so one
     * filter covers every surface. Only the delimiter is overridden; the wrap
     * markup Woo builds around it is left alone.
     */
    add_filter(
        'woocommerce_breadcrumb_defaults',
        static function ( $defaults ) {
            // The chevron points along the reading direction.
            $chevron               = is_rtl() ? '&lsaquo;' : '&rsaquo;';
            $defaults['delimiter'] = ' <span class="brightfold-breadcrumb-sep" aria-hidden="true">' . $chevron . '</span> ';

            return $defaults;
        }
    );

    /*
     * Stop WooCommerce auto-inserting its Mini Cart and Customer Account blocks
     * into the header template part via the Block Hooks API.
     *
     * Both are hooked at priority 9 on `hooked_block_types`. Returning null from
     * the per-block `hooked_block_{$type}` filter makes core skip them
     * (see wp-includes/blocks.php), which is narrower than unhooking the
     * registration: it suppresses only the automatic insertion, so a Mini Cart
     * the site owner places by hand still works.
     *
     * Priority 20 runs after WooCommerce's own attribute filter at 10.
     */
    add_filter( 'hooked_block_woocommerce/mini-cart', '__return_null', 20 );
    add_filter( 'hooked_block_woocommerce/customer-account', '__return_null', 20 );
}
add_action( 'after_setup_theme', 'brightfold_woocommerce_setup' );

/**
 * Hide the theme's WooCommerce templates from the Site Editor when
 * WooCommerce is not active.
 *
 * The Site Editor's "Templates" list is built by scanning `/templates/*.html`
 * for files, not by checking whether the plugin those templates target is
 * installed — so `archive-product.html`, `single-product.html`,
 * `taxonomy-product_cat.html`, `taxonomy-product_tag.html`, `page-cart.html`,
 * `page-checkout.html`, `page-my-account.html` and `order-confirmation.html`
 * always show up there and preview as broken (their `woocommerce/*` blocks
 * render "This block has encountered an error") on any install without Woo.
 * Filtering them out of `get_block_templates()` here removes them from the
 * list, the block editor's template picker, and template-hierarchy lookups
 * alike.
 *
 * @param WP_Block_Template[] $query_result Templates found by get_block_templates().
 * @return WP_Block_Template[]
 */
function brightfold_hide_woocommerce_templates( $query_result ) {
    if ( class_exists( 'WooCommerce' ) ) {
        return $query_result;
    }

    $woocommerce_template_slugs = array(
        'archive-product',
        'single-product',
        'taxonomy-product_cat',
        'taxonomy-product_tag',
        'page-cart',
        'page-checkout',
        'page-my-account',
        'order-confirmation',
    );

    return array_filter(
        $query_result,
        static function ( $template ) use ( $woocommerce_template_slugs ) {
            return ! in_array( $template->slug, $woocommerce_template_slugs, true );
        }
    );
}
add_filter( 'get_block_templates', 'brightfold_hide_woocommerce_templates' );

/**
 * Register block patterns category.
 */
function brightfold_register_pattern_categories() {
    register_block_pattern_category(
        'brightfold',
        array(
            'label' => __( 'Brightfold', 'brightfold' ),
        )
    );

    register_block_pattern_category(
        'brightfold-hero',
        array(
            'label' => __( 'Hero Sections', 'brightfold' ),
        )
    );

    register_block_pattern_category(
        'brightfold-cta',
        array(
            'label' => __( 'Call to Action', 'brightfold' ),
        )
    );

    register_block_pattern_category(
        'brightfold-cards',
        array(
            'label' => __( 'Cards & Grids', 'brightfold' ),
        )
    );

    register_block_pattern_category(
        'brightfold-pages',
        array(
            'label'       => __( 'Page Layouts', 'brightfold' ),
            'description' => __( 'Complete page layouts built from Brightfold sections.', 'brightfold' ),
        )
    );
}
add_action( 'init', 'brightfold_register_pattern_categories' );

/**
 * Show the landing page only when the front page lists the latest posts.
 *
 * `templates/front-page.html` is a sample landing page. When a site sets a
 * static front page under Settings → Reading, that page's own content must
 * show instead, so the front-page template is skipped and WordPress falls
 * through to the page template.
 *
 * @param string[] $templates Template candidates for the front page.
 * @return string[] Filtered candidates.
 */
function brightfold_front_page_template_hierarchy( $templates ) {
    if ( 'page' === get_option( 'show_on_front' ) ) {
        return array();
    }

    return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'brightfold_front_page_template_hierarchy' );

/**
 * Allow plugins to register additional custom templates.
 *
 * Merges entries supplied through the `brightfold_custom_templates` filter into
 * the theme's `customTemplates` data, so a plugin can expose a template such as
 * `templates/single-listing.html` without editing theme.json.
 *
 * Each entry is an array with `name`, `title` and optional `postTypes` keys.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data object.
 * @return WP_Theme_JSON_Data Filtered theme JSON data object.
 */
function brightfold_register_custom_templates( $theme_json ) {
    /**
     * Filters the custom templates registered by Brightfold.
     *
     * @param array $templates List of template definitions.
     */
    $templates = apply_filters( 'brightfold_custom_templates', array() );

    if ( empty( $templates ) || ! is_array( $templates ) ) {
        return $theme_json;
    }

    /*
     * Start from the templates already declared in theme.json. WP_Theme_JSON::merge()
     * uses array_replace_recursive(), which merges numerically indexed arrays by
     * index — appending to the existing list keeps the theme's own entries intact
     * instead of overwriting them.
     */
    $data             = $theme_json->get_data();
    $custom_templates = isset( $data['customTemplates'] ) ? $data['customTemplates'] : array();
    $existing_names   = wp_list_pluck( $custom_templates, 'name' );

    foreach ( $templates as $template ) {
        if ( empty( $template['name'] ) ) {
            continue;
        }

        $name = sanitize_key( $template['name'] );

        // Never let a plugin redefine a template the theme already ships.
        if ( in_array( $name, $existing_names, true ) ) {
            continue;
        }

        $existing_names[]   = $name;
        $custom_templates[] = array(
            'name'      => $name,
            'title'     => isset( $template['title'] ) ? (string) $template['title'] : '',
            'postTypes' => isset( $template['postTypes'] ) ? (array) $template['postTypes'] : array( 'page' ),
        );
    }

    if ( empty( $custom_templates ) ) {
        return $theme_json;
    }

    return $theme_json->update_with(
        array(
            'version'         => 3,
            'customTemplates' => $custom_templates,
        )
    );
}
add_filter( 'wp_theme_json_data_theme', 'brightfold_register_custom_templates' );
