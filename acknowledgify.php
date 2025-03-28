<?php
/**
 * Plugin Name: Acknowledgify
 * Plugin URI: https://acknowledgify.com/
 * Description: Acknowledgify allows agencies, freelancers, and developers to add credits and acknowledgments to their WordPress-built websites using humans.txt, meta tags, and footer links.
 * Version: 1.1.1
 * Author: Made Neat
 * Author URI: https://madeneat.com
 * License: GPL2+
 * Text Domain: acknowledgify
 * Domain Path: /languages
 */

use Acknowledgify\Includes\Humans_txt;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin path constants
define( 'ACKNOWLEDGIFY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ACKNOWLEDGIFY_VERSION', '1.0.4' );

// Initialize the plugin
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/init.php';

// Include plugin Settings link
function acknowledgify_plugin_settings_link($links) {
    $settings_link = '<a href="options-general.php?page=acknowledgify">' . __('Settings', 'acknowledgify') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'acknowledgify_plugin_settings_link');


// Plugin activation & deactivation hooks
function acknowledgify_activation() {
	Humans_txt::add_write_rules(); // Defined in humans-txt.php.
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'acknowledgify_activation' );

function acknowledgify_deactivation() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'acknowledgify_deactivation' );
