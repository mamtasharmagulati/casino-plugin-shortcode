<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

if(!class_exists('Casino_Card_Uninstall')){
    class Casino_Card_Uninstall {
        public static function casino_card_on_uninstallation() {
            global $wpdb;
            $options_table = $wpdb->options;
            delete_option('casino_card_api_username');
            delete_option('casino_card_api_password');
            $wpdb->query(
                $wpdb->prepare(
                    "DELETE FROM {options_table} WHERE option_name LIKE %s OR option_name LIKE %s",
                    $transient_prefix . '%',
                    $timeout_prefix . '%'
                )
            );
        }
    }
}