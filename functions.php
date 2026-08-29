<?php
/**
 * RivoFrame - Functions and definitions
 *
 * @package RivoFrame
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'RIVOFRAME_VERSION', '1.3.0' );
define( 'RIVOFRAME_DIR', get_template_directory() );
define( 'RIVOFRAME_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function rivoframe_setup() {
    // Add support for block styles.
    add_theme_support( 'wp-block-styles' );

    // Enqueue editor styles (theme.css includes p/heading margin overrides).
    add_editor_style( array( 'style.css', 'assets/css/theme.css', 'assets/css/woocommerce.css' ) );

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
    add_image_size( 'rivoframe-card-thumbnail', 600, 400, true );
}
add_action( 'after_setup_theme', 'rivoframe_setup' );

/**
 * Cache-busting version for a theme asset.
 *
 * The three stylesheets below used to ship `RIVOFRAME_VERSION`, which only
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
function rivoframe_asset_version( $relative_path ) {
    $file = RIVOFRAME_DIR . $relative_path;

    if ( ! file_exists( $file ) ) {
        return RIVOFRAME_VERSION;
    }

    $mtime = filemtime( $file );

    return $mtime ? (string) $mtime : RIVOFRAME_VERSION;
}

/**
 * Enqueue theme styles and scripts.
 */
