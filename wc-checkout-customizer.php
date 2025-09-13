<?php
/**
 * Plugin Name: WooCommerce Checkout Customizer
 * Description: Customize WooCommerce checkout page - Hide description and change the billing address title.
 * Version: 1.0
 * Author: M A Shuab Ratan
 * Text Domain: wc-checkout-customizer
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit; 
}

class WC_Checkout_Customizer {

    private static $instance = null;

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->includes();
        $this->init_hooks();
    }

    /**
     * Include necessary files
     */
    private function includes() {
        require_once plugin_dir_path(__FILE__) . 'includes/admin-menu.php';
        require_once plugin_dir_path(__FILE__) . 'includes/menu-content.php';
    }

    /**
     * Initialize plugin hooks
     */
    private function init_hooks() {
        new WC_Checkout_Customizer_Admin_Menu();
    }

}

// Initialize the plugin
WC_Checkout_Customizer::get_instance();