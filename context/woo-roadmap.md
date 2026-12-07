# WooCommerce behaviour: removed for v1.0, planned for 1.x

These features changed how WooCommerce *behaves*, beyond how it looks. They were taken out before the first WordPress.org submission so the review covers presentation only. Bring them back once the theme is approved.

**Restore source:** commit `b9cb518`, which has the files `assets/js/*.js` and the removed `functions.php` functions. The removed CSS is in `context/woo-roadmap-removed.css`.

| Feature | Was | Notes for re-adding |
|---|---|---|
| AJAX single-product add-to-cart | `assets/js/single-add-to-cart.js`, `brightfold_ajax_add_to_cart()` | Add a nonce, or at least `wp_unslash`/`sanitize_key` on the `$_REQUEST` flag, before re-shipping. |
| Archive "Add to cart" → "View cart" fold-in plus spinner | `assets/js/product-button-cart.js` | Depends on WooCommerce Blocks' **private** Interactivity markup (`data-wp-text`, `hidden`). Re-verify against the current `ProductButton.php`. |
| Quantity −/+ stepper | `assets/js/quantity-stepper.js` | For v1 the native number spinners were restored (the `::-webkit-*-spin-button` hide rules were removed) and the field widened to 72px. |
| "Sold Out" badge text | `brightfold_availability_text()` on `woocommerce_get_availability_text` | v1 shows Woo's own "Out of stock" text. Check that it fits the badge box in `woocommerce.css` §17. |
| My Account title stays "My account" on endpoints | `remove_filter( 'the_title', 'wc_page_endpoint_title' )` on `wp` | v1 shows Woo's default titles ("Orders", "Addresses" and so on). |

## Precedent: Blocksy 2.1.64 (WordPress.org approved)

Checked from its wordpress.org zip on 2026-12-07.

- It ships AJAX single add-to-cart **in the theme**: `inc/components/woocommerce/single/add-to-cart.php`. It uses the same technique as ours (a `$_REQUEST['blocksy_add_to_cart']` flag, `woocommerce_add_to_cart_redirect` → `__return_false`, and `template_redirect` at priority 0 → `wp_send_json_success`). It also has **no nonce**, and it returns notices plus mini-cart fragments.
- It ships quantity input JS in the theme: `static/js/frontend/woocommerce/quantity-input.js` and `quantity-update.js`.
- It drops the classic Woo CSS the same way (`woocommerce_enqueue_styles` → `__return_empty_array`).
- Its out-of-stock badge text is a theme setting (`stock_badge_value`), not a filter.

**So:** these features can return *inside the theme*, without needing a companion plugin. But Blocksy was approved under older review rules, so new themes get a stricter review. Re-add them in a 1.x update after approval, one feature per release. Add a nonce and an `is_product()` gate, and keep each script a no-op where its markup is absent.
