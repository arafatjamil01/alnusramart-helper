<?php
/**
 * Plugin Name:       Alnusramart Helper
 * Plugin URI:
 * Description:       A helper plugin for Alnusramart theme
 * Version:           1.0
 * Author:            Alnusramart
 * Author URI:
 * License:           GPL v2 or later
 * Text Domain:       alnusramart-helper
 * Domain Path:       /languages/
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Move coupon section to the top of the checkout page
 */
function alnusramart_move_coupon_to_top() {
	// Remove the coupon form from its default position (top).
	remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

	// Remove the coupon form from the bottom position (if set by Shoptimizer).
	remove_action( 'woocommerce_after_checkout_form', 'woocommerce_checkout_coupon_form' );

	// Add the coupon form back to the top position with higher priority.
	add_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 5 );
}

add_action( 'init', 'alnusramart_move_coupon_to_top' );

// Change the 'Place Order' button to Bengali Text - 'অর্ডার করুন'
function alnusramart_change_place_order_button_text() {
	return 'অর্ডার করুন';
}

add_filter( 'woocommerce_order_button_text', 'alnusramart_change_place_order_button_text' );

/**
 * Enqueue frontend styles
 * Priority 999 ensures the CSS loads after all theme styles
 */
function alnusramart_enqueue_frontend_styles() {
	wp_enqueue_style(
		'alnusramart-helper-frontend',
		plugin_dir_url( __FILE__ ) . 'assets/alnusra-frontend.css',
		array(),
		'1.0',
		'all'
	);
}

add_action( 'wp_enqueue_scripts', 'alnusramart_enqueue_frontend_styles', 25 );
