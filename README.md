# Speedwright Checkout Auditor for WooCommerce

Free, read-only WooCommerce plugin that audits the checkout for things that lose sales.

**Download:** [speedwright-checkout-auditor-for-woocommerce.zip](./speedwright-checkout-auditor-for-woocommerce.zip) (click the file, then "Download raw file"). Then in WordPress go to Plugins, Add New, Upload Plugin.

## What it checks

- Cart and checkout pages, payment methods, test or sandbox mode left on
- Guest checkout, optional fields, cart and checkout speed
- Shipping zones, stock hold time, taxes, new-order email
- HTTPS, terms and privacy pages
- Failed and cancelled orders in the last 30 days, products without price or image, cart recovery tools

## Safe by design

- Read-only: it never changes your site and stores nothing
- Runs only when an administrator presses the button (Tools, then the plugin's page)
- Every check is isolated, so one failing check cannot break the page
- Score from 0 to 100 plus a "Copy report" button to share with your developer or host

## Requirements

WordPress 5.8+, PHP 7.4+. WooCommerce must be active.

## Source

The plugin source is in this repository: main file, `includes/framework.php` (page, scoring, report) and `includes/checks.php` (the checks). License: GPLv2 or later.

Built by [Darshan Patel](https://itsdarshanpatel.com), WordPress developer.
