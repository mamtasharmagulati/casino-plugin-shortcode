<?php
/**
 * Plugin Name: Casino Card Plugin
 * Description: Provides the [casino_card id="..."] shortcode to display casino cards with detailed casino information.
 * Version: 1.1
 * Author: Mamta Gulati
 * Text Domain: casino-card-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}
require_once plugin_dir_path(__FILE__) . 'includes/class-casino-card.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-casino-card-uninstall.php';

$Cc_plugin = new Casino_Card();
register_uninstall_hook(__FILE__, array('Casino_Card_Uninstall', 'casino_card_on_uninstallation' ));