<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}
require_once plugin_dir_path( __FILE__ ) . '/class-casino-card-activate.php';

if(!class_exists('Casino_Card')){
    class Casino_Card {
        public function __construct() {
            add_shortcode( 'casino_card', array( $this, 'casino_card_shortcode' ) );
            add_action('wp_enqueue_scripts',  array($this, 'casino_card_enqueue_assets' ));
            add_action('enqueue_block_editor_assets',  array($this, 'casino_card_enqueue_assets' ));
            add_action('admin_enqueue_scripts', array($this,'casino_card_admin_styles'));
            add_action('admin_menu', array($this, 'casino_card_add_settings_page' ));
            add_action('admin_init', array('Casino_Card_Activate', 'casino_card_register_settings' ));
            add_filter('pre_update_option_casino_card_api_password', function ($new_value) {
                return base64_encode($new_value);
            });
        }                
        // Enqueue styles
        function casino_card_enqueue_assets() {
            wp_enqueue_style(
                'casino-card-styles',
                plugin_dir_url(__FILE__) . '../assets/css/casino-card.css',
                array(),
                null
            );            
        }
        function casino_card_enqueue_styles(){
            wp_enqueue_style(
                'casino-card-lato-font',
                'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap',
                array(),
                null
            );
        }
        function casino_card_admin_styles($hook){
            if ($hook !== 'settings_page_casino-card-settings') {
                return;
            }
            wp_enqueue_style(
                'casino-card-admin-style',
                plugin_dir_url(__FILE__) . '../assets/css/casino-admin.css',
                array(),
                null
            );
        }      
        // Add settings page
        function casino_card_add_settings_page() {
            add_options_page(
                'Casino Card Settings',
                'Casino Card Settings',
                'manage_options',
                'casino-card-settings',
                array($this,'casino_card_render_settings_page')
            );
        }        
        // Render Casino credentials settings page
        function casino_card_render_settings_page() {
            ?>
            <div class="wrap" id="casino-card-wrap">
                <h1><strong>Casino Card Settings</strong></h1>
                <form method="post" action="options.php">
                    <?php
                    settings_fields('casino_card_options_group');
                    do_settings_sections('casino_card-settings');
                    submit_button('Save API Credentials','primary','casino_card_submit',true,'id="casino-card-save-btn"');
                    ?>
                </form>
            </div>
        <?php }      
        //shortcode for Casino Card
        function casino_card_shortcode($atts) {
            $template_path = plugin_dir_path(__FILE__) . '../templates/';
            $atts = shortcode_atts(array(
                'id'     => '',
                'layout' => 'portrait',
            ), $atts, 'casino_card');

            $casino_id = sanitize_text_field($atts['id']);
            $layout    = sanitize_text_field($atts['layout']);

            if (empty($casino_id)) {
                return '<p class="casino-error">Please provide a casino ID.</p>';
            }

            // Fetch credentials from database
            $username = get_option('casino_card_api_username');
            $password = base64_decode(get_option('casino_card_api_password'));

            if (!$username || !$password) {
                return '<p class="casino-error">Please configure your API credentials in the plugin settings.</p>';
            }

            // Check cached HTML
            $transient_key = 'casino_html_' . $casino_id;
            $cached_html = get_transient($transient_key);
            if ($cached_html !== false) {
                return $cached_html; 
            }

            // Fetch data from API
            $endpoint = "https://2025q2wpdev.cartable.info/casinos/{$casino_id}";
            $response = wp_remote_get($endpoint, array(
                'headers' => array(
                    'Authorization' => 'Basic ' . base64_encode("$username:$password")
                ),
                'timeout' => 15
            ));

            if (is_wp_error($response)) {
                return '<p class="casino-error">Unable to fetch casino data.</p>';
            }

            $status_code = wp_remote_retrieve_response_code($response);
            if ($status_code === 401) {
                return '<p class="casino-error">Authentication failed. Please check your API credentials.</p>';
            } elseif ($status_code !== 200) {
                return '<p class="casino-error">Failed to fetch casino data. Status code: ' . esc_html($status_code) . '</p>';
            }

            $casino_data = json_decode(wp_remote_retrieve_body($response), true);
            if (!$casino_data) {
                return '<p class="casino-error">Casino not found or invalid response.</p>';
            }

            $data = $casino_data; 
            $card_layout = ($layout === 'landscape') ? 'landscape' : 'portrait';

            ob_start();
            include $template_path . 'casino-form.php';
            $html_output = ob_get_clean();

            set_transient($transient_key, $html_output, HOUR_IN_SECONDS);

            return $html_output; 
        }
     
        
    }
}
//new Casino_Card();