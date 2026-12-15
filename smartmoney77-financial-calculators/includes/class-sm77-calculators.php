<?php
/**
 * Calculator registry and helper functions.
 *
 * @package SmartMoney77_Calculators
 * @license GPL-2.0-or-later
 */

/*
 * Copyright (C) 2024-2026 SmartMoney77
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; either version 2
 * of the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the full calculator registry.
 *
 * Names, slugs, order and languages come from the SmartMoney77 site itself
 * (see tools/build_registry.py), so the plugin always matches the site.
 *
 * @return array Associative array of calculator slug => data.
 */
function sm77_get_calculators() {
	static $calculators = null;
	if ( null === $calculators ) {
		$calculators = require SM77_PLUGIN_DIR . 'includes/calculators-data.php';
	}
	return $calculators;
}

/**
 * Supported language codes, in the order the site lists its editions.
 *
 * @return string[]
 */
function sm77_get_lang_codes() {
	return array( 'he', 'en', 'ar', 'es', 'pt', 'in' );
}

/**
 * Get the supported languages list.
 *
 * @return array Associative array of lang code => display name.
 */
function sm77_get_languages() {
	return array(
		'he' => __( 'Hebrew', 'smartmoney77-financial-calculators' ),
		'en' => __( 'English', 'smartmoney77-financial-calculators' ),
		'ar' => __( 'Arabic', 'smartmoney77-financial-calculators' ),
		'es' => __( 'Spanish', 'smartmoney77-financial-calculators' ),
		'pt' => __( 'Portuguese', 'smartmoney77-financial-calculators' ),
		'in' => __( 'English (India)', 'smartmoney77-financial-calculators' ),
	);
}

/**
 * Translated labels for the calculator groups.
 *
 * @return array Associative array of group key => label.
 */
function sm77_get_group_labels() {
	return array(
		'financial'   => __( 'Financial Planning', 'smartmoney77-financial-calculators' ),
		'stocks'      => __( 'Stocks & Indices', 'smartmoney77-financial-calculators' ),
		'crypto'      => __( 'Crypto', 'smartmoney77-financial-calculators' ),
		'commodities' => __( 'Commodities', 'smartmoney77-financial-calculators' ),
	);
}

/**
 * Calculator display name in a language, falling back to English.
 *
 * @param string $slug Calculator slug.
 * @param string $lang Language code.
 * @return string Name, or an empty string for an unknown slug.
 */
function sm77_get_calculator_name( $slug, $lang ) {
	$calcs = sm77_get_calculators();
	if ( ! isset( $calcs[ $slug ] ) ) {
		return '';
	}
	$names = $calcs[ $slug ]['name'];
	if ( ! empty( $names[ $lang ] ) ) {
		return $names[ $lang ];
	}
	return $names['en'];
}

/**
 * Language for admin screens: the calculator language matching the admin locale.
 *
 * @return string Language code.
 */
function sm77_get_admin_lang() {
	return sm77_lang_from_locale( get_user_locale() );
}

/**
 * Map a WordPress locale to a SmartMoney77 edition.
 *
 * @param string $locale WordPress locale such as he_IL or pt_BR.
 * @return string Language code (he, en, ar, es, pt, in).
 */
function sm77_lang_from_locale( $locale ) {
	if ( in_array( $locale, array( 'en_IN', 'hi_IN', 'hi', 'bn_IN', 'bn_BD', 'mr', 'ta_IN', 'te', 'gu', 'kn', 'ml_IN', 'pa_IN' ), true ) ) {
		return 'in';
	}
	$prefix     = strtolower( substr( (string) $locale, 0, 2 ) );
	$prefix_map = array(
		'he' => 'he',
		'ar' => 'ar',
		'es' => 'es',
		'pt' => 'pt',
		'hi' => 'in',
		'bn' => 'in',
	);
	return isset( $prefix_map[ $prefix ] ) ? $prefix_map[ $prefix ] : 'en';
}

/**
 * Detect language from the site's WordPress locale.
 *
 * @return string Language code (he, en, ar, es, pt, in).
 */
function sm77_get_lang_from_locale() {
	return sm77_lang_from_locale( get_locale() );
}

/**
 * Build the iframe embed URL.
 *
 * @param string $slug      Calculator slug.
 * @param string $lang      Language code.
 * @param string $currency  Optional currency code.
 * @param bool   $scenarios Whether to enable scenarios.
 * @return string Full embed URL.
 */
function sm77_build_iframe_url( $slug, $lang, $currency = '', $scenarios = false ) {
	$base = 'https://smartmoney77.com/' . rawurlencode( $lang ) . '/embed/' . rawurlencode( $slug );

	$params = array(
		'utm_source'   => 'wordpress',
		'utm_medium'   => 'plugin',
		'utm_campaign' => 'embed',
	);

	if ( ! empty( $currency ) ) {
		$params['currency'] = strtoupper( $currency );
	}

	if ( $scenarios ) {
		$params['scenarios'] = '1';
	}

	return add_query_arg( $params, $base );
}

/**
 * Get the default language from settings or auto-detect.
 *
 * @return string Language code.
 */
function sm77_get_default_lang() {
	$settings = sm77_get_settings();
	if ( ! empty( $settings['default_lang'] ) && 'auto' !== $settings['default_lang'] ) {
		return $settings['default_lang'];
	}
	return sm77_get_lang_from_locale();
}

/**
 * Get the default settings.
 *
 * A default_height of 0 means "use each calculator's recommended height".
 *
 * @return array Default settings.
 */
