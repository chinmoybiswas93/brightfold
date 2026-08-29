/**
 * Grid card "Add to cart" -> "View Cart" behaviour.
 *
 * The woocommerce/product-button block (Interactivity API) always renders a
 * separate `<span hidden data-wp-bind--hidden="!state.displayViewCart">`
 * sibling containing the real "View cart" link, and relabels the button
 * itself to "N in cart" once an item is in the cart. Neither of those is
 * overridable from PHP/CSS, so this script folds them back into one button:
 * a spinner while the request is in flight, then the button's own label
 * becomes "View Cart" and clicking it navigates there directly.
 */
( function () {
	'use strict';

	function closestButton( target ) {
		return target.closest(
			'.wc-block-components-product-button__button.ajax_add_to_cart'
		);
	}

	document.addEventListener( 'click', function ( event ) {
		var button = closestButton( event.target );
		if ( ! button ) {
			return;
		}
		var wrapper = button.closest( '.wc-block-components-product-button' );
		if ( wrapper && ! wrapper.classList.contains( 'is-in-cart' ) ) {
			wrapper.classList.add( 'is-loading' );
		}
	} );

	// Intercept clicks on a button that has already finished adding to cart.
	// Matched against the button itself, not the wrapper: the wrapper is a
	// full-width grid item, but the button inside it is only as wide as its
	// "View cart" label, so closest()-ing on the wrapper would make the
	// dead space beside the button clickable too.
	document.addEventListener(
		'click',
		function ( event ) {
			var button = event.target.closest(
				'.wc-block-components-product-button.is-in-cart .wc-block-components-product-button__button'
			);
			var wrapper = button && button.closest( '.wc-block-components-product-button' );
			if ( ! wrapper || ! wrapper.dataset.viewCartHref ) {
				return;
			}
			event.preventDefault();
			event.stopImmediatePropagation();
			window.location.assign( wrapper.dataset.viewCartHref );
		},
		true
	);

	// applyViewCartState only ever writes textContent when it differs from
	// the target label, so the characterData mutation it causes is a no-op
	// on the next pass — without that guard, observing and writing the same
	// text node loops forever.
	function applyViewCartState( wrapper ) {
		var link = wrapper.querySelector( 'a.added_to_cart' );
		var textNode = wrapper.querySelector(
			'.wc-block-components-product-button__button [data-wp-text]'
		);
		if ( ! link || ! textNode ) {
			return;
		}

		wrapper.classList.remove( 'is-loading' );
		wrapper.classList.add( 'is-in-cart' );
		wrapper.dataset.viewCartHref = link.getAttribute( 'href' );

		var label = link.textContent;
		if ( textNode.textContent !== label ) {
			textNode.textContent = label;
		}
	}

	// On a fresh page load, a product already in the cart is server-rendered
	// straight to "N in cart" with the view-cart link's wrapper still
	// `hidden` — `displayViewCart` only flips to true reactively, after a
	// click in that same page session. Nothing mutates in that case, so the
	// observer below never fires and the button is left calling
	// actions.addCartItem again instead of going to the cart. Fold those
	// wrappers immediately, without waiting for a mutation.
	document.querySelectorAll( '.wc-block-components-product-button' ).forEach(
		function ( wrapper ) {
			var context = wrapper.dataset.wpContext;
			if ( ! context ) {
				return;
			}
			try {
				if ( JSON.parse( context ).tempQuantity > 0 ) {
					applyViewCartState( wrapper );
				}
			} catch ( e ) {
				// Malformed context JSON — leave the wrapper as rendered.
			}
		}
	);

	var observer = new MutationObserver( function ( mutations ) {
		mutations.forEach( function ( mutation ) {
			var target = mutation.target;

			// The `hidden` attribute flip on the view-cart span.
			if ( target.nodeType === 1 && target.matches( '[data-wp-bind--hidden]' ) ) {
				var wrapper = target.closest( '.wc-block-components-product-button' );
				if ( wrapper && ! target.hidden ) {
					applyViewCartState( wrapper );
				}
				return;
			}

			// Woo's own reactive re-render stomping the label back to
			// "N in cart" while we still consider the item in the cart.
			var textNode = target.nodeType === 3 ? target.parentElement : target;
			var textWrapper =
				textNode && textNode.closest && textNode.closest( '.wc-block-components-product-button.is-in-cart' );
			if ( textWrapper ) {
				applyViewCartState( textWrapper );
			}
		} );
	} );

	observer.observe( document.body, {
		subtree: true,
		attributes: true,
		attributeFilter: [ 'hidden' ],
		childList: true,
		characterData: true,
	} );
} )();
