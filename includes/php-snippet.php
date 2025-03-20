<?php
/**
 * php-snippet.php
 *
 * Outputs a customizable footer link and provides a shortcode.
 */

// Define a namespace for the plugin Footer-Link and Helper
use Acknowledgify\Includes\Footer_Link;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// If the function is not already defined, define it here
if ( ! function_exists( 'acknowledgify_display_madeby_footer' ) ) {
    function acknowledgify_display_madeby_footer() {
        Footer_Link::footer_output("php_snippet");
    }
}