function sm77_get_defaults() {
	return array(
		'default_lang'     => 'auto',
		'default_height'   => 0,
		'auto_height'      => 1,
		'show_credit'      => 1,
		'default_currency' => '',
	);
}

/**
 * Saved settings merged over the defaults.
 *
 * Sites upgraded from 1.0.0 have default_height 700 saved, which used to
 * override every calculator's own height; that value is treated as "auto".
 *
 * @return array Settings.
 */
function sm77_get_settings() {
	$saved = get_option( 'sm77_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings = array_merge( sm77_get_defaults(), $saved );
	if ( empty( $saved['settings_version'] ) && 700 === absint( $settings['default_height'] ) ) {
		$settings['default_height'] = 0;
	}
	return $settings;
}

/**
 * Normalise a currency code: three ASCII letters, upper case, or empty.
 *
 * @param string $currency Raw currency input.
 * @return string Currency code or empty string.
 */
function sm77_sanitize_currency( $currency ) {
	$currency = strtoupper( sanitize_text_field( (string) $currency ) );
	return preg_match( '/^[A-Z]{3}$/', $currency ) ? $currency : '';
}

/**
 * Render an embedded calculator. Shared by the shortcode and the block.
 *
 * @param array $args {
 *     Embed arguments.
 *
 *     @type string    $calculator  Calculator slug.
 *     @type string    $lang        Language code, '' or 'auto' for the default.
 *     @type int       $height      Height in px, 0 for automatic.
 *     @type string    $width       CSS max-width of the wrapper.
 *     @type string    $currency    Currency code.
 *     @type bool      $scenarios   Show scenario sections.
 *     @type bool|null $show_credit Per-embed credit override, null for the setting.
 *     @type string    $error       Message shown to editors for a missing calculator.
 * }
 * @return string HTML output.
 */
function sm77_render_embed( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'calculator'  => '',
			'lang'        => '',
			'height'      => 0,
			'width'       => '100%',
			'currency'    => '',
			'scenarios'   => false,
			'show_credit' => null,
			'error'       => '',
		)
	);

	$calcs = sm77_get_calculators();
	$slug  = sanitize_key( $args['calculator'] );

	if ( '' === $slug || ! isset( $calcs[ $slug ] ) ) {
		if ( current_user_can( 'edit_posts' ) && '' !== $args['error'] ) {
			return '<p class="sm77-error" style="color:#d63638;font-weight:bold;">' . esc_html( $args['error'] ) . '</p>';
		}
		return '';
	}

	$calc     = $calcs[ $slug ];
	$settings = sm77_get_settings();

	// Language: explicit, then default; unsupported falls back to English.
	$lang = sanitize_key( $args['lang'] );
	if ( '' === $lang || 'auto' === $lang ) {
		$lang = sm77_get_default_lang();
	}
	if ( ! in_array( $lang, sm77_get_lang_codes(), true ) || ! in_array( $lang, $calc['langs'], true ) ) {
		$lang = 'en';
	}

	$currency = sm77_sanitize_currency( $args['currency'] );
	if ( '' === $currency ) {
		$currency = sm77_sanitize_currency( $settings['default_currency'] );
	}

	$scenarios = (bool) $args['scenarios'];

	// Height: 1) embed param, 2) scenarios, 3) settings default, 4) per-calculator.
	$height = absint( $args['height'] );
	if ( 0 === $height ) {
		if ( $scenarios ) {
			$height = max( 1200, (int) $calc['height'] );
		} elseif ( absint( $settings['default_height'] ) > 0 ) {
			$height = absint( $settings['default_height'] );
		} else {
			$height = (int) $calc['height'];
		}
	}

	$width = sanitize_text_field( $args['width'] );
	if ( ! preg_match( '/^\d+(\.\d+)?(px|%|rem|em|vw)$/', $width ) ) {
		$width = '100%';
	}

	$url   = sm77_build_iframe_url( $slug, $lang, $currency, $scenarios );
	$title = sm77_get_calculator_name( $slug, $lang ) . ' — SmartMoney77';

	if ( ! empty( $settings['auto_height'] ) ) {
		wp_enqueue_script( 'sm77-auto-height' );
	}

	$output  = '<div class="sm77-calculator-wrap" style="max-width:' . esc_attr( $width ) . ';margin:0 auto;">';
	$output .= '<iframe class="sm77-calculator-frame" src="' . esc_url( $url ) . '" ';
	$output .= 'width="100%" height="' . esc_attr( $height ) . '" ';
	$output .= 'style="border:1px solid #e5e7eb;border-radius:12px;" ';
	$output .= 'loading="lazy" ';
	$output .= 'title="' . esc_attr( $title ) . '" ';
	$output .= 'allow="clipboard-write">';
	$output .= '</iframe>';

	if ( null !== $args['show_credit'] ) {
		$show_credit = (bool) $args['show_credit'];
	} else {
		$show_credit = ! empty( $settings['show_credit'] );
	}

	if ( $show_credit ) {
		$credit_url = add_query_arg(
			array(
				'utm_source'   => 'wordpress',
				'utm_medium'   => 'plugin',
				'utm_campaign' => 'credit',
			),
			'https://smartmoney77.com/' . rawurlencode( $lang )
		);
		$output    .= '<p class="sm77-credit" style="text-align:center;margin-top:8px;font-size:13px;opacity:0.7;">';
		$output    .= esc_html__( 'Powered by', 'smartmoney77-financial-calculators' ) . ' ';
		$output    .= '<a href="' . esc_url( $credit_url ) . '" target="_blank" rel="noopener">SmartMoney77</a>';
		$output    .= '</p>';
	}

	$output .= '</div>';

	return $output;
}
