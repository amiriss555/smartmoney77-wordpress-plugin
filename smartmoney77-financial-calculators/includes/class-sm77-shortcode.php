<?php
/**
 * Shortcode registration and rendering.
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
 * Class SM77_Shortcode
 *
 * Handles [smartmoney77] shortcode registration and output.
 */
class SM77_Shortcode {

	/**
	 * Initialize the shortcode.
	 *
	 * @return void
	 */
	public static function init() {
		add_shortcode( 'smartmoney77', array( __CLASS__, 'render' ) );
	}

	/**
	 * Render the shortcode output.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string HTML output.
	 */
	public static function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'calculator' => '',
				'lang'       => '',
				'width'      => '100%',
				'height'     => '',
				'currency'   => '',
				'scenarios'  => '',
			),
			$atts,
			'smartmoney77'
		);

		return sm77_render_embed(
			array(
				'calculator' => $atts['calculator'],
				'lang'       => $atts['lang'],
				'height'     => absint( $atts['height'] ),
				'width'      => $atts['width'],
				'currency'   => $atts['currency'],
				'scenarios'  => in_array( strtolower( (string) $atts['scenarios'] ), array( '1', 'true', 'yes' ), true ),
				'error'      => __( 'SmartMoney77: Please specify a valid calculator. See Settings > SmartMoney77 for available options.', 'smartmoney77-financial-calculators' ),
			)
		);
	}
}
