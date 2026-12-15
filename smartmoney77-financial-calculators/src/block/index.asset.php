<?php
// phpcs:ignoreFile -- generated-style asset file; register_block_type() requires the name index.asset.php.
/**
 * Script dependencies for the block editor script (read by register_block_type).
 *
 * Without this file WordPress loads index.js with no dependencies, before
 * wp-blocks and wp-element exist, and the block is never registered.
 *
 * @package SmartMoney77_Calculators
 */

defined( 'ABSPATH' ) || exit;

return array(
	'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
	'version'      => '2.0.1',
);
