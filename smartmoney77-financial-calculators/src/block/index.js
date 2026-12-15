/**
 * SmartMoney77 Calculator Gutenberg Block
 *
 * @package SmartMoney77_Calculators
 * @license GPL-2.0-or-later
 */

( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el              = element.createElement;
	var Fragment        = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody       = components.PanelBody;
	var SelectControl   = components.SelectControl;
	var TextControl     = components.TextControl;
	var ToggleControl   = components.ToggleControl;
	var Placeholder     = components.Placeholder;
	var Notice          = components.Notice;
	var __              = i18n.__;
	var ServerSideRender = serverSideRender;

	/**
	 * Calculator list, group labels and languages come from PHP
	 * (sm77_get_calculators()), so the editor and the frontend share one list.
	 */
	var data        = window.sm77BlockData || { calculators: [], groups: {}, languages: {} };
	var calculators = {};
	data.calculators.forEach( function ( calc ) {
		calculators[ calc.slug ] = calc;
	} );

	/**
	 * Build calculator dropdown options grouped by category.
	 */
	function getCalculatorOptions() {
		var options = [
			{ label: __( '— Select a calculator —', 'smartmoney77-financial-calculators' ), value: '' }
		];
		Object.keys( data.groups ).forEach( function ( group ) {
			var items = data.calculators.filter( function ( calc ) {
				return calc.group === group;
			} );
			if ( ! items.length ) {
				return;
			}
			options.push( { label: '— ' + data.groups[ group ] + ' —', value: '__' + group, disabled: true } );
			items.forEach( function ( calc ) {
				options.push( { label: calc.name, value: calc.slug } );
			} );
		} );
		return options;
	}

	/**
	 * Language options.
	 */
	var languageOptions = [
		{ label: __( 'Auto-detect (recommended)', 'smartmoney77-financial-calculators' ), value: 'auto' }
	];
	Object.keys( data.languages ).forEach( function ( code ) {
		languageOptions.push( { label: data.languages[ code ], value: code } );
	} );

	/**
	 * Height preset options.
	 */
	var heightOptions = [
		{ label: __( 'Auto (recommended)', 'smartmoney77-financial-calculators' ), value: 0 },
		{ label: '600px', value: 600 },
		{ label: '700px', value: 700 },
		{ label: '800px', value: 800 },
		{ label: '900px', value: 900 },
		{ label: '1000px', value: 1000 },
		{ label: '1200px', value: 1200 },
		{ label: '1400px', value: 1400 },
		{ label: '1600px', value: 1600 },
		{ label: '2000px', value: 2000 },
		{ label: '3000px', value: 3000 }
	];

	blocks.registerBlockType( 'smartmoney77/calculator', {
		edit: function ( props ) {
			var attributes    = props.attributes;
			var setAttributes = props.setAttributes;
			var calculator    = attributes.calculator;
			var lang          = attributes.lang;
			var selectedCalc  = calculator ? calculators[ calculator ] : null;

			// Check if the selected language is unsupported for the calculator.
			var langWarning = '';
			if ( selectedCalc && lang && lang !== 'auto' ) {
				if ( selectedCalc.langs.indexOf( lang ) === -1 ) {
					langWarning = __( 'This calculator does not support the selected language. It will fall back to English.', 'smartmoney77-financial-calculators' );
				}
			}

			var inspectorControls = el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'Calculator Settings', 'smartmoney77-financial-calculators' ), initialOpen: true },
					el( SelectControl, {
						label: __( 'Calculator', 'smartmoney77-financial-calculators' ),
						value: calculator,
						options: getCalculatorOptions(),
						onChange: function ( val ) {
							if ( val.indexOf( '__' ) === 0 ) {
								return;
							}
							setAttributes( { calculator: val } );
						}
					} ),
					el( SelectControl, {
						label: __( 'Language', 'smartmoney77-financial-calculators' ),
						value: lang,
						options: languageOptions,
						onChange: function ( val ) {
							setAttributes( { lang: val } );
						}
					} ),
					langWarning ? el(
						Notice,
						{ status: 'warning', isDismissible: false },
						langWarning
					) : null,
					el( SelectControl, {
						label: __( 'Height', 'smartmoney77-financial-calculators' ),
						value: attributes.height,
						options: heightOptions,
						onChange: function ( val ) {
							setAttributes( { height: parseInt( val, 10 ) } );
						}
					} ),
					el( TextControl, {
						label: __( 'Currency', 'smartmoney77-financial-calculators' ),
						value: attributes.currency,
						placeholder: __( 'e.g., SAR, GBP, EUR', 'smartmoney77-financial-calculators' ),
						onChange: function ( val ) {
							setAttributes( { currency: val } );
						}
					} ),
					el( ToggleControl, {
						label: __( 'Show Scenarios', 'smartmoney77-financial-calculators' ),
						help: attributes.scenarios
							? __( 'Scenario sections are enabled. Recommended height: 1200px.', 'smartmoney77-financial-calculators' )
							: __( 'Enable additional scenario comparison sections.', 'smartmoney77-financial-calculators' ),
						checked: attributes.scenarios,
						onChange: function ( val ) {
							setAttributes( { scenarios: val } );
						}
					} ),
					el( ToggleControl, {
						label: __( 'Show Credit Link', 'smartmoney77-financial-calculators' ),
						help: __( 'Display "Powered by SmartMoney77" below the calculator.', 'smartmoney77-financial-calculators' ),
						checked: attributes.showCredit,
						onChange: function ( val ) {
							setAttributes( { showCredit: val } );
						}
					} )
				)
			);

			// If no calculator selected, show placeholder.
			if ( ! calculator ) {
				return el(
					Fragment,
					null,
					inspectorControls,
					el(
						Placeholder,
						{
							icon: 'calculator',
							label: __( 'SmartMoney77 Calculator', 'smartmoney77-financial-calculators' ),
							instructions: __( 'Select a financial calculator from the block settings panel on the right.', 'smartmoney77-financial-calculators' )
						},
						el( SelectControl, {
							value: calculator,
							options: getCalculatorOptions(),
							onChange: function ( val ) {
								setAttributes( { calculator: val } );
							}
						} )
					)
				);
			}

			// Show server-side render preview.
			return el(
				Fragment,
				null,
				inspectorControls,
				el(
					'div',
					{ className: 'sm77-block-preview' },
					el( ServerSideRender, {
						block: 'smartmoney77/calculator',
						attributes: attributes
					} )
				)
			);
		},

		save: function () {
			// Dynamic block — rendered server-side.
			return null;
		}
	} );

} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
);
