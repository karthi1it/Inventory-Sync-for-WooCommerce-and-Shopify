<?php
/**
 * Plugin Name: Inventory Sync for WooCommerce and Shopify
 * Plugin URI: https://example.com/inventory-sync-for-woocommerce-and-shopify
 * Description: Two-way inventory sync between a WooCommerce store and a Shopify store. Match products manually (no SKU matching required), sync stock both directions via webhooks, with hourly drift reconciliation.
 * Version: 1.1.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * WC tested up to: 9.5
 * Author: Karthi
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: inventory-sync-for-woocommerce-and-shopify
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WSI_VERSION', '1.1.0' );
define( 'WSI_PATH', plugin_dir_path( __FILE__ ) );
define( 'WSI_URL', plugin_dir_url( __FILE__ ) );
define( 'WSI_LOCK_TTL', 15 ); // seconds - echo-suppression window for loop prevention
define( 'WSI_RECONCILE_BATCH_SIZE', 40 ); // products processed per cron tick

// Bail early if WooCommerce isn't active.
add_action( 'plugins_loaded', function () {

	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-error"><p><strong>Inventory Sync for WooCommerce and Shopify</strong> requires WooCommerce to be active.</p></div>';
		} );
		return;
	}

	require_once WSI_PATH . 'includes/class-wsi-logger.php';
	require_once WSI_PATH . 'includes/class-wsi-shopify-api.php';
	require_once WSI_PATH . 'includes/class-wsi-settings.php';
	require_once WSI_PATH . 'includes/class-wsi-lock.php';
	require_once WSI_PATH . 'includes/class-wsi-mapping.php';
	require_once WSI_PATH . 'includes/class-wsi-woo-to-shopify.php';
	require_once WSI_PATH . 'includes/class-wsi-webhook-handler.php';
	require_once WSI_PATH . 'includes/class-wsi-reconciliation.php';
	require_once WSI_PATH . 'admin/class-wsi-admin-log-page.php';
	require_once WSI_PATH . 'admin/class-wsi-admin-mapping-page.php';

	WSI_Settings::instance();
	WSI_Woo_To_Shopify::instance();
	WSI_Webhook_Handler::instance();
	WSI_Reconciliation::instance();
	WSI_Admin_Log_Page::instance();
	WSI_Admin_Mapping_Page::instance();

}, 20 );

register_activation_hook( __FILE__, function () {
	require_once WSI_PATH . 'includes/class-wsi-logger.php';
	require_once WSI_PATH . 'includes/class-wsi-mapping.php';
	WSI_Logger::create_table();
	WSI_Mapping::create_table();
	if ( ! wp_next_scheduled( 'wsi_reconciliation_tick' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'wsi_reconciliation_tick' );
	}
} );

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'wsi_reconciliation_tick' );
} );
