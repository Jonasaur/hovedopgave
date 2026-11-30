<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function joist_enqueue_admin_assets( $hook_suffix ) {
	// Only load on the Joist Builder admin page.
	if ( 'toplevel_page_joist-builder' !== $hook_suffix ) {
		return;
	}

	$asset_file = JOIST_PATH . 'build/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'joist-builder-editor',
		JOIST_URL . 'build/index.js',
		$asset['dependencies'],
		$asset['version'],
		array( 'in_footer' => true )
	);
}
add_action( 'admin_enqueue_scripts', 'joist_enqueue_admin_assets' );