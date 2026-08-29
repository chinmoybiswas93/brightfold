/**
 * Single-product "Add to cart" -> reveal "View cart" behaviour.
 *
 * `templates/single-product.html` renders `woocommerce/add-to-cart-form`,
 * which is a thin wrapper around the classic `form.cart` /
 * `button.single_add_to_cart_button` markup (confirmed against
 * `AddToCartForm::render()` in the WooCommerce plugin — it runs the same
 * `woocommerce_{$type}_add_to_cart` action the non-block template would).
 * WooCommerce only ships an ajax handler for that button when "Enable AJAX
 * add to cart buttons on archives" is turned on, and even then only for loop
 * buttons — never for the single-product form — so submitting it here always
 * does a full page reload. This intercepts the submit, adds the item via
 * `fetch`, and on success reveals a "View cart" link next to the button
 * instead of reloading, mirroring the grid card's own fold-in
 * (assets/js/product-button-cart.js).
 *
 * Falls back to a real (unintercepted) form submission on any error response,
 * so validation failures (no variation selected, out of stock, etc.) still
 * surface through WooCommerce's normal notice flow rather than needing a
 * second, hand-rolled error UI here.
 */
( function () {
	'use strict';

	if ( typeof rivoframeSingleAddToCart === 'undefined' ) {
		return;
	}

	function insertViewCartLink( button ) {
		if ( button.parentNode.querySelector( ':scope > a.added_to_cart' ) ) {
			return;
		}

		var link = document.createElement( 'a' );
		link.className = 'added_to_cart wc-forward';
		link.href = rivoframeSingleAddToCart.cartUrl;
		link.textContent = rivoframeSingleAddToCart.viewCartText;
		button.insertAdjacentElement( 'afterend', link );
	}

	// Native submit() bypasses the 'submit' event entirely, so this fallback
	// can't loop back into the handler below — but it also means the
	// triggering button's name/value (never part of FormData for a form
	// submitted this way) has to be re-added by hand for Woo to see the
	// add-to-cart request at all.
	function fallbackSubmit( form, submitter ) {
		if ( submitter.name ) {
			var input = document.createElement( 'input' );
			input.type = 'hidden';
			input.name = submitter.name;
			input.value = submitter.value;
			form.appendChild( input );
		}
		form.submit();
	}

	document.addEventListener( 'submit', function ( event ) {
		var form = event.target;
		if (
			! form.matches ||
			! form.matches( 'form.cart' ) ||
			! form.closest( '.product' )
		) {
			return;
		}

		var submitter = event.submitter;
		if ( ! submitter || ! submitter.classList.contains( 'single_add_to_cart_button' ) ) {
			return;
		}

		event.preventDefault();

		submitter.classList.add( 'is-adding' );
		submitter.disabled = true;

		var formData = new FormData( form );

		// Only the simple-product template puts `add-to-cart` on the button
		// itself (name="add-to-cart" value=<product id>) — a submit button's
		// name/value is never included in `new FormData(form)` unless the
		// form was actually submitted through it, so it has to be added by
		// hand here. Variable/grouped/external products carry the same field
		// as a separate hidden input already inside the form, so there is
		// nothing to append for those (the button itself has no `name`).
		if ( submitter.name ) {
			formData.append( submitter.name, submitter.value );
		}

		var url = new URL( form.action || window.location.href, window.location.href );
		url.searchParams.set( 'rivoframe_add_to_cart', 'yes' );

		fetch( url.toString(), {
			method: 'POST',
			body: formData,
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				submitter.classList.remove( 'is-adding' );
				submitter.disabled = false;

				if ( ! result || ! result.success ) {
					fallbackSubmit( form, submitter );
					return;
				}

				insertViewCartLink( submitter );
			} )
			.catch( function () {
				submitter.classList.remove( 'is-adding' );
				submitter.disabled = false;
				fallbackSubmit( form, submitter );
			} );
	} );
} )();
