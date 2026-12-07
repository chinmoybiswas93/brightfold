# AI Workflow Rules

Rules specific to how an AI agent (Claude Code or otherwise) should operate in this repo.

## Stay independent

This theme must remain fully functional with zero required plugins. Never add:
- A hard `post_type_exists()` / plugin-detection gate that changes core behavior.
- An admin notice nagging for a specific plugin.
- A pattern tied to a specific plugin's block namespace (e.g. `wp:some-plugin/thing`).

If a feature genuinely needs a plugin (a future CPT demo, a starter-site importer), that belongs in a separate demo/plugin-specific package — not in `functions.php`, `templates/`, or `patterns/` as shipped here. Ask before adding anything that reintroduces a dependency.

### Exception: WooCommerce design support

WooCommerce is an explicitly supported integration. It is allowed **only** under these conditions:

- Every PHP entry point is guarded by `class_exists( 'WooCommerce' )`, so the theme is byte-for-byte inert without it.
- Support is **presentation only** — styling and layout. No cart/checkout logic, no admin screens, no bundling or nagging.
- `assets/css/woocommerce.css` is enqueued only when Woo is active.
- Woo block templates live in `templates/` (`archive-product.html`, `single-product.html`, `taxonomy-product_*.html`). WordPress simply ignores them when Woo is inactive.
- `patterns/` stays free of plugin block namespaces. The ban above is unchanged.

The theme drops Woo's three classic stylesheets and styles those surfaces itself — see `context/architecture.md`. Anything beyond presentation (a starter-site importer, demo content) still belongs in a companion plugin.

## Before renaming or restructuring

Grep for the old string across the whole theme folder before considering a rename done — branding/slug strings tend to be duplicated across `style.css`, `functions.php`, `theme.json`, and every file in `patterns/`. See `context/architecture.md` for the full file map.

## When adding a block pattern

- Follow `context/coding-standard.md` header-comment format exactly.
- Add it to an existing category (`brightfold-hero`, `brightfold-cta`, `brightfold-cards`) if it fits; only register a new category in `functions.php` if none fit.

## Verifying in a browser

Use the **`playwright-cli` skill** for every browser check — rendering, responsive widths, console errors, screenshots. Do **not** use Claude-in-Chrome for this repo, even when its tools are already loaded.

- Local site: `https://agrotexbd.dev`. Ask the user for WordPress credentials when a logged-in or admin route is needed; never guess or hardcode them.
- Playwright drives its own browser context, so it can size a real 390px viewport and can open a clean unauthenticated context for logged-out screens (`/my-account/`) — both of which the Chrome extension cannot do.
- Artifacts land in `.playwright-cli/` (gitignored). Don't commit them and don't read old dumps as current truth — re-walk the route.
- The standing check on any route is: no block recovery notice, no console errors, and `document.documentElement.scrollWidth - window.innerWidth === 0`.
- Record what you actually walked in `context/issues.md` — the route and the widths. An unwalked route is an open gap, not a silent pass.

## When done with a change

1. `php -l` every PHP file touched.
2. Update `context/issues.md` if you closed or opened a tracked gap.
3. Update `context/architecture.md` if the file layout or how pieces connect changed.
4. If the change is visual (template, part, pattern, `theme.json`, CSS), verify it in the browser per the section above before calling it done.
5. Don't touch `screenshot.jpg` unless explicitly asked — it needs real design work, not a placeholder swap.

## Don't

- Don't add a build step (webpack, npm scripts) unless asked — this theme intentionally has none.
- Don't invent "Common Development Tasks" or support docs not grounded in what's actually in this repo.
