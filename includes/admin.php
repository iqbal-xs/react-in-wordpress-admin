<?php
/**
 * Admin Settings Page
 * 
 * @package Test_Plugin
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add admin menu
 */

add_action( 'admin_menu', 'test_plugin_add_admin_menu' );

function test_plugin_add_admin_menu() {
    add_menu_page(
        'Test Plugin Settings',
        'Test Plugin',
        'manage_options',
        'test-plugin',
        'test_plugin_settings_page',
        'dashicons-admin-generic'
    );
}

function test_plugin_settings_page() {
    ?>
    <div class="test-plugin-wrap"></div>
    <?php
}

/**
 * Enqueue admin scripts
 */
add_action( 'admin_enqueue_scripts', 'test_plugin_enqueue_admin_scripts' );

function test_plugin_enqueue_admin_scripts( $hook ) {
    // Load scripts only on our plugin's admin page
    if ( $hook !== 'toplevel_page_test-plugin' ) {
        return;
    }

    wp_enqueue_script(
        'test-plugin-admin-script',
        TEST_PLUGIN_URL . 'build/dashboard.js',
        array( 'wp-element', 'wp-i18n' ),
        TEST_PLUGIN_VERSION,
        true
    );
}