<?php
// Define a namespace for the Admin_menu
namespace Acknowledgify\Admin;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Menu {
    /**
     * Register Acknowledgify Admin Menu
     */
    public static function register_admin_menu() {
        add_options_page(
            __( 'Acknowledgify Settings', 'acknowledgify' ),
            __( 'Acknowledgify', 'acknowledgify' ),
            'manage_options',
            'acknowledgify',
            [ 'Acknowledgify\Admin\Settings', 'render_settings_page' ]
        );
    }   
}

add_action( 'admin_menu', [ 'Acknowledgify\Admin\Menu', 'register_admin_menu' ] );