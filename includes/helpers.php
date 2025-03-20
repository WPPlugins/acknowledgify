<?php

// Define a namespace for the plugin helpers
namespace Acknowledgify\Includes;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Helper class for Acknowledgify plugin functions.
 */
class Helper {
    
    /**
     * Get a plugin setting from the database.
     *
     * @param string $key The setting key.
     * @param mixed  $default The default value if the setting is not found.
     * @return mixed The setting value or default.
     */
    public static function get_setting( $key, $default = '' ) {
        $options = get_option( 'acknowledgify_settings', [] );

        if ( ! is_array( $options ) ) {
            $options = [];
        }

        return ( isset( $options[$key] ) && ! empty( $options[$key] ) ) ? $options[$key] : $default;
    }

    /**
     * Check if a setting exists, then format it with a label.
     *
     * @param string $key The setting key (constant).
     * @param string $label The label to prepend.
     * @return string The formatted string or an empty string.
     */
    public static function format_setting( $key, $label ) {
        $value = self::get_setting( $key, '' );
        return !empty($value) ? "{$label}: " . esc_html($value) . "\n" : '';
    }

    /**
     * Check if a setting exists, then generate a meta tag with the provided label.
     *
     * @param string $key The setting key (constant).
     * @param string $meta_name The meta name to be used in the meta tag.
     * @return string The formatted meta tag string or an empty string if the setting is empty.
     */
    public static function generate_meta_tag($key, $meta_name) {
        $value = self::get_setting( $key, '' );
        return !empty($value) ? '<meta name="' . esc_attr($meta_name) . '" content="' . esc_attr($value) . '">' . "\n" : '';
    }

}
