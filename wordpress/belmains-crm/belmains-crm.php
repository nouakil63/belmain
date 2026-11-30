<?php
/**
 * Plugin Name: Belmains CRM
 * Description: Pilotage privé de la boutique : commandes, clients, audience consentie, publicité Meta après accord, stocks, SAV et expéditions.
 * Version: 0.5.2
 * Requires at least: 6.3
 * Requires PHP: 8.0
 * Author: Belmains
 * License: GPL-2.0-or-later
 * Text Domain: belmains-crm
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'BCRM_VERSION', '0.5.2' );
define( 'BCRM_PATH', plugin_dir_path( __FILE__ ) );
define( 'BCRM_URL', plugin_dir_url( __FILE__ ) );
// Visitors and API clients must never receive PHP notices: one warning printed ahead of a JSON body makes
// the answer unreadable for the logistician's connector, and it discloses server paths. WordPress hides
// them itself only once it knows the request is an API call, which is too late when the hosting account
// displays errors and the caller sent no JSON Accept header. Logging and command-line runs are untouched.
if ( 'cli' !== PHP_SAPI && ! ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ) {
    ini_set( 'display_errors', '0' ); // phpcs:ignore WordPress.PHP.IniSet.display_errors_Disallowed -- production only, see above.
}
require_once BCRM_PATH . 'includes/class-bcrm-commerce.php';
require_once BCRM_PATH . 'includes/class-bcrm-tracking.php';
require_once BCRM_PATH . 'includes/class-bcrm-shipping.php';
require_once BCRM_PATH . 'includes/class-bcrm-audience.php';
require_once BCRM_PATH . 'includes/class-bcrm-meta.php';
require_once BCRM_PATH . 'includes/class-bcrm-support.php';
require_once BCRM_PATH . 'includes/class-bcrm-privacy.php';
require_once BCRM_PATH . 'includes/class-bcrm-contact.php';
require_once BCRM_PATH . 'includes/class-bcrm-withdrawal.php';
require_once BCRM_PATH . 'includes/class-bcrm-marketing.php';
require_once BCRM_PATH . 'includes/class-bcrm-app.php';

register_activation_hook( __FILE__, array( 'BCRM_App', 'activate' ) );
register_deactivation_hook( __FILE__, function () { wp_clear_scheduled_hook( 'bcrm_daily_cleanup' ); } );
add_action( 'before_woocommerce_init', function () {
    if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );
add_action( 'plugins_loaded', array( 'BCRM_App', 'register' ), 30 );
add_action( 'plugins_loaded', array( 'BCRM_Privacy', 'register' ), 32 );
add_action( 'plugins_loaded', array( 'BCRM_Contact', 'register' ), 31 );
add_action( 'plugins_loaded', array( 'BCRM_Withdrawal', 'register' ), 31 );
