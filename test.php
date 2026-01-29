<?php
/**
 * Plugin Name: Test Plugin
 * Description: A simple test plugin for demonstration purposes.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL2
 * Text Domain: test-plugin
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants.
define( 'TEST_PLUGIN_VERSION', '1.0.0' );
define( 'TEST_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TEST_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include required files.
require_once TEST_PLUGIN_DIR . 'includes/admin.php';

// Activation hook.
function test_plugin_activate() {
    // Code to execute on plugin activation.
}

register_activation_hook( __FILE__, 'test_plugin_activate' );

// Deactivation hook.
function test_plugin_deactivate() {
    // Code to execute on plugin deactivation.
}

register_deactivation_hook( __FILE__, 'test_plugin_deactivate' );

