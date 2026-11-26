<?php
/**
 * Plugin Name:       Joist Builder
 * Description:       En gratis, open source page builder til WordPress.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Dit navn
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       joist-builder
 */

// Forhindrer at filen kan køres direkte uden om WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JOIST_VERSION', '0.1.0' );
define( 'JOIST_PATH', plugin_dir_path( __FILE__ ) );
define( 'JOIST_URL', plugin_dir_url( __FILE__ ) );
