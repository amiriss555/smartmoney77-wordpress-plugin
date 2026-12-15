/**
 * SmartMoney77 embeds report their rendered height with
 * postMessage({ type: "sm77-height", height }) so the iframe can fit its
 * content instead of scrolling inside a fixed box.
 *
 * @package SmartMoney77_Calculators
 * @license GPL-2.0-or-later
 */
( function () {
	'use strict';

	window.addEventListener( 'message', function ( event ) {
		if ( event.origin !== 'https://smartmoney77.com' ) {
			return;
		}
		var data = event.data;
		if ( ! data || data.type !== 'sm77-height' ) {
			return;
		}
		var height = parseInt( data.height, 10 );
		if ( ! height || height < 200 || height > 10000 ) {
			return;
		}
		var frames = document.querySelectorAll( 'iframe.sm77-calculator-frame' );
		for ( var i = 0; i < frames.length; i++ ) {
			if ( frames[ i ].contentWindow === event.source ) {
				frames[ i ].style.height = height + 'px';
				frames[ i ].setAttribute( 'height', String( height ) );
				break;
			}
		}
	} );
} )();
