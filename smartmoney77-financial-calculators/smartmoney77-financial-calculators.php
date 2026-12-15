<?php
/**
 * Plugin Name:       SmartMoney77 Financial Calculators
 * Plugin URI:        https://smartmoney77.com/en/embed
 * Description:       Embed 31 free financial calculators from SmartMoney77: compound interest, FIRE, credit card payoff, S&P 500, Bitcoin, gold and more. 5 languages, 23 currencies, auto height.
 * Version:           2.0.1
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * Tested up to:      7.2
 * Author:            SmartMoney77
 * Author URI:        https://smartmoney77.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       smartmoney77-financial-calculators
 * Domain Path:       /languages
 *
 * @package SmartMoney77_Calculators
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
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, see https://www.gnu.org/licenses/gpl-2.0.html.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SM77_VERSION', '2.0.1' );
define( 'SM77_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SM77_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SM77_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Load plugin classes.
require_once SM77_PLUGIN_DIR . 'includes/class-sm77-calculators.php';
require_once SM77_PLUGIN_DIR . 'includes/class-sm77-shortcode.php';
require_once SM77_PLUGIN_DIR . 'includes/class-sm77-settings.php';
require_once SM77_PLUGIN_DIR . 'includes/class-sm77-block.php';

/**
 * Initialize the plugin.
 *
 * @return void
 */
function sm77_init() {
	SM77_Shortcode::init();
	SM77_Settings::init();
	SM77_Block::init();
}
add_action( 'plugins_loaded', 'sm77_init' );

/**
 * Load bundled translations (translate.wordpress.org packs take precedence).
 *
 * @return void
 */
function sm77_load_textdomain() {
	load_plugin_textdomain( 'smartmoney77-financial-calculators', false, dirname( SM77_PLUGIN_BASENAME ) . '/languages' );
}
add_action( 'init', 'sm77_load_textdomain' );

/**
 * Register frontend assets. They are enqueued only where a calculator renders.
 *
 * @return void
 */
function sm77_register_assets() {
	wp_register_style( 'sm77-frontend', SM77_PLUGIN_URL . 'assets/css/frontend.css', array(), SM77_VERSION );
	wp_register_script(
		'sm77-auto-height',
		SM77_PLUGIN_URL . 'assets/js/auto-height.js',
		array(),
		SM77_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'init', 'sm77_register_assets' );

/**
 * Enqueue the frontend stylesheet on singular content that holds a calculator.
 *
 * @return void
 */
function sm77_enqueue_frontend_styles() {
	$post = get_post();
	if ( is_singular() && $post && ( has_shortcode( $post->post_content, 'smartmoney77' ) || has_block( 'smartmoney77/calculator', $post ) ) ) {
		wp_enqueue_style( 'sm77-frontend' );
	}
}
add_action( 'wp_enqueue_scripts', 'sm77_enqueue_frontend_styles' );

/**
 * Add settings link to the plugins page.
 *
 * @param array $links Existing plugin action links.
 * @return array Modified plugin action links.
 */
function sm77_plugin_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=smartmoney77' ) ) . '">'
		. esc_html__( 'Settings', 'smartmoney77-financial-calculators' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . SM77_PLUGIN_BASENAME, 'sm77_plugin_action_links' );
