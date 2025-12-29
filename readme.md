# Casino Card Plugin

A WordPress plugin to display casino cards with statistics, logos, and customizable elements using shortcodes.  

## Table of Contents
1. [Installation](#installation)  
2. [Configuration](#configuration)  
3. [Usage](#usage)  
4. [Customization](#customization)  
5. [Impact Analysis](#impact-analysis)  
   - [Performance](#performance)  
   - [Plugin Conflicts](#plugin-conflicts)  
   - [Security](#security)  
   - [Cache Impact](#cache-impact)  
6. [Deactivation](#deactivation)

## Installation

Follow these steps to install and activate the plugin:

1. **Download** the plugin ZIP file.  
2. Go to your WordPress dashboard > Plugins > Add New > Upload Plugin.  
3. Select the downloaded ZIP and click **Install Now**.  
4. After installation, click **Activate Plugin**.  


## Configuration

1. After activation, a new menu item "Casino Card Settings" will appear under "Settings" in your WordPress dashboard.  
2. Navigate to the settings page.  
3. Enter your API credentials.  
4. Save changes.  

> Make sure your API credentials are correct to ensure proper data fetching.


## Usage

### Shortcode
You can display a casino card anywhere on your site using the shortcode and even multiple cards with different casino ids on same page:

### php
[casino_card id="{casino_id}"]
#### Optional: You can provide the layout parameter in the shortcode which is optional and if missing 'portrait' layout will be shown.  
[casino_card id="{casino_id}" layout="portrait"]
or
[casino_card id="{casino_id}" layout="landscape"]

## Customization

### CSS Styling:
You can customize the appearance by overriding the plugin's CSS in your child theme or custom CSS plugin.

### Template Override:
If you want to customize the PHP templates:
1. Copy the templates folder from the plugin.
2. Place it inside your theme folder as your-theme/casino-card-plugin/templates/.
3. WordPress will use your theme's template files instead of the plugin’s.

## Impact Analysis
### Performance
 	1. Potential Impact: Loading multiple casino cards can increase page load times due to images and API calls.
### Mitigation Strategies:
	1. Enable lazy loading of images.
	2. Cache API responses locally.
	3. Limit the number of cards per page.

### Plugin Conflicts
	1. Potential Conflicts: Other plugins that also enqueue CSS/JS.

#### Mitigation Strategies:
	1. Prefix all CSS classes and JS functions uniquely.


### Security
#### Considerations:
	-Sanitize and escape all user inputs and API responses.
	-Use wp_nonce for AJAX actions.
	-Ensure proper capability checks for settings pages.
	-Use strong password protection technique.

## Cache Impact

#### Potential Issues:
	-Caching plugins (WP Rocket, W3 Total Cache) may serve old data or cached API results.
	-Object caching may affect dynamic card statistics.

#### Mitigation Strategies:
	-Used versioned CSS/JS when enqueuing scripts.
	-Provide cache-busting query parameters for dynamic AJAX calls.
    -Optionally, provide a "Clear Plugin Cache" button in settings for development/testing.

## Deactivation

To deactivate the plugin:

1. Go to the WordPress dashboard > "Plugins".  
2. Find **Casino Card Plugin** and click **Deactivate**.  

If you wish to completely remove the plugin from your site, you can **uninstall** it after deactivation by deleting it from the "Plugins" page. Upon Uninstallation, your stored casino username and password will be securely removed from the database.  

## Support

For issues or feature requests, please contact the developer directly at - mamtasharmagulati@gmail.com