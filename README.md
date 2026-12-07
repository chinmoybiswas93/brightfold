# Brightfold

A clean, modern WordPress block theme with Full Site Editing (FSE) support and optional WooCommerce styling.

## Features

- **Full Site Editing** — Edit headers, footers, and templates visually in the Site Editor
- **theme.json v3** — Design tokens for colour, type, spacing, radius, shadow and status colours
- **Style Variations** — Three palettes, two typography presets, plus section and block style variations
- **Landing-page front page** — A fresh site opens on a landing page built from the theme's patterns; a static front page (Settings → Reading) replaces it
- **Block Patterns** — Heroes, cards, alternating features, stats, CTAs, pricing, testimonials, team, FAQ, logo strip, latest posts, store features, plus six full-page layouts
- **Header Variants** — Default, centered, and minimal headers, plus a custom navigation overlay
- **Translatable templates** — Template text lives in hidden PHP patterns, so it ships in the `.pot`
- **Extensible** — Register custom post type templates from a plugin via a filter
- **Accessible** — Skip link, visible focus rings, sequential headings, AA contrast, RTL support
- **Performance** — No JavaScript, one self-hosted variable font, WooCommerce CSS only on store screens

## Theme Structure

```
brightfold/
├── assets/
│   ├── css/
│   │   ├── theme.css           # Supplementary styles (avatars, content safety)
│   │   └── woocommerce.css     # Store styles, loaded only where Woo renders
│   ├── fonts/                  # Inter variable font + OFL licence
│   └── images/                 # CC0 photos used by patterns (credits in readme.txt)
├── bin/build-zip.sh            # Release zip builder (excluded from the zip)
├── context/                    # Internal docs for contributors (excluded)
├── languages/brightfold.pot     # Translation template
├── parts/
│   ├── header.html             # Default site header
│   ├── header-centered.html    # Centered logo + nav variant
│   ├── header-minimal.html     # Site title + nav variant
│   ├── navigation-overlay.html # Mobile / overlay menu
│   ├── sidebar.html            # Search, recent posts, categories, tags
│   └── footer.html             # Site footer
├── patterns/
│   ├── hero-*.php              # Banner, checklist, split image, stats heroes
│   ├── card-grid.php, why-choose-us.php, store-features.php
│   ├── call-to-action.php, cta-social-proof.php
│   ├── pricing.php, pricing-comparison.php, faq.php
│   ├── testimonials.php, testimonial-quote.php, team-members.php
│   ├── two-column-text-image.php, logo-strip.php, page-header.php
│   ├── features-alternating.php, stats-band.php, latest-posts.php
│   ├── header*.php, footer*.php    # Template-part variants
│   ├── page-about.php, page-contact.php, page-services.php   # Full pages
│   ├── page-home-business.php, page-home-store.php, page-home-startup.php
│   └── hidden-*.php            # Translatable template text, incl. hidden-front-page (not in inserter)
├── styles/
│   ├── 01-default.json         # Global palette — blue
│   ├── 02-forest.json          # Global palette — green / earth
│   ├── 03-midnight.json        # Global palette — dark
│   ├── typography/             # Global typography presets
│   ├── sections/               # Section style variations (group, columns)
│   └── blocks/                 # Block style variations (card, pill, icon badge, framed, …)
├── templates/
│   ├── front-page, index, home, single, page, archive, search, 404
│   ├── content-width-no-title, full-width-no-title
│   └── archive-product, single-product, taxonomy-product_cat/_tag,
│       page-cart, page-checkout, page-my-account, order-confirmation
├── functions.php               # Theme setup and hooks
├── readme.txt                  # WordPress.org readme
├── screenshot.png              # 1200×900
├── style.css                   # Theme metadata
└── theme.json                  # Design configuration
```

## Page Layouts

The **Page Layouts** pattern category holds six full pages. Each one is a list of
references to the section patterns (`<!-- wp:pattern {"slug":"brightfold/…"} /-->`),
so a fix to a section reaches every page that uses it. When creating a new page,
WordPress offers these in the "Choose a pattern" modal.

## Front page

`templates/front-page.html` renders `brightfold/hidden-front-page`, a landing page
assembled from the section patterns with a real latest-posts grid. The
`frontpage_template_hierarchy` filter in `functions.php` drops it whenever
**Settings → Reading** has a static front page, so that page renders through
`page.html` with its own content.

## Building a release

`bin/build-zip.sh` checks that the version matches in `style.css`, `readme.txt`
and `functions.php`, lints PHP, then writes `dist/brightfold-<version>.zip`
using `.distignore`.

## Style Variations

Switch the whole site's look in **Appearance → Editor → Styles**:

- **Palettes** — Default, Forest, Midnight
- **Typography** — System Sans, Serif Headings

Section and block variations appear in the block inspector's **Styles** tab:

- **Group / Columns** — Section: Surface, Inverted, Outlined, Tinted; Card; Card: Featured
- **Heading** — Display
- **Paragraph** — Subtitle, Eyebrow, Pill (also post terms)
- **Icon** — Badge
- **Image / Featured image** — Framed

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

Use the `brightfold_custom_templates` filter:

```php
add_filter( 'brightfold_custom_templates', function( $templates ) {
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
