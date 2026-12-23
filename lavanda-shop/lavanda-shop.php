<?php
/**
 * Plugin Name:       Лаванда – веб продавница (препораки, достава, извештаи)
 * Description:       Дополнителна продажба „Често купувано заедно“ (асоцијативни правила), праг за бесплатна достава, попуст за лојалност, статуси на пратка и извештаи за бизнис случајот „Лаванда“. Домашна работа по Анализа и дизајн на ИС, ФИНКИ 2026/2027.
 * Version:           1.0.0
 * Author:            Драги Постоловски (269066)
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * License:           GPL-2.0-or-later
 * Text Domain:       lavanda-shop
 */

defined( 'ABSPATH' ) || exit;

define( 'LAVANDA_VERSION', '1.0.0' );
define( 'LAVANDA_FILE', __FILE__ );
define( 'LAVANDA_DIR', plugin_dir_path( __FILE__ ) );
define( 'LAVANDA_URL', plugin_dir_url( __FILE__ ) );

/* Бизнис правила од ДЗ1/ДЗ2 (табела на одлуки). */
define( 'LAVANDA_FREE_SHIPPING_THRESHOLD', 1500 ); // У1: износ ≥ 1.500 ден. → бесплатна достава
define( 'LAVANDA_SHIPPING_COST', 150 );            // А2: достава 150 ден.
define( 'LAVANDA_LOYALTY_MIN_ORDERS', 5 );         // У2: ≥ 5 претходни нарачки
define( 'LAVANDA_LOYALTY_PERCENT', 10 );           // А4: попуст за лојалност 10 %
define( 'LAVANDA_AOV_TARGET', 1100 );              // Ц1: ПВН ≥ 1.100 ден.

// HPOS (табели за нарачки) – plugin-от ги користи само WC_Order API.
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', LAVANDA_FILE, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', LAVANDA_FILE, false );
	}
} );

require_once LAVANDA_DIR . 'includes/class-rules-store.php';
require_once LAVANDA_DIR . 'includes/class-recommendation-strategies.php';
require_once LAVANDA_DIR . 'includes/class-recommendation-engine.php';
require_once LAVANDA_DIR . 'includes/class-storefront.php';
require_once LAVANDA_DIR . 'includes/class-cart-rules.php';
require_once LAVANDA_DIR . 'includes/class-shipment.php';
require_once LAVANDA_DIR . 'includes/class-reports.php';
require_once LAVANDA_DIR . 'includes/class-mk-strings.php';
require_once LAVANDA_DIR . 'includes/demo-data.php';
require_once LAVANDA_DIR . 'includes/class-demo-admin.php';
require_once LAVANDA_DIR . 'includes/class-viewer-role.php';

register_activation_hook( __FILE__, array( 'Lavanda_Rules_Store', 'install' ) );
register_activation_hook( __FILE__, function () {
	if ( ! wp_next_scheduled( 'lavanda_compute_rules' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'lavanda_compute_rules' );
	}
} );
register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'lavanda_compute_rules' );
} );

add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			echo '<div class="notice notice-error"><p>Plugin-от „Лаванда“ бара WooCommerce.</p></div>';
		} );
		return;
	}
	Lavanda_Rules_Store::maybe_install();
	Lavanda_Storefront::init();
	Lavanda_Cart_Rules::init();
	Lavanda_Shipment::init();
	Lavanda_Reports::init();
	Lavanda_MK_Strings::init();
	Lavanda_Demo_Admin::init();
	Lavanda_Viewer_Role::init();
	require_once LAVANDA_DIR . 'includes/class-gateway-card-demo.php';
	add_filter( 'woocommerce_payment_gateways', function ( $gateways ) {
		$gateways[] = 'Lavanda_Gateway_Card_Demo';
		return $gateways;
	} );
} );

// Демо сајт: без индексирање од пребарувачи (кога „Видливост за пребарувачи“ е исклучена).
add_action( 'send_headers', function () {
	if ( '0' === (string) get_option( 'blog_public' ) ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
} );

// 6.1 Пресметај асоцијативни правила – секој ден (WP-Cron) и рачно од админ.
add_action( 'lavanda_compute_rules', array( 'Lavanda_Recommendation_Engine', 'compute_rules' ) );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'lavanda-shop', LAVANDA_URL . 'assets/lavanda.css', array(), LAVANDA_VERSION );
} );
add_action( 'admin_enqueue_scripts', function () {
	wp_enqueue_style( 'lavanda-shop-admin', LAVANDA_URL . 'assets/lavanda-admin.css', array(), LAVANDA_VERSION );
} );

/** Цена форматирана како „1.250 ден.“ без HTML. */
function lavanda_money( $amount ) {
	return number_format( (float) $amount, 0, ',', '.' ) . ' ден.';
}
