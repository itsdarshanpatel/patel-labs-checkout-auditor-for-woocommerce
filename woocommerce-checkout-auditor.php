<?php
/**
 * Plugin Name:       WooCommerce Checkout Auditor
 * Plugin URI:        https://itsdarshanpatel.com/portfolio/
 * Description:       Free, read-only WooCommerce checkout audit: payments, guest checkout, test mode, fields, shipping, tax, emails, failed orders and product data, with a score and fixes.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Darshan Patel
 * Author URI:        https://itsdarshanpatel.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       woocommerce-checkout-auditor
 *
 * @package WooCommerce_Checkout_Auditor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DPCA_VERSION', '1.0.0' );
define( 'DPCA_FILE', __FILE__ );

require_once __DIR__ . '/includes/framework.php';
require_once __DIR__ . '/includes/checks.php';
