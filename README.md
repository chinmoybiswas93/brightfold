# RivoFrame

A minimal, modern WordPress block theme with Full Site Editing (FSE) support. Designed as a clean starting point for custom projects.

## Features

- **Full Site Editing** — Edit headers, footers, and templates visually in the Site Editor
- **theme.json v3** — Complete design token system (colors, typography, spacing)
- **Style Variations** — Three palettes, two typography presets, plus section and block style variations
- **Block Patterns** — Hero banner, card grid, CTA, pricing, testimonials, team, FAQ, and more
- **Header Variants** — Default, centered, and minimal headers, plus a custom navigation overlay
- **Custom Templates** — Blank and No Title templates included
- **Extensible** — Register custom post type templates from a plugin via a filter
- **Accessible** — Built with accessibility best practices
- **Performance** — No bloat, uses system fonts, minimal CSS

## Theme Structure

```
rivoframe/
├── assets/
│   └── css/
│       └── theme.css           # Custom supplementary styles
├── parts/
│   ├── header.html             # Default site header
│   ├── header-centered.html    # Centered logo + nav variant
│   ├── header-minimal.html     # Site title + nav variant
│   ├── navigation-overlay.html # Mobile / overlay menu
│   ├── sidebar.html            # Search, recent posts, categories, tags
│   └── footer.html             # Site footer
├── patterns/
│   ├── hero-banner.php         # Hero section
│   ├── call-to-action.php      # CTA section
│   ├── card-grid.php           # Feature cards
│   ├── page-header.php         # Page header
│   ├── pricing.php             # Three-card pricing table
│   ├── two-column-text-image.php
│   ├── testimonials.php        # Customer testimonials
│   ├── team-members.php        # Team grid
│   ├── faq.php                 # Collapsible FAQ
│   └── logo-strip.php          # Client / partner logos
├── styles/
│   ├── 01-default.json         # Global palette — blue / teal
│   ├── 02-forest.json          # Global palette — green / earth
│   ├── 03-midnight.json        # Global palette — dark
│   ├── typography/             # Global typography presets
│   ├── sections/               # Section style variations (group, columns)
│   └── blocks/                 # Block style variations (heading, paragraph)
├── templates/
│   ├── index.html              # Fallback/blog template
│   ├── home.html               # Blog home template
│   ├── single.html             # Single post template
│   ├── page.html               # Page template
│   ├── archive.html            # Archive template
│   ├── search.html             # Search results template
│   ├── 404.html                # 404 template
│   ├── content-width-no-title.html # Content Width - No Title template
│   └── full-width-no-title.html    # Full Width - No Title template
├── functions.php               # Theme setup and hooks
├── style.css                   # Theme metadata
└── theme.json                  # Design configuration
```

## Style Variations

Switch the whole site's look in **Appearance → Editor → Styles**:

- **Palettes** — Default, Forest, Midnight
- **Typography** — System Sans, Serif Headings

Section and block variations appear in the block inspector's **Styles** tab:

- **Group / Columns** — Section: Surface, Section: Inverted, Section: Outlined
- **Heading** — Display
- **Paragraph** — Subtitle

## WooCommerce

WooCommerce is supported out of the box — no setup, no companion plugin. Everything
is presentation only and completely inert when WooCommerce is not active.

- **Shop and product pages** are styled through `theme.json`, since WooCommerce
  serves blockified templates to block themes.
- **Templates** — `archive-product.html`, `single-product.html`,
  `taxonomy-product_cat.html`, `taxonomy-product_tag.html`, matching the theme's
  own archive and single layouts, plus `page-cart.html`, `page-checkout.html`,
  `order-confirmation.html` and `page-my-account.html` for the utility pages.
- **Classic surfaces** — My Account, forms, tables, notices, reviews and star
  ratings are styled in `assets/css/woocommerce.css`. The theme drops
  WooCommerce's three classic stylesheets and supplies its own, built from the
  same design tokens.
- **Cart and Checkout render as blocks**, styled by WooCommerce's own
  stylesheets; `woocommerce.css` §14 corrects only where those disagree with the
  theme's type scale and border colour.
- **Style variations apply to the shop.** WooCommerce's `--wc-*` variables are
  remapped onto theme presets, so switching to Forest or Midnight re-colours
  every store page with no extra CSS.

Buttons are deliberately not styled here — WooCommerce defers to the theme's
`theme.json` button styles automatically.

## Adding Custom Post Type Templates

### From a Plugin

Use the `rivoframe_custom_templates` filter:

```php
add_filter( 'rivoframe_custom_templates', function( $templates ) {
    $templates[] = array(
        'name'      => 'single-listing',
        'title'     => 'Single Listing',
        'postTypes' => array( 'listing' ),
    );
    return $templates;
});
```

Then create the corresponding template file in:
`templates/single-listing.html`

Entries whose `name` matches a template the theme already ships are ignored, so a
plugin cannot override `blank` or `no-title`.

### Directly in Theme

1. Add the template definition to `theme.json` under `customTemplates`
2. Create the HTML file in the `templates/` directory

## Requirements

- WordPress 7.1+
- PHP 7.4+

The version floor comes from the core blocks the templates use: `core/breadcrumbs`
(7.0), `core/post-time-to-read` (6.9), `core/query-total` (6.8), and the
`navigation-overlay` template part area.

## License

GNU General Public License v2 or later
