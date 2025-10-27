<?php

/**
 * Plugin Name: BrivonCare Api Integration
 * Plugin URI: 
 * Description: Simplifies the BrivonCare OpenAi and other Api integration
 * Version: 1.0.0
 * Author: BrivonCare
 * Author URI: 
 * License: GPL2
 * Text Domain: bvc-api-intg
 */

// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Define Plugin Constants
 */
define('BVC_API_INTG_PATH', plugin_dir_path(__FILE__));
define('BVC_API_INTG_URL', plugin_dir_url(__FILE__));

/**
 * Core Plugin Class Includes
 */
require_once BVC_API_INTG_PATH . 'includes/class-ajax.php';

/**
 * Main Plugin Class
 */
class BrivonCare_Api_Integration
{
    /**
     * Constructor
     */
    public function __construct()
    {
        add_action('init', array($this, 'init'));

        // Initialize
        new BVC_Api_Intg_Ajax();
    }

    public function init()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_api_assets'));
    }

    /**
     * Enqueue API INTG Scripts and Styles
     */
    public function enqueue_api_assets($hook)
    {
        // Enqueue Styles
        wp_enqueue_style(
            'bvc-api-intg-style',
            BVC_API_INTG_URL . 'assets/css/style.css',
            array(),
            '1.0.0'
        );

        // Enqueue Scripts
        wp_enqueue_script(
            'bvc-api-intg-script',
            BVC_API_INTG_URL . 'assets/js/script.js',
            array('jquery'),
            '1.0.0',
            true
        );

        // Pass AJAX URL and Nonce for security
        wp_localize_script(
            'bvc-api-intg-script',
            'local',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('bvc_ajax_nonce')
            )
        );
    }
}

new BrivonCare_Api_Integration;
