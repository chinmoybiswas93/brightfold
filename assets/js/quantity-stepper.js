/**
 * Adds -/+ buttons around the single product quantity input. WooCommerce's
 * classic markup ships none, so this is progressive enhancement: without JS
 * the field still works as a plain number input.
 */
( function () {
	'use strict';

	function buildButton( label, className ) {
		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'qty-button ' + className;
		button.setAttribute( 'aria-label', label );
		button.textContent = className === 'qty-button--minus' ? '−' : '+';
		return button;
	}

	function updateDisabled( input, minus, plus ) {
		var min = input.min !== '' ? parseFloat( input.min ) : -Infinity;
		var max = input.max !== '' ? parseFloat( input.max ) : Infinity;
		var current = parseFloat( input.value );
		if ( isNaN( current ) ) {
			current = min !== -Infinity ? min : 0;
		}
		minus.disabled = current <= min;
		plus.disabled = current >= max;
	}

	function step( input, minus, plus, delta ) {
		var stepAttr = parseFloat( input.step ) || 1;
		var min = input.min !== '' ? parseFloat( input.min ) : -Infinity;
		var max = input.max !== '' ? parseFloat( input.max ) : Infinity;
		var current = parseFloat( input.value );
		if ( isNaN( current ) ) {
			current = min !== -Infinity ? min : 0;
		}
		var next = Math.min( max, Math.max( min, current + delta * stepAttr ) );
		input.value = next;
		input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		updateDisabled( input, minus, plus );
	}

	function enhance( wrapper ) {
		var input = wrapper.querySelector( 'input.qty' );
		if ( ! input || wrapper.dataset.stepperReady ) {
			return;
		}
		wrapper.dataset.stepperReady = '1';

		var minus = buildButton( 'Decrease quantity', 'qty-button--minus' );
		var plus = buildButton( 'Increase quantity', 'qty-button--plus' );

		wrapper.insertBefore( minus, input );
		wrapper.appendChild( plus );

		minus.addEventListener( 'click', function () {
			step( input, minus, plus, -1 );
		} );
		plus.addEventListener( 'click', function () {
			step( input, minus, plus, 1 );
		} );
		input.addEventListener( 'change', function () {
			updateDisabled( input, minus, plus );
		} );
		input.addEventListener( 'input', function () {
			updateDisabled( input, minus, plus );
		} );

		updateDisabled( input, minus, plus );
	}

	function enhanceAll() {
		document
			.querySelectorAll( '.woocommerce div.product .quantity' )
			.forEach( enhance );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', enhanceAll );
	} else {
		enhanceAll();
	}

	// Variable products swap the quantity markup back in when a variation is
	// selected, so re-scan on Woo's own variation events.
	document.body.addEventListener( 'woocommerce_variation_has_changed', enhanceAll );
	document.body.addEventListener( 'reset_data', enhanceAll );
} )();
