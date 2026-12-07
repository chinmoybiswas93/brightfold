# Coding Standard

Match what's already here — don't introduce a second style.

## PHP

- 4-space indentation, not tabs (deviates from strict WPCS, which uses tabs — this repo uses spaces, stay consistent with existing files).
- Space inside parens: `add_action( 'init', 'brightfold_setup' )`, not `add_action('init', 'brightfold_setup')`.
- Function/hook names prefixed `brightfold_`, constants prefixed `BRIGHTFOLD_`.
- Always guard file access: `if ( ! defined( 'ABSPATH' ) ) { exit; }` at the top of any PHP file that could be requested directly.
- All user-facing strings go through i18n functions (`__()`, `esc_html_e()`, `esc_html_x()`) with text domain `'brightfold'` — never hardcode a different domain.
- Escape on output: `esc_html()`, `esc_attr()`, `esc_url()` per context, matching existing pattern files.

## Block patterns (`patterns/*.php`)

- Required header comment block: `Title`, `Slug` (`brightfold/<name>`), `Categories`, `Keywords`, `Description`.
- Slug and category values are always prefixed `brightfold` / `brightfold-<group>` — never a plugin or CPT name.
- Static markup only — no dynamic PHP logic inside a pattern file beyond the translatable-string calls.

## Templates & parts (`.html`)

- Pure block markup (`<!-- wp:... -->`), no PHP.
- Reference template parts by slug (`wp:template-part {"slug":"header","area":"header"}`), never hardcode header/footer markup inline in a page template.

## theme.json

- New design tokens (colors, font sizes, spacing) go here, not as inline styles in templates/patterns, unless the block editor doesn't expose the control.
- Keep `assets/css/theme.css` for the few things `theme.json` genuinely can't do (e.g. mobile breakpoints, `:focus` states) — don't grow it into a general stylesheet.

## Before finishing a change

Run `php -l` on every PHP file you touched. There's no other automated check in this repo.
