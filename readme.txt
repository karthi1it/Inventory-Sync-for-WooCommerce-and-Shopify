=== Inventory Sync for WooCommerce and Shopify ===
Contributors: karthi
Tags: woocommerce, shopify, inventory, sync, stock
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
WC requires at least: 8.0
WC tested up to: 9.5
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Two-way inventory sync between WooCommerce and Shopify with manual product mapping - no SKU matching required.

== Description ==

Inventory Sync for WooCommerce and Shopify keeps stock levels in sync between a WooCommerce store and a Shopify store running side by side.

**Manual product mapping, not SKU guessing.** Go to WooCommerce -> Shopify Sync -> Product Mapping, search for the matching Shopify product for each WooCommerce product/variation, and select it. Only mapped products are ever synced - anything left unmapped (store-exclusive items on either platform) is left completely alone.

**Real-time, both directions.**

* WooCommerce -> Shopify: any stock change (manual edit, order, REST API) pushes to a Shopify location you choose.
* Shopify -> WooCommerce: a webhook updates WooCommerce the moment stock changes in Shopify, summed across whichever locations you choose to count.

**Multi-location aware.** Pick one Shopify location to receive WooCommerce's pushes, and any set of locations to sum when pulling stock back into WooCommerce (which only has a single stock number per product).

**Self-healing.** An hourly reconciliation job re-checks true Shopify stock levels for every mapped product and corrects any drift a missed webhook left behind, so the two stores can't silently diverge for long.

**Full audit log.** Every push, pull, skip, and error is recorded with old/new quantities so you can see exactly what happened and when.

= Requirements =

* WooCommerce installed and active.
* A custom app created in Shopify's Dev Dashboard, installed on your store, with `read_inventory`, `write_inventory`, `read_products`, and `read_locations` scopes.
* Your WordPress site must be reachable over a public URL (Shopify needs to be able to reach the webhook endpoint).

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/inventory-sync-for-woocommerce-and-shopify`, or install the zip via Plugins -> Add New -> Upload Plugin.
2. Activate the plugin. WooCommerce must already be active.
3. Create a custom app in Shopify's Dev Dashboard (dev.shopify.com/dashboard), configure the required scopes listed above, and install it on your store. Copy the Client ID and Secret from the app's Credentials screen.
4. In WordPress, go to WooCommerce -> Shopify Sync. Enter your shop domain, Client ID, and Secret, then save.
5. Click "Test connection" to confirm it works, then "Register webhook" to enable real-time updates from Shopify.
6. Set a Write location ID (where WooCommerce pushes stock to) and, optionally, Read location IDs (which locations count toward WooCommerce's stock number).
7. Go to WooCommerce -> Shopify Sync -> Product Mapping and map each WooCommerce product/variation you want synced to its Shopify equivalent.

== Frequently Asked Questions ==

= Do SKUs need to match between the two stores? =

No. Matching is done manually on the Product Mapping page. This is intentional, so products that only exist on one platform are never touched by the sync.

= What happens to products I don't map? =

Nothing. They're left alone entirely, in both directions.

= Does this support multiple Shopify locations? =

Yes for reading (summed across whichever locations you choose). For writing, WooCommerce only has a single stock number per product, so you choose one Shopify location to receive WooCommerce's pushes.

= How does it avoid infinite sync loops? =

Each direction sets a brief lock on the product right before writing to the other platform. If the resulting webhook or save comes back within that window, it's recognised as an echo of the plugin's own write and skipped.

= Where is the API secret stored? =

In the WordPress options table, like any other plugin setting. It is never displayed in plaintext in the browser by default (there's a Show/Hide toggle to reveal it when you need to verify it), and it's deleted automatically if you delete the plugin.

== Screenshots ==

1. Settings page - connect your Shopify app credentials.
2. Product Mapping page - search and map each product manually.
3. Sync log - full history of every push, pull, and correction.

== Changelog ==

= 1.1.0 =
* Switched Shopify authentication to the client_credentials OAuth grant (Client ID + Secret), matching Shopify's Dev Dashboard app model.
* Added manual Product Mapping page; removed automatic SKU-based matching.
* Fixed a bug where WooCommerce -> Shopify pushes never fired due to incorrect hook timing.
* Added webhook replay protection and stricter input validation.
* Added uninstall cleanup.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.1.0 =
Re-enter your Shopify credentials as Client ID + Secret (the old static access token field is gone), and re-map your products on the new Product Mapping page.
