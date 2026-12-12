<?php
/**
 * Custom WooCommerce Order Status: Shipped (wc-shipped).
 *
 * @package fastest_theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom WooCommerce order status: Shipped (wc-shipped).
 */
add_action( 'init', 'fastest_register_shipped_order_status' );
function fastest_register_shipped_order_status() {
	register_post_status(
		'wc-shipped',
		array(
			'label'                     => _x( 'Shipped', 'Order status', 'fastest' ),
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: number of orders */
			'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'fastest' ),
		)
	);
}

/**
 * Add Shipped to WooCommerce order statuses list (right after Processing).
 */
add_filter( 'wc_order_statuses', 'fastest_add_shipped_to_order_statuses' );
function fastest_add_shipped_to_order_statuses( $order_statuses ) {
	$new_statuses = array();
	foreach ( $order_statuses as $key => $status ) {
		$new_statuses[ $key ] = $status;
		if ( 'wc-processing' === $key ) {
			$new_statuses['wc-shipped'] = _x( 'Shipped', 'Order status', 'fastest' );
		}
	}
	if ( ! isset( $new_statuses['wc-shipped'] ) ) {
		$new_statuses['wc-shipped'] = _x( 'Shipped', 'Order status', 'fastest' );
	}
	return $new_statuses;
}

/**
 * Treat Shipped as a paid status (Analytics, Reports, $order->is_paid(), downloads).
 */
add_filter( 'woocommerce_order_is_paid_statuses', 'fastest_shipped_is_paid_status' );
function fastest_shipped_is_paid_status( $statuses ) {
	$statuses[] = 'shipped';
	return array_unique( $statuses );
}

/**
 * Include Shipped in WooCommerce legacy reports.
 */
add_filter( 'woocommerce_reports_order_statuses', 'fastest_shipped_in_reports' );
function fastest_shipped_in_reports( $statuses ) {
	if ( is_array( $statuses ) ) {
		$statuses[] = 'shipped';
		return array_unique( $statuses );
	}
	return $statuses;
}

/**
 * Add "Change status to shipped" to Bulk Actions (Classic + HPOS).
 */
add_filter( 'bulk_actions-edit-shop_order', 'fastest_shipped_bulk_action', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'fastest_shipped_bulk_action', 20 );
function fastest_shipped_bulk_action( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'fastest' );
	return $actions;
}

/**
 * Style the Shipped status badge in WP Admin Orders list.
 */
add_action( 'admin_head', 'fastest_shipped_status_admin_badge_css' );
function fastest_shipped_status_admin_badge_css() {
	echo '<style>
		.order-status.status-shipped {
			background: #e0e7ff;
			color: #3730a3;
		}
	</style>';
}