function rivoframe_enqueue_styles() {
    wp_enqueue_style(
        'rivoframe-style',
        get_stylesheet_uri(),
        array(),
        rivoframe_asset_version( '/style.css' )
    );

    // Enqueue custom theme styles (after block library so overrides apply).
    if ( file_exists( RIVOFRAME_DIR . '/assets/css/theme.css' ) ) {
        wp_enqueue_style(
            'rivoframe-custom',
            RIVOFRAME_URI . '/assets/css/theme.css',
            array( 'rivoframe-style', 'wp-block-library' ),
            rivoframe_asset_version( '/assets/css/theme.css' )
        );
    }

    /*
     * WooCommerce styles. Loaded only when Woo is active, and last in the
     * cascade so it overrides whatever Woo itself still enqueues.
     */
    if (
        class_exists( 'WooCommerce' )
        &&
        file_exists( RIVOFRAME_DIR . '/assets/css/woocommerce.css' )
    ) {
        wp_enqueue_style(
            'rivoframe-woocommerce',
            RIVOFRAME_URI . '/assets/css/woocommerce.css',
            array( 'rivoframe-custom' ),
            rivoframe_asset_version( '/assets/css/woocommerce.css' )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'rivoframe_enqueue_styles' );

/**
 * Enqueue theme scripts. WooCommerce-only, and each script is a no-op on
 * pages without its target markup, so no further page-type gating is done.
 */
function rivoframe_enqueue_scripts() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    if ( file_exists( RIVOFRAME_DIR . '/assets/js/product-button-cart.js' ) ) {
        wp_enqueue_script(
            'rivoframe-product-button-cart',
            RIVOFRAME_URI . '/assets/js/product-button-cart.js',
            array(),
            rivoframe_asset_version( '/assets/js/product-button-cart.js' ),
            true
        );
    }

    if ( file_exists( RIVOFRAME_DIR . '/assets/js/quantity-stepper.js' ) ) {
        wp_enqueue_script(
            'rivoframe-quantity-stepper',
            RIVOFRAME_URI . '/assets/js/quantity-stepper.js',
            array(),
            rivoframe_asset_version( '/assets/js/quantity-stepper.js' ),
            true
        );
    }

    if ( is_product() && file_exists( RIVOFRAME_DIR . '/assets/js/single-add-to-cart.js' ) ) {
        wp_enqueue_script(
            'rivoframe-single-add-to-cart',
            RIVOFRAME_URI . '/assets/js/single-add-to-cart.js',
            array(),
            rivoframe_asset_version( '/assets/js/single-add-to-cart.js' ),
            true
        );

        wp_localize_script(
            'rivoframe-single-add-to-cart',
            'rivoframeSingleAddToCart',
            array(
                'cartUrl'      => wc_get_cart_url(),
                'viewCartText' => __( 'View cart', 'woocommerce' ),
            )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'rivoframe_enqueue_scripts' );

/**
 * AJAX-ify the single-product add-to-cart form.
 *
 * `woocommerce/add-to-cart-form` (used by `templates/single-product.html`) is
 * a thin wrapper around the classic `form.cart` markup — WooCommerce never
 * ships an ajax handler for that form itself (only for loop "Add to cart"
 * buttons, and only when the "Enable AJAX add to cart buttons on archives"
 * option is on), so submitting it always does a full page reload.
 *
 * `assets/js/single-add-to-cart.js` intercepts that submit and re-POSTs the
 * form to its own action URL with `rivoframe_add_to_cart=yes` appended. This
 * hooks in early enough (`template_redirect`, priority 0) to run after
 * WooCommerce's own `wc_add_to_cart_action()` (hooked on `wp_loaded`, so it
 * has already processed the request and updated the cart) but before Woo
 * renders the resulting page — it suppresses the post-add redirect and the
 * page render, and reports success/failure as JSON instead so the front end
 * never reloads.
 */
function rivoframe_ajax_add_to_cart() {
    if ( ! isset( $_REQUEST['rivoframe_add_to_cart'] ) ) {
        return;
    }

    add_filter( 'woocommerce_add_to_cart_redirect', '__return_false' );

    add_action(
        'template_redirect',
        function () {
            ob_start();
            wc_print_notices();
            $notices = ob_get_clean();

            wp_send_json(
                array(
                    'success' => false === strpos( $notices, 'woocommerce-error' ),
                )
            );
        },
        0
    );
}
if ( class_exists( 'WooCommerce' ) ) {
    add_action( 'init', 'rivoframe_ajax_add_to_cart' );
}

/**
 * Shorten the out-of-stock wording used by the stock indicator block.
 *
 * The archive renders the indicator as a badge over the product image, where
 * "Out of stock" is too long for the 55px box. Filtering the text rather than
 * hard-coding it in CSS keeps the string translatable and keeps it in the
 * accessibility tree.
 *
 * @param string     $text    Availability text.
 * @param WC_Product $product Product object.
 * @return string
 */
function rivoframe_availability_text( $text, $product ) {
    if ( ! $product->is_in_stock() ) {
        return __( 'Sold Out', 'rivoframe' );
    }

    return $text;
}

if ( class_exists( 'WooCommerce' ) ) {
    add_filter( 'woocommerce_get_availability_text', 'rivoframe_availability_text', 10, 2 );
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
function rivoframe_product_grid_item_categories( $html, $data, $product ) {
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
    add_filter( 'woocommerce_blocks_product_grid_item_html', 'rivoframe_product_grid_item_categories', 10, 3 );
}

/**
 * WooCommerce theme support.
 *
 * Declaring `woocommerce` support is not strictly required for a block theme —
 * WooCommerce already treats any block theme as supported — but it is what
 * carries the product gallery arguments, so it is declared explicitly.
 */
function rivoframe_woocommerce_setup() {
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
            $defaults['delimiter'] = ' <span class="rivoframe-breadcrumb-sep" aria-hidden="true">&rsaquo;</span> ';

            return $defaults;
        }
    );

    add_filter( 'hooked_block_woocommerce/mini-cart', '__return_null', 20 );
    add_filter( 'hooked_block_woocommerce/customer-account', '__return_null', 20 );

    /*
     * Keep the My Account page title as "My account" on every account screen.
     *
     * WooCommerce filters `the_title` with `wc_page_endpoint_title()`, which
     * rewrites the page title to the endpoint label — "Orders", "Account
     * details", "Addresses". The reference design keeps the page's own title on
     * all of them and lets the highlighted sidebar row carry the "where am I"
     * signal instead, so the endpoint filter is removed.
     *
     * `wp` runs after WooCommerce has registered the filter in its own
     * `init`-time template setup. This affects `the_title` only; the browser
     * tab title comes from `document_title_parts` and is untouched.
     */
    add_action(
        'wp',
        static function () {
            remove_filter( 'the_title', 'wc_page_endpoint_title' );
        }
    );
}
add_action( 'after_setup_theme', 'rivoframe_woocommerce_setup' );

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
 */
function rivoframe_hide_woocommerce_templates( $query_result ) {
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
add_filter( 'get_block_templates', 'rivoframe_hide_woocommerce_templates' );

/**
 * Register block patterns category.
 */
function rivoframe_register_pattern_categories() {
    register_block_pattern_category(
        'rivoframe',
        array(
            'label' => __( 'RivoFrame', 'rivoframe' ),
        )
    );

    register_block_pattern_category(
        'rivoframe-hero',
        array(
            'label' => __( 'Hero Sections', 'rivoframe' ),
        )
    );

    register_block_pattern_category(
        'rivoframe-cta',
        array(
            'label' => __( 'Call to Action', 'rivoframe' ),
        )
    );

    register_block_pattern_category(
        'rivoframe-cards',
        array(
            'label' => __( 'Cards & Grids', 'rivoframe' ),
        )
    );
}
add_action( 'init', 'rivoframe_register_pattern_categories' );

/**
 * Allow plugins to register additional custom templates.
 *
 * Merges entries supplied through the `rivoframe_custom_templates` filter into
 * the theme's `customTemplates` data, so a plugin can expose a template such as
 * `templates/single-listing.html` without editing theme.json.
 *
 * Each entry is an array with `name`, `title` and optional `postTypes` keys.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data object.
 * @return WP_Theme_JSON_Data Filtered theme JSON data object.
 */
function rivoframe_register_custom_templates( $theme_json ) {
    /**
     * Filters the custom templates registered by RivoFrame.
     *
     * @param array $templates List of template definitions.
     */
    $templates = apply_filters( 'rivoframe_custom_templates', array() );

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
add_filter( 'wp_theme_json_data_theme', 'rivoframe_register_custom_templates' );
