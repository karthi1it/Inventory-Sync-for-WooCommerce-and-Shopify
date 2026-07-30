<?php
/**
 * Fires only when the plugin is deleted via the WordPress admin (Plugins ->
 * Delete), never on ordinary deactivation. Removes everything this plugin
 * ever wrote to the database, including the Client Secret, so nothing
 * sensitive is left behind after uninstall.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

delete_option( 'wsi_options' );
delete_option( 'wsi_reconcile_cursor' );

wp_clear_scheduled_hook( 'wsi_reconciliation_tick' );

// Drop the custom tables created on activation.
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}wsi_sync_log" );
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}wsi_location_stock" );

// Remove the per-product mapping meta this plugin added to WooCommerce products/variations.
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s", '_wsi_shopify_inventory_item_id' ) );
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s", '_wsi_shopify_variant_id' ) );
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s", '_wsi_shopify_label' ) );

// Transients (access token cache, locks, webhook replay dedupe) expire on their own,
// but clear them immediately rather than waiting them out.
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_wsi\\_%' OR option_name LIKE '_transient_timeout_wsi\\_%'" );
