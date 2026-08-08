<?php
// Define a namespace for the plugin Meta_tags
namespace Acknowledgify\Includes;
use Acknowledgify\Includes\Humans_txt;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load helpers and core functionality
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/helpers.php';
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/hooks.php';
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/footer-link.php';
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/php-snippet.php';
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/humans-txt.php';
require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'includes/meta-tags.php';

// Load admin functionality only if in WP Admin
if ( is_admin() ) {
    require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'admin/admin-settings.php';
    require_once ACKNOWLEDGIFY_PLUGIN_DIR . 'admin/admin-menu.php';
}

