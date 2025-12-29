<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

if(!class_exists('Casino_Card_Activate')){
    class Casino_Card_Activate {
        public static function casino_card_register_settings() {
            register_setting('casino_card_options_group', 'casino_card_api_username');
            register_setting('casino_card_options_group', 'casino_card_api_password');

            add_settings_section('casino_card_main_section', 'Casino API Credentials', null, 'casino_card-settings');

            add_settings_field(
                'casino_card_api_username',
                'API Username',
                function() {
                    $val = esc_attr(get_option('casino_card_api_username', ''));
                    echo "<input type='text' name='casino_card_api_username' value='$val' required/>";
                },
                'casino_card-settings',
                'casino_card_main_section'
            );
            
            add_settings_field(
                'casino_card_api_password',
                'API Password',
                function() {
                    $val = esc_attr(base64_decode(get_option('casino_card_api_password', '')));
                    echo "<input type='password' name='casino_card_api_password' value='$val' required/>";
                },
                'casino_card-settings',
                'casino_card_main_section'
            );
        }
    }
}