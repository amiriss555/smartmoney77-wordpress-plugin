<?php
/**
 * Gutenberg block registration and server-side rendering.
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
 * Class SM77_Block
 *
 * Handles Gutenberg block registration and server-side rendering.
 */
class SM77_Block {

	/**
	 * Initialize block hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_block' ) );
	}

	/**
	 * Register the Gutenberg block and hand the calculator list to the editor.
	 *
	 * @return void
	 */
	public static function register_block() {
		$block = register_block_type(
			SM77_PLUGIN_DIR . 'src/block',
			array(
				'render_callback' => array( __CLASS__, 'render_block' ),
			)
		);

		if ( ! $block || empty( $block->editor_script_handles ) ) {
			return;
		}

		$handle = $block->editor_script_handles[0];
		$lang   = sm77_get_admin_lang();
		$calcs  = array();
		foreach ( sm77_get_calculators() as $slug => $calc ) {
			$calcs[] = array(
				'slug'   => $slug,
				'name'   => sm77_get_calculator_name( $slug, $lang ),
				'group'  => $calc['group'],
				'height' => (int) $calc['height'],
				'langs'  => $calc['langs'],
			);
		}
		$data = array(
			'calculators' => $calcs,
			'groups'      => sm77_get_group_labels(),
			'languages'   => sm77_get_languages(),
		);
		wp_add_inline_script( $handle, 'window.sm77BlockData = ' . wp_json_encode( $data ) . ';', 'before' );
		wp_set_script_translations( $handle, 'smartmoney77-financial-calculators', SM77_PLUGIN_DIR . 'languages' );
	}

	/**
	 * Server-side render callback for the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string HTML output.
	 */
	public static function render_block( $attributes ) {
		return sm77_render_embed(
			array(
				'calculator'  => isset( $attributes['calculator'] ) ? $attributes['calculator'] : '',
				'lang'        => isset( $attributes['lang'] ) ? $attributes['lang'] : '',
				'height'      => isset( $attributes['height'] ) ? absint( $attributes['height'] ) : 0,
				'currency'    => isset( $attributes['currency'] ) ? $attributes['currency'] : '',
				'scenarios'   => ! empty( $attributes['scenarios'] ),
				'show_credit' => isset( $attributes['showCredit'] ) ? (bool) $attributes['showCredit'] : null,
				'error'       => __( 'SmartMoney77: Please select a calculator in the block settings.', 'smartmoney77-financial-calculators' ),
			)
		);
	}
}
