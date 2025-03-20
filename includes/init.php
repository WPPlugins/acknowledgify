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

// Sanitize and validate settings
function acknowledgify_sanitize_settings( $input ) {
	$new_input = [];
	
	// General Settings.
	$new_input['enable_humans_txt']  = ( isset( $input['enable_humans_txt'] ) && ! empty( $input['enable_humans_txt'] ) ) ? 1 : 0;
	$new_input['enable_meta_tags']   = ( isset( $input['enable_meta_tags'] ) && ! empty( $input['enable_meta_tags'] ) ) ? 1 : 0;
	$new_input['enable_footer_link'] = ( isset( $input['enable_footer_link'] ) && ! empty( $input['enable_footer_link'] ) ) ? 1 : 0;

	// humans.txt Settings.
	$new_input['humans_template']       = sanitize_text_field( $input['humans_template'] ?? 'freelancer' );
	$new_input['humans_custom_content'] = wp_kses_post( $input['humans_custom_content'] ?? '' );

	// Freelancer Template Fields.
	$new_input['freelancer_name'] = sanitize_text_field( $input['freelancer_name'] ?? '' );
	$new_input['freelancer_website']    = esc_url_raw( $input['freelancer_website'] ?? '' );
	$new_input['freelancer_email']      = sanitize_email( $input['freelancer_email'] ?? '' );
	$new_input['freelancer_location']   = sanitize_text_field( $input['freelancer_location'] ?? '' );
	$new_input['freelancer_project']    = sanitize_text_field( $input['freelancer_project'] ?? '' );
	$new_input['freelancer_role']       = sanitize_text_field( $input['freelancer_role'] ?? '' );
	$new_input['freelancer_thanks_to']  = sanitize_text_field( $input['freelancer_thanks_to'] ?? '' );

	// Agency Template Fields.
	$new_input['agency_name']      = sanitize_text_field( $input['agency_name'] ?? '' );
	$new_input['agency_website']     = esc_url_raw( $input['agency_website'] ?? '' );
	$new_input['agency_contact']     = sanitize_email( $input['agency_contact'] ?? '' );
	$new_input['agency_location']    = sanitize_text_field( $input['agency_location'] ?? '' );
	$new_input['agency_project']     = sanitize_text_field( $input['agency_project'] ?? '' );
	$new_input['agency_design']      = sanitize_text_field( $input['agency_design'] ?? '' );
	$new_input['agency_development'] = sanitize_text_field( $input['agency_development'] ?? '' );
	$new_input['agency_seo']         = sanitize_text_field( $input['agency_seo'] ?? '' );
	$new_input['agency_hosting']     = sanitize_text_field( $input['agency_hosting'] ?? '' );
	$new_input['agency_thanks']      = sanitize_text_field( $input['agency_thanks'] ?? '' );

	// Meta Tags Settings.
	$new_input['meta_author']         = sanitize_text_field( $input['meta_author'] ?? '' );
	$new_input['meta_designer']       = sanitize_text_field( $input['meta_designer'] ?? '' );
	$new_input['meta_developer']      = sanitize_text_field( $input['meta_developer'] ?? '' );
	$new_input['meta_copyright']      = sanitize_text_field( $input['meta_copyright'] ?? '' );
	$new_input['meta_owner']          = sanitize_text_field( $input['meta_owner'] ?? '' );
	$new_input['meta_publisher']      = sanitize_text_field( $input['meta_publisher'] ?? '' );
	$new_input['meta_manage']         = sanitize_text_field( $input['meta_mange'] ?? '' );
	$new_input['meta_power']          = sanitize_text_field( $input['meta_power'] ?? '' );
	$new_input['meta_acknowledgment'] = sanitize_text_field( $input['meta_acknowledgment'] ?? '' );

	// Footer Link Settings.
	$new_input['footer_link_text']    = sanitize_text_field( $input['footer_link_text'] ?? 'Made by Acknowledgify' );
	$new_input['footer_link_url']     = esc_url_raw( $input['footer_link_url'] ?? 'https://youragency.com' );
	$new_input['footer_text_color']   = sanitize_hex_color( $input['footer_text_color'] ?? '#000000' );
	$new_input['footer_font_size']    = sanitize_text_field( $input['footer_font_size'] ?? '16px' );
	$new_input['footer_custom_class'] = sanitize_text_field( $input['footer_custom_class'] ?? '' );
	$new_input['footer_placement_options'] = sanitize_text_field( $input['footer_placement_options'] ?? 'Auto-insert' );

	return $new_input;
}
