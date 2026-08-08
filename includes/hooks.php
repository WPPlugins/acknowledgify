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
        // Runs before any footer renders, so upgraded sites keep their current
        // markup on the very first request after the update.
        add_action( 'plugins_loaded', [ __CLASS__, 'maybe_migrate_settings' ] );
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
        add_action('admin_notices', [ 'Acknowledgify\Admin\Settings', 'render_import_notice' ]);
		
		// Defense-in-depth: make sure no public handler exists
        remove_action('admin_post_nopriv_acknowledgify_import', [' Acknowledgify\Admin\Settings', 'acknowledgify_import_settings' ]);
        remove_action('admin_post_nopriv_acknowledgify_export', [' Acknowledgify\Admin\Settings', 'acknowledgify_export_settings' ]);
		
        add_shortcode( 'acknowledgify_madeby_footer', [ __CLASS__, 'footer_link_shortcode' ] );
    }

    /**
     * Back-fill settings introduced after a site was first configured.
     *
     * footer_style_mode decides whether the plugin emits inline styles. Styling
     * now applies in every placement mode, where previously it only applied to
     * Auto-insert, so existing sites are given the mode that reproduces exactly
     * what they render today:
     *
     *   auto_insert            -> plugin   (had inline styling, keeps it)
     *   shortcode/php_snippet  -> external (had none, keeps none)
     *
     * New installs take the 'plugin' default from Helper::get_defaults().
     *
     * Idempotent: it returns early once the key is present, so it is safe on
     * every request.
     *
     * @return void
     */
    public static function maybe_migrate_settings() {
        $settings = get_option( 'acknowledgify_settings', array() );

        // Nothing configured yet: a fresh install picks up the default.
        if ( ! is_array( $settings ) || empty( $settings ) ) {
            return;
        }

        if ( array_key_exists( 'footer_style_mode', $settings ) ) {
            return;
        }

        // Normalise before comparing. A pre-existing sanitiser bug could store
        // 'Auto-insert', which should still be read as the auto-insert mode.
        $placement = strtolower(
            str_replace( '-', '_', (string) ( $settings['footer_placement_options'] ?? 'auto_insert' ) )
        );

        $settings['footer_style_mode'] = ( 'auto_insert' === $placement ) ? 'plugin' : 'external';

        update_option( 'acknowledgify_settings', $settings );
    }

    /**
     * Register Settings.
     */
    public static function register_settings() {
        // Must be a resolvable callable. This previously passed the bare string
        // 'acknowledgify_sanitize_settings', which PHP resolves against the
        // global namespace only -- the function lived in Acknowledgify\Includes,
        // so the sanitise filter raised a TypeError on save and the option was
        // never written.
        register_setting(
            'acknowledgify_options_group',
            'acknowledgify_settings',
            array( Settings::class, 'sanitize_settings' )
        );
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
        Humans_txt::add_write_rules();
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
        return Footer_Link::get_markup( 'shortcode' );
    }
}

// Initialize all hooks
Hooks::init();
