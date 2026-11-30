<?php
/**
 * Plugin Name:       Joist Builder
 * Description:       A free, open source page builder for WordPress.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Jonasaur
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

require_once JOIST_PATH. 'includes/admin-page.php';
require_once JOIST_PATH. 'includes/assets.php';
require_once JOIST_PATH. 'includes/rest-api.php';
require_once JOIST_PATH. 'includes/shortcode.php';