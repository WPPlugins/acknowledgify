<?php
// Define a namespace for the plugin Hooks
namespace Acknowledgify\Includes;
use Acknowledgify\Includes\Humans_txt;
use Acknowledgify\Includes\Meta_tags;
use Acknowledgify\Includes\Footer_link;
use Acknowledgify\Admin\Settings;
use Acknowledgify\Admin\Menu;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Hooks {
    /**
     * Initialize all hooks.
     */
    public static function init() {
        add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_admin_scripts' ] );
        add_action( 'init', [ __CLASS__, 'add_rewrite_rules' ] );
        add_filter( 'query_vars', [ __CLASS__, 'query_vars' ] );
        add_action( 'template_redirect', [ __CLASS__, 'output_humans_txt' ] );
        add_action( 'wp_head', [ __CLASS__, 'add_humans_txt_link' ] );
        add_action( 'wp_head', [ __CLASS__, 'add_meta_tags' ] );
        add_action( 'wp_footer', [ __CLASS__, 'footer_output' ] );
        add_action('admin_post_acknowledgify_export', [ 'Acknowledgify\Admin\Settings', 'acknowledgify_export_settings' ]);
        add_action('admin_post_acknowledgify_import', [ 'Acknowledgify\Admin\Settings', 'acknowledgify_import_settings' ]);
		
		// Defense-in-depth: make sure no public handler exists
        remove_action('admin_post_nopriv_acknowledgify_import', [' Acknowledgify\Admin\Settings', 'acknowledgify_import_settings' ]);
        remove_action('admin_post_nopriv_acknowledgify_export', [' Acknowledgify\Admin\Settings', 'acknowledgify_export_settings' ]);
		
        add_shortcode( 'acknowledgify_madeby_footer', [ __CLASS__, 'footer_link_shortcode' ] );
    }

    /**
     * Register Settings.
     */
    public static function register_settings() {
        register_setting( 'acknowledgify_options_group', 'acknowledgify_settings', 'acknowledgify_sanitize_settings' );
    }

    /**
     * Enqueue Admin Scripts.
     */
    public static function enqueue_admin_scripts( $hook ) {
        Settings::enqueue_admin_scripts( $hook );
    }

    /**
     * Add Rewrite Rules.
     */
    public static function add_rewrite_rules() {
        if(Helper::get_setting( 'enable_humans_txt', 0 ))
        {
            Humans_txt::add_write_rules();
        }
        remove_filter( 'template_redirect', 'redirect_canonical' ); // Prevent WordPress redirect
        flush_rewrite_rules();
    }

    /**
     * Register Query Vars.
     */
    public static function query_vars( $vars ) {
        return Humans_txt::query_vars( $vars );
    }

    /**
     * Output Humans.txt Content.
     */
    public static function output_humans_txt() {
        Humans_txt::output_humans_txt();
    }

    /**
     * Add Humans.txt Link in <head>.
     */
    public static function add_humans_txt_link() {
        Humans_txt::add_humans_txt_link();
    }

    /**
     * Add Meta Tags in <head>.
     */
    public static function add_meta_tags() {
        Meta_Tags::add_meta_tags();
    }

    /**
     * Output Footer Link.
     */
    public static function footer_output() {
        Footer_Link::footer_output("auto_insert");
    }

    /**
     * Footer Shortcode.
     */
    public static function footer_link_shortcode() {
        ob_start();
        Footer_Link::footer_output("shortcode");
        return ob_get_clean();
    }
}

// Initialize all hooks
Hooks::init();
